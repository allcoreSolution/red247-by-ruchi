<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminSetting;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GameStatusController extends Controller
{
    /**
     * Toggle or update a game's active/inactive status from the admin panel.
     */
    public function toggle(Request $request, string $game): RedirectResponse|JsonResponse
    {
        $catalog = AdminSetting::gameCatalog();

        if (! array_key_exists($game, $catalog)) {
            abort(404, 'Unknown game identifier.');
        }

        /** @var User|null $user */
        $user = Auth::user();
        $permission = $catalog[$game]['permission'];

        if (! $user || (! $user->isSuperAdmin() && ! $user->hasPermission($permission))) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden: You do not have permission to manage this game status.',
                ], 403);
            }

            abort(403, "Access Denied: You do not have permission for '{$permission}'.");
        }

        $setting = AdminSetting::current();
        $newStatus = $request->has('is_active')
            ? $request->boolean('is_active')
            : ! $setting->isGameActive($game);

        $setting->setGameStatus($game, $newStatus);

        $gameName = $catalog[$game]['name'];
        $statusLabel = $newStatus ? 'Active' : 'Inactive';
        $message = "{$gameName} is now {$statusLabel}.";

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'game' => $game,
                'is_active' => $newStatus,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
