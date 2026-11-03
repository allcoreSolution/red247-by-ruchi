@extends('layouts.admin')

@section('title', 'Horse Racing Derby - Winner List & Payouts')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold text-dark mb-1">
            <i class="fa-solid fa-trophy text-warning me-2"></i> Horse Racing Derby Winner List
        </h2>
        <p class="text-muted small mb-0">Complete record of all winning bets, odds multipliers, and credited payouts across race rounds.</p>
    </div>
    <div>
        <a href="{{ route('admin.horse-racing.index') }}" class="btn btn-outline-primary fw-bold rounded-pill px-4">
            <i class="fa-solid fa-horse-head me-1"></i> Live Derby Control
        </a>
    </div>
</div>

<!-- Stats Counter Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total Winning Bets</div>
                <div class="stat-value text-dark">{{ number_format($totalWinners) }}</div>
            </div>
            <div class="stat-icon" style="background: rgba(245, 158, 11, 0.15); color: #f59e0b;">
                <i class="fa-solid fa-trophy"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total Payouts Credited</div>
                <div class="stat-value text-success">₹{{ number_format($totalPayout, 2) }}</div>
            </div>
            <div class="stat-icon" style="background: rgba(16, 185, 129, 0.15); color: #10b981;">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
        </div>
    </div>
</div>

<!-- Search & Filter Form -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('admin.horse-racing.winners') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control rounded-pill" placeholder="Search player name, phone, bet ID, round ID..." value="{{ $search }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary rounded-pill w-100 fw-bold">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> Filter
                </button>
            </div>
            @if(!empty($search))
                <div class="col-md-2">
                    <a href="{{ route('admin.horse-racing.winners') }}" class="btn btn-outline-secondary rounded-pill w-100 fw-bold">
                        <i class="fa-solid fa-xmark me-1"></i> Clear
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

<!-- Winners Table -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Bet ID / Round</th>
                        <th>Player</th>
                        <th>Runner Selection</th>
                        <th>Bet Type</th>
                        <th class="text-end">Stake</th>
                        <th class="text-center">Odds</th>
                        <th class="text-end">Payout Amount</th>
                        <th class="text-end">Net Profit</th>
                        <th class="pe-4 text-end">Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($winners as $win)
                        <tr>
                            <td class="ps-4 font-monospace small">
                                <div class="fw-bold">{{ $win->bet_id }}</div>
                                <div class="text-muted">Round #{{ $win->round_id }}</div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $win->user->name ?? 'User #'.$win->user_id }}</div>
                                <div class="text-muted small">{{ $win->user->phone ?? '' }}</div>
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark font-monospace">#{{ $win->horse_id }}</span>
                                <span class="fw-bold">{{ $win->horse_name }}</span>
                            </td>
                            <td>
                                <span class="badge bg-dark font-monospace text-uppercase">{{ $win->bet_type }}</span>
                            </td>
                            <td class="text-end font-monospace">₹{{ number_format((float)$win->bet_amount, 2) }}</td>
                            <td class="text-center font-monospace">{{ $win->odds }}x</td>
                            <td class="text-end font-monospace text-success fw-bold">₹{{ number_format((float)$win->payout_amount, 2) }}</td>
                            <td class="text-end font-monospace text-success fw-bold">+₹{{ number_format((float)$win->net_profit, 2) }}</td>
                            <td class="pe-4 text-end text-muted small">{{ $win->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-trophy fs-1 opacity-25 mb-2"></i>
                                <p class="mb-0">No winning records found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($winners->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $winners->links() }}
        </div>
    @endif
</div>
@endsection
