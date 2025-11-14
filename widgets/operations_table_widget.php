<?php
// Виджет таблицы по типам операций (все суммы в $)
?>
<div class="table-panel">
    <h2>Детализация по типам операций</h2>
    <table>
        <thead>
            <tr>
                <th>Тип операции</th>
                <th>Входящие</th>
                <th>В работе</th>
                <th>Закрытые</th>
                <th>Доход, $</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($operationsData as $type => $data): ?>
                <tr>
                    <td><?= $type ?></td>
                    <td><?= number_format($data['incoming']) ?></td>
                    <td><?= number_format($data['in_work']) ?></td>
                    <td><?= number_format($data['closed']) ?></td>
                    <td>$<?= number_format($data['income'], 0) ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td>ИТОГО</td>
                <td><?= number_format($totalIncoming) ?></td>
                <td><?= number_format($totalInWork) ?></td>
                <td><?= number_format($totalClosed) ?></td>
                <td>$<?= number_format($totalIncome, 0) ?></td>
            </tr>
        </tbody>
    </table>
</div>
