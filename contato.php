<?php
require_once __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/seed_check.php';

$page_title = 'Contato';
$active = 'contato';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $name = trim((string) ($_POST['nome'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $phone = trim((string) ($_POST['telefone'] ?? ''));
    $subject = trim((string) ($_POST['assunto'] ?? ''));
    $message = trim((string) ($_POST['mensagem'] ?? ''));

    $honeypot = trim((string) ($_POST['website'] ?? ''));
    $elapsed = time() - (int) ($_POST['ts'] ?? 0);

    if ($name === '' || $email === '' || $message === '') {
        flash_set('erro', 'Preencha nome, e-mail e mensagem.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash_set('erro', 'Informe um e-mail válido.');
    } elseif (mb_strlen($message) > 5000 || mb_strlen($name) > 120 || mb_strlen($subject) > 150) {
        flash_set('erro', 'Uma das informações excedeu o tamanho permitido.');
    } elseif ($honeypot !== '' || $elapsed < 3) {
        flash_set('ok', 'Mensagem recebida! Retornaremos em breve.');
    } else {
        $ins = db()->prepare('INSERT INTO messages (name, email, phone, subject, message) VALUES (:name, :email, :phone, :subject, :message)');
        $ins->execute([
            ':name' => mb_substr($name, 0, 120),
            ':email' => mb_substr($email, 0, 200),
            ':phone' => mb_substr($phone, 0, 40),
            ':subject' => mb_substr($subject, 0, 150),
            ':message' => $message,
        ]);
        flash_set('ok', 'Mensagem enviada com sucesso! Retornaremos em breve.');
    }
    redirect('contato.php');
}

require __DIR__ . '/app/partials/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Contato</h1>
    <p>Fale com a organização da <?= e(setting('edition')) ?></p>
  </div>
</section>

<section class="section container">
<img class="ornament-divider" src="<?= e(url('assets/img/ornament-navy.png')) ?>" alt="" aria-hidden="true">
  <div class="about-grid">
    <form class="contact-form" method="post" action="<?= e(url('contato.php')) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="ts" value="<?= time() ?>">
      <p class="hp-field">
        <label>Não preencha este campo <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
      </p>
      <div class="form-row">
        <label>Nome *
          <input type="text" name="nome" required maxlength="120">
        </label>
        <label>E-mail *
          <input type="email" name="email" required maxlength="200">
        </label>
      </div>
      <div class="form-row">
        <label>Telefone / WhatsApp
          <input type="text" name="telefone" maxlength="40">
        </label>
        <label>Assunto
          <input type="text" name="assunto" maxlength="150" placeholder="Ex.: Quero expor na feira">
        </label>
      </div>
      <label>Mensagem *
        <textarea name="mensagem" rows="6" required maxlength="5000"></textarea>
      </label>
      <button class="btn primary" type="submit">Enviar mensagem</button>
      <p class="muted">Sua mensagem vai direto para a organização do evento. Nenhum dado é compartilhado.</p>
    </form>
    <aside class="about-side">
      <h3>Canais oficiais</h3>
      <p><?= e(setting('contact_address')) ?></p>
      <p>Telefone: <?= e(setting('contact_phone')) ?></p>
      <?php $wa = setting('contact_whatsapp'); if ($wa !== ''): ?>
        <p><a href="https://wa.me/<?= e(preg_replace('/\D/', '', $wa) ?? '') ?>" rel="noopener">Falar no WhatsApp</a></p>
      <?php endif; ?>
      <p><a href="mailto:<?= e(setting('contact_email')) ?>"><?= e(setting('contact_email')) ?></a></p>
    </aside>
  </div>
</section>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
