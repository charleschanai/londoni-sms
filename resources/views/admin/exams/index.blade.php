@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Mitihani' : 'Exams')
@section('page-title', app()->getLocale() === 'sw' ? 'Simamia Mitihani' : 'Manage Exams')

@section('content')
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-clipboard2-check-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Orodha ya Mitihani' : 'Exams List' }}
            <span class="ms-2 lsms-badge">{{ $exams->total() }}</span>
        </h5>
        <a href="{{ route('admin.exams.create') }}" class="btn-lsms-primary">
            <i class="bi bi-plus-circle-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Mtihani Mpya' : 'New Exam' }}
        </a>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Jina' : 'Name' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Aina' : 'Type' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Muhula' : 'Term' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Mwaka' : 'Year' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Hali' : 'Status' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Vitendo' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exams as $i => $exam)
                    <tr>
                        <td class="text-muted">{{ $exams->firstItem() + $i }}</td>
                        <td><span class="fw-600">{{ $exam->local_name }}</span></td>
                        <td>
                            @php
                                $typeLabels = ['midterm'=>'Midterm','terminal'=>'Terminal','annual'=>'Annual','mock'=>'Mock','cat'=>'CAT'];
                                $typeColors = ['midterm'=>'lsms-badge-blue','terminal'=>'lsms-badge-green','annual'=>'lsms-badge-orange','mock'=>'','cat'=>''];
                            @endphp
                            <span class="lsms-badge {{ $typeColors[$exam->type] ?? '' }}">
                                {{ $typeLabels[$exam->type] ?? $exam->type }}
                            </span>
                        </td>
                        <td>{{ $exam->term->name ?? '—' }}</td>
                        <td>{{ $exam->academicYear->name ?? '—' }}</td>
                        <td>
                            @if($exam->is_published)
                                <span class="status-badge status-active">
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                    {{ app()->getLocale() === 'sw' ? 'Imechapishwa' : 'Published' }}
                                </span>
                            @else
                                <span class="status-badge status-draft">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ app()->getLocale() === 'sw' ? 'Rasimu' : 'Draft' }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.exams.show', $exam) }}" class="action-btn action-btn-info" title="{{ app()->getLocale() === 'sw' ? 'Tazama' : 'View' }}">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.exams.compute', $exam) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="action-btn action-btn-warning"
                                            title="{{ app()->getLocale() === 'sw' ? 'Hesabu Matokeo' : 'Compute Results' }}"
                                            onclick="return confirm('{{ app()->getLocale() === 'sw' ? 'Hesabu matokeo yote?' : 'Compute all results?' }}')">
                                        <i class="bi bi-calculator-fill"></i>
                                    </button>
                                </form>
                                @if($exam->is_published)
                                <form method="POST" action="{{ route('admin.exams.unpublish', $exam) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="action-btn action-btn-danger" title="{{ app()->getLocale() === 'sw' ? 'Ficha' : 'Unpublish' }}">
                                        <i class="bi bi-eye-slash-fill"></i>
                                    </button>
                                </form>
                                @else
                                <form method="POST" action="{{ route('admin.exams.publish', $exam) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="action-btn action-btn-success" title="{{ app()->getLocale() === 'sw' ? 'Chapisha' : 'Publish' }}">
                                        <i class="bi bi-send-fill"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5">
                        <div class="empty-state">
                            <i class="bi bi-clipboard2"></i>
                            <p>{{ app()->getLocale() === 'sw' ? 'Hakuna mitihani.' : 'No exams yet.' }}</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($exams->hasPages())
    <div class="lsms-card-body border-top">{{ $exams->links() }}</div>
    @endif
</div>
@endsection
