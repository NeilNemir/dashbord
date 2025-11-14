<?php
// Виджет канбан-статусов (синий UI) с раскрытием по типам операций
?>
<div class="kanban-panel">
  <h2 class="section-title">Статусы заявок (канбан)</h2>
  <div class="kpi-panel">
    <?php foreach ($statuses as $status):
      $name = $status['name'];
      // Количество заявок без валюты
      $total = (int)($statusData[$name] ?? 0);
    ?>
    <div class="kpi-card kanban-item" data-status="<?= htmlspecialchars($name) ?>" role="button" tabindex="0" aria-expanded="false">
      <h3><?= htmlspecialchars($name) ?></h3>
      <span class="kpi-num"><?= number_format($total, 0, '.', ',') ?></span>
      <div class="status-details">
        <table><tbody>
          <?php foreach (($statusBreakdown[$name] ?? []) as $opType => $val):
            $displayVal = (int)$val; // тоже количество
          ?>
            <tr>
              <td><?= htmlspecialchars($opType) ?></td>
              <td style="text-align:right"><?= number_format($displayVal, 0, '.', ',') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody></table>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<script>
document.addEventListener('click', function(e){
  const card = e.target.closest('.kanban-panel .kpi-card');
  if(!card) return;
  const det = card.querySelector('.status-details');
  if(!det) return;
  document.querySelectorAll('.kanban-panel .status-details.open').forEach(el => { if(el!==det) el.classList.remove('open'); });
  det.classList.toggle('open');
  card.setAttribute('aria-expanded', det.classList.contains('open'));
});
document.addEventListener('keydown', function(e){
  if((e.key==='Enter'||e.key===' ') && e.target.matches('.kanban-panel .kpi-card')){ e.preventDefault(); e.target.click(); }
});
</script>
