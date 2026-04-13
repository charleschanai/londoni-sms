@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Wanafunzi Wangu' : 'My Students')
@section('page-title', app()->getLocale() === 'sw' ? 'Wanafunzi Wangu' : 'My Students')

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

<div class="lsms-card mb-4">
    <div class="lsms-card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-5">
                <div class="input-search-wrap">
                    <i class="bi bi-search input-search-icon"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control-lsms ps-search"
                           placeholder="{{ $sw ? 'Tafuta jina au nambari...' : 'Search name or admission no...' }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="stream_id" class="form-select-lsms" onchange="this.form.submit()">
                    <option value="">{{ $sw ? '— Madarasa Yote —' : '— All Streams —' }}</option>
                    @foreach($streams as $stream)
                    <option value="{{ $stream->id }}" {{ request('stream_id') == $stream->id ? 'selected' : '' }}>
                        {{ $stream->full_name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn-lsms-primary w-100">
                    <i class="bi bi-search me-1"></i>{{ $sw ? 'Tafuta' : 'Search' }}
                </button>
            </div>
        </form>
    </div>
</div>

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-people-fill me-2"></i>
            {{ $sw ? 'Wanafunzi Wangu' : 'My Students' }}
            <span class="ms-2 lsms-badge lsms-badge-blue">{{ $students->total() }}</span>
        </h5>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ $sw ? 'Jina' : 'Name' }}</th>
                        <th>{{ $sw ? 'Nambari' : 'Adm No' }}</th>
                        <th>{{ $sw ? 'Darasa' : 'Class' }}</th>
                        <th>{{ $sw ? 'Jinsi' : 'Gender' }}</th>
                        <th>{{ $sw ? 'Vitendo' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $i => $s)
                    <tr>
                        <td class="text-muted">{{ $students->firstItem() + $i }}</td>
                        <td>
                            <div class="table-student">
                                <div class="table-avatar" style="background:{{ $s->gender==='female'?'#be185d':'#1e40af' }}">
                                    {{ strtoupper(substr($s->first_name,0,1)) }}
                                </div>
                                <div>
                                    <span class="fw-600">{{ $s->full_name }}</span>
                                    <br><span class="text-muted small">{{ $s->user->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td><code class="adm-code">{{ $s->admission_number }}</code></td>
                        <td><span class="lsms-badge lsms-badge-blue">{{ $s->stream?->full_name ?? '—' }}</span></td>
                        <td>
                            <span class="gender-badge gender-{{ $s->gender }}">
                                {{ $s->gender === 'male' ? ($sw ? 'Mvulana' : 'M') : ($sw ? 'Msichana' : 'F') }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('teacher.students.show', $s) }}" class="action-btn action-btn-info">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-5">
                        <div class="empty-state"><i class="bi bi-people"></i>
                            <p>{{ $sw ? 'Hakuna wanafunzi wanaofanana.' : 'No students found.' }}</p>
                        </div>
                    </td></tr>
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