<?php

namespace App\Services;

use App\Models\AdminSetting;

class HouseProfitService
{
    /**
     * Determine if house profit protection should be triggered for the current round.
     * Respects:
     * - admin_settings.auto_result_mode (true/false)
     * - admin_settings.house_profit_rate (0.00% to 100.00%, default 78.00%)
     */
    public static function shouldHouseWin(?AdminSetting $setting = null): bool
    {
        $setting = $setting ?: AdminSetting::current();

        // If master auto control is turned off, always allow fair natural game
        if (! ($setting->auto_result_mode ?? true)) {
            return false;
        }

        $rate = (float) ($setting->house_profit_rate ?? 78.00);

        if ($rate <= 0.0) {
            return false;
        }
        if ($rate >= 100.0) {
            return true;
        }

        return mt_rand(1, 10000) <= (int) round($rate * 100);
    }

    /**
     * Universal House Profit Outcome Selector for multi-option games:
     *
     * Core Rules requested by Admin:
     * 1. If multiple people place bets across options:
     *    The outcome where the MINIMUM rupees was bet (least payout liability) WINS.
     *    The minimum bettor wins, large bettors lose, house keeps the maximum profit.
     * 2. If only 1 person/option placed a bet:
     *    That bet MUST LOSE (an unbetted outcome with 0 payout is selected).
     * 3. If zero bets were placed:
     *    Natural random outcome is chosen.
     *
     * @param  array<int|string>  $allCandidates  All available candidate keys (e.g. ['andar', 'bahar'], [1..6], etc.)
     * @param  array<int|string, float>  $payoutByCandidate  Map of candidate => total payout amount to players if it wins
     * @param  array<int|string, float>  $betsByCandidate  Map of candidate => total stake bet on this candidate
     * @param  bool  $forceHouseWin  Whether house profit algorithm is triggered for this round
     * @return int|string Selected winning candidate
     */
    public static function selectWinningOutcome(
        array $allCandidates,
        array $payoutByCandidate,
        array $betsByCandidate = [],
        bool $forceHouseWin = true
    ): int|string {
        if (empty($allCandidates)) {
            return 0;
        }

        // Standardize candidates as array
        $allCandidates = array_values($allCandidates);

        // Identify candidates with positive payouts / bets
        $positivePayoutCandidates = [];
        $zeroPayoutCandidates = [];

        foreach ($allCandidates as $cand) {
            $payout = (float) ($payoutByCandidate[$cand] ?? 0.0);
            $betAmount = (float) ($betsByCandidate[$cand] ?? 0.0);

            if ($payout > 0.0 || $betAmount > 0.0) {
                $positivePayoutCandidates[$cand] = $payout;
            } else {
                $zeroPayoutCandidates[] = $cand;
            }
        }

        $totalBettedOptionsCount = count($positivePayoutCandidates);

        // Scenario 1: Zero bets in the round -> pick natural random
        if ($totalBettedOptionsCount === 0 || ! $forceHouseWin) {
            return $allCandidates[array_rand($allCandidates)];
        }

        // Scenario 2: Single bettor / bets on only 1 outcome -> User must LOSE
        if ($totalBettedOptionsCount === 1) {
            if (! empty($zeroPayoutCandidates)) {
                return $zeroPayoutCandidates[array_rand($zeroPayoutCandidates)];
            }

            // Fallback if all candidates have payouts
            asort($positivePayoutCandidates);

            return array_key_first($positivePayoutCandidates);
        }

        // Scenario 3: Multiple people bet across different outcomes -> Minimum rupees bettor WINS
        asort($positivePayoutCandidates);
        $minPayout = reset($positivePayoutCandidates);

        // Collect all tied minimum payout candidates
        $minCandidates = [];
        foreach ($positivePayoutCandidates as $cand => $payout) {
            if (abs($payout - $minPayout) < 0.001) {
                $minCandidates[] = $cand;
            } else {
                break;
            }
        }

        return $minCandidates[array_rand($minCandidates)];
    }
}
