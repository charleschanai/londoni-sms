@php
    $sw       = app()->getLocale() === 'sw';
    $parent   = auth()->user();
    $children = $parent?->children()->with(['stream.schoolClass'])->get() ?? collect();

    // Selected child from URL or first child
    $selectedChildId = request()->get('child_id',
        request()->route('student')?->id ??
        $children->first()?->id
    );
    $sidebarChild = $children->firstWhere('id', $selectedChildId) ?? $children->first();

    // Latest summary for selected child
    $sidebarSummary = $sidebarChild
        ? \App\Models\ResultSummary::where('student_id', $sidebarChild->id)->latest()->first()
        : null;

    // Counts
    $publishedExams     = \App\Models\Exam::where('is_published', true)->count();
    $unreadNotifications= $publishedExams; // simplified
@endphp

<ul class="nav-list">

    {{-- DASHIBODI --}}
    <li class="nav-item {{ request()->routeIs('parent.dashboard') ? 'active' : '' }}">
        <a href="{{ route('parent.dashboard', $sidebarChild ? ['child_id'=>$sidebarChild->id] : []) }}" class="nav-link">
            <i class="bi bi-speedometer2"></i>
            <span>{{ $sw ? 'Dashibodi' : 'Dashboard' }}</span>
        </a>
    </li>

    {{-- WATOTO (if more than one) --}}
    @if($children->count() > 1)
    <li class="nav-section">{{ $sw ? 'WATOTO WANGU' : 'MY CHILDREN' }}</li>
    @foreach($children as $c)
    <li class="nav-item {{ $sidebarChild?->id === $c->id && request()->routeIs('parent.dashboard') ? 'active' : '' }}">
        <a href="{{ route('parent.dashboard', ['child_id'=>$c->id]) }}" class="nav-link" style="padding-left:24px">
            <div style="width:22px;height:22px;border-radius:50%;background:{{ $c->gender==='female'?'#ec4899':'#3b82f6' }};color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;flex-shrink:0">{{ strtoupper(substr($c->first_name,0,1)) }}</div>
            <span style="font-size:12px">{{ $c->first_name }} — {{ $c->stream?->full_name ?? '—' }}</span>
        </a>
    </li>
    @endforeach
    @endif

    {{-- MATOKEO --}}
    @if($sidebarChild)
    <li class="nav-section">{{ $sw ? 'MATOKEO' : 'RESULTS' }}</li>

    <li class="nav-item {{ request()->routeIs('parent.child.results') ? 'active' : '' }}">
        <a href="{{ route('parent.child.results', $sidebarChild) }}" class="nav-link">
            <i class="bi bi-clipboard2-check-fill"></i>
            <span>{{ $sw ? 'Matokeo Yote' : 'All Results' }}</span>
        </a>
    </li>

    @php $sidebarExams = \App\Models\Exam::where('is_published', true)->latest()->limit(4)->get(); @endphp
    @foreach($sidebarExams as $exam)
    @php
        $examParam = request()->route('exam');
        $currentExamId = $examParam instanceof \App\Models\Exam ? $examParam->id : (is_numeric($examParam) ? (int)$examParam : null);
    @endphp
    <li class="nav-item pd-sub {{ $currentExamId === $exam->id ? 'active' : '' }}">
        <a href="{{ route('parent.child.results.exam', [$sidebarChild, $exam]) }}" class="nav-link pd-sub-link">
            <i class="bi bi-dot" style="font-size:20px;margin-right:-4px"></i>
            <span>{{ Str::limit($exam->local_name, 22) }}</span>
        </a>
    </li>
    @endforeach

    {{-- RIPOTI --}}
    <li class="nav-section">{{ $sw ? 'RIPOTI' : 'REPORTS' }}</li>

    @foreach($sidebarExams as $exam)
    <li class="nav-item pd-sub">
        <a href="{{ route('parent.child.report-card', [$sidebarChild, $exam]) }}" class="nav-link pd-sub-link" target="_blank">
            <i class="bi bi-file-earmark-pdf" style="color:#ef4444;font-size:13px"></i>
            <span>{{ Str::limit($exam->local_name, 20) }}</span>
        </a>
    </li>
    @endforeach

    {{-- UFUATILIAJI --}}
    <li class="nav-section">{{ $sw ? 'UFUATILIAJI' : 'MONITORING' }}</li>

    <li class="nav-item {{ request()->routeIs('parent.child.attendance') ? 'active' : '' }}">
        <a href="{{ route('parent.child.attendance', $sidebarChild) }}" class="nav-link">
            <i class="bi bi-calendar-check-fill"></i>
            <span>{{ $sw ? 'Mahudhurio' : 'Attendance' }}</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('parent.child.assignments') ? 'active' : '' }}">
        <a href="{{ route('parent.child.assignments', $sidebarChild) }}" class="nav-link">
            <i class="bi bi-journal-check"></i>
            <span>{{ $sw ? 'Kazi za Nyumbani' : 'Assignments' }}</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('parent.child.timetable') ? 'active' : '' }}">
        <a href="{{ route('parent.child.timetable', $sidebarChild) }}" class="nav-link">
            <i class="bi bi-calendar3"></i>
            <span>{{ $sw ? 'Ratiba ya Masomo' : 'Timetable' }}</span>
        </a>
    </li>

    {{-- WASIFU --}}
    <li class="nav-section">{{ $sw ? 'WASIFU' : 'PROFILE' }}</li>

    <li class="nav-item {{ request()->routeIs('parent.child.profile') ? 'active' : '' }}">
        <a href="{{ route('parent.child.profile', $sidebarChild) }}" class="nav-link">
            <i class="bi bi-person-circle"></i>
            <span>{{ $sw ? 'Wasifu wa Mtoto' : 'Child Profile' }}</span>
        </a>
    </li>
    @endif

    {{-- MAWASILIANO --}}
    <li class="nav-section">{{ $sw ? 'MAWASILIANO' : 'COMMUNICATION' }}</li>

    <li class="nav-item {{ request()->routeIs('parent.notifications') ? 'active' : '' }}">
        <a href="{{ route('parent.notifications') }}" class="nav-link">
            <i class="bi bi-bell-fill"></i>
            <span>{{ $sw ? 'Arifa' : 'Notifications' }}</span>
            @if($unreadNotifications > 0)
            <span class="pd-badge-pill">{{ $unreadNotifications }}</span>
            @endif
        </a>
    </li>

</ul>

{{-- Child mini card at bottom --}}
@if($sidebarChild)
<div class="sidebar-student-mini">
    <div class="ssm-avatar" style="background:{{ $sidebarChild->gender==='female'?'linear-gradient(135deg,#9d174d,#ec4899)':'linear-gradient(135deg,#1e40af,#3b82f6)' }}">
        {{ strtoupper(substr($sidebarChild->first_name,0,1)) }}
    </div>
    <div class="ssm-info">
        <span class="ssm-adm" style="color:#c4b5fd">{{ $sidebarChild->admission_number }}</span>
        <span class="ssm-class">{{ $sidebarChild->stream?->full_name ?? '—' }}</span>
        @if($sidebarSummary)
        <span class="ssm-result">
            Div <strong style="color:#e2e8f0">{{ $sidebarSummary->division }}</strong>
            &bull; #<strong style="color:#e2e8f0">{{ $sidebarSummary->position ?? '—' }}</strong>
        </span>
        @endif
    </div>
</div>
@endif

<style>
.pd-sub .pd-sub-link {
    padding: 5px 20px 5px 38px !important;
    font-size: 12px !important;
    color: #64748b !important;
    display: flex; align-items: center; gap: 6px;
}
.pd-sub .pd-sub-link:hover { color: #cbd5e1 !important; background: rgba(255,255,255,.04) !important; }
.pd-sub.active .pd-sub-link { color: #c4b5fd !important; }
.pd-badge-pill {
    margin-left: auto;
    background: #ef4444; color: #fff;
    font-size: 10px; font-weight: 800;
    padding: 1px 7px; border-radius: 10px;
    min-width: 18px; text-align: center;
}
.sidebar-student-mini {
    margin: 10px 14px 4px;
    background: rgba(255,255,255,.05);
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 10px; padding: 10px 12px;
    display: flex; align-items: center; gap: 10px;
}
.ssm-avatar {
    width: 36px; height: 36px; border-radius: 50%;
    color: #fff; font-size: 14px; font-weight: 800;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.ssm-info { display: flex; flex-direction: column; gap: 2px; overflow: hidden; }
.ssm-adm   { font-size: 11px; font-weight: 700; white-space: nowrap; }
.ssm-class { font-size: 10px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.ssm-result { font-size: 10px; color: #94a3b8; }
</style>