<?php

use Illuminate\Support\Facades\Route;
use App\Services\GrowTechData;

Route::get('/', function () {
    $data = GrowTechData::getData();
    extract($data);

    // Base calculations
    $calc = GrowTechData::computeKpi($operationsData, $managers);
    extract($calc);

    // Status breakdown for kanban
    $statusBreakdown = GrowTechData::computeStatusBreakdown($operationsData, $statusData);

    // AI analytics
    $ai = GrowTechData::computeAI($operationsData, $managers);

    // Override KPI Today values as requested (keep In work from computed totals)
    $kpi['incoming_today'] = 78;
    $kpi['closed_today']   = 61;
    $kpi['abandoned']      = 7;  // Подвисшие (>2ч)
    $kpi['income_today']   = 83000;

    return view('dashboard', compact(
        'operationTypes','statuses','managers','operationsData','statusData',
        'kpi','totalIncoming','totalInWork','totalClosed','totalIncome','managerTotals','statusBreakdown','ai'
    ));
});
