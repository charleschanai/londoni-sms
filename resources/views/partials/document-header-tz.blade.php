{{--
  Muundo: TAMISEMI (nembo + maandishi) → maelezo ya shule → nembo ya shule (kulia).
  $forPdf: jedwali + data URI kwa picha (Dompdf).
--}}
@php
    $forPdf = $forPdf ?? false;
    $sw = $sw ?? (app()->getLocale() === 'sw');

    $tamisemiRelConfigured = config('school_branding.tamisemi_image');
    $tamisemiAbs = null;
    if ($tamisemiRelConfigured && is_readable(public_path($tamisemiRelConfigured))) {
        $tamisemiAbs = public_path($tamisemiRelConfigured);
    }
    if (! $tamisemiAbs && is_dir(public_path('media/tamisemi'))) {
        foreach (['png', 'jpg', 'jpeg', 'webp', 'svg'] as $ext) {
            $found = glob(public_path('media/tamisemi').'/*.'.$ext) ?: [];
            if ($found !== []) {
                $tamisemiAbs = $found[0];
                break;
            }
        }
    }
    if (! $tamisemiAbs && is_dir(public_path('images'))) {
        $cands = [];
        $imgDir = public_path('images');
        foreach (['png', 'jpg', 'jpeg', 'webp', 'svg'] as $ext) {
            foreach (glob($imgDir.DIRECTORY_SEPARATOR.'*tamisemi*.'.$ext) ?: [] as $f) {
                $cands[] = $f;
            }
        }
        foreach (['tamisemi.png', 'tamisemi.jpg', 'tamisemi.jpeg', 'logo-tamisemi.png', 'tamisemi.webp'] as $fn) {
            $f = $imgDir.DIRECTORY_SEPARATOR.$fn;
            if (is_readable($f)) {
                $cands[] = $f;
            }
        }
        $cands = array_values(array_unique($cands));
        $prio = ['png' => 0, 'jpg' => 1, 'jpeg' => 2, 'webp' => 3, 'svg' => 4];
        usort($cands, function ($a, $b) use ($prio) {
            $ea = strtolower(pathinfo($a, PATHINFO_EXTENSION));
            $eb = strtolower(pathinfo($b, PATHINFO_EXTENSION));

            return ($prio[$ea] ?? 99) <=> ($prio[$eb] ?? 99);
        });
        if ($cands !== []) {
            $tamisemiAbs = $cands[0];
        }
    }
    $fallbackShield = public_path('images/tamisemi-shield.svg');
    if (! $tamisemiAbs && is_readable($fallbackShield)) {
        $tamisemiAbs = $fallbackShield;
    }

    $tamisemiMime = null;
    if ($tamisemiAbs && is_readable($tamisemiAbs)) {
        $tamisemiMime = match (strtolower(pathinfo($tamisemiAbs, PATHINFO_EXTENSION))) {
            'svg' => 'image/svg+xml',
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            default => null,
        };
    }

    $tamisemiPublicRel = null;
    if ($tamisemiAbs && is_readable($tamisemiAbs)) {
        $pubReal = realpath(public_path());
        $absReal = realpath($tamisemiAbs);
        if ($pubReal && $absReal && str_starts_with($absReal, $pubReal)) {
            $tamisemiPublicRel = ltrim(substr($absReal, strlen($pubReal)), DIRECTORY_SEPARATOR);
            $tamisemiPublicRel = str_replace(DIRECTORY_SEPARATOR, '/', $tamisemiPublicRel);
        } elseif ($pubReal) {
            $pub = rtrim(str_replace('/', DIRECTORY_SEPARATOR, public_path()), DIRECTORY_SEPARATOR);
            $absNorm = str_replace('/', DIRECTORY_SEPARATOR, $tamisemiAbs);
            if (str_starts_with($absNorm, $pub)) {
                $tamisemiPublicRel = trim(substr($absNorm, strlen($pub)), DIRECTORY_SEPARATOR);
                $tamisemiPublicRel = str_replace(DIRECTORY_SEPARATOR, '/', $tamisemiPublicRel);
            }
        }
    }
    $tamisemiUrl = $tamisemiAbs && $tamisemiMime
        ? ($forPdf
            ? 'data:'.$tamisemiMime.';base64,'.base64_encode(file_get_contents($tamisemiAbs))
            : ($tamisemiPublicRel ? asset($tamisemiPublicRel) : null))
        : null;

    $logoRel = config('school_branding.logo', 'images/school-logo.png');
    $logoPath = public_path($logoRel);
    $logoMime = is_readable($logoPath)
        ? match (strtolower(pathinfo($logoPath, PATHINFO_EXTENSION))) {
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            default => 'image/png',
        }
        : null;
    $logoUrl = is_readable($logoPath) && $logoMime
        ? ($forPdf ? 'data:'.$logoMime.';base64,'.base64_encode(file_get_contents($logoPath)) : asset($logoRel))
        : null;

    $schoolName = $schoolName ?? __('messages.school_name');
    $schoolAddr = $schoolAddress ?? config('school_branding.address');
    $schoolPhone = $schoolPhone ?? config('school_branding.phone');
    $schoolEmail = $schoolEmail ?? config('school_branding.email');
@endphp

@if($forPdf)
<style>
    .tz-pdf-header {
        width: 100%;
        background: linear-gradient(135deg, #7c2d12, #b45309, #92400e, #14532d, #166534);
        color: #fffbeb;
        border-radius: 8px;
        padding: 10px;
        margin-bottom: 10px;
    }
    .tz-pdf-header td { vertical-align: middle; padding: 6px 8px; }
    .tz-pdf-school-name { font-size: 16px; font-weight: bold; color: #ecfccb; margin: 0 0 4px; }
    .tz-pdf-school-meta { font-size: 10.5px; color: #fde68a; line-height: 1.4; }
    .tz-pdf-tamisemi-box {
        background: rgba(0,0,0,0.25);
        border: 1px solid rgba(255,255,255,0.35);
        border-radius: 8px;
        padding: 8px;
        text-align: left;
    }
    .tz-pdf-tamisemi-strong { font-size: 11px; font-weight: bold; color: #fef08a; letter-spacing: 0.1em; }
    .tz-pdf-tamisemi-sub { font-size: 7.5px; color: #fef9c3; line-height: 1.35; margin-top: 3px; display: block; }
</style>
<table class="tz-pdf-header" cellspacing="0" cellpadding="0">
    <tr>
        <td style="width:38%;">
            <table width="100%" cellspacing="0" cellpadding="0" class="tz-pdf-tamisemi-box"><tr>
                <td style="width:52px; vertical-align:middle;">
                    @if($tamisemiUrl)
                    <img src="{{ $tamisemiUrl }}" style="width:48px; max-height:64px; object-fit:contain;" alt="">
                    @endif
                </td>
                <td style="vertical-align:middle;">
                    <span class="tz-pdf-tamisemi-strong">TAMISEMI</span>
                    <span class="tz-pdf-tamisemi-sub">= TAWALA ZA MIKOA NA SERIKALI ZA MITAA</span>
                    <span class="tz-pdf-tamisemi-sub">= President's Office – Regional Administration and Local Government (PO-RALG)</span>
                </td>
            </tr></table>
        </td>
        <td style="width:44%;">
            <p class="tz-pdf-school-name">{{ $schoolName }}</p>
            <p class="tz-pdf-school-meta">
                {{ $schoolAddr }}
                @if($schoolPhone)<br>{{ $sw ? 'Simu' : 'Tel' }}: {{ $schoolPhone }}@endif
                @if($schoolEmail)<br>{{ $schoolEmail }}@endif
            </p>
        </td>
        <td style="width:18%; text-align:center;">
            @if($logoUrl)
            <img src="{{ $logoUrl }}" style="max-width:72px; max-height:72px;" alt="">
            @endif
        </td>
    </tr>
</table>
@else
<style>
    .tz-doc-header-wrap {
        background: linear-gradient(135deg, #7c2d12 0%, #b45309 18%, #92400e 38%, #14532d 72%, #166534 100%);
        color: #fffbeb;
        padding: 20px 24px;
        border-radius: 10px;
        box-shadow: 0 4px 14px rgba(0,0,0,0.12);
    }
    .tz-doc-header {
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }
    .tz-doc-left-logo {
        flex: 0 0 auto;
        order: 1;
    }
    .tz-doc-left-logo img {
        width: 120px;
        height: 130px;
        object-fit: contain;
        background: rgba(255,255,255,0.2);
        border-radius: 18px;
        padding: 12px;
        border: 2px solid rgba(255,255,255,0.4);
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }
    .tz-doc-center {
        flex: 1 1 auto;
        text-align: center;
        order: 2;
        color: #fffbeb;
    }
    .tz-doc-center .country-name {
        font-size: 1.2rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        color: #fef08a;
        text-shadow: 0 0 14px rgba(250, 204, 21, 0.35);
        margin-bottom: 6px;
    }
    .tz-doc-center .office-name {
        font-size: 0.9rem;
        font-weight: 600;
        line-height: 1.35;
        color: #fef9c3;
        margin-bottom: 12px;
    }
    .tz-doc-center .school-name {
        font-size: 1.8rem;
        font-weight: 800;
        margin: 0 0 8px;
        color: #ecfccb;
        text-shadow: 0 1px 3px rgba(0,0,0,0.25);
        letter-spacing: -0.02em;
        line-height: 1.3;
    }
    .tz-doc-center .school-details {
        margin: 0;
        font-size: 1rem;
        line-height: 1.5;
        color: #d9f99d;
        opacity: 0.95;
    }
    .tz-doc-right-logo {
        flex: 0 0 auto;
        order: 3;
    }
    .tz-doc-right-logo img {
        width: 120px;
        height: 130px;
        object-fit: contain;
        background: rgba(255,255,255,0.2);
        border-radius: 18px;
        padding: 12px;
        border: 2px solid rgba(255,255,255,0.4);
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }
    @media print {
        .tz-doc-header-wrap { border-radius: 0; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>
<div class="tz-doc-header-wrap">
    <div class="tz-doc-header">
        <div class="tz-doc-left-logo">
            <img src="{{ asset('images/school-logo.png') }}" alt="School Logo">
        </div>
        <div class="tz-doc-center">
            <div class="country-name">THE UNITED REPUBLIC OF TANZANIA</div>
            <div class="office-name">PRESIDENT'S OFFICE, REGIONAL ADMINISTRATION AND LOCAL GOVERNMENT</div>
            <div class="school-name">Gangilonga English Medium — Pre & Primary School</div>
            <div class="school-motto" style="font-size: 1rem; font-weight: 600; color: #fef08a; text-shadow: 0 0 10px rgba(250, 204, 21, 0.3); margin-top: 4px; letter-spacing: 0.05em;">MOTTO: QUEST FOR EXCELLENCE</div>
            <div class="school-details">P.O. Box 123, Iringa, Tanzania — Tel: +255 22 000 0000 — info@gangilonga.ac.tz</div>
        </div>
        <div class="tz-doc-right-logo">
            @if($tamisemiUrl)
            <img src="{{ $tamisemiUrl }}" alt="TAMISEMI">
            @endif
        </div>
    </div>
</div>
@endif
