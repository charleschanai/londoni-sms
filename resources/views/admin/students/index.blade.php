@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Wanafunzi' : 'Students')
@section('page-title', app()->getLocale() === 'sw' ? 'Wanafunzi Wote' : 'All Students')

@section('content')
<div class="lsms-card mb-4">
    <div class="lsms-card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Tafuta' : 'Search' }}</label>
                <div class="input-search-wrap">
                    <i class="bi bi-search input-search-icon"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control-lsms ps-search"
                           placeholder="{{ app()->getLocale() === 'sw' ? 'Jina au nambari ya usajili...' : 'Name or admission number...' }}">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Mkondo' : 'Stream' }}</label>
                <select name="stream_id" class="form-select-lsms">
                    <option value="">{{ app()->getLocale() === 'sw' ? '— Mikondo Yote —' : '— All Streams —' }}</option>
                    @foreach($streams as $stream)
                    <option value="{{ $stream->id }}" {{ request('stream_id') == $stream->id ? 'selected' : '' }}>
                        {{ $stream->full_name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn-lsms-primary flex-fill">
                    <i class="bi bi-search me-1"></i>{{ app()->getLocale() === 'sw' ? 'Tafuta' : 'Search' }}
                </button>
                <a href="{{ route('admin.students.index') }}" class="btn-lsms-outline">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-person-badge-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Orodha ya Wanafunzi' : 'Students List' }}
            <span class="ms-2 lsms-badge">{{ $students->total() }}</span>
        </h5>
        <a href="{{ route('admin.users.create-student') }}" class="btn-lsms-primary">
            <i class="bi bi-person-plus-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Ongeza Mwanafunzi' : 'Add Student' }}
        </a>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Jina' : 'Name' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Nambari' : 'Adm No' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Darasa' : 'Class' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Jinsi' : 'Gender' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Mzazi' : 'Parent' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Vitendo' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $i => $student)
                    <tr>
                        <td class="text-muted">{{ $students->firstItem() + $i }}</td>
                        <td>
                            <div class="table-student">
                                <div class="table-avatar" style="background:{{ $student->gender === 'female' ? '#be185d' : '#1e40af' }}">
                                    {{ strtoupper(substr($student->first_name, 0, 1)) }}
                                </div>
                                <div>
                                    <span class="fw-600">{{ $student->full_name }}</span>
                                    <br><span class="text-muted small">{{ $student->user->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td><code class="adm-code">{{ $student->admission_number }}</code></td>
                        <td>
                            @if($student->stream)
                                <span class="lsms-badge lsms-badge-blue">{{ $student->stream->full_name }}</span>
                                @if($student->stream->combination)
                                    <small class="d-block text-muted">{{ strtoupper($student->stream->combination) }}</small>
                                @endif
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="gender-badge gender-{{ $student->gender }}">
                                <i class="bi bi-gender-{{ $student->gender === 'male' ? 'male' : 'female' }} me-1"></i>
                                {{ $student->gender === 'male' ? (app()->getLocale() === 'sw' ? 'Mvulana' : 'M') : (app()->getLocale() === 'sw' ? 'Msichana' : 'F') }}
                            </span>
                        </td>
                        <td>
                            @if($student->parent)
                                <span class="text-muted small">{{ $student->parent->name }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.students.show', $student) }}" class="action-btn action-btn-info" title="{{ app()->getLocale() === 'sw' ? 'Taarifa' : 'View' }}">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="{{ route('admin.students.edit', $student) }}" class="action-btn action-btn-warning" title="{{ app()->getLocale() === 'sw' ? 'Hariri' : 'Edit' }}">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="empty-state">
                                <i class="bi bi-person-slash"></i>
                                <p>{{ app()->getLocale() === 'sw' ? 'Hakuna wanafunzi.' : 'No students found.' }}</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($students->hasPages())
    <div class="lsms-card-body border-top">{{ $students->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
