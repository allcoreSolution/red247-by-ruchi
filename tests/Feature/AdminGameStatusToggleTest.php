<?php

namespace Tests\Feature;

use App\Models\AdminRole;
use App\Models\AdminSetting;
use App\Models\GameSlot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminGameStatusToggleTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        if (GameSlot::count() === 0) {
            $slots = [];
            $times = ['09:00 AM', '10:00 AM', '11:00 AM', '12:00 PM', '01:00 PM', '02:00 PM', '03:00 PM', '04:00 PM', '05:00 PM', '06:00 PM', '07:00 PM', '08:00 PM', '09:00 PM'];
            foreach ($times as $i => $time) {
                $slots[] = [
                    'slot_time' => $time,
                    'display_order' => $i + 1,
                    'interval_minutes' => 20,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            GameSlot::insert($slots);
        }

        $role = AdminRole::firstOrCreate(
            ['slug' => 'super-admin'],
            [
                'name' => 'Super Administrator',
                'description' => 'Unrestricted master access',
                'permissions' => [],
                'is_system' => true,
            ]
        );

        $this->superAdmin = User::create([
            'name' => 'Super Admin',
            'username' => 'super_admin_test',
            'phone' => '9999999990',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'admin_role_id' => $role->id,
            'status' => 'active',
            'balance' => 0.00,
        ]);
    }

    public function test_all_games_default_to_active_and_dashboard_shows_controls(): void
    {
        $setting = AdminSetting::current();

        foreach (array_keys(AdminSetting::gameCatalog()) as $gameKey) {
            $this->assertTrue($setting->isGameActive($gameKey), "Expected {$gameKey} to default to active.");
        }

        $response = $this->actingAs($this->superAdmin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Set Inactive');
    }

    public function test_admin_can_toggle_every_game_active_and_inactive(): void
    {
        foreach (array_keys(AdminSetting::gameCatalog()) as $gameKey) {
            // Deactivate
            $resOff = $this->actingAs($this->superAdmin)->post(route('admin.games.toggle-status', $gameKey), [
                'is_active' => '0',
            ]);
            $resOff->assertRedirect();
            $resOff->assertSessionHas('success');
            $this->assertFalse(AdminSetting::current()->isGameActive($gameKey), "{$gameKey} should be inactive.");

            // Reactivate
            $resOn = $this->actingAs($this->superAdmin)->post(route('admin.games.toggle-status', $gameKey), [
                'is_active' => '1',
            ]);
            $resOn->assertRedirect();
            $resOn->assertSessionHas('success');
            $this->assertTrue(AdminSetting::current()->isGameActive($gameKey), "{$gameKey} should be active.");
        }
    }

    public function test_inactive_games_block_player_pages_and_api_endpoints_and_update_lobby(): void
    {
        $player = User::factory()->create(['balance' => 1000.00, 'status' => 'active']);

        $gameRoutes = [
            'lottery' => ['page' => route('lottery.index'), 'api' => route('bets.place'), 'method' => 'post'],
            'wingo' => ['page' => route('wingo.index'), 'api' => route('api.wingo.place-bet'), 'method' => 'post'],
            'andar_bahar' => ['page' => route('andar-bahar.index'), 'api' => route('api.andar-bahar.place-bet'), 'method' => 'post'],
            'aviator' => ['page' => route('aviator.index'), 'api' => route('api.aviator.place-bet'), 'method' => 'post'],
            'mines' => ['page' => route('mines.index'), 'api' => route('api.mines.start'), 'method' => 'post'],
            'vortex' => ['page' => route('vortex.index'), 'api' => route('api.vortex.start'), 'method' => 'post'],
            'teen_patti' => ['page' => route('teen-patti.index'), 'api' => route('api.teen-patti.place-bet'), 'method' => 'post'],
            'dragon_tiger' => ['page' => route('dragon-tiger.index'), 'api' => route('api.dragon-tiger.place-bet'), 'method' => 'post'],
            'roulette' => ['page' => route('roulette.index'), 'api' => route('api.roulette.place-bet'), 'method' => 'post'],
            'horse_racing' => ['page' => route('horse-racing.index'), 'api' => route('api.horse-racing.place-bet'), 'method' => 'post'],
            'cricket' => ['page' => route('sports.cricket'), 'api' => route('api.sports.cricket.place-bet'), 'method' => 'post'],
        ];

        $setting = AdminSetting::current();

        foreach ($gameRoutes as $gameKey => $routes) {
            $setting->setGameStatus($gameKey, false);

            $pageRes = $this->actingAs($player)->get($routes['page']);
            $pageRes->assertRedirect(route('home'));
            $pageRes->assertSessionHas('error');

            $apiRes = $this->actingAs($player)->postJson($routes['api'], []);
            $apiRes->assertStatus(403);
            $apiRes->assertJson([
                'success' => false,
                'game_inactive' => true,
            ]);

            $setting->setGameStatus($gameKey, true);
        }

        // Verify lobby reflects inactive state
        $setting->setGameStatus('aviator', false);
        $lobbyRes = $this->actingAs($player)->get(route('home'));
        $lobbyRes->assertStatus(200);
        $lobbyRes->assertSee('INACTIVE');
    }

    public function test_individual_game_admin_pages_render_active_inactive_toggle(): void
    {
        $adminPages = [
            route('admin.results.index'),
            route('admin.wingo.index'),
            route('admin.andar-bahar.index'),
            route('admin.aviator.index'),
            route('admin.mines.index'),
            route('admin.vortex.index'),
            route('admin.teen-patti.index'),
            route('admin.dragon-tiger.index'),
            route('admin.roulette.index'),
            route('admin.horse-racing.index'),
        ];

        foreach ($adminPages as $url) {
            $res = $this->actingAs($this->superAdmin)->get($url);
            $res->assertStatus(200);
            $res->assertSee('Status: Active (Deactivate)');
        }
    }

    public function test_permission_and_authorization_enforced_for_game_toggle(): void
    {
        $player = User::factory()->create(['role' => 'user', 'status' => 'active']);
        $this->actingAs($player)
            ->post(route('admin.games.toggle-status', 'aviator'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($player)
            ->postJson(route('admin.games.toggle-status', 'aviator'))
            ->assertStatus(403);

        $role = AdminRole::create([
            'name' => 'Aviator Only',
            'slug' => 'aviator-only',
            'permissions' => ['dashboard', 'game_aviator'],
            'is_system' => false,
        ]);

        $staff = User::create([
            'name' => 'Aviator Mod',
            'username' => 'aviator_mod',
            'phone' => '9888888881',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'admin_role_id' => $role->id,
            'status' => 'active',
            'balance' => 0.00,
        ]);

        // Permitted game succeeds
        $this->actingAs($staff)
            ->post(route('admin.games.toggle-status', 'aviator'))
            ->assertRedirect();
        $this->assertFalse(AdminSetting::current()->isGameActive('aviator'));

        // Unpermitted game is forbidden
        $this->actingAs($staff)
            ->post(route('admin.games.toggle-status', 'wingo'))
            ->assertStatus(403);
        $this->assertTrue(AdminSetting::current()->isGameActive('wingo'));

        // Unknown game returns 404
        $this->actingAs($this->superAdmin)
            ->post(route('admin.games.toggle-status', 'non_existent_game'))
            ->assertStatus(404);
    }
}
