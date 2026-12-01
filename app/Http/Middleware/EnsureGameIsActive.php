<?php

namespace App\Http\Middleware;

use App\Models\AdminSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGameIsActive
{
    /**
     * Block player access and betting endpoints when the target game is inactive.
     */
    public function handle(Request $request, Closure $next, string $gameKey): Response
    {
        $setting = AdminSetting::current();

        if (! $setting->isGameActive($gameKey)) {
            $catalog = AdminSetting::gameCatalog();
            $gameName = $catalog[$gameKey]['name'] ?? ucwords(str_replace('_', ' ', $gameKey));
            $message = "{$gameName} is currently inactive. Please try again later.";

            if ($request->is('api/*') || $request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'game_inactive' => true,
                    'message' => $message,
                ], 403);
            }

            return redirect()->route('home')->with('error', $message);
        }

        return $next($request);
    }
}
