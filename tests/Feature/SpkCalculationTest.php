<?php

namespace Tests\Feature;

use App\Services\AhpService;
use App\Services\WpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpkCalculationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_ahp_matrix_is_consistent_and_wp_returns_ranking(): void
    {
        $this->seed();

        $ahp = app(AhpService::class)->calculate();
        $ranking = app(WpService::class)->calculateAndPersist();

        $this->assertTrue($ahp['isConsistent']);
        $this->assertLessThan(0.1, $ahp['cr']);
        $this->assertCount(4, $ranking);
        $this->assertSame(1, $ranking->first()['ranking']);
        $this->assertGreaterThan(0, $ranking->first()['nilai_wp']);
    }

    public function test_results_api_returns_ahp_and_wp_payload(): void
    {
        $this->seed();

        $this->getJson('/api/hasil')
            ->assertOk()
            ->assertJsonPath('ahp.is_consistent', true)
            ->assertJsonCount(4, 'ranking');
    }

    public function test_pdf_report_can_be_downloaded_without_login(): void
    {
        $this->seed();

        $this->get('/laporan/pdf')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
