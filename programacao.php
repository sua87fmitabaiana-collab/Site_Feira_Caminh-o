<?php
require_once __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/seed_check.php';

$page_title = 'Programação';
$active = 'programacao';

$days = db()->query('SELECT * FROM program_days ORDER BY sort_order ASC')->fetchAll();
$itemsByDay = [];
$stmt = db()->query('SELECT * FROM program_items ORDER BY day_id ASC, sort_order ASC');
foreach ($stmt->fetchAll() as $item) {
    $itemsByDay[(int) $item['day_id']][] = $item;
}

require __DIR__ . '/app/partials/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Programação</h1>
    <p><?= e(setting('edition')) ?> · <?= e(setting('event_dates')) ?></p>
  </div>
</section>

<section class="section container">
<img class="ornament-divider" src="<?= e(url('assets/img/ornament-navy.png')) ?>" alt="" aria-hidden="true">
  <?php if ($days === []): ?>
    <p class="muted">A programação será publicada em breve.</p>
  <?php else: ?>
    <div class="tabs" id="programTabs">
      <?php foreach ($days as $index => $day): ?>
        <button class="tab <?= $index === 0 ? 'active' : '' ?>" data-day="<?= (int) $day['id'] ?>"><?= e($day['label']) ?></button>
      <?php endforeach; ?>
    </div>

    <?php foreach ($days as $index => $day): ?>
      <?php $dayItems = $itemsByDay[(int) $day['id']] ?? []; ?>
      <div class="tab-panel <?= $index === 0 ? 'active' : '' ?>" data-day="<?= (int) $day['id'] ?>">
        <h2 class="day-title"><?= e($day['label']) ?></h2>
        <?php if ($dayItems === []): ?>
          <p class="muted">Nenhuma atração cadastrada para este dia ainda.</p>
        <?php else: ?>
          <ul class="schedule">
            <?php foreach ($dayItems as $item): ?>
              <li class="schedule-item">
                <span class="schedule-time"><?= e($item['time']) ?></span>
                <span class="schedule-info">
                  <strong><?= e($item['title']) ?></strong>
                  <?php if ($item['location'] !== ''): ?>
                    <small><?= e($item['location']) ?></small>
                  <?php endif; ?>
                </span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
