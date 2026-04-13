@php
    $sw = app()->getLocale() === 'sw';
    $pendingExams    = \App\Models\Exam::where('is_published', false)->count();
    $totalStudents   = \App\Models\Student::where('is_active', true)->count();
    $totalTeachers   = \App\Models\Teacher::where('is_active', true)->count();
    $recentActivity  = count(array_slice(session('activity_log', []), 0, 5));
@endphp

<ul class="nav-list">

    {{-- DASHIBODI --}}
    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a href="{{ route('admin.dashboard') }}" class="nav-link">
            <i class="bi bi-speedometer2"></i>
            <span>{{ $sw ? 'Dashibodi' : 'Dashboard' }}</span>
        </a>
    </li>

    {{-- WATUMIAJI --}}
    <li class="nav-section">{{ $sw ? 'WATUMIAJI' : 'USERS' }}</li>

    <li class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <a href="{{ route('admin.users.index') }}" class="nav-link">
            <i class="bi bi-people-fill"></i>
            <span>{{ $sw ? 'Watumiaji Wote' : 'All Users' }}</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
        <a href="{{ route('admin.students.index') }}" class="nav-link">
            <i class="bi bi-person-badge-fill"></i>
            <span>{{ $sw ? 'Wanafunzi' : 'Students' }}</span>
            <span class="sidebar-stat-pill">{{ $totalStudents }}</span>
        </a>
    </li>

    <li class="nav-item ad-sub">
        <a href="{{ route('admin.users.create-student') }}" class="nav-link ad-sub-link">
            <i class="bi bi-person-plus" style="font-size:13px"></i>
            <span>{{ $sw ? 'Ongeza Mwanafunzi' : 'Add Student' }}</span>
        </a>
    </li>

    <li class="nav-item ad-sub">
        <a href="{{ route('admin.users.create-teacher') }}" class="nav-link ad-sub-link">
            <i class="bi bi-person-workspace" style="font-size:13px"></i>
            <span>{{ $sw ? 'Ongeza Mwalimu' : 'Add Teacher' }}</span>
            <span class="sidebar-stat-pill" style="background:#16a34a">{{ $totalTeachers }}</span>
        </a>
    </li>

    <li class="nav-item ad-sub">
        <a href="{{ route('admin.users.create-parent') }}" class="nav-link ad-sub-link">
            <i class="bi bi-person-hearts" style="font-size:13px"></i>
            <span>{{ $sw ? 'Ongeza Mzazi' : 'Add Parent' }}</span>
        </a>
    </li>

    {{-- MASOMO / ACADEMICS --}}
    <li class="nav-section">{{ $sw ? 'TAALUMA' : 'ACADEMICS' }}</li>

    <li class="nav-item {{ request()->routeIs('admin.streams.*') ? 'active' : '' }}">
        <a href="{{ route('admin.streams.index') }}" class="nav-link">
            <i class="bi bi-diagram-3-fill"></i>
            <span>{{ $sw ? 'Madarasa & Mikondo' : 'Classes & Streams' }}</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}">
        <a href="{{ route('admin.subjects.index') }}" class="nav-link">
            <i class="bi bi-book-fill"></i>
            <span>{{ $sw ? 'Masomo' : 'Subjects' }}</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.academic-years.*') ? 'active' : '' }}">
        <a href="{{ route('admin.academic-years.index') }}" class="nav-link">
            <i class="bi bi-calendar2-range-fill"></i>
            <span>{{ $sw ? 'Miaka ya Masomo' : 'Academic Years' }}</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.terms.*') ? 'active' : '' }}">
        <a href="{{ route('admin.terms.index') }}" class="nav-link">
            <i class="bi bi-calendar3"></i>
            <span>{{ $sw ? 'Mihula' : 'Terms' }}</span>
        </a>
    </li>

    {{-- MITIHANI & MATOKEO --}}
    <li class="nav-section">{{ $sw ? 'MATOKEO' : 'RESULTS' }}</li>

    <li class="nav-item {{ request()->routeIs('admin.exams.*') ? 'active' : '' }}">
        <a href="{{ route('admin.exams.index') }}" class="nav-link">
            <i class="bi bi-clipboard2-check-fill"></i>
            <span>{{ $sw ? 'Mitihani' : 'Examinations' }}</span>
            @if($pendingExams > 0)
            <span class="sidebar-badge-pill">{{ $pendingExams }}</span>
            @endif
        </a>
    </li>

    <li class="nav-item ad-sub">
        <a href="{{ route('admin.exams.create') }}" class="nav-link ad-sub-link">
            <i class="bi bi-plus-circle" style="font-size:13px"></i>
            <span>{{ $sw ? 'Mtihani Mpya' : 'New Exam' }}</span>
        </a>
    </li>

    {{-- RIPOTI --}}
    <li class="nav-section">{{ $sw ? 'RIPOTI' : 'REPORTS' }}</li>

    <li class="nav-item {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
        <a href="{{ route('admin.reports') }}" class="nav-link">
            <i class="bi bi-file-earmark-bar-graph-fill"></i>
            <span>{{ $sw ? 'Ripoti za Darasa' : 'Class Reports' }}</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.reports.school') ? 'active' : '' }}">
        <a href="{{ route('admin.reports.school') }}" class="nav-link">
            <i class="bi bi-building-fill"></i>
            <span>{{ $sw ? 'Ripoti ya Shule' : 'School Report' }}</span>
        </a>
    </li>

    {{-- UFUATILIAJI --}}
    <li class="nav-section">{{ $sw ? 'UFUATILIAJI' : 'MONITORING' }}</li>

    <li class="nav-item {{ request()->routeIs('admin.attendance') ? 'active' : '' }}">
        <a href="{{ route('admin.attendance') }}" class="nav-link">
            <i class="bi bi-calendar-check-fill"></i>
            <span>{{ $sw ? 'Mahudhurio' : 'Attendance' }}</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.activity-log') ? 'active' : '' }}">
        <a href="{{ route('admin.activity-log') }}" class="nav-link">
            <i class="bi bi-activity"></i>
            <span>{{ $sw ? 'Shughuli za Mfumo' : 'Activity Log' }}</span>
            @if($recentActivity > 0)
            <span class="sidebar-stat-pill" style="background:#7c3aed">{{ $recentActivity }}</span>
            @endif
        </a>
    </li>

    {{-- RATIBA --}}
    <li class="nav-section">{{ $sw ? 'RATIBA' : 'TIMETABLE' }}</li>

    <li class="nav-item {{ request()->routeIs('admin.timetable.*') ? 'active' : '' }}">
        <a href="{{ route('admin.timetable.index') }}" class="nav-link">
            <i class="bi bi-calendar3-fill"></i>
            <span>{{ $sw ? 'Ratiba ya Vipindi' : 'Timetable' }}</span>
        </a>
    </li>
    <li class="nav-item ad-sub">
        <a href="{{ route('admin.timetable.overview') }}" class="nav-link ad-sub-link">
            <i class="bi bi-grid-3x3-gap-fill" style="font-size:13px"></i>
            <span>{{ $sw ? 'Muhtasari Wote' : 'All Streams' }}</span>
        </a>
    </li>
    <li class="nav-item ad-sub">
        <a href="{{ route('admin.timetable.teacher') }}" class="nav-link ad-sub-link">
            <i class="bi bi-person-workspace" style="font-size:13px"></i>
            <span>{{ $sw ? 'Ratiba za Walimu' : 'Teacher Schedules' }}</span>
        </a>
    </li>

    {{-- MAWASILIANO --}}
    <li class="nav-section">{{ $sw ? 'MAWASILIANO' : 'COMMUNICATION' }}</li>

    <li class="nav-item {{ request()->routeIs('admin.notices.*') ? 'active' : '' }}">
        <a href="{{ route('admin.notices.index') }}" class="nav-link">
            <i class="bi bi-megaphone-fill"></i>
            <span>{{ $sw ? 'Matangazo' : 'Notices' }}</span>
        </a>
    </li>

    <li class="nav-item ad-sub">
        <a href="{{ route('admin.notices.create') }}" class="nav-link ad-sub-link">
            <i class="bi bi-plus-circle" style="font-size:13px"></i>
            <span>{{ $sw ? 'Tangazo Jipya' : 'New Notice' }}</span>
        </a>
    </li>

    {{-- MIPANGILIO --}}
    <li class="nav-section">{{ $sw ? 'MFUMO' : 'SYSTEM' }}</li>

    <li class="nav-item {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
        <a href="{{ route('admin.settings') }}" class="nav-link">
            <i class="bi bi-gear-fill"></i>
            <span>{{ $sw ? 'Mipangilio' : 'Settings' }}</span>
        </a>
    </li>

    {{-- AKAUNTI --}}
    <li class="nav-section">{{ $sw ? 'AKAUNTI' : 'ACCOUNT' }}</li>

    <li class="nav-item {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
        <a href="{{ route('admin.profile') }}" class="nav-link">
            <i class="bi bi-person-circle"></i>
            <span>{{ $sw ? 'Wasifu Wangu' : 'My Profile' }}</span>
        </a>
    </li>

</ul>

{{-- Admin info mini card --}}
<div class="sidebar-student-mini">
    @php $adminPhoto = auth()->user()?->profile_photo; @endphp
    <div class="ssm-avatar" style="{{ $adminPhoto ? '' : 'background:linear-gradient(135deg,#1e1b4b,#2563eb)' }}">
        @if($adminPhoto)
            <img src="{{ asset('storage/'.$adminPhoto) }}"
                 alt="{{ auth()->user()->name }}"
                 style="width:36px;height:36px;border-radius:50%;object-fit:cover;display:block">
        @else
            <i class="bi bi-shield-fill-check" style="font-size:16px"></i>
        @endif
    </div>
    <div class="ssm-info">
        <span class="ssm-adm" style="color:#93c5fd">{{ auth()->user()->name }}</span>
        <span class="ssm-class">{{ $sw ? 'Msimamizi Mkuu' : 'System Admin' }}</span>
        <span class="ssm-result" style="color:#6ee7b7">
            <i class="bi bi-circle-fill me-1" style="font-size:7px"></i>{{ $sw ? 'Mtandaoni' : 'Online' }}
        </span>
    </div>
</div>

<style>
/* Sub-items */
.ad-sub .ad-sub-link {
    padding: 5px 20px 5px 38px !important;
    font-size: 12px !important;
    color: #64748b !important;
    display: flex; align-items: center; gap: 7px;
}
.ad-sub .ad-sub-link:hover { color: #cbd5e1 !important; background: rgba(255,255,255,.04) !important; }
/* Stat pill (shows count) */
.sidebar-stat-pill {
    margin-left: auto;
    background: rgba(255,255,255,.15);
    color: #e2e8f0;
    font-size: 10px; font-weight: 800;
    padding: 1px 7px; border-radius: 10px;
    min-width: 20px; text-align: center;
}
/* Badge pill (alert count) */
.sidebar-badge-pill {
    margin-left: auto;
    background: #ef4444; color: #fff;
    font-size: 10px; font-weight: 800;
    padding: 1px 7px; border-radius: 10px;
    min-width: 18px; text-align: center;
}
/* Mini card (reuse from student) */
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
.ssm-class { font-size: 10px; color: #64748b; }
.ssm-result { font-size: 10px; }
</style>