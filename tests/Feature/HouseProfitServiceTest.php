<?php

namespace Tests\Feature;

use App\Models\AdminSetting;
use App\Services\HouseProfitService;
use Tests\TestCase;

class HouseProfitServiceTest extends TestCase
{
    public function test_single_bettor_on_an_outcome_always_loses(): void
    {
        $candidates = ['andar', 'bahar'];
        // Single bet on 'andar'
        $payoutMap = ['andar' => 195.0, 'bahar' => 0.0];
        $betsMap = ['andar' => 100.0, 'bahar' => 0.0];

        $winner = HouseProfitService::selectWinningOutcome($candidates, $payoutMap, $betsMap, true);

        // 'bahar' must win, causing single bettor on 'andar' to lose
        $this->assertEquals('bahar', $winner);
    }

    public function test_multi_bettors_selects_minimum_rupees_outcome_as_winner(): void
    {
        $candidates = ['dragon', 'tiger'];
        // High bettor on 'dragon' (₹1000 => ₹2000 payout), Small bettor on 'tiger' (₹100 => ₹200 payout)
        $payoutMap = ['dragon' => 2000.0, 'tiger' => 200.0];
        $betsMap = ['dragon' => 1000.0, 'tiger' => 100.0];

        $winner = HouseProfitService::selectWinningOutcome($candidates, $payoutMap, $betsMap, true);

        // 'tiger' has minimum payout/rupees, so 'tiger' must win
        $this->assertEquals('tiger', $winner);
    }

    public function test_multi_bettors_across_multiple_options_like_horses(): void
    {
        $candidates = [1, 2, 3, 4, 5, 6];
        // Horse 1 has ₹5000 liability, Horse 3 has ₹100 liability
        $payoutMap = [1 => 5000.0, 3 => 100.0];
        $betsMap = [1 => 1000.0, 3 => 20.0];

        $winner = HouseProfitService::selectWinningOutcome($candidates, $payoutMap, $betsMap, true);

        // Horse 3 has minimum payout, so Horse 3 must win
        $this->assertEquals(3, $winner);
    }

    public function test_house_profit_rate_and_mode_respect(): void
    {
        $setting = new AdminSetting;
        $setting->auto_result_mode = true;
        $setting->house_profit_rate = 100.0;
        $this->assertTrue(HouseProfitService::shouldHouseWin($setting));

        $setting->house_profit_rate = 0.0;
        $this->assertFalse(HouseProfitService::shouldHouseWin($setting));

        $setting->auto_result_mode = false;
        $setting->house_profit_rate = 100.0;
        $this->assertFalse(HouseProfitService::shouldHouseWin($setting));
    }
}
