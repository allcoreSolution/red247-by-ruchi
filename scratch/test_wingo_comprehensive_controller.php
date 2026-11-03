<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\Admin\WingoAdminController;
use App\Models\User;
use App\Models\WingoBet;
use App\Services\WingoEngine;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;

echo "=== STARTING WINGO CONTROLLING & COMBINATION BETS TEST ===\n";

// 1. Setup User and Period
$user = User::firstOrCreate(
    ['email' => 'wingo_combo_test@example.com'],
    [
        'name' => 'Wingo Combo Tester',
        'phone' => '9999988888',
        'password' => bcrypt('password123'),
        'balance' => 5000.00,
        'status' => 'active',
    ]
);
$user->balance = 5000.00;
$user->save();

$periodData = WingoEngine::getCurrentPeriod('30s');
$period = $periodData['period_model'];

echo "Active Period: {$period->period_id}\n";

$adminController = new WingoAdminController;

// 2. Test Color Lock Isolation
$reqColor = Request::create('/admin/wingo/manual-target', 'POST', [
    'game_type' => '30s',
    'period_id' => $period->period_id,
    'target_mode' => 'color',
    'manual_color' => 'green',
]);
$adminController->setManualTarget($reqColor);
$period->refresh();
echo "Test 1 - Color Lock:\n";
echo '  is_manual: '.($period->is_manual ? 'true' : 'false')."\n";
echo "  manual_color: {$period->manual_color}\n";
echo '  manual_number: '.var_export($period->manual_number, true)."\n";
echo '  manual_size: '.var_export($period->manual_size, true)."\n";
assert($period->manual_color === 'green');
assert($period->manual_number === null);
assert($period->manual_size === null);
echo "  => PASS: ONLY color locked!\n\n";

// 3. Test Number Lock Isolation
$reqNum = Request::create('/admin/wingo/manual-target', 'POST', [
    'game_type' => '30s',
    'period_id' => $period->period_id,
    'target_mode' => 'number',
    'manual_number' => 7,
]);
$adminController->setManualTarget($reqNum);
$period->refresh();
echo "Test 2 - Number Lock:\n";
echo '  is_manual: '.($period->is_manual ? 'true' : 'false')."\n";
echo '  manual_color: '.var_export($period->manual_color, true)."\n";
echo "  manual_number: {$period->manual_number}\n";
echo '  manual_size: '.var_export($period->manual_size, true)."\n";
assert($period->manual_number === 7);
assert($period->manual_color === null);
assert($period->manual_size === null);
echo "  => PASS: ONLY number locked!\n\n";

// 4. Test Combination Lock (Violet + Big => #5)
$reqComboVB = Request::create('/admin/wingo/manual-target', 'POST', [
    'game_type' => '30s',
    'period_id' => $period->period_id,
    'target_mode' => 'combination',
    'manual_color' => 'violet',
    'manual_size' => 'big',
]);
$adminController->setManualTarget($reqComboVB);
$period->refresh();
$candidatesVB = WingoEngine::getMatchingNumbers('violet', 'big');
echo "Test 3 - Combination Lock (Violet + Big):\n";
echo "  manual_color: {$period->manual_color}\n";
echo "  manual_size: {$period->manual_size}\n";
echo '  manual_number: '.var_export($period->manual_number, true)."\n";
echo '  candidates: '.json_encode($candidatesVB)."\n";
assert($period->manual_color === 'violet' && $period->manual_size === 'big');
assert($candidatesVB === [5]);
echo "  => PASS: Violet + Big matches [5]!\n\n";

// 5. Test Combination Lock (Violet + Small => #0)
$candidatesVS = WingoEngine::getMatchingNumbers('violet', 'small');
echo 'Test 4 - Combination Lock (Violet + Small candidates): '.json_encode($candidatesVS)."\n";
assert($candidatesVS === [0]);
echo "  => PASS: Violet + Small matches [0]!\n\n";

// 6. Test Combination Lock (Green + Big => [7, 9])
$candidatesGB = WingoEngine::getMatchingNumbers('green', 'big');
echo 'Test 5 - Combination Lock (Green + Big candidates): '.json_encode($candidatesGB)."\n";
assert($candidatesGB === [7, 9]);
echo "  => PASS: Green + Big matches [7, 9]!\n\n";

// 7. Test Betting: Player places Combination Bet
echo "Test 6 - Player Places Combination Bets:\n";
// Bet 1: Violet + Big (100 rs)
$resBet1 = WingoEngine::placeBet($user, [
    'game_type' => '30s',
    'bet_type' => 'combination',
    'bet_selection' => 'Violet + Big',
    'unit_price' => 100,
    'multiplier' => 1,
]);
echo '  Bet 1 (Violet + Big): '.($resBet1['success'] ? 'OK' : $resBet1['message'])."\n";
assert($resBet1['success'] === true);

// Bet 2: Green + Big (100 rs)
$resBet2 = WingoEngine::placeBet($user, [
    'game_type' => '30s',
    'bet_type' => 'combination',
    'bet_selection' => 'Green + Big',
    'unit_price' => 100,
    'multiplier' => 1,
]);
echo '  Bet 2 (Green + Big): '.($resBet2['success'] ? 'OK' : $resBet2['message'])."\n";
assert($resBet2['success'] === true);

// 8. Settle Period where winning number is 5
// Period manual_color is violet, manual_size is big -> candidate is 5!
$settled = WingoEngine::settlePeriod($period);
echo "\nPeriod Settled!\n";
echo "  Winning Number: {$settled->winning_number}\n";
echo "  Winning Color: {$settled->winning_color}\n";
echo "  Winning Size: {$settled->winning_size}\n";
assert($settled->winning_number === 5);

// Check Bet 1 (Violet + Big) -> WON!
// 100 * 9.0 = 900 gross win.
// Payout calculation: net profit = 800. 10% commission = 80. Player payout = 820.
$bet1 = WingoBet::find($resBet1['bet_id']);
echo "  Bet 1 Status: {$bet1->status}\n";
echo "  Bet 1 Win Multiplier: {$bet1->win_multiplier}\n";
echo "  Bet 1 Win Amount: ₹{$bet1->win_amount}\n";
echo "  Bet 1 Commission: ₹{$bet1->commission_amount}\n";
assert($bet1->status === 'won');
assert((float) $bet1->win_amount === 820.00);
assert((float) $bet1->commission_amount === 80.00);

// Check Bet 2 (Green + Big) -> LOST!
$bet2 = WingoBet::find($resBet2['bet_id']);
echo "  Bet 2 Status: {$bet2->status}\n";
assert($bet2->status === 'lost');

echo "\n=== ALL TESTS PASSED SUCCESSFULLY! ===\n";
