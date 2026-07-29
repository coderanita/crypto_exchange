@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Platform overview')

@section('content')
    <div id="pending-verification-alert" class="mb-5 hidden overflow-hidden rounded-2xl border border-warning/30 bg-warning/10 shadow-card">
        <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-warning/15 text-warning"><x-icon name="shield" class="h-5 w-5"/></span>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="font-semibold text-content">Verification reviews waiting</h2>
                        <span id="pending-verification-count" class="badge-warning">0 pending</span>
                    </div>
                    <p class="mt-1 text-sm text-muted">Users have submitted identity or address documents and need an admin decision.</p>
                    <div id="pending-verification-users" class="mt-3 flex flex-wrap gap-2"></div>
                </div>
            </div>
            <a href="/users" class="btn-primary shrink-0">Review users</a>
        </div>
    </div>

    {{-- Stat cards --}}
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4" id="stat-cards">
        @foreach ([
            ['total-users', 'Total users', 'users', '—'],
            ['total-deposit', 'Total deposits', 'wallet', '—'],
            ['today-deposit', 'Today’s deposits', 'transfer', '—'],
            ['total-withdrawal', 'Total withdrawals', 'arrow-up-right', '—'],
        ] as $c)
            <div class="card p-5">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-primary-soft text-primary"><x-icon name="{{ $c[2] }}" class="h-5 w-5"/></span>
                    <p class="text-sm text-muted">{{ $c[1] }}</p>
                </div>
                <p class="tnum text-2xl font-display font-bold mt-3 skeleton-value" id="{{ $c[0] }}">
                    <span class="skeleton inline-block h-7 w-24 align-middle"></span>
                </p>
            </div>
        @endforeach
    </div>

    {{-- Recent deposits + withdrawals --}}
    <div class="grid gap-5 lg:grid-cols-2 mt-5">
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-line">
                <h2 class="text-base font-semibold">Recent deposits</h2>
                <a href="/deposits" class="text-xs font-semibold text-primary hover:underline">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wider text-muted bg-surface">
                            <th class="px-5 py-3 font-semibold">User</th>
                            <th class="px-5 py-3 font-semibold">Amount</th>
                            <th class="px-5 py-3 font-semibold text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody id="recent-deposits" class="divide-y divide-line">
                        <tr><td colspan="3" class="px-5 py-6 text-center text-muted text-sm">Loading…</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-line">
                <h2 class="text-base font-semibold">Recent withdrawals</h2>
                <a href="/withrawals" class="text-xs font-semibold text-primary hover:underline">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wider text-muted bg-surface">
                            <th class="px-5 py-3 font-semibold">User</th>
                            <th class="px-5 py-3 font-semibold">Amount</th>
                            <th class="px-5 py-3 font-semibold text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody id="recent-withdrawals" class="divide-y divide-line">
                        <tr><td colspan="3" class="px-5 py-6 text-center text-muted text-sm">Loading…</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Top depositors --}}
    <div class="card overflow-hidden mt-5">
        <div class="flex items-center justify-between px-5 py-4 border-b border-line">
            <h2 class="text-base font-semibold">Top depositors</h2>
            <a href="/users" class="text-xs font-semibold text-primary hover:underline">All users</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-muted bg-surface">
                        <th class="px-5 py-3 font-semibold">User</th>
                        <th class="px-5 py-3 font-semibold">Email</th>
                        <th class="px-5 py-3 font-semibold text-right">Total deposited</th>
                    </tr>
                </thead>
                <tbody id="top-depositors" class="divide-y divide-line">
                    <tr><td colspan="3" class="px-5 py-6 text-center text-muted text-sm">Loading…</td></tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        function money(v) {
            var n = parseFloat(String(v || '0').replace(/,/g, '')) || 0;
            return n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' USDT';
        }
        function statusBadge(status) {
            var s = String(status);
            var map = { '0': ['Pending', 'badge-warning'], '1': ['Approved', 'badge-positive'], '2': ['Pending', 'badge-warning'], '3': ['Rejected', 'badge-negative'] };
            var m = map[s] || ['Unknown', 'badge-muted'];
            return '<span class="' + m[1] + '">' + m[0] + '</span>';
        }
        function esc(s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return { '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;' }[c]; }); }

        fetch('/api_dashboard', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                document.getElementById('total-users').textContent = (d.totalUsers || 0).toLocaleString('en-US');
                document.getElementById('total-deposit').textContent = money(d.totalDeposite);
                document.getElementById('today-deposit').textContent = money(d.todayDeposite);
                document.getElementById('total-withdrawal').textContent = money(d.withdrawalTotal);

                var pendingCount = Number(d.pendingVerificationCount || 0);
                var pendingAlert = document.getElementById('pending-verification-alert');
                if (pendingCount > 0 && pendingAlert) {
                    pendingAlert.classList.remove('hidden');
                    document.getElementById('pending-verification-count').textContent = pendingCount + (pendingCount === 1 ? ' pending' : ' pending');
                    document.getElementById('pending-verification-users').innerHTML = (d.pendingVerificationUsers || []).map(function (user) {
                        var checks = [];
                        if (Number(user.id_status) === 1) checks.push('Identity');
                        if (Number(user.add_status) === 1) checks.push('Address');
                        return '<a href="/veiw_user/' + encodeURIComponent(user.id) + '" class="inline-flex items-center gap-2 rounded-lg border border-warning/25 bg-bg-elev px-3 py-2 text-xs font-semibold text-content hover:border-warning">' +
                            esc(user.name || user.email || user.user_id) +
                            '<span class="text-warning">' + esc(checks.join(' + ')) + '</span></a>';
                    }).join('');
                }

                var depoBody = document.getElementById('recent-deposits');
                if (d.top_depsoite && d.top_depsoite.length) {
                    depoBody.innerHTML = d.top_depsoite.map(function (row) {
                        return '<tr class="hover:bg-surface transition-colors">' +
                            '<td class="px-5 py-3">' + esc(row.name || row.user_id) + '</td>' +
                            '<td class="px-5 py-3 font-semibold tnum">' + money(row.amount) + '</td>' +
                            '<td class="px-5 py-3 text-right">' + statusBadge(row.status) + '</td></tr>';
                    }).join('');
                } else {
                    depoBody.innerHTML = '<tr><td colspan="3" class="px-5 py-6 text-center text-muted text-sm">No deposits yet</td></tr>';
                }

                var withBody = document.getElementById('recent-withdrawals');
                if (d.top_withraw && d.top_withraw.length) {
                    withBody.innerHTML = d.top_withraw.map(function (row) {
                        return '<tr class="hover:bg-surface transition-colors">' +
                            '<td class="px-5 py-3">' + esc(row.name || row.user_id) + '</td>' +
                            '<td class="px-5 py-3 font-semibold tnum">' + money(row.amount) + '</td>' +
                            '<td class="px-5 py-3 text-right">' + statusBadge(row.status) + '</td></tr>';
                    }).join('');
                } else {
                    withBody.innerHTML = '<tr><td colspan="3" class="px-5 py-6 text-center text-muted text-sm">No withdrawals yet</td></tr>';
                }

                var topBody = document.getElementById('top-depositors');
                if (d.usersWithTopDeposits && d.usersWithTopDeposits.length) {
                    topBody.innerHTML = d.usersWithTopDeposits.map(function (u) {
                        return '<tr class="hover:bg-surface transition-colors">' +
                            '<td class="px-5 py-3">' + esc(u.name || u.username || u.user_id) + '</td>' +
                            '<td class="px-5 py-3 text-muted">' + esc(u.email) + '</td>' +
                            '<td class="px-5 py-3 text-right font-semibold tnum">' + money(u.deposite) + '</td></tr>';
                    }).join('');
                } else {
                    topBody.innerHTML = '<tr><td colspan="3" class="px-5 py-6 text-center text-muted text-sm">No data yet</td></tr>';
                }
            })
            .catch(function (e) {
                console.error('Dashboard data failed to load:', e);
            });
    })();
</script>
@endpush
