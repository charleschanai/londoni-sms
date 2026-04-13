@extends('layouts.app')
@section('title', $student->full_name)
@section('page-title', $student->full_name)
@php $sw = app()->getLocale() === 'sw'; @endphp

@section('content')
<div class="d-flex gap-2 mb-4">
    <a href="{{ route('teacher.students') }}" class="btn-lsms-outline">
        <i class="bi bi-arrow-left me-1"></i>{{ $sw ? 'Rudi' : 'Back' }}
    </a>
</div>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="lsms-card">
            <div class="student-profile-header">
                <div class="student-avatar-lg">{{ strtoupper(substr($student->first_name,0,1)) }}</div>
                <h4 class="student-profile-name">{{ $student->full_name }}</h4>
                <span class="student-adm-badge">{{ $student->admission_number }}</span>
                @if($student->stream)
                <div class="student-class-badge mt-2">{{ $student->stream->full_name }}</div>
                @endif
            </div>
            <div class="student-profile-details">
                <div class="profile-detail-row">
                    <span class="detail-label">{{ $sw ? 'Jinsi' : 'Gender' }}</span>
                    <span class="detail-value">{{ $student->gender === 'male' ? ($sw ? 'Mvulana' : 'Male') : ($sw ? 'Msichana' : 'Female') }}</span>
                </div>
                <div class="profile-detail-row">
                    <span class="detail-label">{{ $sw ? 'Kuzaliwa' : 'Born' }}</span>
                    <span class="detail-value">{{ $student->date_of_birth->format('d/m/Y') }}</span>
                </div>
                <div class="profile-detail-row">
                    <span class="detail-label">{{ $sw ? 'Ngazi' : 'Level' }}</span>
                    <span class="detail-value">{{ $student->stream?->schoolClass?->level_type === 'a_level' ? 'A-Level' : 'O-Level' }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title"><i class="bi bi-award-fill me-2"></i>{{ $sw ? 'Historia ya Matokeo' : 'Results History' }}</h5>
            </div>
            <div class="lsms-card-body p-0">
                @forelse($summaries->sortByDesc('id') as $sum)
                <div style="display:flex;align-items:center;gap:16px;padding:12px 18px;border-bottom:1px solid #f1f5f9;flex-wrap:wrap">
                    <div style="flex:1;min-width:140px">
                        <div style="font-size:13px;font-weight:700">{{ $sum->exam->local_name }}</div>
                        <div style="font-size:11px;color:#64748b">{{ $sum->exam->term->name ?? '' }}</div>
                    </div>
                    <div style="text-align:center">
                        <div style="font-size:18px;font-weight:800;color:#1e3a8a">{{ number_format($sum->average_marks,1) }}%</div>
                        <div style="font-size:10px;color:#64748b">{{ $sw ? 'Wastani' : 'Avg' }}</div>
                    </div>
                    <span class="div-badge div-{{ $sum->division }}">Div {{ $sum->division }}</span>
                    <div style="text-align:center">
                        <div style="font-size:16px;font-weight:800">{{ $sum->position ?? '—' }}</div>
                        <div style="font-size:10px;color:#64748b">{{ $sw ? 'Nafasi' : 'Pos' }}</div>
                    </div>
                </div>
                @empty
                <div class="empty-state py-4"><i class="bi bi-clipboard2"></i><p>{{ $sw ? 'Hakuna matokeo.' : 'No results yet.' }}</p></div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection