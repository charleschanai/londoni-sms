@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Mikondo' : 'Streams')
@section('page-title', app()->getLocale() === 'sw' ? 'Simamia Mikondo' : 'Manage Streams')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        @if($currentYear)
        <span class="lsms-badge lsms-badge-green">
            <i class="bi bi-calendar2-check-fill me-1"></i>
            {{ app()->getLocale() === 'sw' ? 'Mwaka wa Sasa:' : 'Current Year:' }} {{ $currentYear->name }}
        </span>
        @endif
    </div>
    <a href="{{ route('admin.streams.create') }}" class="btn-lsms-primary">
        <i class="bi bi-plus-circle-fill me-2"></i>
        {{ app()->getLocale() === 'sw' ? 'Mkondo Mpya' : 'New Stream' }}
    </a>
</div>

@forelse($classes as $class)
@php $classStreams = $streams->get($class->id, collect()); @endphp
@if($classStreams->count())
<div class="lsms-card mb-4">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-grid-fill me-2"></i>
            {{ $class->name }}
            <span class="ms-2 lsms-badge lsms-badge-{{ $class->level_type === 'o_level' ? 'green' : 'orange' }}">
                {{ $class->level_type === 'o_level' ? 'O-Level' : 'A-Level' }}
            </span>
        </h5>
        <span class="text-muted small">{{ $classStreams->count() }} {{ app()->getLocale() === 'sw' ? 'mikondo' : 'streams' }}</span>
    </div>
    <div class="lsms-card-body">
        <div class="streams-grid">
            @foreach($classStreams as $stream)
            <div class="stream-card">
                <div class="stream-card-header">
                    <div class="stream-letter">{{ $stream->name }}</div>
                    <div class="stream-details">
                        <span class="stream-full-name">{{ $stream->full_name }}</span>
                        @if($stream->combination)
                            <span class="stream-combo">{{ strtoupper($stream->combination) }}</span>
                        @endif
                    </div>
                </div>
                <div class="stream-card-stats">
                    <div class="stream-stat">
                        <i class="bi bi-people-fill me-1"></i>
                        <span>{{ $stream->students_count ?? 0 }}</span>
                    </div>
                    @if($stream->classTeacher)
                    <div class="stream-stat">
                        <i class="bi bi-person-workspace me-1"></i>
                        <span>{{ $stream->classTeacher->name }}</span>
                    </div>
                    @endif
                </div>
                <div class="stream-card-actions">
                    <a href="{{ route('admin.streams.show', $stream) }}" class="btn-sm-lsms">
                        <i class="bi bi-gear-fill me-1"></i>
                        {{ app()->getLocale() === 'sw' ? 'Simamia' : 'Manage' }}
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
@empty
<div class="lsms-card">
    <div class="lsms-card-body">
        <div class="empty-state py-5">
            <i class="bi bi-diagram-3" style="font-size:3rem;opacity:0.3"></i>
            <h5 class="mt-3">{{ app()->getLocale() === 'sw' ? 'Hakuna mikondo' : 'No streams found' }}</h5>
            <p class="text-muted">{{ app()->getLocale() === 'sw' ? 'Ongeza mkondo mpya kuanza.' : 'Add a new stream to get started.' }}</p>
            <a href="{{ route('admin.streams.create') }}" class="btn-lsms-primary mt-3">
                <i class="bi bi-plus-circle-fill me-2"></i>{{ app()->getLocale() === 'sw' ? 'Ongeza Mkondo' : 'Add Stream' }}
            </a>
        </div>
    </div>
</div>
@endforelse
@endsection
