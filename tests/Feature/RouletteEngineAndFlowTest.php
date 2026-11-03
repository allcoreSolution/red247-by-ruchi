<?php

namespace Tests\Feature;

use App\Models\AdminRole;
use App\Models\AdminSetting;
use App\Models\RouletteBet;
use App\Models\User;
use App\Services\RouletteEngine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RouletteEngineAndFlowTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $player;

    protected function setUp(): void
    {
        parent::setUp();

        $role = AdminRole::firstOrCreate(
            ['slug' => 'super-admin'],
            [
                'name' => 'Super Administrator',
                'description' => 'Unrestricted master access',
                'permissions' => array_keys(AdminRole::permissionCatalog()),
                'is_system' => true,
            ]
        );

        $this->admin = User::create([
            'name' => 'Root Admin',
            'username' => 'root_admin',
            'phone' => '9999999999',
            'email' => 'root@example.com',
            'password' => Hash::make('admin1234'),
            'role' => 'admin',
            'admin_role_id' => $role->id,
        ]);

        $this->player = User::factory()->create([
            'name' => 'Amit Player',
            'phone' => '9812345678',
            'balance' => 10000.00,
        ]);
    }

    public function test_player_can_load_roulette_game_page_with_mobile_ui(): void
    {
        $response = $this->actingAs($this->player)->get(route('roulette.index'));

        $response->assertStatus(200);
        $response->assertSee('European Live Roulette');
        $response->assertSee('rouletteCanvas');
        $response->assertSee('felt-board');
        $response->assertSee('CONFIRM BETS');
        $response->assertSee('₹10,000.00');
        // Mobile bottom sheet
        $response->assertSee('mobileGamesModal');
    }

    public function test_live_status_api_returns_sync_data(): void
    {
        $response = $this->actingAs($this->player)->getJson(route('api.roulette.status'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'round_id',
            'status',
            'remaining_seconds',
            'is_locked',
            'duration',
            'seed_hash',
            'history',
            'balance',
        ]);
        $this->assertTrue($response->json('success'));
    }

    public function test_player_can_place_bets_and_balance_is_deducted(): void
    {
        $roundData = RouletteEngine::getCurrentRound();
        $round = $roundData['round_model'];

        // Ensure round is in betting status for test
        $round->status = 'betting';
        $round->save();

        $betsPayload = [
            ['type' => 'straight', 'value' => '25', 'amount' => 100],
            ['type' => 'red', 'value' => 'red', 'amount' => 200],
            ['type' => 'black', 'value' => 'black', 'amount' => 100],
            ['type' => 'dozen3', 'value' => 'dozen3', 'amount' => 150],
        ];

        $response = $this->actingAs($this->player)->postJson(route('api.roulette.place-bet'), [
            'bets' => $betsPayload,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Total stake = 100 + 200 + 100 + 150 = 550
        $this->assertEquals(9450.00, (float) $this->player->fresh()->balance);

        $this->assertDatabaseHas('roulette_bets', [
            'user_id' => $this->player->id,
            'round_id' => $round->round_id,
            'bet_type' => 'straight',
            'bet_value' => '25',
            'bet_amount' => 100.00,
            'status' => 'pending',
        ]);
    }

    public function test_admin_can_override_and_force_number_25(): void
    {
        $roundData = RouletteEngine::getCurrentRound();
        $round = $roundData['round_model'];

        // Admin locks manual number = 25
        $response = $this->actingAs($this->admin)->post(route('admin.roulette.set-number'), [
            'round_id' => $round->round_id,
            'manual_number' => 25,
        ]);

        $response->assertSessionHas('success');

        // Verify round and admin setting
        $round->refresh();
        $this->assertTrue($round->is_manual);
        $this->assertEquals(25, $round->manual_number);

        $setting = AdminSetting::current();
        $this->assertEquals(25, (int) $setting->roulette_manual_number);
        $this->assertEquals('manual', $setting->roulette_control_mode);
    }

    public function test_when_admin_forces_25_round_settles_on_25_and_pays_correctly(): void
    {
        $roundData = RouletteEngine::getCurrentRound();
        $round = $roundData['round_model'];
        $round->is_manual = true;
        $round->manual_number = 25;
        $round->status = 'spinning';
        $round->save();

        $setting = AdminSetting::current();
        $setting->update([
            'roulette_manual_number' => 25,
            'roulette_control_mode' => 'manual',
        ]);

        // Place bets:
        // 1. Straight on 25 (Stake 100, Odds 36x -> Win 3600)
        $betStraight25 = RouletteBet::create([
            'bet_id' => 'BET_S25',
            'round_id' => $round->round_id,
            'user_id' => $this->player->id,
            'bet_type' => 'straight',
            'bet_value' => '25',
            'bet_amount' => 100.00,
            'odds' => 36.00,
            'status' => 'pending',
        ]);

        // 2. Red bet (25 is RED! Stake 200, Odds 2x -> Win 400)
        $betRed = RouletteBet::create([
            'bet_id' => 'BET_RED',
            'round_id' => $round->round_id,
            'user_id' => $this->player->id,
            'bet_type' => 'red',
            'bet_value' => 'red',
            'bet_amount' => 200.00,
            'odds' => 2.00,
            'status' => 'pending',
        ]);

        // 3. Black bet (Stake 100, 25 is RED -> Lost)
        $betBlack = RouletteBet::create([
            'bet_id' => 'BET_BLK',
            'round_id' => $round->round_id,
            'user_id' => $this->player->id,
            'bet_type' => 'black',
            'bet_value' => 'black',
            'bet_amount' => 100.00,
            'odds' => 2.00,
            'status' => 'pending',
        ]);

        // 4. Dozen3 (25-36, 25 is in Dozen 3! Stake 100, Odds 3x -> Win 300)
        $betDozen3 = RouletteBet::create([
            'bet_id' => 'BET_D3',
            'round_id' => $round->round_id,
            'user_id' => $this->player->id,
            'bet_type' => 'dozen3',
            'bet_value' => 'dozen3',
            'bet_amount' => 100.00,
            'odds' => 3.00,
            'status' => 'pending',
        ]);

        // 5. Col1 (Column 1 contains: 1, 4, 7, 10, 13, 16, 19, 22, 25 -> Win 3x! Stake 50 -> Win 150)
        $betCol1 = RouletteBet::create([
            'bet_id' => 'BET_C1',
            'round_id' => $round->round_id,
            'user_id' => $this->player->id,
            'bet_type' => 'col1',
            'bet_value' => 'col1',
            'bet_amount' => 50.00,
            'odds' => 3.00,
            'status' => 'pending',
        ]);

        $initialBalance = (float) $this->player->balance;

        // Now settle the round
        RouletteEngine::settleRound($round);

        $round->refresh();
        $this->assertEquals('completed', $round->status);
        $this->assertEquals(25, $round->winning_number);
        $this->assertEquals('red', $round->winning_color);
        $this->assertEquals(3, $round->dozen);
        $this->assertEquals(1, $round->column);
        $this->assertFalse($round->is_even);
        $this->assertTrue($round->is_high);

        // Check bets statuses & payouts
        $betStraight25->refresh();
        $this->assertEquals('won', $betStraight25->status);
        $this->assertEquals(3600.00, (float) $betStraight25->payout_amount);

        $betRed->refresh();
        $this->assertEquals('won', $betRed->status);
        $this->assertEquals(400.00, (float) $betRed->payout_amount);

        $betBlack->refresh();
        $this->assertEquals('lost', $betBlack->status);
        $this->assertEquals(0.00, (float) $betBlack->payout_amount);

        $betDozen3->refresh();
        $this->assertEquals('won', $betDozen3->status);
        $this->assertEquals(300.00, (float) $betDozen3->payout_amount);

        $betCol1->refresh();
        $this->assertEquals('won', $betCol1->status);
        $this->assertEquals(150.00, (float) $betCol1->payout_amount);

        // Total win credit = 3600 + 400 + 300 + 150 = 4450.00
        $expectedBalance = $initialBalance + 4450.00;
        $this->assertEquals($expectedBalance, (float) $this->player->fresh()->balance);
    }

    public function test_admin_can_clear_manual_override(): void
    {
        $roundData = RouletteEngine::getCurrentRound();
        $round = $roundData['round_model'];
        $round->is_manual = true;
        $round->manual_number = 25;
        $round->save();

        $response = $this->actingAs($this->admin)->post(route('admin.roulette.clear-manual'), [
            'round_id' => $round->round_id,
        ]);

        $response->assertSessionHas('success');

        $round->refresh();
        $this->assertFalse($round->is_manual);
        $this->assertNull($round->manual_number);

        $setting = AdminSetting::current();
        $this->assertNull($setting->roulette_manual_number);
        $this->assertEquals('fair', $setting->roulette_control_mode);
    }

    public function test_admin_roulette_hub_displays_live_exposure_and_pool(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.roulette.index'));

        $response->assertStatus(200);
        $response->assertSee('European Roulette Live Control');
        $response->assertSee('1-Click Number Override');
        $response->assertSee('Recent Completed Rounds');
        $response->assertSee('Active Bets on Round');
    }
}
