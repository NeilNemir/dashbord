<?php
// Виджет нижней накопительной статистики ($)
?>
<div class="cumulative-panel">
  <h2>Накопительная статистика</h2>
  <div class="stats-row">
    <div class="stat"><h3>Сегодня</h3><p>Входило: <?= number_format($cumulative['today']['incoming']) ?></p><p>Закрыли: <?= number_format($cumulative['today']['closed']) ?></p><p>Не закрыли: <?= number_format($cumulative['today']['not_closed']) ?></p><p>Не успели (&gt;2ч): <?= number_format($cumulative['today']['abandoned']) ?></p><p>Доход: $<?= number_format($cumulative['today']['income'], 0) ?></p></div>
    <div class="stat"><h3>Неделя</h3><p>Входило: <?= number_format($cumulative['week']['incoming']) ?></p><p>Закрыли: <?= number_format($cumulative['week']['closed']) ?></p><p>Не закрыли: <?= number_format($cumulative['week']['not_closed']) ?></p><p>Не успели (&gt;2ч): <?= number_format($cumulative['week']['abandoned']) ?></p><p>Доход: $<?= number_format($cumulative['week']['income'], 0) ?></p></div>
    <div class="stat"><h3>Месяц</h3><p>Входило: <?= number_format($cumulative['month']['incoming']) ?></p><p>Закрыли: <?= number_format($cumulative['month']['closed']) ?></p><p>Не закрыли: <?= number_format($cumulative['month']['not_closed']) ?></p><p>Не успели (&gt;2ч): <?= number_format($cumulative['month']['abandoned']) ?></p><p>Доход: $<?= number_format($cumulative['month']['income'], 0) ?></p></div>
  </div>
</div>
