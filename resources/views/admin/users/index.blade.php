@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Watumiaji' : 'Users')
@section('page-title', app()->getLocale() === 'sw' ? 'Simamia Watumiaji' : 'Manage Users')

@section('content')
<div class="lsms-card mb-4">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-funnel-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Chagua' : 'Filter' }}
        </h5>
    </div>
    <div class="lsms-card-body">
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-3">
            <div class="col-md-5">
                <div class="input-search-wrap">
                    <i class="bi bi-search input-search-icon"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control-lsms ps-search"
                           placeholder="{{ app()->getLocale() === 'sw' ? 'Tafuta jina au barua pepe...' : 'Search name or email...' }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="role" class="form-select-lsms" onchange="this.form.submit()">
                    <option value="all" {{ $role === 'all' ? 'selected' : '' }}>
                        {{ app()->getLocale() === 'sw' ? '— Aina Zote —' : '— All Roles —' }}
                    </option>
                    <option value="admin"   {{ $role === 'admin'   ? 'selected' : '' }}>Admin</option>
                    <option value="teacher" {{ $role === 'teacher' ? 'selected' : '' }}>{{ app()->getLocale() === 'sw' ? 'Walimu' : 'Teachers' }}</option>
                    <option value="student" {{ $role === 'student' ? 'selected' : '' }}>{{ app()->getLocale() === 'sw' ? 'Wanafunzi' : 'Students' }}</option>
                    <option value="parent"  {{ $role === 'parent'  ? 'selected' : '' }}>{{ app()->getLocale() === 'sw' ? 'Wazazi' : 'Parents' }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn-lsms-primary w-100">
                    <i class="bi bi-search me-2"></i>{{ app()->getLocale() === 'sw' ? 'Tafuta' : 'Search' }}
                </button>
            </div>
        </form>
    </div>
</div>

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-people-fill me-2"></i>
            {{ __('messages.manage_users') }}
            <span class="ms-2 lsms-badge">{{ $users->total() }}</span>
        </h5>
        <div class="d-flex gap-2">
            <div class="dropdown">
                <button class="btn-lsms-primary dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-plus-fill me-2"></i>
                    {{ app()->getLocale() === 'sw' ? 'Ongeza Mtumiaji' : 'Add User' }}
                </button>
                <ul class="dropdown-menu shadow">
                    <li><a class="dropdown-item" href="{{ route('admin.users.create-teacher') }}">
                        <i class="bi bi-person-workspace me-2 text-success"></i>
                        {{ app()->getLocale() === 'sw' ? 'Mwalimu Mpya' : 'New Teacher' }}
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.users.create-student') }}">
                        <i class="bi bi-person-badge-fill me-2 text-primary"></i>
                        {{ app()->getLocale() === 'sw' ? 'Mwanafunzi Mpya' : 'New Student' }}
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.users.create-parent') }}">
                        <i class="bi bi-person-hearts me-2 text-warning"></i>
                        {{ app()->getLocale() === 'sw' ? 'Mzazi Mpya' : 'New Parent' }}
                    </a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Jina' : 'Name' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Barua Pepe' : 'Email' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Aina' : 'Role' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Hali' : 'Status' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Tarehe' : 'Created' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Vitendo' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $i => $user)
                    <tr>
                        <td class="text-muted">{{ $users->firstItem() + $i }}</td>
                        <td>
                            <div class="table-student">
                                <div class="table-avatar" style="background: {{ ['admin'=>'#1e3a8a','teacher'=>'#166534','student'=>'#b45309','parent'=>'#5b21b6'][$user->role] ?? '#475569' }}">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <span class="fw-600">{{ $user->name }}</span>
                                    @if($user->phone)
                                    <br><span class="text-muted small">{{ $user->phone }}</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @php
                                $roleColors = ['admin'=>'lsms-badge-blue','teacher'=>'lsms-badge-green','student'=>'lsms-badge-orange','parent'=>''];
                                $roleLabels = ['admin'=>'Admin','teacher'=> (app()->getLocale()==='sw'?'Mwalimu':'Teacher'),'student'=>(app()->getLocale()==='sw'?'Mwanafunzi':'Student'),'parent'=>(app()->getLocale()==='sw'?'Mzazi':'Parent')];
                            @endphp
                            <span class="lsms-badge {{ $roleColors[$user->role] ?? '' }}">
                                {{ $roleLabels[$user->role] ?? $user->role }}
                            </span>
                        </td>
                        <td>
                            @if($user->is_active)
                                <span class="status-badge status-active">
                                    <i class="bi bi-circle-fill me-1"></i>
                                    {{ app()->getLocale() === 'sw' ? 'Amiri' : 'Active' }}
                                </span>
                            @else
                                <span class="status-badge status-inactive">
                                    <i class="bi bi-circle-fill me-1"></i>
                                    {{ app()->getLocale() === 'sw' ? 'Imezimwa' : 'Inactive' }}
                                </span>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $user->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="table-actions">
                                <form method="POST" action="{{ route('admin.users.toggle', $user) }}" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="action-btn {{ $user->is_active ? 'action-btn-warning' : 'action-btn-success' }}"
                                            title="{{ $user->is_active ? 'Zima' : 'Washa' }}">
                                        <i class="bi bi-{{ $user->is_active ? 'toggle-on' : 'toggle-off' }}"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.users.reset-password', $user) }}" class="d-inline"
                                      onsubmit="return confirm('{{ app()->getLocale() === 'sw' ? 'Reset neno la siri?' : 'Reset this password?' }}')">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="action-btn action-btn-info" title="{{ app()->getLocale() === 'sw' ? 'Reset Neno la Siri' : 'Reset Password' }}">
                                        <i class="bi bi-key-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="empty-state">
                                <i class="bi bi-people"></i>
                                <p>{{ app()->getLocale() === 'sw' ? 'Hakuna watumiaji wanaofanana na utafutaji.' : 'No users match your search.' }}</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
    <div class="lsms-card-body border-top">
        {{ $users->withQueryString()->links('vendor.pagination.bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
