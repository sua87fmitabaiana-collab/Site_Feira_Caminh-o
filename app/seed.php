<?php
declare(strict_types=1);

/* Conteúdo inicial do site — tudo pode ser alterado depois pelo painel.
 * Todas as etapas são idempotentes: podem rodar de novo sem duplicar dados. */

function expected_schema_tables(): array
{
    return ['settings', 'users', 'posts', 'gallery', 'program_days', 'program_items', 'exhibitors', 'messages', 'login_attempts', 'videos'];
}

function missing_schema_tables(PDO $db): array
{
    $expected = expected_schema_tables();
    $existing = $db->query("SELECT name FROM sqlite_master WHERE type = 'table'")->fetchAll(PDO::FETCH_COLUMN);
    return array_values(array_diff($expected, $existing));
}

function migrate_user_columns(PDO $db): void
{
    $cols = $db->query('PRAGMA table_info(users)')->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('name', $cols, true)) {
        $db->exec("ALTER TABLE users ADD COLUMN name TEXT NOT NULL DEFAULT ''");
    }
    if (!in_array('role', $cols, true)) {
        $db->exec("ALTER TABLE users ADD COLUMN role TEXT NOT NULL DEFAULT 'admin'");
    }
}

/* Textos extras editáveis pelo painel — inseridos também em instalações antigas. */
function seed_default_settings(PDO $db): void
{
    $defaults = [
        'hero_title'          => 'A Capital Nacional do Caminhão',
        'hero_title_accent'   => 'parada é aqui',
        'kicker_noticias'     => 'Fique por dentro',
        'kicker_feira'        => 'Tradição desde 1968',
        'kicker_programacao'  => '08 dias de festa',
        'kicker_galeria'      => 'Momentos que ficam',
        'logo_url'            => '',
        'hero_bg_url'         => '',
        'prefeitura_logo_url' => '',
        'footer_bg_url'       => '',
        'videos_heading'      => 'Vídeos e entrevistas',
        'videos_subheading'   => 'Entrevistas, coberturas e bastidores da feira',
        'marquee_items'       => "Gusttavo Lima\nWesley Safadão\nNattan\nZé Vaqueiro\nNatanzinho Lima\nHenry Freitas\nThiago Brado\nFestival de Quadrilhas\nCarreata Mirim",
        'marquee_enabled'     => '1',
        'strip_items'         => "59|edição do evento\n8|dias de programação\n10|quadrilhas juninas\n100%|gratuito para o público",
        'strip_enabled'       => '1',
        'realizadores'        => "Prefeitura Municipal de Itabaiana | assets/img/prefeitura.png",
        'nav_inicio'          => '1',
        'nav_programacao'     => '1',
        'nav_noticias'        => '1',
        'nav_galeria'         => '1',
        'nav_videos'          => '1',
        'nav_exposicao'       => '1',
        'nav_contato'         => '1',
        'nav_cta'             => '1',
    ];
    $ins = $db->prepare('INSERT OR IGNORE INTO settings (key, value) VALUES (:key, :value)');
    foreach ($defaults as $key => $value) {
        $ins->execute([':key' => $key, ':value' => $value]);
    }
}

function seed_database(PDO $db): void
{
    db_schema($db);
    migrate_user_columns($db);

    /* Administrador provisório (senha gerada pelo install/seed_check). */
    if ((int) $db->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0) {
        $db->exec("INSERT INTO users (username, password_hash, name, role) VALUES ('admin', 'PENDING', 'Administrador', 'admin')");
    }

    /* ----- Configurações ----- */
    if ((int) $db->query('SELECT COUNT(*) FROM settings')->fetchColumn() === 0) {
        $settings = [
            'site_title'       => 'Feira do Caminhão de Itabaiana',
            'site_tagline'     => 'Capital Nacional do Caminhão',
            'edition'          => '59ª Feira do Caminhão e Festa dos Caminhoneiros',
            'event_dates'      => '06 a 13 de junho de 2026',
            'fair_dates'       => 'Feira: 09 a 12 de junho · Arena Peixoto',
            'about_text'       => "Itabaiana é a Capital Nacional do Caminhão e recebe, todos os anos, um dos eventos mais tradicionais do interior sergipano: a Feira do Caminhão e a Festa dos Caminhoneiros. Durante os dias de evento, a Arena Peixoto se transforma em um espaço de oportunidades, conexões e visibilidade do setor de transporte, recebendo milhares de visitantes, empresários, transportadores e apaixonados pela estrada, de todo o Brasil.\n\nA programação reúne a feira de negócios, o Festival Itabaianense de Quadrilhas Juninas, grandes shows na Praça de Eventos, além das tradições como o Jogo dos Caminhoneiros, a Quermesse de Santo Antônio, a Carreata Mirim, a Alvorada dos Caminhoneiros e a Procissão do padroeiro Santo Antônio.",
            'how_to_exhibit'   => "Para expor na Feira do Caminhão, sua empresa tem espaço garantido na Arena Peixoto, com estandes abertos ao público das 14h às 21h durante os dias de feira.\n\nEntre em contato pelo telefone, WhatsApp ou e-mail no rodapé da página para receber os valores e condições de cada categoria de estande.",
            'contact_phone'    => '(79) 0000-0000',
            'contact_whatsapp' => '5579000000000',
            'contact_email'    => 'contato@feiradocaminhao.com.br',
            'contact_address'  => 'Arena Peixoto · Itabaiana, Sergipe',
            'facebook_url'     => '',
            'instagram_url'    => '',
            'youtube_url'      => '',
            'footer_note'      => 'Site da 59ª Feira do Caminhão e Festa dos Caminhoneiros de Itabaiana/SE.',
        ];
        $ins = $db->prepare('INSERT INTO settings (key, value) VALUES (:key, :value)');
        foreach ($settings as $key => $value) {
            $ins->execute([':key' => $key, ':value' => $value]);
        }
    }

    /* ----- Programação completa (fonte: Prefeitura de Itabaiana / g1 SE) ----- */
    if ((int) $db->query('SELECT COUNT(*) FROM program_days')->fetchColumn() === 0) {
        $days = [
            ['Sábado · 06 de junho', 0],
            ['Domingo · 07 de junho', 1],
            ['Segunda · 09 de junho', 2],
            ['Terça · 10 de junho', 3],
            ['Quarta · 11 de junho', 4],
            ['Quinta · 12 de junho', 5],
            ['Sexta · 13 de junho', 6],
        ];
        $insDay = $db->prepare('INSERT INTO program_days (label, sort_order) VALUES (:label, :sort)');
        foreach ($days as [$label, $sort]) {
            $insDay->execute([':label' => $label, ':sort' => $sort]);
        }

        $items = [
            /* 06/06 */
            [0, '19h', 'Quermesse de Santo Antônio — Forró Brasil e Alex Santos, O Safadinho', 'Praça Fausto Cardoso'],
            [0, '20h', 'Jogo dos Caminhoneiros', 'Arena Peixoto'],
            [0, '20h', 'Tatuá, o mensageiro do forró · Janio Linhares e Banda · John Alysson · Vanicleia Silva · Jeanny Lins · Carlos Greg · Marquinhos dos Paredões · Gileno Xavier · Davi e Matheus · Flávio Farias', 'Praça de Eventos'],
            /* 07/06 */
            [1, '16h', 'Cortejo da Carreata Mirim — a maior do mundo, com Flávio Costa e Ricardo Mart', 'Ruas da cidade'],
            [1, '20h', 'Jadson Lisboa · Edy Fonseca · Rodriguinho do Forró · Discarada · Sandrinha Ravely · Jhony Fraga · Jamanta Show · Diones Costa', 'Praça de Eventos'],
            /* 09/06 */
            [2, '19h', 'Abertura oficial da 59ª Feira do Caminhão', 'Arena Peixoto'],
            [2, '20h', 'Festival Itabaianense de Quadrilhas Juninas', 'Arena Peixoto'],
            /* 10/06 */
            [3, '14h', 'Abertura dos estandes da Feira do Caminhão', 'Arena Peixoto'],
            [3, '19h', 'Festival Itabaianense de Quadrilhas Juninas', 'Arena Peixoto'],
            [3, '20h', 'Léo Lopes · Aline Souza · Zé Elias Cantor', 'Praça de Eventos'],
            [3, '23h30', 'Gusttavo Lima', 'Praça de Eventos'],
            [3, '01h', 'Danielzinho Junior · Mikael Santos · Cintura Fina', 'Praça de Eventos'],
            [3, '21h', 'Fechamento dos estandes', 'Arena Peixoto'],
            /* 11/06 */
            [4, '14h', 'Abertura dos estandes da Feira do Caminhão', 'Arena Peixoto'],
            [4, '19h', 'Festival Itabaianense de Quadrilhas Juninas', 'Arena Peixoto'],
            [4, '20h', 'Felipe Mariano · Juninho O Original · Lairton e Seus Teclados', 'Praça de Eventos'],
            [4, '23h30', 'Nattan', 'Praça de Eventos'],
            [4, '01h30', 'Zé Vaqueiro', 'Praça de Eventos'],
            [4, '03h', 'Henry Freitas', 'Praça de Eventos'],
            [4, '21h', 'Fechamento dos estandes', 'Arena Peixoto'],
            /* 12/06 */
            [5, '05h30', 'Alvorada dos Caminhoneiros — saída da Carreata', 'Avenida Dr. Luiz Magalhães'],
            [5, '06h', 'Evento surpresa', 'Avenida Dr. Luiz Magalhães'],
            [5, '14h', 'Abertura dos estandes da Feira do Caminhão', 'Arena Peixoto'],
            [5, '19h', 'Festival Itabaianense de Quadrilhas Juninas', 'Arena Peixoto'],
            [5, '20h30', 'Reinan Santos · Tatah Santana · Silvânia & Berg', 'Praça Etelvino Mendonça'],
            [5, '00h', 'Wesley Safadão', 'Praça Etelvino Mendonça'],
            [5, '02h', 'X1 do Brega (Alma Gêmea e Antônio o Clone)', 'Praça Etelvino Mendonça'],
            [5, '03h30', 'Natanzinho Lima', 'Praça Etelvino Mendonça'],
            [5, '21h', 'Fechamento dos estandes', 'Arena Peixoto'],
            /* 13/06 */
            [6, '19h', 'Procissão de Santo Antônio', 'Praça Fausto Cardoso'],
            [6, '20h', 'Show com Thiago Brado', 'Praça Fausto Cardoso'],
        ];
        $insItem = $db->prepare('INSERT INTO program_items (day_id, time, title, location, sort_order) VALUES (:day, :time, :title, :location, :sort)');
        foreach ($items as $i => $item) {
            $insItem->execute([
                ':day' => $item[0] + 1, ':time' => $item[1], ':title' => $item[2],
                ':location' => $item[3], ':sort' => $i,
            ]);
        }
    }

    /* ----- Galeria inicial (foto real do evento) ----- */
    if ((int) $db->query('SELECT COUNT(*) FROM gallery')->fetchColumn() === 0) {
        $insPhoto = $db->prepare('INSERT INTO gallery (filename, caption) VALUES (:filename, :caption)');
        $insPhoto->execute([
            ':filename' => 'assets/img/fotos/feira-2026-aerea.jpg',
            ':caption' => 'Vista aérea da Feira do Caminhão na Arena Peixoto',
        ]);
    }

    /* ----- Notícias iniciais (com fontes oficiais) ----- */
    if ((int) $db->query('SELECT COUNT(*) FROM posts')->fetchColumn() === 0) {
        $posts = [
            [
                'title' => 'Programação completa da 59ª Feira do Caminhão e Festa dos Caminhoneiros é divulgada',
                'excerpt' => 'A Prefeitura de Itabaiana divulgou a grade oficial do evento, que acontece de 6 a 13 de junho na Capital Nacional do Caminhão.',
                'content' => "A Prefeitura de Itabaiana, por meio da Diretoria de Eventos, divulgou a programação completa da 59ª Feira do Caminhão e Festa dos Caminhoneiros, que acontece de 06 a 13 de junho, na Capital Nacional do Caminhão.\n\nA feira de negócios acontece de 09 a 12 de junho, na Arena Peixoto, com estandes abertos das 14h às 21h e o Festival Itabaianense de Quadrilhas Juninas todas as noites. A festa reúne grandes nomes do forró, arrocha, sertanejo e brega nas praças da cidade, com atrações como Gusttavo Lima, Wesley Safadão, Nattan, Zé Vaqueiro, Natanzinho Lima e Thiago Brado.\n\nA programação também inclui o tradicional Jogo dos Caminhoneiros, a Quermesse de Santo Antônio, a Carreata Mirim, a Alvorada dos Caminhoneiros e a Procissão do padroeiro Santo Antônio, encerrando no dia 13 de junho.",
                'source_label' => 'Prefeitura de Itabaiana',
                'source_url' => 'https://itabaiana.se.gov.br/noticia/8685/prefeitura-de-itabaiana-divulga-a-programacao-completa-da-59a-feira-do-caminhao-e-festa-dos-caminhoneiros',
                'published_at' => '2026-04-17 11:00:00',
            ],
            [
                'title' => 'Feira do Caminhão 2026 acontece de 09 a 12 de junho na Arena Peixoto',
                'excerpt' => 'Arena Peixoto será palco de oportunidades, conexões e visibilidade do setor, com estandes de empresas locais e nacionais.',
                'content' => "A Feira do Caminhão acontecerá de 09 a 12 de junho, na Arena Peixoto, que se transformará em um espaço de oportunidades, conexões e visibilidade do setor, recebendo milhares de visitantes, empresários, transportadores e apaixonados pela estrada de todo o Brasil, além das empresas locais, que também terão espaço no evento.\n\nA Feira também será palco do Festival Itabaianense de Quadrilhas, com a participação de dez quadrilhas juninas de todo o estado.\n\nEmpresas interessadas em expor podem garantir seu estande entrando em contato pela página de Exposição ou pelos canais oficiais do evento.",
                'source_label' => 'Prefeitura de Itabaiana',
                'source_url' => 'https://itabaiana.se.gov.br/noticia/8723/itabaiana-se-prepara-a-59a-feira-do-caminhao-e-festa-dos-caminhoneiros-que-acontecera-de-06-a-13-de-junho',
                'published_at' => '2026-05-26 11:19:00',
            ],
            [
                'title' => 'Gusttavo Lima, Wesley Safadão e Nattan confirmados na Festa dos Caminhoneiros',
                'excerpt' => 'Line-up nacional reúne forró, arrocha e sertanejo em programação gratuita entre 10 e 12 de junho nas praças de Itabaiana.',
                'content' => "A Festa dos Caminhoneiros 2026 terá atrações nacionais em três noites de shows. Na terça, 10 de junho, o dia é fechado por Gusttavo Lima, depois de Léo Lopes, Aline Souza e Zé Elias Cantor. Na quarta, 11, a noite tem Nattan e Zé Vaqueiro, com Henry Freitas encerrando a madrugada. Na quinta, 12, Wesley Safadão sobe ao palco às 00h e Natanzinho Lima encerra às 03h30.\n\nTodas as apresentações são gratuitas e acontecem nas praças de eventos da cidade. Confira a programação completa, dia a dia, na aba Programação do site.",
                'source_label' => 'g1 SE',
                'source_url' => 'https://g1.globo.com/se/sergipe/noticia/2026/04/17/festa-dos-caminhoneiros-2026-confira-a-programacao-completa.ghtml',
                'published_at' => '2026-05-30 10:00:00',
            ],
        ];
        $insPost = $db->prepare('INSERT INTO posts (title, slug, excerpt, content, source_label, source_url, status, published_at)
                                 VALUES (:title, :slug, :excerpt, :content, :slabel, :surl, \'publicado\', :published)');
        foreach ($posts as $post) {
            $insPost->execute([
                ':title' => $post['title'],
                ':slug' => unique_slug($post['title'], 'posts'),
                ':excerpt' => $post['excerpt'],
                ':content' => $post['content'],
                ':slabel' => $post['source_label'],
                ':surl' => $post['source_url'],
                ':published' => $post['published_at'],
            ]);
        }
    }

    seed_default_settings($db);
}
