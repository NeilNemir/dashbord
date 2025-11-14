<?php

namespace Tests\Feature;

use Tests\TestCase;

class DashboardPageTest extends TestCase
{
    /** @test */
    public function it_returns_dashboard_with_200_and_sections()
    {
        $resp = $this->get('/');
        $resp->assertStatus(200);
        $resp->assertSee('Итого за день');
        $resp->assertSee('Статусы заявок (канбан)');
        $resp->assertSee('Детализация по типам операций');
        $resp->assertSee('Менеджеры');
        $resp->assertSee('AI аналитика');
    }

    /** @test */
    public function it_shows_overridden_kpi_values()
    {
        $resp = $this->get('/');
        $resp->assertSee('78');
        $resp->assertSee('61');
        $resp->assertSee('7');
        $resp->assertSee('$83,000');
    }
}
