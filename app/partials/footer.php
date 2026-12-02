</main>
<footer class="site-footer">
  <img class="footer-ornament" src="<?= e(url('assets/img/ornament.png')) ?>" alt="" aria-hidden="true">
  <div class="container footer-grid">
    <div class="footer-brand">
      <img class="footer-logo" src="<?= e(url(setting('logo_url') !== '' ? setting('logo_url') : 'assets/img/logo-feira.png')) ?>" alt="<?= e(setting('site_title')) ?>">
      <p><?= e(setting('footer_note')) ?></p>
      <p class="muted"><?= e(setting('edition')) ?> · <?= e(setting('event_dates')) ?></p>
    </div>
    <div>
      <h4>Navegação</h4>
      <ul>
        <li><a href="<?= e(url('programacao.php')) ?>">Programação</a></li>
        <li><a href="<?= e(url('noticias.php')) ?>">Notícias</a></li>
        <li><a href="<?= e(url('galeria.php')) ?>">Galeria de fotos</a></li>
        <li><a href="<?= e(url('videos.php')) ?>">Vídeos e entrevistas</a></li>
        <li><a href="<?= e(url('exposicao.php')) ?>">Exposição</a></li>
        <li><a href="<?= e(url('contato.php')) ?>">Contato</a></li>
      </ul>
    </div>
    <div>
      <h4>Contato</h4>
      <ul>
        <li><?= e(setting('contact_address')) ?></li>
        <li><?= e(setting('contact_phone')) ?></li>
        <li><a href="mailto:<?= e(setting('contact_email')) ?>"><?= e(setting('contact_email')) ?></a></li>
        <?php $wa = setting('contact_whatsapp'); if ($wa !== ''): ?>
        <li><a href="https://wa.me/<?= e(preg_replace('/\D/', '', $wa) ?? '') ?>" rel="noopener">WhatsApp oficial</a></li>
        <?php endif; ?>
      </ul>
    </div>
    <div>
      <h4>Redes sociais</h4>
      <ul>
        <?php if (setting('facebook_url') !== ''): ?>
        <li><a href="<?= e(setting('facebook_url')) ?>" rel="noopener">Facebook</a></li>
        <?php endif; ?>
        <?php if (setting('instagram_url') !== ''): ?>
        <li><a href="<?= e(setting('instagram_url')) ?>" rel="noopener">Instagram</a></li>
        <?php endif; ?>
        <?php if (setting('youtube_url') !== ''): ?>
        <li><a href="<?= e(setting('youtube_url')) ?>" rel="noopener">YouTube</a></li>
        <?php endif; ?>
        <?php if (setting('facebook_url') === '' && setting('instagram_url') === '' && setting('youtube_url') === ''): ?>
        <li class="muted">Configure as redes no painel.</li>
        <?php endif; ?>
        <li class="admin-link"><a href="<?= e(url('admin/login.php')) ?>">Área administrativa</a></li>
      </ul>
      <div class="realizacao">
        <img src="<?= e(url(setting('prefeitura_logo_url') !== '' ? setting('prefeitura_logo_url') : 'assets/img/prefeitura.png')) ?>" alt="Prefeitura de Itabaiana">
        <small>Realização: Prefeitura Municipal de Itabaiana</small>
      </div>
    </div>
  </div>
  <div class="container footer-bottom">
    <p>© <?= date('Y') ?> <?= e(setting('site_title')) ?> — Todos os direitos reservados.</p>
  </div>
</footer>
<button class="back-top" id="backTop" aria-label="Voltar ao topo">↑</button>
<script src="<?= e(url('assets/js/main.js')) ?>"></script>
</body>
</html>
