@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Masomo' : 'Subjects')
@section('page-title', app()->getLocale() === 'sw' ? 'Orodha ya Masomo' : 'Subjects List')

@section('content')

<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('admin.subjects.create') }}" class="btn-lsms-primary">
        <i class="bi bi-plus-circle-fill me-2"></i>
        {{ app()->getLocale() === 'sw' ? 'Ongeza Somo' : 'Add Subject' }}
    </a>
</div>

@foreach($subjects as $levelType => $levelSubjects)
<div class="lsms-card mb-4">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-book-fill me-2"></i>
            @if($levelType === 'o_level')
                O-Level {{ app()->getLocale() === 'sw' ? 'Masomo' : 'Subjects' }}
            @elseif($levelType === 'a_level')
                A-Level {{ app()->getLocale() === 'sw' ? 'Masomo' : 'Subjects' }}
            @else
                {{ app()->getLocale() === 'sw' ? 'Masomo ya Ngazi Zote' : 'Both Levels Subjects' }}
            @endif
            <span class="ms-2 lsms-badge lsms-badge-{{ $levelType === 'o_level' ? 'green' : 'orange' }}">
                {{ $levelSubjects->count() }}
            </span>
        </h5>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Jina (EN)' : 'Name (EN)' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Jina (SW)' : 'Name (SW)' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Kanuni' : 'Code' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Lazima?' : 'Core?' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Matumizi' : 'Usage' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Vitendo' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($levelSubjects as $i => $subject)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><span class="fw-600">{{ $subject->name }}</span></td>
                        <td>{{ $subject->name_sw }}</td>
                        <td>
                            <code class="adm-code">{{ $subject->code }}</code>
                        </td>
                        <td>
                            @if($subject->is_core)
                                <span class="status-badge status-active">
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                    {{ app()->getLocale() === 'sw' ? 'Ndiyo' : 'Yes' }}
                                </span>
                            @else
                                <span class="text-muted small">{{ app()->getLocale() === 'sw' ? 'Hapana' : 'No' }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="lsms-badge lsms-badge-blue">
                                {{ $subject->streams_count }}
                                {{ app()->getLocale() === 'sw' ? 'mikondo' : 'streams' }}
                            </span>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.subjects.edit', $subject) }}" class="action-btn action-btn-warning">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}" class="d-inline"
                                      onsubmit="return confirm('{{ app()->getLocale() === 'sw' ? 'Futa somo hili?' : 'Delete this subject?' }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-btn action-btn-danger">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endforeach
@endsection
