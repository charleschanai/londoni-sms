<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Student, Teacher, Stream, Subject};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    // ─── LIST USERS ────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $role  = $request->get('role', 'all');
        $query = User::query();

        if ($role !== 'all') {
            $query->where('role', $role);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users.index', compact('users', 'role'));
    }

    // ─── CREATE TEACHER ────────────────────────────────────────────────
    public function createTeacher()
    {
        $subjects = Subject::all();
        return view('admin.users.create-teacher', compact('subjects'));
    }

    public function storeTeacher(Request $request)
    {
        $data = $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'email'         => 'required|email|unique:users',
            'phone'         => 'nullable|string|max:20',
            'gender'        => 'required|in:male,female',
            'qualification' => 'nullable|string|max:200',
            'joining_date'  => 'required|date',
            'subjects'      => 'nullable|array',
            'subjects.*'    => 'exists:subjects,id',
        ]);

        $password = Str::random(10);

        $user = User::create([
            'name'     => "{$data['first_name']} {$data['last_name']}",
            'email'    => $data['email'],
            'phone'    => $data['phone'] ?? null,
            'password' => Hash::make($password),
            'role'     => 'teacher',
        ]);

        $employeeId = 'TCH' . str_pad($user->id, 5, '0', STR_PAD_LEFT);
        $teacher = Teacher::create([
            'user_id'       => $user->id,
            'employee_id'   => $employeeId,
            'first_name'    => $data['first_name'],
            'last_name'     => $data['last_name'],
            'gender'        => $data['gender'],
            'qualification' => $data['qualification'] ?? null,
            'joining_date'  => $data['joining_date'],
        ]);

        if (!empty($data['subjects'])) {
            $teacher->subjects()->sync($data['subjects']);
        }

        return redirect()->route('admin.users.index', ['role' => 'teacher'])
            ->with('success', __('messages.teacher_created', ['password' => $password]));
    }

    // ─── CREATE STUDENT ────────────────────────────────────────────────
    public function createStudent()
    {
        $streams = Stream::with('schoolClass')->get();
        $parents = User::where('role', 'parent')->get();
        return view('admin.users.create-student', compact('streams', 'parents'));
    }

    public function storeStudent(Request $request)
    {
        $data = $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'middle_name'   => 'nullable|string|max:100',
            'email'         => 'required|email|unique:users',
            'date_of_birth' => 'required|date',
            'gender'        => 'required|in:male,female',
            'stream_id'     => 'required|exists:streams,id',
            'admission_date'=> 'required|date',
            'parent_id'     => 'nullable|exists:users,id',
            'address'       => 'nullable|string',
        ]);

        $password = Str::random(8);

        $user = User::create([
            'name'     => "{$data['first_name']} {$data['last_name']}",
            'email'    => $data['email'],
            'password' => Hash::make($password),
            'role'     => 'student',
        ]);

        $admNo = 'LND/' . date('Y') . '/' . str_pad($user->id, 4, '0', STR_PAD_LEFT);
        Student::create([
            'user_id'           => $user->id,
            'admission_number'  => $admNo,
            'first_name'        => $data['first_name'],
            'last_name'         => $data['last_name'],
            'middle_name'       => $data['middle_name'] ?? null,
            'date_of_birth'     => $data['date_of_birth'],
            'gender'            => $data['gender'],
            'current_stream_id' => $data['stream_id'],
            'admission_date'    => $data['admission_date'],
            'parent_id'         => $data['parent_id'] ?? null,
            'address'           => $data['address'] ?? null,
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', __('messages.student_created', ['password' => $password, 'adm' => $admNo]));
    }

    // ─── CREATE PARENT ─────────────────────────────────────────────────
    public function createParent()
    {
        $students = Student::with('user')->get();
        return view('admin.users.create-parent', compact('students'));
    }

    public function storeParent(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:200',
            'email'      => 'required|email|unique:users',
            'phone'      => 'nullable|string|max:20',
            'students'   => 'nullable|array',
            'students.*' => 'exists:students,id',
        ]);

        $password = Str::random(8);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'] ?? null,
            'password' => Hash::make($password),
            'role'     => 'parent',
        ]);

        if (!empty($data['students'])) {
            foreach ($data['students'] as $studentId) {
                \DB::table('parent_student')->insert([
                    'parent_id'  => $user->id,
                    'student_id' => $studentId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                // Also set parent_id on student record
                Student::where('id', $studentId)->update(['parent_id' => $user->id]);
            }
        }

        return redirect()->route('admin.users.index', ['role' => 'parent'])
            ->with('success', __('messages.parent_created', ['password' => $password]));
    }

    // ─── TOGGLE ACTIVE ─────────────────────────────────────────────────
    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', __('messages.user_status_updated'));
    }

    // ─── RESET PASSWORD ────────────────────────────────────────────────
    public function resetPassword(User $user)
    {
        $newPassword = Str::random(10);
        $user->update(['password' => Hash::make($newPassword)]);
        return back()->with('success', __('messages.password_reset_done', ['password' => $newPassword]));
    }
}
