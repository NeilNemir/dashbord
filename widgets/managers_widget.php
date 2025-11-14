<?php
// Виджет менеджеров и накопительной аналитики (валюта $)
?>
<div class="managers-panel">
    <h2>Менеджеры</h2>
    <table>
        <thead>
            <tr>
                <th>Менеджер</th>
                <th>Входящие</th>
                <th>В работе</th>
                <th>Закрытые</th>
                <th>Брошенные (&gt;2ч)</th>
                <th>Доход, $</th>
            </tr>
        </thead>
        <tbody>
            <?php $sumInc=0;$sumWork=0;$sumClosed=0;$sumAb=0;$sumIncome=0; ?>
            <?php foreach ($managers as $manager): ?>
                <?php $sumInc+=$manager['incoming'];$sumWork+=$manager['in_work'];$sumClosed+=$manager['closed'];$sumAb+=$manager['abandoned'];$sumIncome+=$manager['income']; ?>
                <tr>
                    <td><?= $manager['name'] ?></td>
                    <td><?= number_format($manager['incoming']) ?></td>
                    <td><?= number_format($manager['in_work']) ?></td>
                    <td><?= number_format($manager['closed']) ?></td>
                    <td><?= number_format($manager['abandoned']) ?></td>
                    <td>$<?= number_format($manager['income'], 0) ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td>ИТОГО</td>
                <td><?= number_format($sumInc) ?></td>
                <td><?= number_format($sumWork) ?></td>
                <td><?= number_format($sumClosed) ?></td>
                <td><?= number_format($sumAb) ?></td>
                <td>$<?= number_format($sumIncome, 0) ?></td>
            </tr>
        </tbody>
    </table>
    <div class="cumulative-analytics">
        <h3>Накопительная аналитика</h3>
        <div class="periods">
            <div class="period">
                <h4>Сегодня</h4>
                <p>Входящие: <?= number_format($managerTotals['incoming']) ?></p>
                <p>Закрытые: <?= number_format($managerTotals['closed']) ?></p>
                <p>Подвисшие: <?= number_format($managerTotals['abandoned']) ?></p>
                <p>Доход: $<?= number_format($managerTotals['income'], 0) ?></p>
            </div>
            <div class="period">
                <h4>Неделя</h4>
                <p>Входящие: <?= number_format($managerTotals['incoming'] * 7) ?></p>
                <p>Закрытые: <?= number_format($managerTotals['closed'] * 7) ?></p>
                <p>Подвисшие: <?= number_format($managerTotals['abandoned'] * 7) ?></p>
                <p>Доход: $<?= number_format($managerTotals['income'] * 7, 0) ?></p>
            </div>
            <div class="period">
                <h4>Месяц</h4>
                <p>Входящие: <?= number_format($managerTotals['incoming'] * 30) ?></p>
                <p>Закрытые: <?= number_format($managerTotals['closed'] * 30) ?></p>
                <p>Подвисшие: <?= number_format($managerTotals['abandoned'] * 30) ?></p>
                <p>Доход: $<?= number_format($managerTotals['income'] * 30, 0) ?></p>
            </div>
        </div>
    </div>
</div>
