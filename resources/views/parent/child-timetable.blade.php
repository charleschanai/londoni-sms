@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ratiba ya Mtoto' : "Child's Timetable")
@section('page-title', ($student->first_name ?? '') . ' — ' . (app()->getLocale() === 'sw' ? 'Ratiba ya Masomo' : 'Class Timetable'))

@section('content')
@php $sw = app()->getLocale() === 'sw'; $today = now()->format('l'); $nowMin = (int)now()->format('H')*60+(int)now()->format('i');
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday'];
$daysSw = ['Monday'=>'Jumatatu','Tuesday'=>'Jumanne','Wednesday'=>'Jumatano','Thursday'=>'Alhamisi','Friday'=>'Ijumaa']; @endphp

<div class="d-flex justify-content-between mb-4">
    <a href="{{ route('parent.dashboard', ['child_id'=>$student->id]) }}" class="btn-lsms-outline">
        <i class="bi bi-arrow-left me-1"></i>{{ $sw ? 'Rudi' : 'Back' }}
    </a>
    <button onclick="window.print()" class="btn-lsms-outline"><i class="bi bi-printer-fill me-2"></i>{{ $sw?'Chapisha':'Print' }}</button>
</div>

@if(!empty($timetable))
<div class="lsms-card mb-4">
    <div style="display:flex;gap:4px;overflow-x:auto;padding:14px 14px 0;border-bottom:1px solid #e2e8f0;flex-wrap:wrap">
        @foreach($days as $day)
        @if(isset($timetable[$day]))
        <button onclick="showDay('{{ $day }}')" style="padding:7px 16px;border-radius:8px 8px 0 0;font-size:12px;font-weight:700;cursor:pointer;border:1px solid transparent;border-bottom:none;background:transparent;font-family:inherit;color:{{ $day===$today?'#7c3aed':'#64748b' }}" id="tab-{{ $day }}" class="{{ $day===$today?'active-tab':'' }}">
            {{ $sw?($daysSw[$day]??$day):$day }}
            @if($day===$today)<span style="background:#7c3aed;color:#fff;font-size:9px;padding:1px 5px;border-radius:4px;margin-left:4px">{{ $sw?'Leo':'Today' }}</span>@endif
        </button>
        @endif
        @endforeach
    </div>
    <div style="padding:18px">
        @foreach($days as $day)
        @if(isset($timetable[$day]))
        <div id="day-{{ $day }}" style="display:{{ $day===$today?'block':'none' }}">
            @foreach($timetable[$day] as $p)
            @php [$sh,$sm]=explode(':',$p['start']); [$eh,$em]=explode(':',$p['end']); $sMin=intval($sh)*60+intval($sm); $eMin=intval($eh)*60+intval($em); $isCurrent=$day===$today&&$nowMin>=$sMin&&$nowMin<$eMin; $isPast=$day===$today&&$nowMin>=$eMin; @endphp
            <div style="display:flex;align-items:center;gap:14px;padding:12px;border-radius:10px;margin-bottom:8px;border:1px solid {{ $isCurrent?'#ddd6fe':'#e2e8f0' }};background:{{ $isCurrent?'#faf5ff':'#f8fafc' }};{{ $isPast?'opacity:.55;':'' }}">
                <div style="font-family:monospace;font-size:12px;font-weight:700;color:#475569;min-width:110px">{{ $p['start'] }} – {{ $p['end'] }}</div>
                <div style="flex:1">
                    <div style="font-size:14px;font-weight:700">{{ $p['subject'] }}</div>
                    <div style="font-size:11px;color:#64748b"><i class="bi bi-person me-1"></i>{{ $p['teacher'] }}</div>
                </div>
                @if($isCurrent)<span style="background:#7c3aed;color:#fff;font-size:10px;font-weight:800;padding:3px 10px;border-radius:8px">{{ $sw?'Sasa':'NOW' }}</span>@endif
            </div>
            @endforeach
        </div>
        @endif
        @endforeach
    </div>
</div>
<div class="lsms-card">
    <div class="lsms-card-header"><h5 class="lsms-card-title"><i class="bi bi-grid-3x3-gap-fill me-2"></i>{{ $sw?'Muhtasari wa Wiki':'Weekly Overview' }}</h5></div>
    <div class="lsms-card-body">
        <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:10px">
            @foreach($days as $day)
            @if(isset($timetable[$day]))
            <div style="background:#f8fafc;border-radius:10px;padding:10px;border:1px solid {{ $day===$today?'#7c3aed':'#e2e8f0' }}">
                <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.5px;color:{{ $day===$today?'#7c3aed':'#475569' }};padding-bottom:6px;margin-bottom:8px;border-bottom:2px solid {{ $day===$today?'#7c3aed':'#e2e8f0' }}">{{ $sw?($daysSw[$day]??$day):$day }}</div>
                @foreach($timetable[$day] as $p)<div style="background:#fff;border-radius:6px;padding:6px;margin-bottom:4px;border:1px solid #e2e8f0;font-size:10px"><div style="font-weight:700;color:#1e293b">{{ Str::limit($p['subject'],16) }}</div><div style="color:#94a3b8;font-family:monospace">{{ $p['start'] }}</div></div>@endforeach
            </div>
            @endif
            @endforeach
        </div>
    </div>
</div>
@else
<div class="lsms-card"><div class="lsms-card-body text-center py-5 text-muted"><i class="bi bi-calendar3" style="font-size:3rem;opacity:.3"></i><p class="mt-3">{{ $sw?'Ratiba haijapatikana.':'No timetable available.' }}</p></div></div>
@endif
@endsection
@push('scripts')
<script>
function showDay(day) {
    document.querySelectorAll('[id^="day-"]').forEach(p => p.style.display = 'none');
    document.querySelectorAll('[id^="tab-"]').forEach(b => { b.style.background=''; b.style.borderColor='transparent'; b.style.color='#64748b'; });
    const p = document.getElementById('day-' + day);
    if (p) p.style.display = 'block';
    const t = document.getElementById('tab-' + day);
    if (t) { t.style.background='#fff'; t.style.borderColor='#e2e8f0'; t.style.color='#7c3aed'; t.style.marginBottom='-1px'; }
}
// Init active tab
document.addEventListener('DOMContentLoaded', () => {
    const today = '{{ $today }}';
    showDay(today !== '' ? today : 'Monday');
});
</script>
@endpush