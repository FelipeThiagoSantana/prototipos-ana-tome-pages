<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Enums\ApprovalStatus;
use App\Models\JobApplication;
use App\Models\User;
use App\Models\Vacancy;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JobApplicationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SiteContentSeeder::class);
        Storage::fake(JobApplication::DISK);
    }

    /** @return array<string, mixed> */
    private function payload(array $overrides = []): array
    {
        return $overrides + [
            'name' => 'Maria Candidata',
            'email' => 'maria@exemplo.com',
            'phone' => '(34) 99999-1111',
            'city' => 'Uberaba/MG',
            'resume' => UploadedFile::fake()->create('curriculo-maria.pdf', 200, 'application/pdf'),
            'consent' => '1',
        ];
    }

    public function test_vacancy_page_shows_application_form(): void
    {
        $vacancy = Vacancy::factory()->create();

        $this->get("/vagas/{$vacancy->id}")->assertOk()->assertSee('Enviar candidatura');
    }

    public function test_candidate_applies_with_resume(): void
    {
        $vacancy = Vacancy::factory()->create();

        $this->post("/vagas/{$vacancy->id}/candidatura", $this->payload())
            ->assertRedirect("/vagas/{$vacancy->id}#candidatura")
            ->assertSessionHas('candidatura_ok');

        $application = JobApplication::sole();
        $this->assertSame('Maria Candidata', $application->name);
        $this->assertSame('curriculo-maria.pdf', $application->resume_name);
        $this->assertSame(ApplicationStatus::Nova, $application->status);
        Storage::disk(JobApplication::DISK)->assertExists($application->resume_path);
    }

    public function test_application_validation(): void
    {
        $vacancy = Vacancy::factory()->create();

        $this->post("/vagas/{$vacancy->id}/candidatura", $this->payload([
            'resume' => UploadedFile::fake()->create('virus.exe', 10),
            'consent' => null,
        ]))->assertSessionHasErrors(['resume', 'consent']);

        $this->post("/vagas/{$vacancy->id}/candidatura", $this->payload([
            'resume' => UploadedFile::fake()->create('grande.pdf', 6000, 'application/pdf'),
        ]))->assertSessionHasErrors('resume');

        $this->assertSame(0, JobApplication::count());
    }

    public function test_same_email_cannot_apply_twice_to_same_vacancy(): void
    {
        $vacancy = Vacancy::factory()->create();
        $this->post("/vagas/{$vacancy->id}/candidatura", $this->payload());

        $this->post("/vagas/{$vacancy->id}/candidatura", $this->payload(['email' => 'MARIA@exemplo.com']))
            ->assertSessionHasErrors('email');

        $other = Vacancy::factory()->create();
        $this->post("/vagas/{$other->id}/candidatura", $this->payload())->assertSessionHasNoErrors();
        $this->assertSame(2, JobApplication::count());
    }

    public function test_cannot_apply_to_hidden_vacancy(): void
    {
        $vacancy = Vacancy::factory()->create(['status' => ApprovalStatus::Pendente]);

        $this->post("/vagas/{$vacancy->id}/candidatura", $this->payload())->assertNotFound();
    }

    public function test_usuario_filters_applications(): void
    {
        $user = User::factory()->create();
        $dev = Vacancy::factory()->create(['title' => 'Analista Fiscal']);
        $vendas = Vacancy::factory()->create(['title' => 'Vendedor Externo']);
        JobApplication::factory()->for($dev)->create(['name' => 'Ana Fiscal']);
        JobApplication::factory()->for($vendas)->create(['name' => 'Bruno Vendas', 'status' => ApplicationStatus::Entrevista]);

        $this->actingAs($user)->get('/painel/candidaturas')->assertOk()->assertSee('Ana Fiscal')->assertSee('Bruno Vendas');
        $this->actingAs($user)->get("/painel/candidaturas?vaga={$dev->id}")->assertSee('Ana Fiscal')->assertDontSee('Bruno Vendas');
        $this->actingAs($user)->get('/painel/candidaturas?status=entrevista')->assertSee('Bruno Vendas')->assertDontSee('Ana Fiscal');
        $this->actingAs($user)->get('/painel/candidaturas?busca=bruno')->assertSee('Bruno Vendas')->assertDontSee('Ana Fiscal');
        $this->actingAs($user)->get('/painel/candidaturas?empresa=consultoria&de=2000-01-01&ate=2999-12-31')->assertSee('Ana Fiscal');
    }

    public function test_usuario_reviews_application_and_downloads_resume(): void
    {
        $user = User::factory()->create();
        $application = JobApplication::factory()->create();
        Storage::disk(JobApplication::DISK)->put($application->resume_path, '%PDF-1.4 teste');

        $this->actingAs($user)->get("/painel/candidaturas/{$application->id}")->assertOk()->assertSee($application->name);
        $this->assertNotNull($application->fresh()->viewed_at);

        $this->actingAs($user)->get("/painel/candidaturas/{$application->id}/curriculo")
            ->assertOk()->assertDownload('curriculo.pdf');

        $this->actingAs($user)->patch("/painel/candidaturas/{$application->id}", [
            'status' => 'entrevista', 'notes' => 'Ligar na segunda.',
        ])->assertRedirect();

        $application->refresh();
        $this->assertSame(ApplicationStatus::Entrevista, $application->status);
        $this->assertSame('Ligar na segunda.', $application->notes);
        $this->assertSame($user->id, $application->updated_by);

        $this->actingAs($user)->delete("/painel/candidaturas/{$application->id}")->assertRedirect();
        $this->assertModelMissing($application);
        Storage::disk(JobApplication::DISK)->assertMissing($application->resume_path);
    }

    public function test_company_sees_only_applications_to_its_vacancies(): void
    {
        $empresa = User::factory()->empresa()->create();
        $own = Vacancy::factory()->create(['company_id' => $empresa->company->id]);
        $mine = JobApplication::factory()->for($own)->create(['name' => 'Candidato da Empresa']);
        $other = JobApplication::factory()->create(['name' => 'Candidato da Consultoria']);

        $this->actingAs($empresa)->get('/painel/candidaturas')->assertOk()
            ->assertSee('Candidato da Empresa')->assertDontSee('Candidato da Consultoria');
        $this->actingAs($empresa)->get("/painel/candidaturas?vaga={$other->vacancy_id}")->assertDontSee('Candidato da Consultoria');

        $this->actingAs($empresa)->get("/painel/candidaturas/{$mine->id}")->assertOk();
        $this->actingAs($empresa)->patch("/painel/candidaturas/{$mine->id}", ['status' => 'em_analise'])->assertRedirect();

        $this->actingAs($empresa)->get("/painel/candidaturas/{$other->id}")->assertForbidden();
        $this->actingAs($empresa)->get("/painel/candidaturas/{$other->id}/curriculo")->assertForbidden();
        $this->actingAs($empresa)->patch("/painel/candidaturas/{$other->id}", ['status' => 'aprovada'])->assertForbidden();
        $this->actingAs($empresa)->delete("/painel/candidaturas/{$mine->id}")->assertForbidden();
    }

    public function test_pending_company_and_guest_cannot_access_panel(): void
    {
        $this->get('/painel/candidaturas')->assertRedirect('/login');

        $empresa = User::factory()->empresa(ApprovalStatus::Pendente)->create();
        $this->actingAs($empresa)->get('/painel/candidaturas')->assertForbidden();
    }

    public function test_deleting_vacancy_removes_resumes(): void
    {
        $admin = User::factory()->admin()->create();
        $vacancy = Vacancy::factory()->create();
        $this->post("/vagas/{$vacancy->id}/candidatura", $this->payload());
        $path = JobApplication::sole()->resume_path;

        $this->actingAs($admin)->delete("/painel/vagas/{$vacancy->id}")->assertRedirect();

        $this->assertSame(0, JobApplication::count());
        Storage::disk(JobApplication::DISK)->assertMissing($path);
    }
}
