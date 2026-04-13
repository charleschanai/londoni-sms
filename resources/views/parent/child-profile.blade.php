@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Wasifu wa Mtoto' : "Child's Profile")
@section('page-title', ($student->first_name ?? '') . ' — ' . (app()->getLocale() === 'sw' ? 'Wasifu' : 'Profile'))

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

<div class="mb-4">
    <a href="{{ route('parent.dashboard', ['child_id'=>$student->id]) }}" class="btn-lsms-outline">
        <i class="bi bi-arrow-left me-1"></i>{{ $sw ? 'Rudi' : 'Back' }}
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="lsms-card">
            <div class="student-profile-header">
                <div class="student-avatar-lg" style="background:{{ $student->gender==='female'?'linear-gradient(135deg,#9d174d,#ec4899)':'linear-gradient(135deg,#1e40af,#3b82f6)' }}">
                    {{ strtoupper(substr($student->first_name,0,1)) }}
                </div>
                <h4 class="student-profile-name">{{ $student->full_name }}</h4>
                <span class="student-adm-badge">{{ $student->admission_number }}</span>
                @if($student->stream)
                <div class="student-class-badge mt-2">{{ $student->stream->full_name }}</div>
                @endif
            </div>
            <div class="student-profile-details">
                @foreach([
                    [$sw?'Jinsi':'Gender', $student->gender==='male'?($sw?'Mvulana':'Male'):($sw?'Msichana':'Female')],
                    [$sw?'Tarehe ya Kuzaliwa':'Date of Birth', $student->date_of_birth?->format('d/m/Y') ?? '—'],
                    [$sw?'Ngazi':'Level', $student->stream?->schoolClass?->level_type==='a_level'?'A-Level':'O-Level'],
                    [$sw?'Mkondo':'Stream', $student->stream?->full_name ?? '—'],
                    [$sw?'Mwaka wa Masomo':'Academic Year', '2024'],
                ] as [$label, $value])
                <div class="profile-detail-row">
                    <span class="detail-label">{{ $label }}</span>
                    <span class="detail-value">{{ $value }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        @if($latestSummary)
        <div class="lsms-card mb-4" style="background:linear-gradient(135deg,#581c87,#7c3aed);color:#fff">
            <div class="lsms-card-body">
                <div style="font-size:13px;font-weight:600;opacity:.8;margin-bottom:10px">{{ $latestSummary->exam->local_name ?? '' }} — {{ $sw?'Matokeo ya Hivi Karibuni':'Latest Results' }}</div>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;text-align:center">
                    <div><div style="font-size:28px;font-weight:800">{{ number_format($latestSummary->average_marks,1) }}%</div><div style="font-size:11px;opacity:.75">{{ $sw?'Wastani':'Average' }}</div></div>
                    <div><div style="font-size:28px;font-weight:800">{{ $latestSummary->division }}</div><div style="font-size:11px;opacity:.75">Division</div></div>
                    <div><div style="font-size:28px;font-weight:800">#{{ $latestSummary->position ?? '—' }}</div><div style="font-size:11px;opacity:.75">{{ $sw?'Nafasi':'Position' }}</div></div>
                </div>
            </div>
        </div>
        @endif
        <div class="lsms-card">
            <div class="lsms-card-header"><h5 class="lsms-card-title"><i class="bi bi-lightning-fill me-2" style="color:#d97706"></i>{{ $sw?'Vitendo vya Haraka':'Quick Actions' }}</h5></div>
            <div class="lsms-card-body">
                <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px">
                    <a href="{{ route('parent.child.results', $student) }}" style="display:flex;align-items:center;gap:10px;padding:14px;border-radius:12px;border:1px solid #e2e8f0;background:#f8fafc;text-decoration:none;color:#1e293b;transition:all .15s" onmouseover="this.style.borderColor='#7c3aed'" onmouseout="this.style.borderColor='#e2e8f0'">
                        <div style="width:40px;height:40px;border-radius:10px;background:#ede9fe;color:#5b21b6;display:flex;align-items:center;justify-content:center;font-size:18px"><i class="bi bi-clipboard2-check-fill"></i></div>
                        <div><div style="font-size:13px;font-weight:700">{{ $sw?'Matokeo':'Results' }}</div><div style="font-size:11px;color:#64748b">{{ $sw?'Ona matokeo yote':'View all results' }}</div></div>
                    </a>
                    <a href="{{ route('parent.child.attendance', $student) }}" style="display:flex;align-items:center;gap:10px;padding:14px;border-radius:12px;border:1px solid #e2e8f0;background:#f8fafc;text-decoration:none;color:#1e293b;transition:all .15s" onmouseover="this.style.borderColor='#16a34a'" onmouseout="this.style.borderColor='#e2e8f0'">
                        <div style="width:40px;height:40px;border-radius:10px;background:#dcfce7;color:#166534;display:flex;align-items:center;justify-content:center;font-size:18px"><i class="bi bi-calendar-check-fill"></i></div>
                        <div><div style="font-size:13px;font-weight:700">{{ $sw?'Mahudhurio':'Attendance' }}</div><div style="font-size:11px;color:#64748b">{{ $sw?'Angalia mahudhurio':'Check attendance' }}</div></div>
                    </a>
                    <a href="{{ route('parent.child.timetable', $student) }}" style="display:flex;align-items:center;gap:10px;padding:14px;border-radius:12px;border:1px solid #e2e8f0;background:#f8fafc;text-decoration:none;color:#1e293b;transition:all .15s" onmouseover="this.style.borderColor='#2563eb'" onmouseout="this.style.borderColor='#e2e8f0'">
                        <div style="width:40px;height:40px;border-radius:10px;background:#dbeafe;color:#1e40af;display:flex;align-items:center;justify-content:center;font-size:18px"><i class="bi bi-calendar3"></i></div>
                        <div><div style="font-size:13px;font-weight:700">{{ $sw?'Ratiba':'Timetable' }}</div><div style="font-size:11px;color:#64748b">{{ $sw?'Ona ratiba ya masomo':'View class schedule' }}</div></div>
                    </a>
                    <a href="{{ route('parent.child.assignments', $student) }}" style="display:flex;align-items:center;gap:10px;padding:14px;border-radius:12px;border:1px solid #e2e8f0;background:#f8fafc;text-decoration:none;color:#1e293b;transition:all .15s" onmouseover="this.style.borderColor='#d97706'" onmouseout="this.style.borderColor='#e2e8f0'">
                        <div style="width:40px;height:40px;border-radius:10px;background:#fef3c7;color:#92400e;display:flex;align-items:center;justify-content:center;font-size:18px"><i class="bi bi-journal-check"></i></div>
                        <div><div style="font-size:13px;font-weight:700">{{ $sw?'Kazi':'Assignments' }}</div><div style="font-size:11px;color:#64748b">{{ $sw?'Ona kazi za nyumbani':'View homework' }}</div></div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection