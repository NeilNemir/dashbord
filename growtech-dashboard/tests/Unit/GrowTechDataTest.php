<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\GrowTechData;

class GrowTechDataTest extends TestCase
{
    /** @test */
    public function compute_kpi_returns_expected_structure()
    {
        $data = GrowTechData::getData();
        $calc = GrowTechData::computeKpi($data['operationsData'], $data['managers']);
        $this->assertArrayHasKey('kpi', $calc);
        $this->assertArrayHasKey('totalIncoming', $calc);
        $this->assertArrayHasKey('totalInWork', $calc);
        $this->assertArrayHasKey('totalClosed', $calc);
        $this->assertArrayHasKey('totalIncome', $calc);
        $this->assertArrayHasKey('managerTotals', $calc);
    }

    /** @test */
    public function compute_status_breakdown_distributes_totals()
    {
        $data = GrowTechData::getData();
        $break = GrowTechData::computeStatusBreakdown($data['operationsData'], $data['statusData']);
        foreach ($data['statusData'] as $status => $total) {
            $this->assertEquals($total, array_sum($break[$status] ?? []));
        }
    }

    /** @test */
    public function compute_ai_picks_top_operation_and_best_manager()
    {
        $data = GrowTechData::getData();
        $ai = GrowTechData::computeAI($data['operationsData'], $data['managers']);
        $this->assertArrayHasKey('top_operation', $ai);
        $this->assertArrayHasKey('best_manager', $ai);
        $this->assertNotEmpty($ai['top_operation']);
        $this->assertNotEmpty($ai['best_manager']);
    }
}
