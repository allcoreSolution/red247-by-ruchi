@php
    $toggleSetting = $setting ?? \App\Models\AdminSetting::current();
    $isGameActive = $toggleSetting->isGameActive($gameKey);
@endphp
<form method="POST" action="{{ route('admin.games.toggle-status', $gameKey) }}" class="d-inline">
    @csrf
    <input type="hidden" name="is_active" value="{{ $isGameActive ? '0' : '1' }}">
    <button type="submit"
            class="btn {{ $isGameActive ? 'btn-outline-danger' : 'btn-success text-white' }} fw-bold rounded-pill px-3 shadow-sm"
            title="{{ $isGameActive ? 'Click to make this game Inactive' : 'Click to make this game Active' }}">
        <i class="fa-solid {{ $isGameActive ? 'fa-power-off' : 'fa-circle-play' }} me-1"></i>
        {{ $isGameActive ? 'Status: Active (Deactivate)' : 'Status: Inactive (Activate)' }}
    </button>
</form>
