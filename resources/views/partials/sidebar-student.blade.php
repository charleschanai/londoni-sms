@php
    $sw             = app()->getLocale() === 'sw';
    $sidebarStudent = auth()->user()?->student;
    $sidebarExams   = \App\Models\Exam::where('is_published', true)->latest()->limit(5)->get();
    $sidebarLatestSum = $sidebarStudent
        ? \App\Models\ResultSummary::where('student_id', $sidebarStudent->id)->latest()->first()
        : null;

    // Safely get current exam ID
    $currentExamId = null;
    $examParam     = request()->route('exam');
    if ($examParam instanceof \App\Models\Exam) {
        $currentExamId = $examParam->id;
    } elseif (is_numeric($examParam)) {
        $currentExamId = (int) $examParam;
    }

    // Pending assignments count
    $pendingAssignments = 0;
    if ($sidebarStudent) {
        $teachers = \Illuminate\Support\Facades\DB::table('stream_subjects')
            ->where('stream_id', $sidebarStudent->current_stream_id)
            ->pluck('teacher_id')->unique()->toArray();
        foreach ($teachers as $tid) {
            foreach (session('teacher_assignments_'.$tid, []) as $a) {
                if ($a['stream_id'] == $sidebarStudent->current_stream_id
                    && !\Carbon\Carbon::parse($a['deadline'])->isPast()) {
                    $pendingAssignments++;
                }
            }
        }
    }

    // Today's timetable from DB (real)
    $todayPeriods = [];
    if ($sidebarStudent) {
        $todayPeriods = \App\Models\Timetable::where('stream_id', $sidebarStudent->current_stream_id)
            ->where('day', now()->format('l'))
            ->where('is_active', true)
            ->with(['subject','teacher'])
            ->orderBy('start_time')
            ->get();
    }

    // Notification count
    $newNotifications = $sidebarExams->count();
@endphp

<ul class="nav-list">

    {{-- DASHIBODI --}}
    <li class="nav-item {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
        <a href="{{ route('student.dashboard') }}" class="nav-link">
            <i class="bi bi-speedometer2"></i>
            <span>{{ $sw ? 'Dashibodi' : 'Dashboard' }}</span>
        </a>
    </li>

    {{-- TODAY MINI SCHEDULE --}}
    @if($todayPeriods && $todayPeriods->count())
    <li style="padding:6px 14px">
        <div style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:10px;padding:9px">
            <div style="font-size:10px;font-weight:700;color:#93c5fd;margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px">
                <i class="bi bi-calendar-day me-1"></i>{{ $sw ? 'Vipindi Leo' : "Today's Periods" }}
            </div>
            @foreach($todayPeriods->take(4) as $p)
            @php
                $nowMin = (int)now()->format('H')*60+(int)now()->format('i');
                [$sh,$sm] = explode(':', substr($p->start_time,0,5));
                [$eh,$em] = explode(':', substr($p->end_time,0,5));
                $sMin = intval($sh)*60+intval($sm);
                $eMin = intval($eh)*60+intval($em);
                $isNow = $nowMin>=$sMin && $nowMin<$eMin;
            @endphp
            <div style="display:flex;align-items:center;gap:6px;padding:3px 0;border-bottom:1px solid rgba(255,255,255,.05)">
                <div style="width:6px;height:6px;border-radius:50%;background:{{ $isNow?'#22c55e':'#475569' }};flex-shrink:0"></div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:11px;font-weight:700;color:{{ $isNow?'#bbf7d0':'#e2e8f0' }};white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        {{ $sw ? $p->subject->name_sw : $p->subject->name }}
                    </div>
                    <div style="font-size:9px;color:#64748b">
                        {{ substr($p->start_time,0,5) }} &bull; {{ $p->teacher?->name ?? '—' }}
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

    <li class="nav-item {{ request()->routeIs('student.timetable') ? 'active' : '' }}">
        <a href="{{ route('student.timetable') }}" class="nav-link">
            <i class="bi bi-calendar3"></i>
            <span>{{ $sw ? 'Ratiba Yangu' : 'My Timetable' }}</span>
            @if($todayPeriods && $todayPeriods->count())
            <span class="sd-badge-pill" style="background:#2563eb">{{ $todayPeriods->count() }}</span>
            @endif
        </a>
    </li>

    {{-- MATOKEO --}}
    <li class="nav-section">{{ $sw ? 'MATOKEO' : 'RESULTS' }}</li>

    <li class="nav-item {{ request()->routeIs('student.results') && !request()->routeIs('student.results.exam') ? 'active' : '' }}">
        <a href="{{ route('student.results') }}" class="nav-link">
            <i class="bi bi-clipboard2-check-fill"></i>
            <span>{{ $sw ? 'Matokeo Yangu' : 'My Results' }}</span>
        </a>
    </li>

    @foreach($sidebarExams as $exam)
    <li class="nav-item sd-sub {{ $currentExamId === $exam->id && request()->routeIs('student.results.exam') ? 'active' : '' }}">
        <a href="{{ route('student.results.exam', $exam->id) }}" class="nav-link sd-sub-link">
            <i class="bi bi-dot" style="font-size:20px;margin-right:-4px"></i>
            <span>{{ Str::limit($exam->local_name, 22) }}</span>
        </a>
    </li>
    @endforeach

    {{-- RIPOTI --}}
    <li class="nav-section">{{ $sw ? 'RIPOTI' : 'REPORTS' }}</li>

    @forelse($sidebarExams as $exam)
    <li class="nav-item sd-sub">
        <a href="{{ route('student.report-card', $exam->id) }}" class="nav-link sd-sub-link" target="_blank">
            <i class="bi bi-file-earmark-pdf" style="color:#ef4444;font-size:13px"></i>
            <span>{{ Str::limit($exam->local_name, 20) }}</span>
        </a>
    </li>
    @empty
    <li class="nav-item sd-sub">
        <span class="nav-link sd-sub-link" style="opacity:.5;cursor:default">
            <i class="bi bi-clock"></i>
            <span>{{ $sw ? 'Bado hakuna' : 'None yet' }}</span>
        </span>
    </li>
    @endforelse

    {{-- KAZI --}}
    <li class="nav-section">{{ $sw ? 'KAZI' : 'ASSIGNMENTS' }}</li>

    <li class="nav-item {{ request()->routeIs('student.assignments') ? 'active' : '' }}">
        <a href="{{ route('student.assignments') }}" class="nav-link">
            <i class="bi bi-journal-check"></i>
            <span>{{ $sw ? 'Kazi za Nyumbani' : 'Assignments' }}</span>
            @if($pendingAssignments > 0)
            <span class="sd-badge-pill">{{ $pendingAssignments }}</span>
            @endif
        </a>
    </li>

    {{-- MAHUDHURIO --}}
    <li class="nav-section">{{ $sw ? 'MAHUDHURIO' : 'ATTENDANCE' }}</li>

    <li class="nav-item {{ request()->routeIs('student.attendance') ? 'active' : '' }}">
        <a href="{{ route('student.attendance') }}" class="nav-link">
            <i class="bi bi-calendar-check-fill"></i>
            <span>{{ $sw ? 'Mahudhurio Yangu' : 'My Attendance' }}</span>
        </a>
    </li>

    {{-- MAFANIKIO --}}
    <li class="nav-section">{{ $sw ? 'MAFANIKIO' : 'ACHIEVEMENTS' }}</li>

    <li class="nav-item {{ request()->routeIs('student.achievements') ? 'active' : '' }}">
        <a href="{{ route('student.achievements') }}" class="nav-link">
            <i class="bi bi-trophy-fill"></i>
            <span>{{ $sw ? 'Mafanikio & Nafasi' : 'Achievements & Rank' }}</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('student.dashboard') }}#goals-section" class="nav-link">
            <i class="bi bi-bullseye"></i>
            <span>{{ $sw ? 'Malengo Yangu' : 'My Goals' }}</span>
        </a>
    </li>

    {{-- MAWASILIANO --}}
    <li class="nav-section">{{ $sw ? 'MAWASILIANO' : 'COMMUNICATION' }}</li>

    <li class="nav-item {{ request()->routeIs('student.notifications') ? 'active' : '' }}">
        <a href="{{ route('student.notifications') }}" class="nav-link">
            <i class="bi bi-bell-fill"></i>
            <span>{{ $sw ? 'Arifa' : 'Notifications' }}</span>
            @if($newNotifications > 0)
            <span class="sd-badge-pill">{{ $newNotifications }}</span>
            @endif
        </a>
    </li>

    {{-- AKAUNTI --}}
    <li class="nav-section">{{ $sw ? 'AKAUNTI' : 'ACCOUNT' }}</li>

    <li class="nav-item {{ request()->routeIs('student.profile') ? 'active' : '' }}">
        <a href="{{ route('student.profile') }}" class="nav-link">
            <i class="bi bi-person-circle"></i>
            <span>{{ $sw ? 'Wasifu Wangu' : 'My Profile' }}</span>
        </a>
    </li>

</ul>

{{-- Student mini info card --}}
@if($sidebarStudent)
<div class="sidebar-student-mini">
    <div class="ssm-avatar">
        {{ strtoupper(substr($sidebarStudent->first_name, 0, 1)) }}
    </div>
    <div class="ssm-info">
        <span class="ssm-adm">{{ $sidebarStudent->admission_number }}</span>
        <span class="ssm-class">{{ $sidebarStudent->stream?->full_name ?? '—' }}</span>
        @if($sidebarLatestSum)
        <span class="ssm-result">
            Div <strong style="color:#e2e8f0">{{ $sidebarLatestSum->division }}</strong>
            &bull; #<strong style="color:#e2e8f0">{{ $sidebarLatestSum->position ?? '—' }}</strong>
        </span>
        @endif
    </div>
</div>
@endif

<style>
.sd-sub .sd-sub-link{padding:5px 20px 5px 38px!important;font-size:12px!important;color:#64748b!important;display:flex;align-items:center;gap:6px}
.sd-sub .sd-sub-link:hover{color:#cbd5e1!important;background:rgba(255,255,255,.04)!important}
.sd-sub.active .sd-sub-link{color:#93c5fd!important}
.sd-badge-pill{margin-left:auto;background:#ef4444;color:#fff;font-size:10px;font-weight:800;padding:1px 7px;border-radius:10px;min-width:18px;text-align:center}
.sidebar-student-mini{margin:10px 14px 4px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:10px;padding:10px 12px;display:flex;align-items:center;gap:10px}
.ssm-avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#1e40af,#3b82f6);color:#fff;font-size:14px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.ssm-info{display:flex;flex-direction:column;gap:2px;overflow:hidden}
.ssm-adm{font-size:11px;font-weight:700;color:#93c5fd;white-space:nowrap}
.ssm-class{font-size:10px;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ssm-result{font-size:10px;color:#94a3b8}
</style>