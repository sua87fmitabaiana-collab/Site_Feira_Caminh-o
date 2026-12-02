<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/seed_check.php';
require_once dirname(__DIR__) . '/app/uploads.php';

require_admin();

$admin_title = 'Programação';
$active = 'programacao';

$days = db()->query('SELECT * FROM program_days ORDER BY sort_order ASC')->fetchAll();
$dayLabels = [];
foreach ($days as $day) {
    $dayLabels[(int) $day['id']] = $day['label'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['acao'] ?? '';

    if ($action === 'salvar') {
        $itemId = (int) ($_POST['id'] ?? 0);
        $dayId = (int) ($_POST['day_id'] ?? 0);
        $time = trim((string) ($_POST['time'] ?? ''));
        $title = trim((string) ($_POST['title'] ?? ''));
        $location = trim((string) ($_POST['location'] ?? ''));

        if ($title === '' || !isset($dayLabels[$dayId])) {
            flash_set('erro', 'Preencha o título e escolha um dia válido.');
        } else {
            if ($itemId > 0) {
                $upd = db()->prepare('UPDATE program_items SET day_id = :day, time = :time, title = :title, location = :location WHERE id = :id');
                $upd->execute([':day' => $dayId, ':time' => $time, ':title' => $title, ':location' => $location, ':id' => $itemId]);
                flash_set('ok', 'Atração atualizada.');
            } else {
                $max = db()->prepare('SELECT COALESCE(MAX(sort_order), 0) FROM program_items');
                $sort = (int) $max->fetchColumn() + 1;
                $ins = db()->prepare('INSERT INTO program_items (day_id, time, title, location, sort_order) VALUES (:day, :time, :title, :location, :sort)');
                $ins->execute([':day' => $dayId, ':time' => $time, ':title' => $title, ':location' => $location, ':sort' => $sort]);
                flash_set('ok', 'Atração adicionada à programação.');
            }
        }
        redirect('admin/programacao.php');
    }

    if ($action === 'excluir') {
        $del = db()->prepare('DELETE FROM program_items WHERE id = :id');
        $del->execute([':id' => (int) ($_POST['id'] ?? 0)]);
        flash_set('ok', 'Atração removida.');
        redirect('admin/programacao.php');
    }

    if ($action === 'novo_dia') {
        $label = trim((string) ($_POST['label'] ?? ''));
        if ($label !== '') {
            $max = db()->prepare('SELECT COALESCE(MAX(sort_order), 0) FROM program_days');
            $ins = db()->prepare('INSERT INTO program_days (label, sort_order) VALUES (:label, :sort)');
            $ins->execute([':label' => $label, ':sort' => (int) $max->fetchColumn() + 1]);
            flash_set('ok', 'Dia adicionado.');
        }
        redirect('admin/programacao.php');
    }

    if ($action === 'excluir_dia') {
        $dayId = (int) ($_POST['day_id'] ?? 0);
        $delItems = db()->prepare('DELETE FROM program_items WHERE day_id = :day');
        $delItems->execute([':day' => $dayId]);
        $delDay = db()->prepare('DELETE FROM program_days WHERE id = :id');
        $delDay->execute([':id' => $dayId]);
        flash_set('ok', 'Dia e suas atrações foram removidos.');
        redirect('admin/programacao.php');
    }
}

$items = db()->query('SELECT * FROM program_items ORDER BY day_id ASC, sort_order ASC')->fetchAll();
$itemsByDay = [];
foreach ($items as $item) {
    $itemsByDay[(int) $item['day_id']][] = $item;
}

require __DIR__ . '/inc/header.php';
?>

<div class="admin-head">
  <h1>Programação</h1>
  <a class="btn ghost" href="<?= e(url('programacao.php')) ?>" target="_blank">Ver no site ↗</a>
</div>

<div class="admin-cols">
  <section class="panel">
    <h2>Atrações por dia</h2>
    <?php foreach ($days as $day): ?>
      <div class="day-block">
        <div class="day-block-head">
          <h3><?= e($day['label']) ?></h3>
          <form method="post" onsubmit="return confirm('Excluir este dia e todas as suas atrações?');">
            <?= csrf_field() ?>
            <input type="hidden" name="acao" value="excluir_dia">
            <input type="hidden" name="day_id" value="<?= (int) $day['id'] ?>">
            <button class="btn small danger" type="submit">Excluir dia</button>
          </form>
        </div>
        <ul class="admin-schedule">
          <?php foreach ($itemsByDay[(int) $day['id']] ?? [] as $item): ?>
            <li>
              <span class="time"><?= e($item['time']) ?></span>
              <span class="grow"><strong><?= e($item['title']) ?></strong>
                <?php if ($item['location'] !== ''): ?><small class="muted"> · <?= e($item['location']) ?></small><?php endif; ?>
              </span>
              <span class="actions">
                <a class="btn small ghost" href="<?= e(url('admin/programacao.php?editar=' . (int) $item['id'])) ?>">Editar</a>
                <form method="post">
                  <?= csrf_field() ?>
                  <input type="hidden" name="acao" value="excluir">
                  <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                  <button class="btn small danger" type="submit">Excluir</button>
                </form>
              </span>
            </li>
          <?php endforeach; ?>
          <?php if (($itemsByDay[(int) $day['id']] ?? []) === []): ?>
            <li class="muted">Nenhuma atração neste dia.</li>
          <?php endif; ?>
        </ul>
      </div>
    <?php endforeach; ?>

    <form class="inline-form" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="acao" value="novo_dia">
      <input type="text" name="label" placeholder="Ex.: Sábado · 06 de junho" required maxlength="80">
      <button class="btn ghost" type="submit">+ Adicionar dia</button>
    </form>
  </section>

  <section class="panel">
    <?php
    $editItem = null;
    $editId = (int) ($_GET['editar'] ?? 0);
    if ($editId > 0) {
        $stmt = db()->prepare('SELECT * FROM program_items WHERE id = :id');
        $stmt->execute([':id' => $editId]);
        $editItem = $stmt->fetch() ?: null;
    }
    ?>
    <h2><?= $editItem !== null ? 'Editar atração' : 'Adicionar atração' ?></h2>
    <form class="admin-form" method="post" action="<?= e(url('admin/programacao.php')) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="acao" value="salvar">
      <?php if ($editItem !== null): ?>
        <input type="hidden" name="id" value="<?= (int) $editItem['id'] ?>">
      <?php endif; ?>
      <label>Dia
        <select name="day_id" required>
          <?php foreach ($days as $day): ?>
            <option value="<?= (int) $day['id'] ?>" <?= $editItem !== null && (int) $editItem['day_id'] === (int) $day['id'] ? 'selected' : '' ?>><?= e($day['label']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Horário
        <input type="text" name="time" maxlength="20" placeholder="Ex.: 20h" value="<?= e($editItem['time'] ?? '') ?>">
      </label>
      <label>Atração *
        <textarea name="title" rows="3" required maxlength="500" placeholder="Ex.: Show com Wesley Safadão"><?= e($editItem['title'] ?? '') ?></textarea>
      </label>
      <label>Local
        <input type="text" name="location" maxlength="150" placeholder="Ex.: Praça de Eventos" value="<?= e($editItem['location'] ?? '') ?>">
      </label>
      <button class="btn primary" type="submit"><?= $editItem !== null ? 'Salvar' : 'Adicionar' ?></button>
      <?php if ($editItem !== null): ?>
        <a class="btn ghost" href="<?= e(url('admin/programacao.php')) ?>">Cancelar edição</a>
      <?php endif; ?>
    </form>
  </section>
</div>

<?php require __DIR__ . '/inc/footer.php'; ?>
