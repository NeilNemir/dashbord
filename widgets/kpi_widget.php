<?php
// Виджет KPI-панели (заявки + доход)
?>
<div class="panel kpi-wrap">
  <h2 class="section-title">Итого за день</h2>
  <div class="kpi-panel">
    <div class="kpi-card"><h3>Все входящие</h3><p class="kpi-num"><?= number_format($kpi['incoming_today']) ?></p></div>
    <div class="kpi-card"><h3>В работе</h3><p class="kpi-num"><?= number_format($kpi['in_work_now']) ?></p></div>
    <div class="kpi-card"><h3>Закрытые</h3><p class="kpi-num"><?= number_format($kpi['closed_today']) ?></p></div>
    <div class="kpi-card"><h3>Подвисшие (&gt;2ч)</h3><p class="kpi-num"><?= number_format($kpi['abandoned']) ?></p></div>
    <div class="kpi-card"><h3>Доход за сутки</h3><p class="kpi-num">$<?= number_format($kpi['income_today'], 0) ?></p></div>
  </div>
</div>
