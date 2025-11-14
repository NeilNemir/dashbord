<?php
// Общие mock-данные для дашборда
$operationTypes = [
    'Перестановка Мир',
    'Перестановка Украина',
    'Крипта',
    'Безнал валюта',
    'Безнал гривна',
    'Балансовые операции'
];

$statuses = [
    ['name' => 'Новые', 'color' => '#3498db'],
    ['name' => 'Определен тип операции', 'color' => '#27ae60'],
    ['name' => 'Торги', 'color' => '#b71c1c'],
    ['name' => 'Получены средства на счет', 'color' => '#1e8449'],
    ['name' => 'Выдача клиенту', 'color' => '#8e44ad'],
    ['name' => 'Подтверждение выдачи у клиента', 'color' => '#2c3e50'],
];

$managers = [
    ['name' => 'Менеджер 1', 'incoming' => 10, 'in_work' => 5, 'closed' => 8, 'abandoned' => 1, 'income' => 5000],
    ['name' => 'Менеджер 2', 'incoming' => 12, 'in_work' => 6, 'closed' => 9, 'abandoned' => 2, 'income' => 6000],
    ['name' => 'Менеджер 3', 'incoming' => 8, 'in_work' => 4, 'closed' => 6, 'abandoned' => 0, 'income' => 4000],
    ['name' => 'Менеджер 4', 'incoming' => 15, 'in_work' => 7, 'closed' => 12, 'abandoned' => 1, 'income' => 7500],
    ['name' => 'Менеджер 5', 'incoming' => 9, 'in_work' => 3, 'closed' => 7, 'abandoned' => 1, 'income' => 4500],
    ['name' => 'Менеджер 6', 'incoming' => 11, 'in_work' => 5, 'closed' => 9, 'abandoned' => 0, 'income' => 5500],
    ['name' => 'Менеджер 7', 'incoming' => 13, 'in_work' => 6, 'closed' => 10, 'abandoned' => 2, 'income' => 6500],
];

$operationsData = [
    'Перестановка Мир' => ['incoming' => 20, 'in_work' => 10, 'closed' => 15, 'income' => 15000],
    'Перестановка Украина' => ['incoming' => 18, 'in_work' => 8, 'closed' => 12, 'income' => 12000],
    'Крипта' => ['incoming' => 25, 'in_work' => 12, 'closed' => 20, 'income' => 20000],
    'Безнал валюта' => ['incoming' => 15, 'in_work' => 7, 'closed' => 10, 'income' => 10000],
    'Безнал гривна' => ['incoming' => 22, 'in_work' => 11, 'closed' => 18, 'income' => 18000],
    'Балансовые операции' => ['incoming' => 10, 'in_work' => 5, 'closed' => 8, 'income' => 8000],
];

$statusData = [
    'Новые' => 30,
    'Определен тип операции' => 25,
    'Торги' => 20,
    'Получены средства на счет' => 15,
    'Выдача клиенту' => 10,
    'Подтверждение выдачи у клиента' => 5,
];
