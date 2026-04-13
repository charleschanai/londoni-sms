@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Kazi za Nyumbani' : 'Assignments')
@section('page-title', app()->getLocale() === 'sw' ? 'Simamia Kazi za Nyumbani' : 'Manage Assignments')

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('teacher.assignments.create') }}" class="btn-lsms-primary">
        <i class="bi bi-plus-circle-fill me-2"></i>
        {{ $sw ? 'Unda Kazi Mpya' : 'Create Assignment' }}
    </a>
</div>

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-journal-check me-2"></i>
            {{ $sw ? 'Kazi Zote Nilizotoa' : 'All My Assignments' }}
            <span class="ms-2 lsms-badge lsms-badge-blue">{{ count($assignments) }}</span>
        </h5>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ $sw ? 'Kichwa' : 'Title' }}</th>
                        <th>{{ $sw ? 'Somo' : 'Subject' }}</th>
                        <th>{{ $sw ? 'Darasa' : 'Class' }}</th>
                        <th>{{ $sw ? 'Deadline' : 'Deadline' }}</th>
                        <th>{{ $sw ? 'Hali' : 'Status' }}</th>
                        <th>{{ $sw ? 'Vitendo' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assignments as $i => $a)
                    @php
                        $isOverdue  = \Carbon\Carbon::parse($a['deadline'])->isPast();
                        $isDueToday = \Carbon\Carbon::parse($a['deadline'])->isToday();
                    @endphp
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td>
                            <span class="fw-600">{{ $a['title'] }}</span>
                            @if(!empty($a['description']))
                            <br><span class="text-muted small">{{ Str::limit($a['description'], 50) }}</span>
                            @endif
                        </td>
                        <td><span class="lsms-badge lsms-badge-blue">{{ $a['subject_name'] }}</span></td>
                        <td>{{ $a['stream_name'] }}</td>
                        <td>
                            <span class="{{ $isOverdue ? 'text-danger' : ($isDueToday ? 'text-warning' : '') }} fw-600 small">
                                <i class="bi bi-calendar-event me-1"></i>
                                {{ \Carbon\Carbon::parse($a['deadline'])->format('d/m/Y') }}
                            </span>
                        </td>
                        <td>
                            @if($isOverdue)
                                <span class="status-badge status-inactive">
                                    <i class="bi bi-clock-history me-1"></i>
                                    {{ $sw ? 'Imepita' : 'Overdue' }}
                                </span>
                            @elseif($isDueToday)
                                <span class="status-badge" style="background:#fef3c7;color:#92400e">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    {{ $sw ? 'Leo' : 'Due Today' }}
                                </span>
                            @else
                                <span class="status-badge status-active">
                                    <i class="bi bi-check-circle me-1"></i>
                                    {{ $sw ? 'Inaendelea' : 'Active' }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('teacher.assignments.destroy', $a['id']) }}" class="d-inline"
                                  onsubmit="return confirm('{{ $sw ? 'Futa kazi hii?' : 'Delete this assignment?' }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-btn action-btn-danger">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="empty-state">
                                <i class="bi bi-journal-x"></i>
                                <p>{{ $sw ? 'Bado hujatoa kazi yoyote.' : 'No assignments created yet.' }}</p>
                                <a href="{{ route('teacher.assignments.create') }}" class="btn-lsms-primary mt-2">
                                    <i class="bi bi-plus-circle me-1"></i>{{ $sw ? 'Unda Kazi' : 'Create Assignment' }}
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection