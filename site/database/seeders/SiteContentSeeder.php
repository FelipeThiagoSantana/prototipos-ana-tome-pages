<?php

namespace Database\Seeders;

use App\Enums\ApprovalStatus;
use App\Models\Article;
use App\Models\ContentItem;
use App\Models\Setting;
use App\Models\Vacancy;
use Illuminate\Database\Seeder;

/**
 * Conteúdo atual do site (layout "Corporativa e moderna").
 * Pode ser executado mais de uma vez: textos fixos são atualizados pela chave e
 * blocos/artigos/vagas só são criados quando ainda não existem.
 */
class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();
        $this->seedItems();
        $this->seedArticles();
        $this->seedVacancies();
    }

    private function seedSettings(): void
    {
        // [chave, grupo, rótulo, tipo, valor]
        $settings = [
            ['aviso_topo', 'geral', 'Aviso no topo (deixe vazio para ocultar)', 'text', 'Protótipo de layout · vagas, depoimentos e artigos são ilustrativos'],
            ['site_titulo', 'geral', 'Título da página (aba do navegador)', 'text', 'Ana Tomé · Consultoria na área de Gente'],
            ['logo', 'geral', 'Logotipo', 'image', 'img/logo-ana-tome.png'],
            ['topo_cidade', 'geral', 'Barra superior · cidade', 'text', 'Uberaba/MG'],
            ['topo_email', 'geral', 'Barra superior · e-mail', 'text', 'ana.tome@anatomerh.com.br'],
            ['topo_telefone', 'geral', 'Barra superior · telefone', 'text', '(34) 99972-4795'],
            ['topo_redes', 'geral', 'Barra superior · redes sociais', 'text', '@anatomeconsultora · @anatomevagas'],
            ['header_botao', 'geral', 'Botão do cabeçalho · texto', 'text', 'Fale com a consultoria'],
            ['header_botao_link', 'geral', 'Botão do cabeçalho · link', 'text', '#contato'],
            ['whatsapp_texto', 'geral', 'Botão flutuante do WhatsApp · texto', 'text', 'Fale no WhatsApp'],
            ['whatsapp_link', 'geral', 'Botão flutuante do WhatsApp · link', 'text', 'https://wa.me/5534999724795'],

            ['hero_tag', 'hero', 'Etiqueta', 'text', 'Consultoria na área de Gente'],
            ['hero_titulo_inicio', 'hero', 'Título · início', 'text', 'Desenvolvemos e cuidamos das'],
            ['hero_titulo_destaque', 'hero', 'Título · trecho em destaque', 'text', 'pessoas que movem'],
            ['hero_titulo_fim', 'hero', 'Título · final', 'text', 'o seu negócio.'],
            ['hero_texto', 'hero', 'Texto', 'textarea', 'Atração, retenção e desenvolvimento de pessoas, despertando o orgulho em fazer parte — com atuação próxima, humana e estratégica.'],
            ['hero_botao1', 'hero', 'Botão 1 · texto', 'text', 'Conheça as frentes de trabalho'],
            ['hero_botao1_link', 'hero', 'Botão 1 · link', 'text', '#frentes'],
            ['hero_botao2', 'hero', 'Botão 2 · texto', 'text', 'Ver vagas abertas'],
            ['hero_botao2_link', 'hero', 'Botão 2 · link', 'text', '#vagas'],
            ['hero_foto', 'hero', 'Foto', 'image', 'img/ana-tome.jpg'],
            ['hero_card_nome', 'hero', 'Cartão da foto · nome', 'text', 'Ana Tomé'],
            ['hero_card_cargo', 'hero', 'Cartão da foto · cargo', 'text', 'Consultora na área de Gente'],

            ['sobre_rotulo', 'sobre', 'Rótulo', 'text', 'A consultoria'],
            ['sobre_titulo', 'sobre', 'Título', 'text', 'Profundidade técnica com proximidade humana'],
            ['sobre_texto', 'sobre', 'Texto', 'textarea', 'Ana Tomé reúne 40 anos de experiência na área de Pessoas, com trabalhos de Team Building, treinamento de equipes, formação e mentoria de lideranças, orientação para recolocação profissional, recrutamento e seleção, cultura e estratégia e implantação dos subsistemas de RH.'],

            ['valores_rotulo', 'valores', 'Rótulo', 'text', 'Valores'],
            ['valores_titulo', 'valores', 'Título', 'text', 'O que nós valorizamos'],

            ['frentes_rotulo', 'frentes', 'Rótulo', 'text', 'Frentes de trabalho'],
            ['frentes_titulo', 'frentes', 'Título', 'text', 'Soluções em gestão de pessoas'],
            ['frentes_texto', 'frentes', 'Texto ao lado do título', 'textarea', 'Atração, retenção e desenvolvimento de pessoas, despertando o orgulho em fazer parte.'],
            ['sigilo_titulo', 'frentes', 'Quadro de sigilo · título', 'text', 'Diretriz da nossa metodologia: confidencialidade e segurança dos dados'],
            ['sigilo_texto', 'frentes', 'Quadro de sigilo · texto', 'textarea', 'Todos os dados compartilhados no processo de recrutamento e seleção são tratados com total sigilo, alinhados às melhores práticas de proteção de dados.'],

            ['vagas_rotulo', 'vagas', 'Rótulo', 'text', '@anatomevagas'],
            ['vagas_titulo', 'vagas', 'Título', 'text', 'Recrutamento e Seleção'],
            ['vagas_texto', 'vagas', 'Texto', 'textarea', 'Encontre oportunidades conduzidas pela consultoria e envie seu currículo em poucos passos.'],
            ['vagas_botao', 'vagas', 'Botão · texto', 'text', 'Cadastrar currículo'],
            ['vagas_botao_link', 'vagas', 'Botão · link', 'text', 'mailto:ana.tome@anatomerh.com.br?subject=Curr%C3%ADculo'],
            ['vagas_vazio', 'vagas', 'Mensagem quando não há vagas', 'text', 'No momento não há vagas abertas. Cadastre seu currículo para futuras oportunidades.'],

            ['depoimentos_rotulo', 'depoimentos', 'Rótulo', 'text', 'Depoimentos'],
            ['depoimentos_titulo', 'depoimentos', 'Título', 'text', 'Empresas que confiam'],

            ['artigos_rotulo', 'artigos', 'Rótulo', 'text', 'Conteúdo'],
            ['artigos_titulo', 'artigos', 'Título', 'text', 'Artigos e notícias'],
            ['artigos_botao', 'artigos', 'Botão · texto', 'text', 'Ver todos'],

            ['cta_titulo', 'cta', 'Título', 'text', 'Vamos juntos nesta jornada?'],
            ['cta_texto', 'cta', 'Texto', 'text', 'Pessoas em crescimento, equipes em sintonia.'],
            ['cta_botao', 'cta', 'Botão · texto', 'text', 'Agendar conversa'],
            ['cta_botao_link', 'cta', 'Botão · link', 'text', '#contato'],

            ['contato_rotulo', 'contato', 'Rótulo', 'text', 'Contato'],
            ['contato_titulo', 'contato', 'Título', 'text', 'Fale com a consultoria'],
            ['contato_assuntos', 'contato', 'Assuntos do formulário (um por linha)', 'textarea', "Recrutamento & Seleção\nDiagnósticos\nLideranças e Equipes\nMentorias\nRecolocação Profissional\nGovernança Familiar\nImplantação da área de RH\nOutro"],
            ['contato_botao', 'contato', 'Botão do formulário', 'text', 'Enviar mensagem'],
            ['contato_sucesso', 'contato', 'Mensagem após o envio', 'text', 'Mensagem enviada! Em breve entraremos em contato.'],

            ['rodape_slogan', 'rodape', 'Frase abaixo do logo', 'text', 'Pessoas em crescimento, equipes em sintonia.'],
            ['rodape_col1', 'rodape', 'Título da coluna 1', 'text', 'Frentes'],
            ['rodape_col2', 'rodape', 'Título da coluna 2', 'text', 'Institucional'],
            ['rodape_col3', 'rodape', 'Título da coluna 3', 'text', 'Redes'],
            ['rodape_copyright', 'rodape', 'Direitos autorais', 'text', '© 2026 Ana Tomé Desenvolvimento de Pessoas'],
            ['rodape_privacidade', 'rodape', 'Texto da direita', 'text', 'Política de privacidade · LGPD'],
        ];

        foreach ($settings as $i => [$key, $group, $label, $type, $value]) {
            $setting = Setting::firstOrNew(['key' => $key]);
            $setting->fill(['group' => $group, 'label' => $label, 'type' => $type, 'sort_order' => $i]);
            if (! $setting->exists) {
                $setting->value = $value;
            }
            $setting->save();
        }
    }

    private function seedItems(): void
    {
        $items = [
            'menu' => [
                ['title' => 'A consultoria', 'url' => '/#sobre'],
                ['title' => 'Frentes de trabalho', 'url' => '/#frentes'],
                ['title' => 'Vagas', 'url' => '/#vagas'],
                ['title' => 'Artigos', 'url' => '/#artigos'],
                ['title' => 'Contato', 'url' => '/#contato'],
            ],
            'numeros' => [
                ['title' => '40 anos', 'subtitle' => 'de experiência na área de Pessoas'],
                ['title' => '8 frentes', 'subtitle' => 'de trabalho em gestão de pessoas'],
                ['title' => 'FDC', 'subtitle' => 'pós em Gestão de Pessoas pela Fundação Dom Cabral'],
                ['title' => 'Total sigilo', 'subtitle' => 'nos processos de recrutamento'],
            ],
            'formacoes' => [
                ['title' => 'Pedagogia', 'subtitle' => 'Graduação'],
                ['title' => 'Administração', 'subtitle' => 'Graduação'],
                ['title' => 'Gestão Empresarial', 'subtitle' => 'MBA'],
                ['title' => 'Gestão de Pessoas', 'subtitle' => 'Pós-graduação · Fundação Dom Cabral'],
            ],
            'pmv' => [
                ['title' => 'Propósito', 'body' => 'Desenvolvemos e cuidamos das pessoas que movem o seu negócio.', 'highlight' => true],
                ['title' => 'Missão', 'body' => 'Entregar soluções de Recursos Humanos que simplificam, fortalecem e transformam pessoas, equipes e negócios, atuando de forma próxima, humana e estratégica para gerar impacto real no desempenho das organizações.'],
                ['title' => 'Visão', 'body' => 'Ser reconhecida como uma consultoria referência em desenvolvimento humano e gestão de pessoas, unindo profundidade técnica, simplicidade, proximidade e resultados concretos, para que empresas e profissionais prosperem de forma ética e duradoura.'],
            ],
            'valores' => [
                ['icon' => 'estrela', 'title' => 'Seriedade', 'body' => 'Qualidade e compromisso com nosso cliente.'],
                ['icon' => 'alvo', 'title' => 'Resultados', 'body' => 'O poder de metas e objetivos bem traçados.'],
                ['icon' => 'coracao', 'title' => 'Empatia', 'body' => 'Outros pontos de vista como ferramenta de transformação.'],
                ['icon' => 'camadas', 'title' => 'Simplificação', 'body' => 'Fortalecer os processos na “Base Zero”.'],
                ['icon' => 'aperto', 'title' => 'Proximidade', 'body' => 'Relações duradouras de confiança e parceria.'],
            ],
            'frentes' => [
                ['icon' => 'lupa', 'title' => 'Recrutamento & Seleção', 'body' => 'Processos seletivos completos, com método e total sigilo.'],
                ['icon' => 'grafico', 'title' => 'Diagnósticos', 'list' => "Engajamento · produtividade\nCultura · valores\nDiversidade · equidade\nSegurança psicológica · saúde emocional"],
                ['icon' => 'pessoas', 'title' => 'Lideranças e Equipes', 'body' => 'Desenvolvimento de lideranças e equipes de alta performance.'],
                ['icon' => 'capelo', 'title' => 'Mentorias Individuais', 'body' => 'Acompanhamento de líderes estratégicos.'],
                ['icon' => 'seta', 'title' => 'Recolocação Profissional', 'body' => 'Orientação para profissionais em transição de carreira.'],
                ['icon' => 'casa', 'title' => 'Governança Familiar', 'body' => 'Organização de papéis e relações em empresas familiares.'],
                ['icon' => 'ciclo', 'title' => 'Ciclo de Gente', 'body' => 'Ciclo estruturado de avaliação e desenvolvimento das pessoas.'],
                ['icon' => 'documento', 'title' => 'Implantação da área de RH', 'body' => 'Políticas, fluxos e processos de gestão de pessoas.'],
            ],
            'passos' => [
                ['title' => 'Escolha a vaga de interesse'],
                ['title' => 'Preencha seus dados e anexe o currículo'],
                ['title' => 'Acompanhe o retorno por e-mail'],
            ],
            'depoimentos' => [
                ['body' => 'O processo seletivo foi rápido e assertivo. Os profissionais indicados estão conosco até hoje.', 'title' => 'Nome do cliente', 'subtitle' => 'Cargo · empresa'],
                ['body' => 'O programa de lideranças trouxe uma linguagem comum para nossos gestores e melhorou o clima.', 'title' => 'Nome do cliente', 'subtitle' => 'Cargo · empresa'],
                ['body' => 'Profissionalismo do início ao fim, com relatórios claros e acompanhamento próximo.', 'title' => 'Nome do cliente', 'subtitle' => 'Cargo · empresa'],
            ],
            'contato_info' => [
                ['icon' => '⌂', 'title' => 'Endereço', 'body' => 'Av. Augusto Cesar Vanucci, 412 · Jockey Park · Uberaba/MG'],
                ['icon' => '☏', 'title' => 'WhatsApp', 'body' => '(34) 99972-4795'],
                ['icon' => '@', 'title' => 'E-mail', 'body' => 'ana.tome@anatomerh.com.br'],
                ['icon' => '◎', 'title' => 'Instagram', 'body' => '@anatomeconsultora · @anatomevagas'],
            ],
            'rodape_frentes' => [
                ['title' => 'Recrutamento & Seleção', 'url' => '/#frentes'],
                ['title' => 'Diagnósticos', 'url' => '/#frentes'],
                ['title' => 'Lideranças e Equipes', 'url' => '/#frentes'],
                ['title' => 'Mentorias', 'url' => '/#frentes'],
            ],
            'rodape_institucional' => [
                ['title' => 'A consultoria', 'url' => '/#sobre'],
                ['title' => 'Artigos', 'url' => '/artigos'],
                ['title' => 'Vagas', 'url' => '/#vagas'],
                ['title' => 'Contato', 'url' => '/#contato'],
                ['title' => 'Área da empresa', 'url' => '/register'],
            ],
            'rodape_redes' => [
                ['title' => '@anatomeconsultora', 'url' => 'https://instagram.com/anatomeconsultora'],
                ['title' => '@anatomevagas', 'url' => 'https://instagram.com/anatomevagas'],
                ['title' => 'LinkedIn', 'url' => null],
            ],
        ];

        foreach ($items as $section => $rows) {
            if (ContentItem::where('section', $section)->exists()) {
                continue;
            }
            foreach ($rows as $i => $row) {
                ContentItem::create($row + ['section' => $section, 'sort_order' => $i + 1]);
            }
        }
    }

    private function seedArticles(): void
    {
        if (Article::exists()) {
            return;
        }

        $articles = [
            [
                'title' => 'O papel do líder na segurança psicológica do time',
                'category' => 'Lideranças',
                'excerpt' => 'Como criar um ambiente em que as pessoas se sentem seguras para contribuir.',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=1000&q=80',
            ],
            [
                'title' => 'Entrevista por competências: guia prático',
                'category' => 'Recrutamento',
                'excerpt' => 'Um roteiro para conduzir entrevistas mais objetivas e comparáveis.',
                'image' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=700&q=80',
            ],
            [
                'title' => 'Como medir o engajamento do seu time',
                'category' => 'Engajamento',
                'excerpt' => 'Indicadores simples para acompanhar o engajamento ao longo do ano.',
                'image' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?w=700&q=80',
            ],
        ];

        foreach ($articles as $i => $data) {
            Article::create($data + [
                'body' => $data['excerpt']."\n\nTexto ilustrativo. Edite este artigo no painel administrativo.",
                'is_published' => true,
                'published_at' => now()->subDays($i),
                'sort_order' => $i + 1,
            ]);
        }
    }

    private function seedVacancies(): void
    {
        if (Vacancy::exists()) {
            return;
        }

        $vacancies = [
            ['Analista de Recursos Humanos Pleno', 'Administrativo', 'Uberaba/MG', 'Presencial', 'CLT', true],
            ['Supervisor(a) Comercial', 'Comercial', 'Uberaba/MG', 'Híbrido', 'CLT', false],
            ['Coordenador(a) de Produção', 'Liderança', 'Uberlândia/MG', 'Presencial', 'CLT', true],
            ['Assistente Administrativo', 'Administrativo', 'Uberaba/MG', 'Presencial', 'CLT', false],
            ['Consultor(a) de Vendas Externas', 'Comercial', 'Araxá/MG', 'Externo', 'PJ', false],
        ];

        foreach ($vacancies as $i => [$title, $category, $location, $modality, $contract, $new]) {
            Vacancy::create([
                'title' => $title,
                'category' => $category,
                'location' => $location,
                'modality' => $modality,
                'contract_type' => $contract,
                'is_new' => $new,
                'description' => 'Vaga ilustrativa conduzida pela consultoria. Edite a descrição no painel administrativo.',
                'status' => ApprovalStatus::Aprovada,
                'reviewed_at' => now(),
                'sort_order' => $i + 1,
            ]);
        }
    }
}
