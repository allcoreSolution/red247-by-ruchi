<?php

use App\Services\RouletteEngine;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update straight bets on 0 to 36.00
        DB::table('roulette_bets')
            ->where('bet_type', 'straight')
            ->where('bet_value', '0')
            ->update(['odds' => 36.00]);

        // Update straight bets on RED numbers to 5.00
        $redNumbers = array_map('strval', RouletteEngine::RED_NUMBERS);
        DB::table('roulette_bets')
            ->where('bet_type', 'straight')
            ->whereIn('bet_value', $redNumbers)
            ->update(['odds' => 5.00]);

        // Update straight bets on BLACK numbers to 7.00
        $blackNumbers = array_map('strval', RouletteEngine::BLACK_NUMBERS);
        DB::table('roulette_bets')
            ->where('bet_type', 'straight')
            ->whereIn('bet_value', $blackNumbers)
            ->update(['odds' => 7.00]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert straight bets back to standard 36.00
        DB::table('roulette_bets')
            ->where('bet_type', 'straight')
            ->update(['odds' => 36.00]);
    }
};
