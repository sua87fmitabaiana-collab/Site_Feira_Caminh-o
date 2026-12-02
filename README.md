# 🚛 Feira do Caminhão de Itabaiana — Site oficial

Site completo e editável da **59ª Feira do Caminhão e Festa dos Caminhoneiros** de
Itabaiana/SE (06 a 13 de junho de 2026), com painel administrativo próprio para
publicar notícias, fotos, programação e expositores — sem depender de plugins,
temas ou atualizações de terceiros.

---

## O que o site tem

**Parte pública**

- Página inicial com destaque do evento, últimas notícias, resumo da programação e galeria
- Programação completa por dia (com abas), já pré-carregada com a grade oficial do evento
- Notícias com capa, fonte e paginação
- Galeria de fotos com lightbox
- Página de exposição para vender estandes e listar expositores
- Formulário de contato (as mensagens caem direto no painel, sem spam de e-mail)

**Painel administrativo (`/admin`)**

- Notícias: criar, editar, publicar como rascunho, capa e link de fonte
- Galeria: envio de várias fotos de uma vez, legendas e exclusão
- Programação: dias e atrações totalmente editáveis
- Expositores: cadastro com logo, categoria e site
- Mensagens: leitura, marcar como lida e exclusão
- Configurações: nome do evento, datas, textos, contatos e redes sociais + troca de senha

---

## Requisitos da hospedagem

- PHP **8.0 ou superior** (testado com PHP 8.x)
- Extensão **PDO SQLite** (habilitada por padrão na maioria das hospedagens cPanel)
- Nada mais: sem banco MySQL, sem Node, sem Composer

> Antes de contratar/renovar a hospedagem, confirme no suporte:
> "Vocês têm PHP 8 com pdo_sqlite habilitado?"

---

## Instalação (hospedagem cPanel)

1. Compacte a pasta do projeto em um `.zip` (ou peça para quem configurou fazer isso).
2. No cPanel, abra **Gerenciador de Arquivos** e entre em `public_html` (ou crie um
   domínio/subdomínio para o site e entre na pasta dele).
3. Envie o `.zip` e use **Extrair**.
4. Confirme que os arquivos `.htaccess` foram extraídos (ativar "Mostrar arquivos ocultos").
5. Acesse `https://seudominio.com.br/install.php` **uma única vez**.
   - O site cria o banco de dados, a programação oficial e as notícias iniciais.
   - A tela mostra o **usuário `admin`** e a **senha provisória** (a mesma senha fica
     gravada em `data/admin-senha.txt`, pasta que o visitante não consegue abrir).
6. Entre em `https://seudominio.com.br/admin/login.php`, faça login e:
   - troque a senha em **Configurações → Segurança da conta** (mínimo 10 caracteres);
   - confira **Configurações** e ajuste telefone, WhatsApp, e-mail e redes sociais;
   - **apague o arquivo `install.php` do servidor**.
7. Ative o **HTTPS gratuito (Let's Encrypt)** no cPanel — é grátis e leva 2 minutos.
   Sem HTTPS, o navegador mostra aviso de "não seguro" e o login fica mais exposto.

> Se a hospedagem permitir escolher a pasta do domínio, aponte a raiz do site
> normalmente — o sistema detecta sozinho se estiver em subpasta.

---

## Segurança — o que já está embutido

| Proteção | Como funciona |
|---|---|
| Senhas | Nunca são salvas em texto puro — usa `password_hash` (bcrypt) |
| Ataques de força bruta | Máximo de 5 tentativas de login por IP a cada 15 minutos, com atraso proposital |
| SQL Injection | 100% das consultas usam PDO com parâmetros |
| XSS | Todo texto do banco é escapado antes de aparecer na tela |
| CSRF | Todos os formulários do painel e do contato exigem token de sessão |
| Uploads | Tipo real do arquivo verificado (não confia na extensão), limite de 8 MB, nome aleatório gerado pelo servidor |
| Execução de scripts em uploads | `.htaccess` impede que qualquer script dentro de `uploads/` seja executado |
| Banco de dados | Fica em `data/`, bloqueado por `.htaccess` (não é baixável) |
| Sessão | Cookie HttpOnly + SameSite, ID regenerado no login, expira após 2h sem uso |
| Cabeçalhos | CSP, X-Frame-Options, nosniff, Referrer-Policy em todas as páginas |
| Erros | Nunca são exibidos ao visitante, só registrados em `data/php-errors.log` |
| Instalação | `install.php` não roda duas vezes e deve ser apagado após o uso |

### Checklist do administrador

- [ ] HTTPS ativo no domínio
- [ ] Senha do painel trocada (10+ caracteres) e guardada com segurança
- [ ] `install.php` apagado do servidor
- [ ] Backups automáticos da hospedagem ativados
- [ ] Só pessoas de confiança com login no painel

---

## Como usar no dia a dia

**Publicar uma notícia** — Painel → Notícias → + Nova notícia → título, resumo,
conteúdo (parágrafos separados por linha em branco), capa (imagem) e, se for o caso,
o link da fonte (ex.: matéria do g1 ou da Prefeitura). Escolha *Publicado* ou *Rascunho*.

**Enviar fotos** — Painel → Galeria → escolha várias imagens (JPG/PNG/WEBP/GIF, até 8 MB
cada) e envie. Para melhor velocidade, prefira imagens já redimensionadas (~1600 px).

**Atualizar a programação** — Painel → Programação → adicione dias e atrações, edite
horários e locais. Tudo reflete na hora no site.

**Cadastrar expositores** — Painel → Expositores → nome, categoria, descrição, site e logo.

**Ler mensagens de contato** — Painel → Mensagens. Cada mensagem tem botão de resposta
por e-mail, marcar como lida e excluir.

**Trocar textos do site** — Painel → Configurações → ajuste nome, datas, textos "Sobre"
e "Como expor", contatos e redes sociais.

---

## Backup (faça sempre antes de grandes mudanças)

Copie e guarde dois itens via Gerenciador de Arquivos do cPanel:

- `data/feiradocaminhao.sqlite` → todo o conteúdo (notícias, fotos cadastradas, programação, mensagens)
- `uploads/` → as imagens enviadas

Para restaurar, basta devolver esses arquivos no lugar.

---

## Estrutura de pastas

```
public_html/
├── index.php            # Página inicial
├── programacao.php      # Programação por dia (abas)
├── noticias.php         # Lista de notícias (paginada)
├── noticia.php          # Notícia individual
├── galeria.php          # Galeria com lightbox
├── exposicao.php        # Expositores e como expor
├── contato.php          # Formulário de contato (anti-spam)
├── install.php          # Instalação — APAGAR depois do primeiro acesso
├── assets/              # CSS, JS e imagens do design
├── admin/               # Painel administrativo (protegido por login)
├── app/                 # Núcleo da aplicação (bloqueado ao público)
├── data/                # Banco SQLite e logs (bloqueado ao público)
└── uploads/             # Fotos enviadas (sem execução de scripts)
```

---

## Créditos e fontes da programação inicial

- [Prefeitura de Itabaiana — programação completa da 59ª Feira do Caminhão](https://itabaiana.se.gov.br/noticia/8685/prefeitura-de-itabaiana-divulga-a-programacao-completa-da-59a-feira-do-caminhao-e-festa-dos-caminhoneiros)
- [g1 SE — Festa dos Caminhoneiros 2026: programação completa](https://g1.globo.com/se/sergipe/noticia/2026/04/17/festa-dos-caminhoneiros-2026-confira-a-programacao-completa.ghtml)

As notícias iniciais já trazem o link da fonte original e podem ser editadas ou
removidas livremente pelo painel.
