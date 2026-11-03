@extends('layouts.admin')

@section('title', 'Horse Racing Live Control & Risk Hub')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold text-dark mb-1">
            <i class="fa-solid fa-horse-head text-warning me-2"></i> Horse Racing Derby Live Control Hub
        </h2>
        <p class="text-muted small mb-0">Synchronized race sprint monitor, runner liability analysis, 1-click manual winner lock & risk protection.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.horse-racing.winners') }}" class="btn btn-outline-primary rounded-pill px-3 fw-bold">
            <i class="fa-solid fa-trophy me-1"></i> Winners Report
        </a>
        <a href="{{ route('horse-racing.index') }}" target="_blank" class="btn btn-warning text-dark fw-bold rounded-pill px-3">
            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Open Player Turf
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Row: Live Round Overview & Result Control -->
<div class="row g-4 mb-4">
    <!-- Active Round Control Card -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-warning text-dark px-3 py-2 fs-6 fw-bold">1000m SPRINT</span>
                    <span class="badge bg-light text-dark border px-3 py-2 fs-6 font-monospace">
                        Round #{{ $round->round_id }}
                    </span>
                </div>
                <div>
                    @if($roundData['is_locked'] || $round->status === 'racing')
                        <span class="badge bg-danger px-3 py-2 fs-6">
                            <i class="fa-solid fa-flag-checkered me-1"></i> Racing Sprint Active
                        </span>
                    @else
                        <span class="badge bg-success px-3 py-2 fs-6">
                            <i class="fa-solid fa-stopwatch me-1"></i> Betting Open
                        </span>
                    @endif
                </div>
            </div>

            <div class="card-body p-4">
                <!-- Metrics -->
                <div class="row g-3 text-center mb-4">
                    <div class="col-sm-3 col-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="text-muted small fw-bold text-uppercase">Time Left</div>
                            <div class="fs-2 fw-bold font-monospace text-primary" id="adminTimer">
                                {{ $roundData['remaining_seconds'] }}s
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="text-muted small fw-bold text-uppercase">Total Pool</div>
                            <div class="fs-2 fw-bold font-monospace text-success">
                                ₹{{ number_format($totalPool, 2) }}
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="text-muted small fw-bold text-uppercase">Active Bets</div>
                            <div class="fs-2 fw-bold font-monospace text-dark">
                                {{ $activeBets->count() }}
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="text-muted small fw-bold text-uppercase">Control Mode</div>
                            @if($round->is_manual || $setting->horse_racing_control_mode === 'manual')
                                <span class="badge bg-danger fs-6 mt-1 px-2 py-1">
                                    <i class="fa-solid fa-crosshairs me-1"></i> MANUAL
                                </span>
                            @elseif($setting->horse_racing_control_mode === 'admin_profit')
                                <span class="badge bg-warning text-dark fs-6 mt-1 px-2 py-1">
                                    <i class="fa-solid fa-shield-halved me-1"></i> LEAST PAYOUT
                                </span>
                            @else
                                <span class="badge bg-success fs-6 mt-1 px-2 py-1">
                                    <i class="fa-solid fa-dice me-1"></i> FAIR MODE
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 1-Click Forced Winner Grid -->
                <div class="p-3 rounded-4 mb-3" style="background: #0b1329; border: 1px solid #1e2e5c;">
                    @php
                        $targetLockedWinner = $round->manual_winner_id ?? $setting->horse_racing_manual_winner;
                    @endphp
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="text-warning fw-bold small text-uppercase">
                            <i class="fa-solid fa-bullseye me-1"></i> 1-Click Forced Winner (Next 1st Place):
                        </div>
                        @if($targetLockedWinner !== null)
                            <form method="POST" action="{{ route('admin.horse-racing.clear-manual') }}">
                                @csrf
                                <input type="hidden" name="round_id" value="{{ $round->round_id }}">
                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2 fw-bold">
                                    <i class="fa-solid fa-rotate-left me-1"></i> Clear Override (#{{ $targetLockedWinner }})
                                </button>
                            </form>
                        @endif
                    </div>

                    <!-- 6 Runner Quick Force Cards -->
                    <div class="row g-2">
                        @foreach($horses as $h)
                            @php
                                $hId = (int) $h['id'];
                                $isTarget = ($targetLockedWinner === $hId);
                            @endphp
                            <div class="col-sm-4 col-6">
                                <form method="POST" action="{{ route('admin.horse-racing.set-winner') }}">
                                    @csrf
                                    <input type="hidden" name="round_id" value="{{ $round->round_id }}">
                                    <input type="hidden" name="manual_winner_id" value="{{ $hId }}">
                                    <button type="submit" class="btn w-100 p-2 text-start rounded-3 position-relative {{ $isTarget ? 'btn-warning text-dark border-3 shadow' : 'btn-outline-light' }}" style="background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.15);">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="badge px-2 py-1 text-white" style="background: {{ $h['silk_color'] ?? '#dc2626' }}">Gate {{ $h['gate'] ?? $hId }}</span>
                                            <span class="small fw-bold {{ $isTarget ? 'text-dark' : 'text-warning' }}">WIN {{ $h['win_odds'] ?? '2.5' }}x</span>
                                        </div>
                                        <div class="fw-bold mt-1 text-truncate {{ $isTarget ? 'text-dark' : 'text-white' }}">{{ $h['name'] }}</div>
                                        <div class="small {{ $isTarget ? 'text-dark text-opacity-75' : 'text-white-50' }}">Jockey: {{ $h['jockey'] }}</div>
                                        @if($isTarget)
                                            <span class="badge bg-dark text-warning position-absolute top-0 end-0 m-1 small">LOCKED</span>
                                        @endif
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if($targetLockedWinner !== null)
                    <div class="alert alert-warning py-2 small mb-0 d-flex align-items-center justify-content-between">
                        <span><i class="fa-solid fa-lock me-1"></i> Target Locked: Runner <strong>#{{ $targetLockedWinner }}</strong> will finish 1st in Round #{{ $round->round_id }}.</span>
                        <span class="badge bg-dark text-warning">MANUAL LOCKED</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Game Settings Card -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-sliders text-primary me-2"></i> Horse Racing Parameters
                </h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.horse-racing.settings') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Risk Control Mode</label>
                        <select name="horse_racing_control_mode" class="form-select fw-bold">
                            <option value="fair" {{ $setting->horse_racing_control_mode === 'fair' ? 'selected' : '' }}>
                                🎲 100% Fair Mode (Weighted by Runner Odds)
                            </option>
                            <option value="admin_profit" {{ $setting->horse_racing_control_mode === 'admin_profit' ? 'selected' : '' }}>
                                🛡️ Admin Profit Protection (Least House Liability)
                            </option>
                            <option value="manual" {{ $setting->horse_racing_control_mode === 'manual' ? 'selected' : '' }}>
                                🎯 Manual Override (Always use Admin Selected Runner)
                            </option>
                        </select>
                        <div class="form-text small">Least House Liability mode picks the runner with minimum user payouts.</div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Min Bet per Spot (₹)</label>
                            <input type="number" step="0.01" name="horse_racing_min_bet" class="form-control" value="{{ old('horse_racing_min_bet', $setting->horse_racing_min_bet ?? 10.00) }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Max Bet per Spot (₹)</label>
                            <input type="number" step="0.01" name="horse_racing_max_bet" class="form-control" value="{{ old('horse_racing_max_bet', $setting->horse_racing_max_bet ?? 25000.00) }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Round Duration (Seconds)</label>
                        <input type="number" name="horse_racing_round_duration" class="form-control" value="{{ old('horse_racing_round_duration', $setting->horse_racing_round_duration ?? 60) }}" min="30" max="300" required>
                        <div class="form-text small">Default: 60s (45s betting + 15s visual sprint).</div>
                    </div>

                    <button type="submit" class="btn btn-primary fw-bold w-100 py-2 rounded-3">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Save Horse Racing Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- House Risk & Liability Exposure Table -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="fw-bold text-dark mb-1">
                <i class="fa-solid fa-chart-pie text-success me-2"></i> Realtime House Liability Breakdown
            </h5>
            <p class="text-muted small mb-0">Projected payouts & house profit/loss for all 6 runners if they finish in 1st place.</p>
        </div>
        <span class="badge bg-light text-muted border px-3 py-2">
            Active Pool: ₹{{ number_format($totalPool, 2) }}
        </span>
    </div>
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Runner</th>
                        <th>Jockey</th>
                        <th>Win Odds</th>
                        <th>Place Odds</th>
                        <th>Show Odds</th>
                        <th class="text-center">Bets Placed</th>
                        <th class="text-end">Total Wagered</th>
                        <th class="text-end">Projected Liability</th>
                        <th class="text-end">House Profit / Loss</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($runnerLiabilities as $rl)
                        @php
                            $isProfitable = ($rl['projected_profit'] >= 0);
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge px-2 py-1 text-white" style="background: {{ $rl['silk_color'] }}">Gate {{ $rl['gate'] }}</span>
                                    <span class="fw-bold">{{ $rl['name'] }}</span>
                                </div>
                            </td>
                            <td class="text-muted small">{{ $rl['jockey'] }}</td>
                            <td><span class="badge bg-warning text-dark font-monospace">{{ $rl['win_odds'] }}x</span></td>
                            <td><span class="badge bg-info text-dark font-monospace">{{ $rl['place_odds'] }}x</span></td>
                            <td><span class="badge bg-light text-dark border font-monospace">{{ $rl['show_odds'] }}x</span></td>
                            <td class="text-center fw-bold">{{ $rl['bets_count'] }}</td>
                            <td class="text-end font-monospace">₹{{ number_format($rl['bets_amount'], 2) }}</td>
                            <td class="text-end font-monospace text-danger fw-bold">₹{{ number_format($rl['liability'], 2) }}</td>
                            <td class="text-end font-monospace fw-bold {{ $isProfitable ? 'text-success' : 'text-danger' }}">
                                {{ $isProfitable ? '+' : '' }}₹{{ number_format($rl['projected_profit'], 2) }}
                            </td>
                            <td class="text-center">
                                <form method="POST" action="{{ route('admin.horse-racing.set-winner') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="round_id" value="{{ $round->round_id }}">
                                    <input type="hidden" name="manual_winner_id" value="{{ $rl['id'] }}">
                                    <button type="submit" class="btn btn-sm btn-outline-warning text-dark fw-bold py-1 px-2" title="Force this runner as winner">
                                        Force 1st
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Active Round Bets Feed & Recent Completed Races -->
<div class="row g-4">
    <!-- Active Bets Feed -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-list-check text-primary me-2"></i> Current Round Wagers
                </h5>
                <span class="badge bg-primary rounded-pill">{{ $activeBets->count() }} Bets</span>
            </div>
            <div class="card-body p-4">
                @if($activeBets->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="fa-solid fa-ticket-simple fs-1 text-muted opacity-50 mb-2"></i>
                        <p class="mb-0 small">No wagers placed yet for Round #{{ $round->round_id }}.</p>
                    </div>
                @else
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Player</th>
                                    <th>Selection</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-center">Odds</th>
                                    <th class="text-end">Payout</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activeBets as $b)
                                    <tr>
                                        <td>
                                            <div class="fw-bold small">{{ $b->user->name ?? 'User #'.$b->user_id }}</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">{{ $b->user->phone ?? '' }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-dark font-monospace text-uppercase">{{ $b->bet_type }}</span>
                                            <span class="small fw-bold">#{{ $b->horse_id }} {{ $b->horse_name }}</span>
                                        </td>
                                        <td class="text-end font-monospace small">₹{{ number_format((float)$b->bet_amount, 2) }}</td>
                                        <td class="text-center font-monospace small">{{ $b->odds }}x</td>
                                        <td class="text-end font-monospace text-success fw-bold small">₹{{ number_format((float)$b->bet_amount * (float)$b->odds, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Races History -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-history text-secondary me-2"></i> Recent Completed Races
                </h5>
                <span class="badge bg-secondary rounded-pill">Last 15</span>
            </div>
            <div class="card-body p-4">
                @if($recentRounds->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="fa-solid fa-trophy fs-1 text-muted opacity-50 mb-2"></i>
                        <p class="mb-0 small">No completed rounds recorded yet.</p>
                    </div>
                @else
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Round ID</th>
                                    <th>Podium (1st, 2nd, 3rd)</th>
                                    <th class="text-center">Bets</th>
                                    <th class="text-end">Volume</th>
                                    <th class="text-end">Payout</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentRounds as $rr)
                                    <tr>
                                        <td class="font-monospace small fw-bold">#{{ $rr->round_id }}</td>
                                        <td>
                                            <span class="badge bg-warning text-dark font-monospace">1st: #{{ $rr->winner_horse_id }}</span>
                                            <span class="badge bg-secondary text-white font-monospace">2nd: #{{ $rr->second_horse_id }}</span>
                                            <span class="badge bg-dark text-white font-monospace">3rd: #{{ $rr->third_horse_id }}</span>
                                        </td>
                                        <td class="text-center font-monospace small">{{ $rr->total_bets_count }}</td>
                                        <td class="text-end font-monospace small">₹{{ number_format((float)$rr->total_bet_amount, 2) }}</td>
                                        <td class="text-end font-monospace text-success fw-bold small">₹{{ number_format((float)$rr->total_payout_amount, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
