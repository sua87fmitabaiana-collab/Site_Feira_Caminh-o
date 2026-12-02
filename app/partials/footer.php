</main>
<footer class="site-footer">
  <?php if (setting('footer_bg_url') !== ''): ?><div class="footer-bg" style="background-image:url('<?= e(url(setting('footer_bg_url'))) ?>')" aria-hidden="true"></div><?php endif; ?>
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
        <?php $footerNav = [
            'nav_programacao' => ['programacao.php', 'Programação'],
            'nav_noticias'    => ['noticias.php', 'Notícias'],
            'nav_galeria'     => ['galeria.php', 'Galeria de fotos'],
            'nav_videos'      => ['videos.php', 'Vídeos e entrevistas'],
            'nav_exposicao'   => ['exposicao.php', 'Exposição'],
            'nav_contato'     => ['contato.php', 'Contato'],
        ]; ?>
        <?php foreach ($footerNav as $key => [$href, $label]): ?>
        <?php if (setting($key) === '1'): ?>
        <li><a href="<?= e(url($href)) ?>"><?= e($label) ?></a></li>
        <?php endif; ?>
        <?php endforeach; ?>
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
    </div>
    <div class="footer-realizacao">
      <h4>Realização</h4>
      <ul class="realizadores">
        <?php foreach (array_filter(array_map('trim', explode("\n", setting('realizadores')))) as $linha):
            [$nome, $logoReal, $site] = array_pad(explode('|', $linha, 3), 3, '');
            if ($nome === '') { continue; } ?>
        <li>
          <?php if (trim($logoReal) !== ''): ?><img src="<?= e(url(trim($logoReal))) ?>" alt=""><?php endif; ?>
          <?php if (trim($site) !== ''): ?><a href="<?= e(trim($site)) ?>" rel="noopener" target="_blank"><?= e($nome) ?></a><?php else: ?><span><?= e($nome) ?></span><?php endif; ?>
        </li>
        <?php endforeach; ?>
      </ul>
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
