@extends('layouts.app')

@section('title', 'Log Akses & Keamanan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Log Akses dan Keamanan</h1>
        <p class="page-subtitle">Jejak autentikasi, pembatasan afiliasi, dan perubahan kata sandi di SSO UIN SAIZU.</p>
    </div>
</div>

<section class="card">
    <div class="card-header">
        <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="toolbar-form">
            <div class="form-group toolbar-search">
                <label for="searchLog" class="sr-only">Cari NIP, nama, atau IP</label>
                <input id="searchLog" type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari NIP, nama pengguna, atau IP">
            </div>

            <div class="form-group toolbar-select">
                <label for="eventFilter" class="sr-only">Filter jenis kejadian</label>
                <select id="eventFilter" name="event" class="form-select">
                    <option value="">Semua Kejadian</option>
                    @foreach ($events as $event)
                        <option value="{{ $event }}" {{ request('event') === $event ? 'selected' : '' }}>{{ $eventLabels[$event] ?? ucfirst(str_replace('_', ' ', $event)) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="toolbar-actions">
                <button type="submit" class="btn btn-navy">Terapkan</button>
                @if (request()->hasAny(['search', 'event']))
                    <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body">
        @if ($logs->isEmpty())
            <div class="empty-state">
                <div class="empty-state-title">Belum ada catatan log akses</div>
                <p style="font-size: 0.9rem;">Aktivitas login, logout, dan penolakan akses akan tercatat otomatis di sini.</p>
            </div>
        @else
            <div class="desktop-table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Kejadian</th>
                            <th>Pengguna / Identifier</th>
                            <th>Aplikasi</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr>
                                <td class="tabular-nums" style="white-space: nowrap;">{{ $log->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i:s') }} WIB</td>
                                <td>
                                    @php
                                        $badgeClass = str_contains($log->event, 'failed') || str_contains($log->event, 'denied') || str_contains($log->event, 'blocked') || str_contains($log->event, 'limited')
                                            ? 'badge-danger'
                                            : (str_contains($log->event, 'success') || $log->event === 'oauth_authorized' ? 'badge-green' : 'badge-neutral');
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $log->eventLabel() }}</span>
                                </td>
                                <td>
                                    <div style="font-weight: 700; color: var(--saizu-navy);">{{ $log->user?->name ?? '-' }}</div>
                                    <div class="tabular-nums form-help">{{ $log->identifier_used ?: '-' }}</div>
                                </td>
                                <td>{{ $log->client?->name ?? 'Portal SSO' }}</td>
                                <td class="tabular-nums">{{ $log->ip_address ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mobile-list">
                @foreach ($logs as $log)
                    <article class="mobile-item-card">
                        <div class="mobile-item-top">
                            <span class="tabular-nums form-help">{{ $log->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</span>
                            <span class="badge badge-neutral">{{ $log->eventLabel() }}</span>
                        </div>
                        <div style="font-weight: 700; color: var(--saizu-navy);">{{ $log->user?->name ?? ($log->identifier_used ?: '-') }}</div>
                        <div class="form-help tabular-nums">
                            Identifier: {{ $log->identifier_used ?: '-' }} | IP: {{ $log->ip_address ?: '-' }} | {{ $log->client?->name ?? 'Portal SSO' }}
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pagination-bar">
                <span>Menampilkan {{ $logs->firstItem() }} sampai {{ $logs->lastItem() }} dari {{ $logs->total() }} log</span>
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
