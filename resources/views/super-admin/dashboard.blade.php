@extends('layouts.app')

@section('title', 'Super Admin Dashboard')
@section('workspace_label', 'Super Admin Console')

@push('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: linear-gradient(135deg, #fff6ee 0%, #ffffff 72%);
        border: 1px solid #ffe4cc;
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .stat-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .stat-value {
        margin-top: 6px;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -0.025em;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .icon-blue { background: linear-gradient(135deg, #ff7a18, #f95e07); color: #ffffff; box-shadow: 0 6px 14px rgba(249, 115, 22, 0.25); }
    .icon-green { background: #dcfce7; color: #16a34a; }
    .icon-red { background: #fee2e2; color: #dc2626; }
    .icon-indigo { background: #fff4eb; color: #ea580c; border: 1px solid #fed7aa; }

    .workspace-grid {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 22px;
        align-items: start;
    }

    .card-title {
        margin: 0 0 4px;
        font-size: 17px;
    }

    .card-sub {
        margin: 0 0 18px;
        font-size: 13.5px;
        color: var(--muted);
    }

    .field {
        margin-bottom: 14px;
    }

    .field label {
        display: block;
        margin-bottom: 5px;
        font-size: 13px;
        font-weight: 600;
    }

    .field input,
    .field select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        background: #fff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .field input:focus,
    .field select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.16);
    }

    .btn-primary {
        width: 100%;
        padding: 11px 16px;
        border: 0;
        border-radius: 10px;
        background: linear-gradient(135deg, #ff7a18, #f95e07);
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(249, 115, 22, 0.24);
        transition: transform 0.12s ease, box-shadow 0.15s ease;
    }

    .btn-primary:hover {
        box-shadow: 0 10px 22px rgba(249, 115, 22, 0.34);
        transform: translateY(-1px);
    }

    .dir-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .search-input {
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        font-size: 13.5px;
        min-width: 220px;
        flex: 1;
        max-width: 290px;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.16);
    }

    .filter-pills {
        display: inline-flex;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 9px;
        gap: 4px;
    }

    .filter-pill {
        border: 0;
        background: transparent;
        color: var(--muted);
        font-size: 12.5px;
        font-weight: 600;
        padding: 6px 11px;
        border-radius: 7px;
        cursor: pointer;
    }

    .filter-pill.active {
        background: #fff;
        color: var(--text);
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
    }

    .table-wrap {
        overflow-x: auto;
        border: 1px solid var(--border);
        border-radius: 12px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }

    th {
        text-align: left;
        padding: 11px 14px;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--muted);
        border-bottom: 1px solid var(--border);
        background: #f8fafc;
    }

    td {
        padding: 13px 14px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    tbody tr:last-child td {
        border-bottom: 0;
    }

    tbody tr:hover {
        background: #f8fafc;
    }

    .merchant-cell {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .mini-avatar {
        width: 34px;
        height: 34px;
        border-radius: 999px;
        background: #fff4eb;
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .merchant-identity strong {
        display: block;
        color: var(--text);
    }

    .merchant-identity span {
        display: block;
        font-size: 12.5px;
        color: var(--muted);
    }

    .actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .btn-sm {
        padding: 6px 10px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: var(--text);
        cursor: pointer;
        transition: all 0.12s ease;
    }

    .btn-sm:hover {
        background: #f8fafc;
    }

    .btn-sm-warn {
        border-color: #fde68a;
        background: #fffbeb;
        color: #92400e;
    }

    .btn-sm-warn:hover {
        background: #fef3c7;
    }

    .btn-sm-success {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #166534;
    }

    .btn-sm-success:hover {
        background: #dcfce7;
    }

    .btn-sm-danger {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .btn-sm-danger:hover {
        background: #fee2e2;
    }

    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.58);
        backdrop-filter: blur(4px);
        display: none;
        place-items: center;
        padding: 16px;
        z-index: 50;
    }

    .modal-backdrop.open {
        display: grid;
    }

    .modal {
        width: 100%;
        max-width: 470px;
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 24px 54px rgba(15, 23, 42, 0.25);
        border: 1px solid var(--border);
    }

    .modal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .modal-head h3 {
        margin: 0;
        font-size: 18px;
    }

    .modal-close {
        border: 0;
        background: #f1f5f9;
        color: var(--text);
        width: 32px;
        height: 32px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
    }

    @media (max-width: 1120px) {
        .workspace-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 860px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 520px) {
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="page-head">
    <h1>Super Admin Dashboard</h1>
    <p>Create, monitor, and govern multiple Merchant accounts across your store.</p>
</div>

<section class="stats-grid" aria-label="Platform Overview">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Merchants</div>
            <div class="stat-value">{{ $totalMerchants }}</div>
        </div>
        <div class="stat-icon icon-blue">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Active Merchants</div>
            <div class="stat-value">{{ $activeMerchants }}</div>
        </div>
        <div class="stat-icon icon-green">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Inactive Merchants</div>
            <div class="stat-value">{{ $inactiveMerchants }}</div>
        </div>
        <div class="stat-icon icon-red">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Customers</div>
            <div class="stat-value">{{ $totalCustomers }}</div>
        </div>
        <div class="stat-icon icon-indigo">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        </div>
    </div>
</section>

<div class="workspace-grid">
    <section class="card">
        <h2 class="card-title">Add New Merchant</h2>
        <p class="card-sub">Provision a Merchant account under your Super Admin workspace.</p>

        <form action="{{ route('super-admin.merchants.store') }}" method="POST">
            @csrf
            <div class="field">
                <label for="merchant-name">Full Name</label>
                <input id="merchant-name" type="text" name="name" value="{{ old('name') }}" placeholder="Merchant name" required>
            </div>

            <div class="field">
                <label for="merchant-email">Email Address</label>
                <input id="merchant-email" type="email" name="email" value="{{ old('email') }}" placeholder="merchant@ecommerce.com" required>
            </div>

            <div class="field">
                <label for="merchant-phone">Phone Number</label>
                <input id="merchant-phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="+91 98765 43210">
            </div>

            <div class="field">
                <label for="merchant-password">Password</label>
                <input id="merchant-password" type="password" name="password" placeholder="Min. 8 characters" required>
            </div>

            <div class="field">
                <label for="merchant-password-confirmation">Confirm Password</label>
                <input id="merchant-password-confirmation" type="password" name="password_confirmation" placeholder="Repeat password" required>
            </div>

            <button type="submit" class="btn-primary">Create Merchant Account</button>
        </form>
    </section>

    <section class="card" id="merchant-directory">
        <h2 class="card-title">Merchant Directory</h2>
        <p class="card-sub">Search, filter, update, activate/deactivate, or remove Merchant accounts.</p>

        <div class="dir-toolbar">
            <input type="search"
                   id="merchant-search"
                   class="search-input"
                   placeholder="Search merchants by name or email..."
                   aria-label="Search merchants">

            <div class="filter-pills" role="group" aria-label="Filter by status">
                <button type="button" class="filter-pill active" data-status-filter="all">All</button>
                <button type="button" class="filter-pill" data-status-filter="active">Active</button>
                <button type="button" class="filter-pill" data-status-filter="inactive">Inactive</button>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Merchant</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="merchant-table-body">
                    @forelse ($merchants as $merchant)
                        @php
                            $merchantInitials = collect(explode(' ', trim($merchant->name)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                ->implode('') ?: 'M';
                        @endphp
                        <tr class="merchant-row"
                            data-search="{{ strtolower($merchant->name . ' ' . $merchant->email) }}"
                            data-status="{{ $merchant->status }}">
                            <td>
                                <div class="merchant-cell">
                                    <span class="mini-avatar">{{ $merchantInitials }}</span>
                                    <div class="merchant-identity">
                                        <strong>{{ $merchant->name }}</strong>
                                        <span>{{ $merchant->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $merchant->phone ?: '—' }}</td>
                            <td>
                                <span class="badge {{ $merchant->status === 'active' ? 'badge-active' : 'badge-inactive' }}">
                                    {{ ucfirst($merchant->status) }}
                                </span>
                            </td>
                            <td>{{ $merchant->creator?->name ?? 'System' }}</td>
                            <td>
                                <div class="actions">
                                    <button type="button"
                                            class="btn-sm js-edit-merchant"
                                            data-action="{{ route('super-admin.merchants.update', $merchant) }}"
                                            data-name="{{ $merchant->name }}"
                                            data-email="{{ $merchant->email }}"
                                            data-phone="{{ $merchant->phone }}"
                                            data-status="{{ $merchant->status }}">
                                        Edit
                                    </button>

                                    <form action="{{ route('super-admin.merchants.toggle-status', $merchant) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="btn-sm {{ $merchant->status === 'active' ? 'btn-sm-warn' : 'btn-sm-success' }}">
                                            {{ $merchant->status === 'active' ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('super-admin.merchants.destroy', $merchant) }}"
                                          method="POST"
                                          onsubmit="return confirm('Remove this merchant account?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-sm btn-sm-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:var(--muted);padding:32px;">
                                No merchant accounts yet. Use the form on the left to add your first Merchant.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<div id="edit-merchant-modal" class="modal-backdrop" aria-hidden="true">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="edit-modal-title">
        <div class="modal-head">
            <h3 id="edit-modal-title">Edit Merchant Account</h3>
            <button type="button" class="modal-close" id="close-edit-modal" aria-label="Close">&times;</button>
        </div>

        <form id="edit-merchant-form" method="POST">
            @csrf
            @method('PATCH')

            <div class="field">
                <label for="edit-name">Full Name</label>
                <input id="edit-name" type="text" name="name" required>
            </div>

            <div class="field">
                <label for="edit-email">Email Address</label>
                <input id="edit-email" type="email" name="email" required>
            </div>

            <div class="field">
                <label for="edit-phone">Phone Number</label>
                <input id="edit-phone" type="text" name="phone">
            </div>

            <div class="field">
                <label for="edit-status">Status</label>
                <select id="edit-status" name="status" required>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div class="field">
                <label for="edit-password">New Password (leave blank to keep current)</label>
                <input id="edit-password" type="password" name="password" placeholder="Optional new password">
            </div>

            <div class="field">
                <label for="edit-password-confirmation">Confirm New Password</label>
                <input id="edit-password-confirmation" type="password" name="password_confirmation" placeholder="Confirm new password">
            </div>

            <button type="submit" class="btn-primary">Save Changes</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('edit-merchant-modal');
        const form = document.getElementById('edit-merchant-form');
        const closeBtn = document.getElementById('close-edit-modal');
        const searchInput = document.getElementById('merchant-search');
        const filterPills = document.querySelectorAll('[data-status-filter]');
        const rows = document.querySelectorAll('.merchant-row');
        let activeFilter = 'all';

        function openModal(button) {
            form.action = button.getAttribute('data-action');
            document.getElementById('edit-name').value = button.getAttribute('data-name') || '';
            document.getElementById('edit-email').value = button.getAttribute('data-email') || '';
            document.getElementById('edit-phone').value = button.getAttribute('data-phone') || '';
            document.getElementById('edit-status').value = button.getAttribute('data-status') || 'active';
            document.getElementById('edit-password').value = '';
            document.getElementById('edit-password-confirmation').value = '';
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
        }

        function closeModal() {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
        }

        function applyDirectoryFilters() {
            const term = (searchInput ? searchInput.value : '').trim().toLowerCase();

            rows.forEach(function (row) {
                const text = row.getAttribute('data-search') || '';
                const status = row.getAttribute('data-status') || '';
                const matchesSearch = !term || text.indexOf(term) !== -1;
                const matchesStatus = activeFilter === 'all' || status === activeFilter;

                row.style.display = matchesSearch && matchesStatus ? '' : 'none';
            });
        }

        document.querySelectorAll('.js-edit-merchant').forEach(function (button) {
            button.addEventListener('click', function () {
                openModal(button);
            });
        });

        closeBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal.classList.contains('open')) {
                closeModal();
            }
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyDirectoryFilters);
        }

        filterPills.forEach(function (pill) {
            pill.addEventListener('click', function () {
                activeFilter = pill.getAttribute('data-status-filter') || 'all';
                filterPills.forEach(function (item) {
                    item.classList.toggle('active', item === pill);
                });
                applyDirectoryFilters();
            });
        });
    })();
</script>
@endpush
