<div class="ai-panel" style="position:relative;overflow:hidden;">
  <h2>AI-аналитика</h2>

  <p>Тип операции с самым большим доходом: <strong><?= $aiAnalytics['top_operation'] ?></strong></p>
  <p>Узкие места: <strong><?= $aiAnalytics['bottleneck'] ?></strong></p>
  <p>Лучший менеджер: <strong><?= $aiAnalytics['best_manager'] ?></strong></p>
  <p>Прогноз закрытий на остаток дня: <strong><?= number_format($aiAnalytics['forecast']) ?></strong></p>
</div>
