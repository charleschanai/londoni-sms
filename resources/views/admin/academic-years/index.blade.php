@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Miaka ya Masomo' : 'Academic Years')
@section('page-title', app()->getLocale() === 'sw' ? 'Miaka ya Masomo' : 'Academic Years')

@section('content')
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-calendar2-range-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Miaka Yote' : 'All Academic Years' }}
        </h5>
        <a href="{{ route('admin.academic-years.create') }}" class="btn-lsms-primary">
            <i class="bi bi-plus-circle-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Ongeza Mwaka' : 'Add Year' }}
        </a>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Mwaka' : 'Year' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Unaanza' : 'Start' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Unaisha' : 'End' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Mihula' : 'Terms' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Hali' : 'Status' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Vitendo' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($academicYears as $i => $ay)
                    <tr>
                        <td>{{ $academicYears->firstItem() + $i }}</td>
                        <td><span class="fw-700 fs-5">{{ $ay->name }}</span></td>
                        <td>{{ $ay->start_date->format('d/m/Y') }}</td>
                        <td>{{ $ay->end_date->format('d/m/Y') }}</td>
                        <td><span class="lsms-badge lsms-badge-blue">{{ $ay->terms_count }}</span></td>
                        <td>
                            @if($ay->is_current)
                                <span class="status-badge status-active">
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                    {{ app()->getLocale() === 'sw' ? 'Wa Sasa' : 'Current' }}
                                </span>
                            @else
                                <span class="status-badge status-inactive">
                                    {{ app()->getLocale() === 'sw' ? 'Uliopita' : 'Past' }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.academic-years.edit', $ay) }}" class="action-btn action-btn-warning">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.academic-years.destroy', $ay) }}" class="d-inline"
                                      onsubmit="return confirm('{{ app()->getLocale() === 'sw' ? 'Futa mwaka huu?' : 'Delete this year?' }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-btn action-btn-danger" {{ $ay->is_current ? 'disabled' : '' }}>
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5">
                        <div class="empty-state"><i class="bi bi-calendar2"></i>
                            <p>{{ app()->getLocale() === 'sw' ? 'Hakuna miaka.' : 'No academic years.' }}</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($academicYears->hasPages())
    <div class="lsms-card-body border-top">{{ $academicYears->links() }}</div>
    @endif
</div>
@endsection
