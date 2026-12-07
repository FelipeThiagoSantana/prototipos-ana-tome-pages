<?php

namespace Tests\Feature;

use App\Enums\ApprovalStatus;
use App\Models\Company;
use App\Models\ContactMessage;
use App\Models\Setting;
use App\Models\Vacancy;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SiteContentSeeder::class);
    }

    public function test_home_shows_seeded_content(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Desenvolvemos e cuidamos das')
            ->assertSee('Profundidade técnica com proximidade humana')
            ->assertSee('Recrutamento &amp; Seleção', false)
            ->assertSee('Analista de Recursos Humanos Pleno')
            ->assertSee('Todas (5)');
    }

    public function test_home_reflects_edited_settings(): void
    {
        Setting::where('key', 'hero_tag')->first()->update(['value' => 'Texto alterado no painel']);

        $this->get('/')->assertSee('Texto alterado no painel');
    }

    public function test_only_approved_vacancies_of_approved_companies_are_public(): void
    {
        $pendingCompany = Company::factory()->create(['status' => ApprovalStatus::Pendente]);
        $approvedCompany = Company::factory()->create(['status' => ApprovalStatus::Aprovada]);

        $hidden1 = Vacancy::factory()->create(['title' => 'Vaga pendente', 'status' => ApprovalStatus::Pendente, 'company_id' => $approvedCompany->id]);
        $hidden2 = Vacancy::factory()->create(['title' => 'Vaga de empresa pendente', 'company_id' => $pendingCompany->id]);
        Vacancy::factory()->create(['title' => 'Vaga aprovada de empresa', 'company_id' => $approvedCompany->id]);

        $this->get('/')
            ->assertSee('Vaga aprovada de empresa')
            ->assertDontSee('Vaga pendente')
            ->assertDontSee('Vaga de empresa pendente');

        $this->get(route('site.vacancy', $hidden1))->assertNotFound();
        $this->get(route('site.vacancy', $hidden2))->assertNotFound();
    }

    public function test_articles_pages(): void
    {
        $this->get('/artigos')->assertOk()->assertSee('Entrevista por competências: guia prático');
        $this->get('/artigos/entrevista-por-competencias-guia-pratico')->assertOk();
    }

    public function test_contact_form_stores_message(): void
    {
        $this->post('/contato', [
            'name' => 'Fulano',
            'email' => 'fulano@example.com',
            'subject' => 'Diagnósticos',
            'message' => 'Olá!',
        ])->assertRedirect();

        $this->assertSame(1, ContactMessage::count());
    }
}
