@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Mafanikio Yangu' : 'My Achievements')
@section('page-title', app()->getLocale() === 'sw' ? 'Mafanikio na Tuzo' : 'Achievements & Ranking')

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

<div class="row g-4">

    {{-- Badges --}}
    <div class="col-12">
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-patch-check-fill me-2" style="color:#f59e0b"></i>
                    {{ $sw ? 'Tuzo Zako' : 'Your Badges' }}
                </h5>
                <span class="lsms-badge lsms-badge-orange">{{ count($badges) }} {{ $sw ? 'tuzo' : 'badges' }}</span>
            </div>
            <div class="lsms-card-body">
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:14px">
                    @foreach($badges as $badge)
                    <div style="border-radius:14px;border:1px solid #e2e8f0;padding:18px;text-align:center;background:#f8fafc;transition:all .2s" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 20px rgba(0,0,0,.1)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
                        <div style="font-size:36px;margin-bottom:10px">{{ $badge['icon'] }}</div>
                        <div style="font-size:13px;font-weight:800;color:#1e293b;margin-bottom:4px">{{ $badge['title'] }}</div>
                        <div style="font-size:11px;color:#64748b">{{ $badge['desc'] }}</div>
                        <div style="width:36px;height:4px;border-radius:2px;background:{{ $badge['color'] }};margin:10px auto 0"></div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Performance History --}}
    <div class="col-lg-7">
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-graph-up-arrow me-2" style="color:#2563eb"></i>
                    {{ $sw ? 'Historia ya Matokeo' : 'Performance History' }}
                </h5>
            </div>
            <div class="lsms-card-body p-0">
                @forelse($summaries->sortByDesc('id') as $sum)
                <div style="display:flex;align-items:center;gap:14px;padding:12px 18px;border-bottom:1px solid #f1f5f9;flex-wrap:wrap">
                    <div style="width:36px;height:36px;border-radius:50%;background:{{ $sum->division==='I'?'#fef3c7':($sum->division==='II'?'#dbeafe':'#f1f5f9') }};display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:800;flex-shrink:0;color:{{ $sum->division==='I'?'#92400e':($sum->division==='II'?'#1e40af':'#475569') }}">
                        {{ $sum->division }}
                    </div>
                    <div style="flex:1;min-width:140px">
                        <div style="font-size:13px;font-weight:700">{{ $sum->exam->local_name }}</div>
                        <div style="font-size:11px;color:#64748b">{{ $sum->exam->term->name ?? '' }}</div>
                    </div>
                    <div style="text-align:center;min-width:60px">
                        <div style="font-size:18px;font-weight:800;color:#1e3a8a">{{ number_format($sum->average_marks,1) }}%</div>
                        <div style="font-size:10px;color:#64748b">{{ $sw ? 'Wastani' : 'Average' }}</div>
                    </div>
                    <div style="text-align:center;min-width:50px">
                        <div style="font-size:16px;font-weight:800">{{ $sum->position ?? '—' }}</div>
                        <div style="font-size:10px;color:#64748b">{{ $sw ? 'Nafasi' : 'Position' }}</div>
                    </div>
                    <a href="{{ route('student.results.exam', $sum->exam_id) }}" class="btn-sm-lsms">
                        <i class="bi bi-eye"></i>
                    </a>
                </div>
                @empty
                <div class="empty-state py-4"><i class="bi bi-clipboard2"></i><p>{{ $sw ? 'Bado hakuna matokeo.' : 'No results yet.' }}</p></div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Class Ranking --}}
    <div class="col-lg-5">
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-list-ol me-2" style="color:#f59e0b"></i>
                    {{ $sw ? 'Nafasi za Darasa' : 'Class Rankings' }}
                </h5>
                @if($latestSummary)
                <span class="lsms-badge lsms-badge-blue" style="font-size:10px">{{ $latestSummary->exam->local_name }}</span>
                @endif
            </div>
            <div class="lsms-card-body p-0">
                @forelse($top10 as $rank)
                @php $isMe = $rank->student_id === $student->id; @endphp
                <div style="display:flex;align-items:center;gap:10px;padding:10px 16px;border-bottom:1px solid #f1f5f9;{{ $isMe ? 'background:#eff6ff;border-left:3px solid #2563eb;' : '' }}">
                    <div style="width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:{{ $rank->position<=3?'16':'12' }}px;flex-shrink:0;background:{{ $rank->position===1?'#fef3c7':($rank->position===2?'#f1f5f9':($rank->position===3?'#fde8d8':'#f8fafc')) }}">
                        {{ $rank->position<=3 ? ['1'=>'🥇','2'=>'🥈','3'=>'🥉'][$rank->position] : $rank->position }}
                    </div>
                    <div style="flex:1;font-size:13px;font-weight:600">
                        {{ $rank->student->full_name }}
                        @if($isMe)<span class="lsms-badge lsms-badge-blue ms-1" style="font-size:9px;padding:1px 6px">{{ $sw?'Wewe':'You' }}</span>@endif
                    </div>
                    <div style="font-size:13px;font-weight:700;color:#2563eb">{{ number_format($rank->average_marks,1) }}%</div>
                    <span class="div-badge div-{{ $rank->division }}" style="font-size:10px;padding:1px 7px">{{ $rank->division }}</span>
                </div>
                @empty
                <div class="empty-state py-4"><i class="bi bi-list-ol"></i><p>{{ $sw ? 'Bado hakuna matokeo.' : 'No results yet.' }}</p></div>
                @endforelse
            </div>
        </div>

        {{-- My current position highlight --}}
        @if($latestSummary)
        <div class="lsms-card mt-4" style="background:linear-gradient(135deg,#1e3a8a,#2563eb);color:#fff">
            <div class="lsms-card-body text-center">
                <div style="font-size:12px;font-weight:600;opacity:.8;margin-bottom:8px">
                    {{ $sw ? 'Nafasi Yako Sasa' : 'Your Current Standing' }}
                </div>
                <div style="font-size:42px;font-weight:800;line-height:1">
                    #{{ $latestSummary->position ?? '—' }}
                </div>
                <div style="font-size:13px;opacity:.85;margin:6px 0">
                    {{ $sw ? 'Kati ya' : 'Out of' }} {{ $streamTotal }} {{ $sw ? 'wanafunzi' : 'students' }}
                </div>
                <div style="display:flex;justify-content:center;gap:20px;margin-top:12px">
                    <div>
                        <div style="font-size:20px;font-weight:800">{{ number_format($latestSummary->average_marks,1) }}%</div>
                        <div style="font-size:10px;opacity:.7">{{ $sw ? 'Wastani' : 'Average' }}</div>
                    </div>
                    <div>
                        <div style="font-size:20px;font-weight:800">Div {{ $latestSummary->division }}</div>
                        <div style="font-size:10px;opacity:.7">Division</div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection