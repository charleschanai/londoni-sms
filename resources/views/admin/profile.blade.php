@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Wasifu Wangu' : 'My Profile')
@section('page-title', app()->getLocale() === 'sw' ? 'Wasifu wa Msimamizi' : 'Admin Profile')

@push('styles')
<style>
.photo-wrap{position:relative;display:inline-block;cursor:pointer}
.photo-wrap:hover .photo-overlay{opacity:1}
.photo-avatar{width:100px;height:100px;border-radius:50%;border:4px solid #fff;box-shadow:0 4px 16px rgba(0,0,0,.15);object-fit:cover;display:block}
.photo-initials{width:100px;height:100px;border-radius:50%;border:4px solid #fff;box-shadow:0 4px 16px rgba(37,99,235,.3);display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:800;color:#fff;background:linear-gradient(135deg,#1e40af,#3b82f6)}
.photo-overlay{position:absolute;inset:0;border-radius:50%;background:rgba(0,0,0,.5);display:flex;align-items:center;justify-content:center;opacity:0;transition:opacity .2s;cursor:pointer}
.photo-overlay i{color:#fff;font-size:22px}
.upload-badge{position:absolute;bottom:2px;right:2px;width:26px;height:26px;border-radius:50%;background:#2563eb;border:2px solid #fff;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 2px 6px rgba(0,0,0,.2)}
.upload-badge i{color:#fff;font-size:12px}
.strength-bar{height:5px;border-radius:3px;background:#f1f5f9;margin-top:6px;overflow:hidden}
.strength-fill{height:100%;border-radius:3px;transition:all .3s;width:0}
</style>
@endpush

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

{{-- Flash messages --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4">
    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
    <span>{{ session('success') }}</span>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
@endif
@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show d-flex align-items-start mb-4">
    <i class="bi bi-exclamation-triangle-fill me-2 fs-5 mt-1 flex-shrink-0"></i>
    <ul class="mb-0 ps-2">@foreach($errors->all() as $e)<li style="font-size:13px">{{ $e }}</li>@endforeach</ul>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row g-4">

    {{-- ═══ LEFT COLUMN ════════════════════════════════════════════ --}}
    <div class="col-lg-4">

        {{-- Profile Card with Photo Upload --}}
        <div class="lsms-card mb-4" style="overflow:hidden">
            {{-- Cover gradient --}}
            <div style="height:90px;background:linear-gradient(135deg,#1e1b4b,#1e40af,#2563eb)"></div>

            <div style="padding:0 24px 24px;margin-top:-50px">
                {{-- Photo area --}}
                <div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:14px">
                    <div class="photo-wrap" onclick="document.getElementById('photoInput').click()">
                        @if($user->profile_photo)
                        <img src="{{ asset('storage/'.$user->profile_photo) }}"
                             alt="{{ $user->name }}" class="photo-avatar">
                        @else
                        <div class="photo-initials">
                            {{ strtoupper(substr($user->name,0,1)) }}
                        </div>
                        @endif
                        <div class="photo-overlay">
                            <i class="bi bi-camera-fill"></i>
                        </div>
                        <div class="upload-badge" onclick="document.getElementById('photoInput').click()">
                            <i class="bi bi-pencil-fill"></i>
                        </div>
                    </div>

                    {{-- Remove photo button --}}
                    @if($user->profile_photo)
                    <form method="POST" action="{{ route('admin.profile.photo.remove') }}" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('{{ $sw ? 'Futa picha?' : 'Remove photo?' }}')"
                                class="btn-sm-lsms"
                                style="background:#fee2e2;color:#991b1b;border:1px solid #fecaca;font-size:11px">
                            <i class="bi bi-trash me-1"></i>{{ $sw ? 'Futa' : 'Remove' }}
                        </button>
                    </form>
                    @endif
                </div>

                {{-- Hidden photo upload form --}}
                <form method="POST" action="{{ route('admin.profile.photo') }}"
                      enctype="multipart/form-data" id="photoForm">
                    @csrf
                    <input type="file" id="photoInput" name="photo"
                           accept="image/jpg,image/jpeg,image/png,image/webp"
                           style="display:none"
                           onchange="previewAndUpload(this)">
                </form>

                {{-- User info --}}
                <h4 style="font-size:18px;font-weight:800;color:#1e293b;margin:0 0 4px">
                    {{ $user->name }}
                </h4>
                <span class="lsms-badge lsms-badge-purple">
                    <i class="bi bi-shield-fill-check me-1"></i>
                    {{ $sw ? 'Msimamizi Mkuu' : 'System Admin' }}
                </span>

                <div style="margin-top:14px;font-size:13px;color:#475569;display:flex;flex-direction:column;gap:6px">
                    <div><i class="bi bi-envelope me-2" style="color:#2563eb"></i>{{ $user->email }}</div>
                    @if($user->phone)
                    <div><i class="bi bi-phone me-2" style="color:#16a34a"></i>{{ $user->phone }}</div>
                    @endif
                    <div>
                        <i class="bi bi-clock me-2" style="color:#d97706"></i>
                        {{ $sw ? 'Mwisho kusasisha:' : 'Last updated:' }}
                        {{ $user->updated_at->diffForHumans() }}
                    </div>
                </div>

                {{-- Photo upload hint --}}
                <div style="margin-top:14px;background:#f0f9ff;border:1px solid #bae6fd;border-radius:8px;padding:10px;font-size:12px;color:#0369a1;display:flex;align-items:center;gap:8px">
                    <i class="bi bi-camera-fill flex-shrink-0"></i>
                    <span>{{ $sw ? 'Bonyeza picha kubadilisha. PNG, JPG, WEBP — max 2MB.' : 'Click avatar to change photo. PNG, JPG, WEBP — max 2MB.' }}</span>
                </div>
            </div>
        </div>

        {{-- System stats --}}
        <div class="lsms-card mb-4">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-bar-chart-fill me-2" style="color:#2563eb"></i>
                    {{ $sw ? 'Muhtasari wa Mfumo' : 'System Overview' }}
                </h5>
            </div>
            <div class="lsms-card-body p-0">
                @foreach([
                    [$sw?'Wanafunzi':'Students',  $stats['total_students'], 'bi-person-badge-fill', '#2563eb','#dbeafe'],
                    [$sw?'Walimu':'Teachers',     $stats['total_teachers'], 'bi-person-workspace',  '#16a34a','#dcfce7'],
                    [$sw?'Mitihani':'Exams',      $stats['total_exams'],    'bi-clipboard2-check-fill','#d97706','#fef3c7'],
                ] as [$label,$count,$icon,$color,$bg])
                <div style="display:flex;align-items:center;gap:12px;padding:12px 16px;border-bottom:1px solid #f1f5f9">
                    <div style="width:38px;height:38px;border-radius:10px;background:{{ $bg }};color:{{ $color }};display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                    <span style="flex:1;font-size:13px;color:#64748b;font-weight:600">{{ $label }}</span>
                    <span style="font-size:18px;font-weight:800;color:{{ $color }}">{{ number_format($count) }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Recent activities --}}
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-activity me-2" style="color:#7c3aed"></i>
                    {{ $sw ? 'Shughuli Zangu' : 'My Recent Activity' }}
                </h5>
                <a href="{{ route('admin.activity-log') }}" class="btn-sm-lsms">{{ $sw ? 'Zote' : 'All' }} →</a>
            </div>
            <div class="lsms-card-body">
                @forelse($recentLogs as $log)
                <div style="display:flex;gap:10px;padding:8px 0;border-bottom:1px solid #f1f5f9">
                    <div style="width:8px;height:8px;border-radius:50%;background:#2563eb;flex-shrink:0;margin-top:5px"></div>
                    <div>
                        <div style="font-size:12px;font-weight:700">{{ $log['description'] }}</div>
                        <div style="font-size:11px;color:#94a3b8">
                            <i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($log['time'])->diffForHumans() }}
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-2 small">{{ $sw ? 'Bado hakuna shughuli.' : 'No recent activity.' }}</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ═══ RIGHT COLUMN ═══════════════════════════════════════════ --}}
    <div class="col-lg-8">

        {{-- Edit profile info --}}
        <div class="lsms-card mb-4">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-person-fill me-2" style="color:#2563eb"></i>
                    {{ $sw ? 'Badilisha Taarifa za Wasifu' : 'Edit Profile Information' }}
                </h5>
            </div>
            <div class="lsms-card-body">
                <form method="POST" action="{{ route('admin.profile.update') }}" class="lsms-form">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">
                                    <i class="bi bi-person me-1"></i>
                                    {{ $sw ? 'Jina Kamili' : 'Full Name' }} *
                                </label>
                                <input type="text" name="name"
                                       value="{{ old('name', $user->name) }}"
                                       class="form-control-lsms @error('name') is-invalid @enderror"
                                       required>
                                @error('name')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">
                                    <i class="bi bi-envelope me-1"></i>
                                    {{ $sw ? 'Barua Pepe' : 'Email Address' }} *
                                </label>
                                <input type="email" name="email"
                                       value="{{ old('email', $user->email) }}"
                                       class="form-control-lsms @error('email') is-invalid @enderror"
                                       required>
                                @error('email')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">
                                    <i class="bi bi-phone me-1"></i>
                                    {{ $sw ? 'Nambari ya Simu' : 'Phone Number' }}
                                </label>
                                <input type="text" name="phone"
                                       value="{{ old('phone', $user->phone ?? '') }}"
                                       class="form-control-lsms"
                                       placeholder="+255 7XX XXX XXX">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">
                                    <i class="bi bi-shield-fill-check me-1"></i>
                                    {{ $sw ? 'Jukumu' : 'Role' }}
                                </label>
                                <input type="text"
                                       value="{{ $sw ? 'Msimamizi Mkuu' : 'System Administrator' }}"
                                       class="form-control-lsms"
                                       readonly
                                       style="background:#f8fafc;color:#64748b;cursor:not-allowed">
                            </div>
                        </div>
                        <div class="col-12 d-flex justify-content-end gap-2">
                            <button type="reset" class="btn-lsms-outline">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>
                                {{ $sw ? 'Rejesha' : 'Reset' }}
                            </button>
                            <button type="submit" class="btn-lsms-primary">
                                <i class="bi bi-floppy-fill me-2"></i>
                                {{ $sw ? 'Hifadhi Mabadiliko' : 'Save Changes' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Change password --}}
        <div class="lsms-card mb-4">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-lock-fill me-2" style="color:#dc2626"></i>
                    {{ $sw ? 'Badilisha Nywila' : 'Change Password' }}
                </h5>
            </div>
            <div class="lsms-card-body">
                <form method="POST" action="{{ route('admin.profile.password') }}" class="lsms-form">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">
                                    <i class="bi bi-key me-1"></i>
                                    {{ $sw ? 'Nywila ya Sasa' : 'Current Password' }} *
                                </label>
                                <div style="position:relative">
                                    <input type="password" name="current_password" id="currentPwd"
                                           class="form-control-lsms @error('current_password') is-invalid @enderror"
                                           placeholder="••••••••" required style="padding-right:44px">
                                    <button type="button" onclick="togglePwd('currentPwd',this)"
                                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;padding:2px">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                @error('current_password')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">
                                    <i class="bi bi-lock me-1"></i>
                                    {{ $sw ? 'Nywila Mpya' : 'New Password' }} *
                                </label>
                                <div style="position:relative">
                                    <input type="password" name="password" id="newPwd"
                                           class="form-control-lsms @error('password') is-invalid @enderror"
                                           placeholder="•••••••• ({{ $sw?'min':'min' }} 8)"
                                           oninput="checkStrength(this.value)"
                                           required style="padding-right:44px">
                                    <button type="button" onclick="togglePwd('newPwd',this)"
                                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;padding:2px">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="strength-bar">
                                    <div class="strength-fill" id="strengthFill"></div>
                                </div>
                                <div id="strengthText" style="font-size:10px;color:#94a3b8;margin-top:2px"></div>
                                @error('password')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">
                                    <i class="bi bi-lock-fill me-1"></i>
                                    {{ $sw ? 'Thibitisha Nywila Mpya' : 'Confirm New Password' }} *
                                </label>
                                <div style="position:relative">
                                    <input type="password" name="password_confirmation" id="confirmPwd"
                                           class="form-control-lsms"
                                           placeholder="••••••••" required style="padding-right:44px">
                                    <button type="button" onclick="togglePwd('confirmPwd',this)"
                                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;padding:2px">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div style="background:#fff5f5;border:1px solid #fecaca;border-radius:8px;padding:10px 14px;font-size:12px;color:#991b1b;display:flex;align-items:flex-start;gap:8px">
                                <i class="bi bi-shield-exclamation flex-shrink-0 mt-1"></i>
                                <span>{{ $sw ? 'Nywila lazima iwe na herufi kubwa, ndogo na nambari. Usiishiriki na mtu.' : 'Password must contain uppercase, lowercase and numbers. Never share your password.' }}</span>
                            </div>
                        </div>
                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn-lsms-primary" style="background:#dc2626">
                                <i class="bi bi-lock-fill me-2"></i>
                                {{ $sw ? 'Badilisha Nywila' : 'Change Password' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Account security --}}
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-shield-fill-check me-2" style="color:#16a34a"></i>
                    {{ $sw ? 'Usalama wa Akaunti' : 'Account Security' }}
                </h5>
            </div>
            <div class="lsms-card-body">
                <div class="row g-3">
                    @foreach([
                        [$sw?'Nywila Ilisasishwa':'Password Updated',    $user->updated_at->format('d/m/Y'),  'bi-key-fill',             '#2563eb'],
                        [$sw?'Anwani ya IP':'Last IP Address',            request()->ip(),                     'bi-wifi',                 '#16a34a'],
                        [$sw?'Akaunti Iliundwa':'Account Created',        $user->created_at->format('d/m/Y'), 'bi-calendar-check-fill',  '#d97706'],
                        [$sw?'Hali ya Akaunti':'Account Status',          $sw?'Hai':'Active',                  'bi-circle-fill',          '#22c55e'],
                        [$sw?'Picha ya Wasifu':'Profile Photo',           $user->profile_photo ? ($sw?'Imewekwa':'Uploaded') : ($sw?'Haijawekwa':'Not set'), 'bi-camera-fill', $user->profile_photo?'#16a34a':'#94a3b8'],
                        [$sw?'Lugha':'Language',                          strtoupper($user->language ?? 'sw'), 'bi-translate',            '#7c3aed'],
                    ] as [$label,$value,$icon,$color])
                    <div class="col-md-6">
                        <div style="background:#f8fafc;border-radius:10px;padding:14px;border:1px solid #e2e8f0;display:flex;align-items:center;gap:12px">
                            <div style="width:38px;height:38px;border-radius:10px;background:{{ $color }}15;color:{{ $color }};display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0">
                                <i class="bi {{ $icon }}"></i>
                            </div>
                            <div>
                                <div style="font-size:11px;color:#64748b;font-weight:600;margin-bottom:2px">{{ $label }}</div>
                                <div style="font-size:13px;font-weight:700;color:#1e293b">{{ $value }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ── Toggle password visibility ────────────────────────────────
function togglePwd(id, btn) {
    const input = document.getElementById(id);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type    = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type    = 'password';
        icon.className = 'bi bi-eye';
    }
}

// ── Password strength checker ─────────────────────────────────
function checkStrength(val) {
    let score = 0;
    if (val.length >= 8)          score++;
    if (/[A-Z]/.test(val))        score++;
    if (/[0-9]/.test(val))        score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        ['0%',   '#f1f5f9', ''],
        ['25%',  '#ef4444', '{{ $sw ? "Dhaifu sana" : "Very weak" }}'],
        ['50%',  '#f59e0b', '{{ $sw ? "Ya kati" : "Fair" }}'],
        ['75%',  '#3b82f6', '{{ $sw ? "Nzuri" : "Good" }}'],
        ['100%', '#22c55e', '{{ $sw ? "Nguvu sana! ✓" : "Strong! ✓" }}'],
    ];
    const [w, c, t] = levels[score];
    document.getElementById('strengthFill').style.cssText = `width:${w};background:${c}`;
    const txt = document.getElementById('strengthText');
    txt.textContent = t;
    txt.style.color = c;
}

// ── Preview & auto-submit photo ───────────────────────────────
function previewAndUpload(input) {
    if (!input.files || !input.files[0]) return;

    const file = input.files[0];
    const maxMB = 2;

    // Validate size client-side
    if (file.size > maxMB * 1024 * 1024) {
        alert('{{ $sw ? "Picha ni kubwa mno. Max 2MB." : "File too large. Max 2MB." }}');
        input.value = '';
        return;
    }

    // Preview before upload
    const reader = new FileReader();
    reader.onload = function(e) {
        // Replace avatar with preview
        const wrap = document.querySelector('.photo-wrap');
        const initials = wrap.querySelector('.photo-initials');
        const img      = wrap.querySelector('.photo-avatar');

        if (initials) {
            const newImg = document.createElement('img');
            newImg.src       = e.target.result;
            newImg.className = 'photo-avatar';
            newImg.alt       = '{{ $user->name }}';
            initials.replaceWith(newImg);
        } else if (img) {
            img.src = e.target.result;
        }

        // Auto submit after short delay so preview shows
        setTimeout(() => {
            document.getElementById('photoForm').submit();
        }, 300);
    };
    reader.readAsDataURL(file);
}
</script>
@endpush