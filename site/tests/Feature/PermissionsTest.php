<?php

namespace Tests\Feature;

use App\Enums\ApprovalStatus;
use App\Models\ContentItem;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vacancy;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SiteContentSeeder::class);
    }

    public function test_admin_can_access_everything(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (['/painel', '/painel/textos', '/painel/blocos/frentes', '/painel/artigos', '/painel/vagas', '/painel/mensagens', '/painel/usuarios', '/painel/empresas'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_usuario_manages_content_but_not_users_or_companies(): void
    {
        $user = User::factory()->create();

        foreach (['/painel', '/painel/textos/hero', '/painel/blocos/valores', '/painel/artigos', '/painel/vagas', '/painel/mensagens'] as $url) {
            $this->actingAs($user)->get($url)->assertOk();
        }
        $this->actingAs($user)->get('/painel/usuarios')->assertForbidden();
        $this->actingAs($user)->get('/painel/empresas')->assertForbidden();
    }

    public function test_usuario_can_edit_texts(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put('/painel/textos/hero', ['values' => ['hero_tag' => 'Nova etiqueta']])
            ->assertRedirect();

        $this->get('/')->assertSee('Nova etiqueta');
    }

    public function test_usuario_can_upload_images(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->put('/painel/textos/hero', [
            'files' => ['hero_foto' => UploadedFile::fake()->image('foto.jpg')],
        ])->assertRedirect();

        $path = Setting::where('key', 'hero_foto')->value('value');
        Storage::disk('public')->assertExists($path);
        $this->get('/')->assertSee($path);
    }

    public function test_profile_page_works(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/user/profile')->assertOk();
    }

    public function test_usuario_can_crud_content_items(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/painel/blocos/valores', [
            'icon' => 'estrela', 'title' => 'Inovação', 'body' => 'Novo valor', 'is_active' => '1',
        ])->assertRedirect('/painel/blocos/valores');
        $this->get('/')->assertSee('Inovação');

        $item = ContentItem::where('title', 'Inovação')->first();
        $this->actingAs($user)->delete("/painel/blocos/item/{$item->id}")->assertRedirect();
        $this->assertModelMissing($item);
    }

    public function test_usuario_cannot_approve_vacancies(): void
    {
        $user = User::factory()->create();
        $vacancy = Vacancy::factory()->create(['status' => ApprovalStatus::Pendente]);

        $this->actingAs($user)->patch("/painel/vagas/{$vacancy->id}/status", ['status' => 'aprovada'])->assertForbidden();
    }

    public function test_pending_company_cannot_publish_vacancies(): void
    {
        $empresa = User::factory()->empresa(ApprovalStatus::Pendente)->create();

        $this->actingAs($empresa)->get('/painel')->assertOk()->assertSee('em análise');
        $this->actingAs($empresa)->get('/painel/vagas')->assertForbidden();
        $this->actingAs($empresa)->post('/painel/vagas', [])->assertForbidden();
        $this->actingAs($empresa)->get('/painel/textos')->assertForbidden();
    }

    public function test_approved_company_vacancy_needs_admin_approval(): void
    {
        $empresa = User::factory()->empresa()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($empresa)->post('/painel/vagas', [
            'title' => 'Vaga da empresa', 'category' => 'Comercial', 'location' => 'Uberaba/MG',
            'modality' => 'Presencial', 'contract_type' => 'CLT',
        ])->assertRedirect('/painel/vagas');

        $vacancy = Vacancy::where('title', 'Vaga da empresa')->first();
        $this->assertSame(ApprovalStatus::Pendente, $vacancy->status);
        $this->assertSame($empresa->company->id, $vacancy->company_id);
        $this->get('/')->assertDontSee('Vaga da empresa');

        $this->actingAs($admin)->patch("/painel/vagas/{$vacancy->id}/status", ['status' => 'aprovada'])->assertRedirect();
        $this->get('/')->assertSee('Vaga da empresa');
    }

    public function test_company_cannot_edit_other_vacancies(): void
    {
        $empresa = User::factory()->empresa()->create();
        $consultoria = Vacancy::first();

        $this->actingAs($empresa)->get("/painel/vagas/{$consultoria->id}/editar")->assertForbidden();
        $this->actingAs($empresa)->delete("/painel/vagas/{$consultoria->id}")->assertForbidden();
    }

    public function test_admin_approves_company(): void
    {
        $admin = User::factory()->admin()->create();
        $empresa = User::factory()->empresa(ApprovalStatus::Pendente)->create();

        $this->actingAs($admin)->patch("/painel/empresas/{$empresa->company->id}/status", ['status' => 'aprovada'])->assertRedirect();

        $this->assertTrue($empresa->company->fresh()->isApproved());
        $this->actingAs($empresa->fresh())->get('/painel/vagas')->assertOk();
    }

    public function test_admin_creates_blocks_and_deletes_users(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/painel/usuarios', [
            'name' => 'Editor', 'email' => 'editor@example.com', 'role' => 'usuario',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect('/painel/usuarios');
        $editor = User::where('email', 'editor@example.com')->first();

        $this->actingAs($admin)->patch("/painel/usuarios/{$editor->id}/bloqueio")->assertRedirect();
        $this->assertTrue($editor->fresh()->isBlocked());

        $this->actingAs($admin)->delete("/painel/usuarios/{$editor->id}")->assertRedirect();
        $this->assertModelMissing($editor);
    }

    public function test_admin_cannot_block_or_delete_self(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->patch("/painel/usuarios/{$admin->id}/bloqueio");
        $this->actingAs($admin)->delete("/painel/usuarios/{$admin->id}");

        $this->assertFalse($admin->fresh()->isBlocked());
    }

    public function test_blocked_user_cannot_log_in(): void
    {
        $user = User::factory()->blocked()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_blocked_user_is_logged_out_on_next_request(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/painel')->assertOk();

        $user->update(['blocked_at' => now()]);

        $this->get('/painel')->assertRedirect('/login');
        $this->assertGuest('web');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/painel')->assertRedirect('/login');
    }
}
