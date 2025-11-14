<?php
// Точка входа для отображения дашборда по ссылке
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');

require __DIR__ . '/data.php';
require __DIR__ . '/kpi.php';
require __DIR__ . '/ai_analytics.php';
require __DIR__ . '/cumulative.php';

// Добавляем разбивку статусов по типам операций
require_once __DIR__ . '/status_breakdown.php';
$statusBreakdown = computeStatusBreakdown($operationsData, $statusData);

$themeClass = 'blue';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grow Tech Exchange Panel</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body class="<?= $themeClass ?>">
    <header>
        <h1>Daily Exchange Operations Dashboard</h1>
    </header>

    <div class="hero"></div>

    <div class="container">
        <?php include __DIR__ . '/widgets/kpi_widget.php'; ?>
        <?php include __DIR__ . '/widgets/kanban_widget.php'; ?>
        <?php include __DIR__ . '/widgets/operations_table_widget.php'; ?>
        <?php include __DIR__ . '/widgets/managers_widget.php'; ?>
        <?php include __DIR__ . '/widgets/ai_widget.php'; ?>
        <?php /* cumulative removed */ ?>
    </div>

    <script>
    // Канбан: раскрыт только один столбец за раз
    document.addEventListener('click', function(e){
      const col = e.target.closest('.kanban-column');
      if(!col) return;
      const details = col.querySelector('.status-details');
      if(!details) return;
      // close others
      document.querySelectorAll('.kanban-column .status-details.open').forEach(function(el){
        if(!col.contains(el)) el.classList.remove('open');
      });
      // toggle current
      details.classList.toggle('open');
    });
    </script>
</body>
</html>
