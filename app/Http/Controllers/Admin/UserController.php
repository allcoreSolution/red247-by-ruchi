<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'user')->withCount('bets')->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(20)->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $request->search ?? '',
        ]);
    }

    public function adjustBalance(Request $request, $id)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:credit,debit'],
            'amount' => ['required', 'numeric', 'min:1'],
            'notes' => ['required', 'string', 'max:255'],
        ]);

        return DB::transaction(function () use ($id, $validated) {
            $user = User::where('id', $id)->lockForUpdate()->firstOrFail();
            $amount = (float) $validated['amount'];
            $before = $user->balance;

            if ($validated['action'] === 'credit') {
                $after = bcadd((string) $before, (string) $amount, 2);
            } else {
                if ($before < $amount) {
                    return back()->with('error', "Cannot debit ₹{$amount}. User balance is only ₹{$before}.");
                }
                $after = bcsub((string) $before, (string) $amount, 2);
            }

            $user->balance = $after;
            $user->save();

            Transaction::create([
                'user_id' => $user->id,
                'type' => 'admin_adjustment',
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
                'status' => 'completed',
                'admin_notes' => "Admin {$validated['action']}: {$validated['notes']}",
            ]);

            return back()->with('success', "Wallet balance for {$user->name} successfully adjusted ({$validated['action']} ₹".number_format($amount, 2).').');
        });
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->status = $user->status === 'active' ? 'banned' : 'active';
        $user->save();

        return back()->with('success', "User {$user->name} is now {$user->status}.");
    }
}
