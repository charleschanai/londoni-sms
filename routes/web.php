<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\{LoginController, PasswordResetController};
use App\Http\Controllers\Admin;
use App\Http\Controllers\Teacher;
use App\Http\Controllers\Student;
use App\Http\Controllers\Parent as ParentCtrl;

// ─── Welcome / Home ─────────────────────────────────────────────────────────
Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'teacher' => redirect()->route('teacher.dashboard'),
            'student' => redirect()->route('student.dashboard'),
            'parent'  => redirect()->route('parent.dashboard'),
            default   => redirect()->route('login'),
        };
    }
    return view('welcome');
})->name('home');

// ─── Language Switch ─────────────────────────────────────────────────────────
Route::get('/language/{locale}', function (string $locale) {
    if (in_array($locale, ['sw', 'en'])) {
        session(['locale' => $locale]);
        if (auth()->check()) {
            auth()->user()->update(['language' => $locale]);
        }
    }
    return back();
})->name('language.switch');

// ─── Auth Routes ─────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',                        [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login',                       [LoginController::class, 'login'])->name('login.post');
    Route::get('/forgot-password',              [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password',             [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}',       [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password',              [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ─── ADMIN ROUTES ─────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    // ── Dashboard ────────────────────────────────────────────────
    Route::get('/dashboard',                        [Admin\DashboardController::class, 'index'])->name('dashboard');

    // ── Users ────────────────────────────────────────────────────
    Route::get('/users',                            [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/teacher/create',             [Admin\UserController::class, 'createTeacher'])->name('users.create-teacher');
    Route::post('/users/teacher',                   [Admin\UserController::class, 'storeTeacher'])->name('users.store-teacher');
    Route::get('/users/student/create',             [Admin\UserController::class, 'createStudent'])->name('users.create-student');
    Route::post('/users/student',                   [Admin\UserController::class, 'storeStudent'])->name('users.store-student');
    Route::get('/users/parent/create',              [Admin\UserController::class, 'createParent'])->name('users.create-parent');
    Route::post('/users/parent',                    [Admin\UserController::class, 'storeParent'])->name('users.store-parent');
    Route::patch('/users/{user}/toggle',            [Admin\UserController::class, 'toggleActive'])->name('users.toggle');
    Route::patch('/users/{user}/reset-password',    [Admin\UserController::class, 'resetPassword'])->name('users.reset-password');

    // ── Students ─────────────────────────────────────────────────
    Route::get('/students',                         [Admin\StudentController::class, 'index'])->name('students.index');
    Route::get('/students/{student}',               [Admin\StudentController::class, 'show'])->name('students.show');
    Route::get('/students/{student}/edit',          [Admin\StudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{student}',               [Admin\StudentController::class, 'update'])->name('students.update');
    Route::post('/students/{student}/promote',      [Admin\StudentController::class, 'promote'])->name('students.promote');

    // ── Streams / Classes ─────────────────────────────────────────
    Route::get('/streams',                          [Admin\StreamController::class, 'index'])->name('streams.index');
    Route::get('/streams/create',                   [Admin\StreamController::class, 'create'])->name('streams.create');
    Route::post('/streams',                         [Admin\StreamController::class, 'store'])->name('streams.store');
    Route::get('/streams/{stream}',                 [Admin\StreamController::class, 'show'])->name('streams.show');
    Route::post('/streams/{stream}/subjects',       [Admin\StreamController::class, 'assignSubjects'])->name('streams.assign-subjects');

    // ── Exams ─────────────────────────────────────────────────────
    Route::get('/exams',                            [Admin\ExamController::class, 'index'])->name('exams.index');
    Route::get('/exams/create',                     [Admin\ExamController::class, 'create'])->name('exams.create');
    Route::post('/exams',                           [Admin\ExamController::class, 'store'])->name('exams.store');
    Route::get('/exams/{exam}',                     [Admin\ExamController::class, 'show'])->name('exams.show');
    Route::post('/exams/{exam}/compute',            [Admin\ExamController::class, 'computeAll'])->name('exams.compute');
    Route::post('/exams/{exam}/publish',            [Admin\ExamController::class, 'publish'])->name('exams.publish');
    Route::post('/exams/{exam}/unpublish',          [Admin\ExamController::class, 'unpublish'])->name('exams.unpublish');
    Route::get('/exams/{exam}/stream/{stream}',     [Admin\ExamController::class, 'streamReport'])->name('exams.stream-report');

    // ── Academic Year & Terms ─────────────────────────────────────
    Route::resource('/academic-years',              Admin\AcademicYearController::class)->names('academic-years');
    Route::resource('/terms',                       Admin\TermController::class)->names('terms');

    // ── Subjects ──────────────────────────────────────────────────
    Route::resource('/subjects',                    Admin\SubjectController::class)->names('subjects');

    // ── Notices ───────────────────────────────────────────────────
    Route::resource('/notices',                     Admin\NoticeController::class)->names('notices');

    // ── Attendance Monitor ────────────────────────────────────────
    Route::get('/attendance',                       [Admin\DashboardController::class, 'attendance'])->name('attendance');

    // ── System Settings ───────────────────────────────────────────
    Route::get('/settings',                         [Admin\SettingsController::class, 'index'])->name('settings');
    Route::post('/settings',                        [Admin\SettingsController::class, 'update'])->name('settings.update');

    // ── Activity Log ──────────────────────────────────────────────
    Route::get('/activity-log',                     [Admin\DashboardController::class, 'activityLog'])->name('activity-log');

    // ── Reports ───────────────────────────────────────────────────
    Route::get('/reports',                          [Admin\DashboardController::class, 'reports'])->name('reports');
    Route::get('/reports/school',                   [Admin\DashboardController::class, 'schoolReport'])->name('reports.school');

    // ── Timetable ─────────────────────────────────────────────────
    Route::get('/timetable',                        [Admin\TimetableController::class, 'index'])->name('timetable.index');
    Route::get('/timetable/create',                 [Admin\TimetableController::class, 'create'])->name('timetable.create');
    Route::post('/timetable',                       [Admin\TimetableController::class, 'store'])->name('timetable.store');
    Route::delete('/timetable/{timetable}',         [Admin\TimetableController::class, 'destroy'])->name('timetable.destroy');
    Route::get('/timetable/overview',               [Admin\TimetableController::class, 'overview'])->name('timetable.overview');
    Route::get('/timetable/teacher',                [Admin\TimetableController::class, 'teacherView'])->name('timetable.teacher');

    // ── Profile ──────────────────────────────────────────────────
    Route::get('/profile',                          [Admin\ProfileController::class, 'show'])->name('profile');
    Route::put('/profile',                          [Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password',                 [Admin\ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/photo',                   [Admin\ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::delete('/profile/photo',                 [Admin\ProfileController::class, 'removePhoto'])->name('profile.photo.remove');
});

// ─── TEACHER ROUTES ──────────────────────────────────────────────────────────
Route::prefix('teacher')->name('teacher.')->middleware(['auth', 'role:teacher'])->group(function () {

    Route::get('/dashboard',                            [Teacher\DashboardController::class, 'index'])->name('dashboard');

    // ── Results / Marks Entry ─────────────────────────────────
    Route::get('/results',                              [Teacher\ResultController::class, 'index'])->name('results.index');
    Route::get('/results/enter',                        [Teacher\ResultController::class, 'enterMarks'])->name('results.enter');
    Route::post('/results/save',                        [Teacher\ResultController::class, 'saveMarks'])->name('results.save');
    Route::get('/results/stream/{stream}/exam/{exam}',  [Teacher\ResultController::class, 'streamResults'])->name('results.stream');
    Route::post('/results/upload',                      [Teacher\ResultController::class, 'bulkUpload'])->name('results.upload');

    // ── Students ──────────────────────────────────────────────
    Route::get('/students',                             [Teacher\DashboardController::class, 'students'])->name('students');
    Route::get('/students/{student}',                   [Teacher\DashboardController::class, 'studentProfile'])->name('students.show');

    // ── Performance / Reports ─────────────────────────────────
    Route::get('/performance',                          [Teacher\DashboardController::class, 'performance'])->name('performance');

    // ── Assignments ───────────────────────────────────────────
    Route::get('/assignments',                          [Teacher\AssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/create',                   [Teacher\AssignmentController::class, 'create'])->name('assignments.create');
    Route::post('/assignments',                         [Teacher\AssignmentController::class, 'store'])->name('assignments.store');
    Route::delete('/assignments/{id}',                  [Teacher\AssignmentController::class, 'destroy'])->name('assignments.destroy');

    // ── Attendance ────────────────────────────────────────────
    Route::get('/attendance',                           [Teacher\AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/save',                     [Teacher\AttendanceController::class, 'save'])->name('attendance.save');
    Route::get('/attendance/report',                    [Teacher\AttendanceController::class, 'report'])->name('attendance.report');

    // ── Announcements ─────────────────────────────────────────
    Route::get('/announcements',                        [Teacher\AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements',                       [Teacher\AnnouncementController::class, 'store'])->name('announcements.store');

    // ── Timetable ─────────────────────────────────────────────
    Route::get('/timetable',                            [Teacher\DashboardController::class, 'timetable'])->name('timetable');

    // ── Profile ───────────────────────────────────────────────
    Route::get('/profile',                              [Teacher\ProfileController::class, 'show'])->name('profile');
    Route::put('/profile',                              [Teacher\ProfileController::class, 'update'])->name('profile.update');
});

// ─── STUDENT ROUTES ──────────────────────────────────────────────────────────
Route::prefix('student')->name('student.')->middleware(['auth', 'role:student'])->group(function () {

    // Dashboard
    Route::get('/dashboard',                        [Student\DashboardController::class, 'index'])->name('dashboard');

    // Results
    Route::get('/results',                          [Student\DashboardController::class, 'results'])->name('results');
    Route::get('/results/{exam}',                   [Student\DashboardController::class, 'examResults'])->name('results.exam');
    Route::get('/report-card/{exam}',               [Student\DashboardController::class, 'reportCard'])->name('report-card');

    // Timetable
    Route::get('/timetable',                        [Student\DashboardController::class, 'timetable'])->name('timetable');

    // Assignments
    Route::get('/assignments',                      [Student\DashboardController::class, 'assignments'])->name('assignments');

    // Attendance
    Route::get('/attendance',                       [Student\DashboardController::class, 'attendance'])->name('attendance');

    // Achievements & Ranking
    Route::get('/achievements',                     [Student\DashboardController::class, 'achievements'])->name('achievements');

    // Notifications
    Route::get('/notifications',                    [Student\DashboardController::class, 'notifications'])->name('notifications');

    // Goals
    Route::post('/goals',                           [Student\DashboardController::class, 'storeGoal'])->name('goals.store');
    Route::delete('/goals/{id}',                    [Student\DashboardController::class, 'deleteGoal'])->name('goals.delete');

    // Profile
    Route::get('/profile',                          [Student\ProfileController::class, 'show'])->name('profile');
    Route::put('/profile',                          [Student\ProfileController::class, 'update'])->name('profile.update');
});

// ─── PARENT ROUTES ───────────────────────────────────────────────────────────
Route::prefix('parent')->name('parent.')->middleware(['auth', 'role:parent'])->group(function () {

    // ── Dashboard ────────────────────────────────────────────────
    Route::get('/dashboard',                            [ParentCtrl\DashboardController::class, 'index'])->name('dashboard');

    // ── Child Results ─────────────────────────────────────────────
    Route::get('/child/{student}/results',              [ParentCtrl\DashboardController::class, 'childResults'])->name('child.results');
    Route::get('/child/{student}/results/{exam}',       [ParentCtrl\DashboardController::class, 'childExamResults'])->name('child.results.exam');
    Route::get('/child/{student}/report-card/{exam}',   [ParentCtrl\DashboardController::class, 'childReportCard'])->name('child.report-card');

    // ── Attendance ────────────────────────────────────────────────
    Route::get('/child/{student}/attendance',           [ParentCtrl\DashboardController::class, 'childAttendance'])->name('child.attendance');

    // ── Assignments ───────────────────────────────────────────────
    Route::get('/child/{student}/assignments',          [ParentCtrl\DashboardController::class, 'childAssignments'])->name('child.assignments');

    // ── Timetable ─────────────────────────────────────────────────
    Route::get('/child/{student}/timetable',            [ParentCtrl\DashboardController::class, 'childTimetable'])->name('child.timetable');

    // ── Notifications ─────────────────────────────────────────────
    Route::get('/notifications',                        [ParentCtrl\DashboardController::class, 'notifications'])->name('notifications');

    // ── Profile (child profile view) ──────────────────────────────
    Route::get('/child/{student}/profile',              [ParentCtrl\DashboardController::class, 'childProfile'])->name('child.profile');
});