@extends('layouts.admin')

@section('title', 'User Management')
@section('page_title', 'User & Wallet Balance Management')

@section('content')
<div class="card-custom">
    <div class="card-custom-header">
        <h6 class="card-custom-title">
            <i class="fa-solid fa-users text-primary"></i>
            <span>Registered Players</span>
        </h6>

        <!-- Search Form -->
        <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex gap-2">
            <div class="input-group input-group-sm">
                <input type="text" class="form-control" name="search" placeholder="Search name, phone..." value="{{ $search }}">
                <button class="btn btn-outline-secondary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>S.No.</th>
                    <th>Name</th>
                    <th>Mobile Phone</th>
                    <th>Current Balance</th>
                    <th>Total Bets</th>
                    <th>Status</th>
                    <th>Joined At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td class="font-monospace fw-semibold text-secondary">{{ ($users->firstItem() ?? 1) + $loop->index }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $u->name }} <span class="badge bg-light text-muted border ms-1 font-monospace" style="font-size: 0.72rem;">ID: #{{ $u->id }}</span></div>
                            <small class="text-muted">{{ $u->email ?: 'No email' }}</small>
                        </td>
                        <td class="font-monospace fw-bold text-dark">{{ $u->phone }}</td>
                        <td class="font-monospace fw-bold text-success fs-6">
                            ₹{{ number_format($u->balance, 2) }}
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $u->bets_count }} Bets</span>
                        </td>
                        <td>
                            @if($u->status === 'active')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill">Active</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill">Banned</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $u->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <!-- Statement / Ledger -->
                                <a href="{{ route('admin.ledger.show', $u->id) }}" class="btn btn-sm btn-outline-info rounded-pill px-3 fw-bold" title="View Full Passbook & Statement">
                                    <i class="fa-solid fa-file-invoice-dollar me-1"></i> Ledger
                                </a>

                                <!-- Adjust Balance Button -->
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold" onclick="openBalanceModal('{{ $u->id }}', '{{ $u->name }}', '{{ $u->balance }}')">
                                    <i class="fa-solid fa-wallet me-1"></i> Adjust Balance
                                </button>

                                <!-- Toggle Status Form -->
                                <form method="POST" action="{{ route('admin.users.toggle-status', $u->id) }}" onsubmit="return confirm('Change status for {{ $u->name }}?');">
                                    @csrf
                                    @if($u->status === 'active')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="Ban User">
                                            <i class="fa-solid fa-ban"></i>
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-2" title="Activate User">
                                            <i class="fa-solid fa-check"></i>
                                        </button>
                                    @endif
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="p-3 border-top bg-light">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

<!-- Modal: Adjust Balance -->
<div class="modal fade" id="balanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <form id="balanceForm" method="POST" action="">
                @csrf
                <div class="modal-header bg-dark text-white">
                    <h6 class="modal-title fw-bold" id="balanceModalTitle">Adjust User Wallet Balance</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Player Name</label>
                        <input type="text" class="form-control bg-light" id="modalUserName" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Action Type</label>
                        <select class="form-select fw-bold" name="action" required>
                            <option value="credit">Credit (+) Add to Wallet</option>
                            <option value="debit">Debit (-) Deduct from Wallet</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Amount (₹)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold">₹</span>
                            <input type="number" step="1" min="1" class="form-control font-monospace fw-bold" name="amount" placeholder="e.g. 500" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Admin Note / Audit Reason</label>
                        <input type="text" class="form-control" name="notes" placeholder="e.g. Manual bank deposit, bonus, error fix" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill btn-sm px-4 fw-bold">Update Balance</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openBalanceModal(id, name, balance) {
        document.getElementById('balanceForm').action = `{{ url('admin/users') }}/${id}/balance`;
        document.getElementById('modalUserName').value = `${name} (Current: ₹${balance})`;
        new bootstrap.Modal(document.getElementById('balanceModal')).show();
    }
</script>
@endsection
