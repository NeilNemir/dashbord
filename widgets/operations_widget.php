<?php
// Виджет "Заявки по типам операций"
?>
<div class="operations-panel">
    <h2>Заявки по типам операций</h2>
    <?php foreach ($operationsData as $type => $data): ?>
        <div class="operation-item">
            <h4><?= $type ?></h4>
            <p>Входящие: <?= $data['incoming'] ?></p>
            <p>В работе: <?= $data['in_work'] ?></p>
            <p>Закрытые: <?= $data['closed'] ?></p>
            <p>Доход: <?= number_format($data['income']) ?> ₽</p>
        </div>
    <?php endforeach; ?>
    <div class="operation-total">
        <h4>ИТОГО</h4>
        <p>Входящие: <?= $totalIncoming ?></p>
        <p>В работе: <?= $totalInWork ?></p>
        <p>Закрытые: <?= $totalClosed ?></p>
        <p>Доход: <?= number_format($totalIncome) ?> ₽</p>
    </div>
</div>
