@php
    $sw         = app()->getLocale() === 'sw';
    $teacherId  = auth()->id();
    $sideTeacher= auth()->user()?->teacher;

    // Pending exams count
    $pendingExamsCount = \App\Models\Exam::where('is_published', false)->count();

    // Active assignments this teacher created
    $myAssignmentsAll = session('teacher_assignments_' . $teacherId, []);
    $activeCount      = collect($myAssignmentsAll)->filter(
        fn($a) => !\Carbon\Carbon::parse($a['deadline'])->isPast()
    )->count();

    // Today's periods from DB
    $todayPeriods = \App\Models\Timetable::where('teacher_id', $teacherId)
        ->where('day', now()->format('l'))
        ->where('is_active', true)
        ->with(['subject','stream.schoolClass'])
        ->orderBy('start_time')
        ->get();
@endphp

<ul class="nav-list">

    {{-- DASHIBODI --}}
    <li class="nav-item {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
        <a href="{{ route('teacher.dashboard') }}" class="nav-link">
            <i class="bi bi-speedometer2"></i>
            <span>{{ $sw ? 'Dashibodi' : 'Dashboard' }}</span>
        </a>
    </li>

    {{-- TODAY'S MINI SCHEDULE (if any) --}}
    @if($todayPeriods->count())
    <li style="padding:8px 14px">
        <div style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:10px;padding:10px">
            <div style="font-size:10px;font-weight:700;color:#6ee7b7;margin-bottom:8px;text-transform:uppercase;letter-spacing:.5px">
                <i class="bi bi-calendar-day me-1"></i>{{ $sw ? 'Leo' : 'Today' }}
            </div>
            @foreach($todayPeriods->take(4) as $p)
            @php
                $nowMin = (int)now()->format('H')*60+(int)now()->format('i');
                [$sh,$sm] = explode(':', substr($p->start_time,0,5));
                [$eh,$em] = explode(':', substr($p->end_time,0,5));
                $sMin = intval($sh)*60+intval($sm); $eMin = intval($eh)*60+intval($em);
                $isNow = $nowMin>=$sMin && $nowMin<$eMin;
            @endphp
            <div style="display:flex;align-items:center;gap:6px;padding:4px 0;border-bottom:1px solid rgba(255,255,255,.06)">
                <div style="width:6px;height:6px;border-radius:50%;background:{{ $isNow?'#22c55e':'#475569' }};flex-shrink:0"></div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:11px;font-weight:700;color:{{ $isNow?'#bbf7d0':'#e2e8f0' }};white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        {{ $sw ? $p->subject->name_sw : $p->subject->name }}
                    </div>
                    <div style="font-size:9px;color:#64748b">
                        {{ $p->stream?->full_name ?? '—' }} &bull; {{ substr($p->start_time,0,5) }}
                    </div>
                </div>
                @if($isNow)<span style="font-size:8px;background:#22c55e;color:#fff;padding:1px 5px;border-radius:4px;flex-shrink:0">NOW</span>@endif
            </div>
            @endforeach
            @if($todayPeriods->count() > 4)
            <div style="font-size:10px;color:#64748b;margin-top:4px;text-align:center">+{{ $todayPeriods->count()-4 }} {{ $sw?'zaidi':'more' }}</div>
            @endif
        </div>
    </li>
    @endif

    {{-- RATIBA --}}
    <li class="nav-section">{{ $sw ? 'RATIBA' : 'TIMETABLE' }}</li>

    <li class="nav-item {{ request()->routeIs('teacher.timetable') ? 'active' : '' }}">
        <a href="{{ route('teacher.timetable') }}" class="nav-link">
            <i class="bi bi-calendar3"></i>
            <span>{{ $sw ? 'Ratiba Yangu' : 'My Timetable' }}</span>
            @if($todayPeriods->count())
            <span class="sidebar-badge-pill" style="background:#16a34a">{{ $todayPeriods->count() }}</span>
            @endif
        </a>
    </li>

    {{-- MATOKEO --}}
    <li class="nav-section">{{ $sw ? 'MATOKEO' : 'RESULTS' }}</li>

    <li class="nav-item {{ request()->routeIs('teacher.results.index') ? 'active' : '' }}">
        <a href="{{ route('teacher.results.index') }}" class="nav-link">
            <i class="bi bi-pencil-square"></i>
            <span>{{ $sw ? 'Ingiza Alama' : 'Enter Marks' }}</span>
            @if($pendingExamsCount > 0)
            <span class="sidebar-badge-pill">{{ $pendingExamsCount }}</span>
            @endif
        </a>
    </li>

    {{-- WANAFUNZI --}}
    <li class="nav-section">{{ $sw ? 'WANAFUNZI' : 'STUDENTS' }}</li>

    <li class="nav-item {{ request()->routeIs('teacher.students*') ? 'active' : '' }}">
        <a href="{{ route('teacher.students') }}" class="nav-link">
            <i class="bi bi-people-fill"></i>
            <span>{{ $sw ? 'Wanafunzi Wangu' : 'My Students' }}</span>
        </a>
    </li>

    {{-- UCHAMBUZI --}}
    <li class="nav-section">{{ $sw ? 'UCHAMBUZI' : 'ANALYSIS' }}</li>

    <li class="nav-item {{ request()->routeIs('teacher.performance') ? 'active' : '' }}">
        <a href="{{ route('teacher.performance') }}" class="nav-link">
            <i class="bi bi-graph-up-arrow"></i>
            <span>{{ $sw ? 'Matokeo ya Darasa' : 'Class Performance' }}</span>
        </a>
    </li>

    {{-- KAZI --}}
    <li class="nav-section">{{ $sw ? 'KAZI' : 'ASSIGNMENTS' }}</li>

    <li class="nav-item {{ request()->routeIs('teacher.assignments.index') ? 'active' : '' }}">
        <a href="{{ route('teacher.assignments.index') }}" class="nav-link">
            <i class="bi bi-journal-check"></i>
            <span>{{ $sw ? 'Kazi za Nyumbani' : 'Assignments' }}</span>
            @if($activeCount > 0)
            <span class="sidebar-badge-pill">{{ $activeCount }}</span>
            @endif
        </a>
    </li>

    <li class="nav-item teacher-sub {{ request()->routeIs('teacher.assignments.create') ? 'active' : '' }}">
        <a href="{{ route('teacher.assignments.create') }}" class="nav-link teacher-sub-link">
            <i class="bi bi-plus-circle" style="font-size:12px"></i>
            <span>{{ $sw ? 'Unda Kazi Mpya' : 'New Assignment' }}</span>
        </a>
    </li>

    {{-- MAHUDHURIO --}}
    <li class="nav-section">{{ $sw ? 'MAHUDHURIO' : 'ATTENDANCE' }}</li>

    <li class="nav-item {{ request()->routeIs('teacher.attendance.index') ? 'active' : '' }}">
        <a href="{{ route('teacher.attendance.index') }}" class="nav-link">
            <i class="bi bi-calendar-check-fill"></i>
            <span>{{ $sw ? 'Chukua Mahudhurio' : 'Take Attendance' }}</span>
        </a>
    </li>

    <li class="nav-item teacher-sub {{ request()->routeIs('teacher.attendance.report') ? 'active' : '' }}">
        <a href="{{ route('teacher.attendance.report') }}" class="nav-link teacher-sub-link">
            <i class="bi bi-bar-chart-fill" style="font-size:12px"></i>
            <span>{{ $sw ? 'Ripoti ya Mahudhurio' : 'Attendance Report' }}</span>
        </a>
    </li>

    {{-- MAWASILIANO --}}
    <li class="nav-section">{{ $sw ? 'MAWASILIANO' : 'COMMUNICATION' }}</li>

    <li class="nav-item {{ request()->routeIs('teacher.announcements.*') ? 'active' : '' }}">
        <a href="{{ route('teacher.announcements.index') }}" class="nav-link">
            <i class="bi bi-megaphone-fill"></i>
            <span>{{ $sw ? 'Matangazo' : 'Announcements' }}</span>
        </a>
    </li>

    {{-- AKAUNTI --}}
    <li class="nav-section">{{ $sw ? 'AKAUNTI' : 'ACCOUNT' }}</li>

    <li class="nav-item {{ request()->routeIs('teacher.profile') ? 'active' : '' }}">
        <a href="{{ route('teacher.profile') }}" class="nav-link">
            <i class="bi bi-person-circle"></i>
            <span>{{ $sw ? 'Wasifu Wangu' : 'My Profile' }}</span>
        </a>
    </li>

</ul>

{{-- Teacher mini info card --}}
<div class="sidebar-student-mini">
    <div class="ssm-avatar" style="background:linear-gradient(135deg,#064e3b,#047857)">
        {{ strtoupper(substr($sideTeacher?->first_name ?? auth()->user()->name, 0, 1)) }}
    </div>
    <div class="ssm-info">
        <span class="ssm-adm" style="color:#6ee7b7">{{ $sideTeacher?->employee_id ?? 'Teacher' }}</span>
        <span class="ssm-class">{{ $sideTeacher?->qualification ?? $sw?'Mwalimu':'Teacher' }}</span>
        <span class="ssm-result">
            <i class="bi bi-circle-fill me-1" style="font-size:7px;color:#22c55e"></i>
            <span style="color:#94a3b8">{{ $sw ? 'Mtandaoni' : 'Online' }}</span>
        </span>
    </div>
</div>

<style>
.sidebar-badge-pill{margin-left:auto;background:#ef4444;color:#fff;font-size:10px;font-weight:800;padding:1px 7px;border-radius:10px;min-width:18px;text-align:center}
.teacher-sub .teacher-sub-link{padding:5px 20px 5px 36px!important;font-size:12px!important;color:#64748b!important;display:flex;align-items:center;gap:7px}
.teacher-sub .teacher-sub-link:hover{color:#cbd5e1!important;background:rgba(255,255,255,.04)!important}
.teacher-sub.active .teacher-sub-link{color:#6ee7b7!important}
.sidebar-student-mini{margin:10px 14px 4px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:10px;padding:10px 12px;display:flex;align-items:center;gap:10px}
.ssm-avatar{width:36px;height:36px;border-radius:50%;color:#fff;font-size:14px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.ssm-info{display:flex;flex-direction:column;gap:2px;overflow:hidden}
.ssm-adm{font-size:11px;font-weight:700;white-space:nowrap}
.ssm-class{font-size:10px;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ssm-result{font-size:10px}
</style>