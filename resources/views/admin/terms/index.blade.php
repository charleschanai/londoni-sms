@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Mihula' : 'Terms')
@section('page-title', app()->getLocale() === 'sw' ? 'Simamia Mihula' : 'Manage Terms')

@section('content')
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-calendar3 me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Mihula Yote' : 'All Terms' }}
        </h5>
        <a href="{{ route('admin.terms.create') }}" class="btn-lsms-primary">
            <i class="bi bi-plus-circle-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Ongeza Muhula' : 'Add Term' }}
        </a>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Muhula' : 'Term' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Mwaka' : 'Academic Year' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Unaanza' : 'Start' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Unaisha' : 'End' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Hali' : 'Status' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Vitendo' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($terms as $i => $term)
                    <tr>
                        <td>{{ $terms->firstItem() + $i }}</td>
                        <td><span class="fw-600">{{ $term->name }}</span></td>
                        <td>
                            <span class="lsms-badge lsms-badge-blue">{{ $term->academicYear->name ?? '—' }}</span>
                        </td>
                        <td>{{ $term->start_date->format('d/m/Y') }}</td>
                        <td>{{ $term->end_date->format('d/m/Y') }}</td>
                        <td>
                            @if($term->is_current)
                                <span class="status-badge status-active">
                                    <i class="bi bi-play-circle-fill me-1"></i>
                                    {{ app()->getLocale() === 'sw' ? 'Unaendelea' : 'Current' }}
                                </span>
                            @else
                                <span class="status-badge status-inactive">
                                    {{ app()->getLocale() === 'sw' ? 'Hauendelei' : 'Inactive' }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.terms.edit', $term) }}" class="action-btn action-btn-warning">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.terms.destroy', $term) }}" class="d-inline"
                                      onsubmit="return confirm('{{ app()->getLocale() === 'sw' ? 'Futa muhula huu?' : 'Delete this term?' }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-btn action-btn-danger">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5">
                        <div class="empty-state"><i class="bi bi-calendar3"></i>
                            <p>{{ app()->getLocale() === 'sw' ? 'Hakuna mihula.' : 'No terms found.' }}</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($terms->hasPages())
    <div class="lsms-card-body border-top">{{ $terms->links() }}</div>
    @endif
</div>
@endsection
