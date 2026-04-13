<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ app()->getLocale() === 'sw' ? 'Kadi ya Matokeo' : 'Report Card' }} — {{ $student->full_name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f4f6f9; color: #1e293b; }
        .rc-page { max-width: 800px; margin: 20px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.12); }

        /* Header */
        .rc-header { background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 50%, #2563eb 100%); padding: 32px; color: #fff; }
        .rc-header-inner { display: flex; align-items: center; gap: 20px; }
        .rc-logo { width: 72px; height: 72px; background: rgba(255,255,255,0.15); border-radius: 50%; display:flex; align-items:center; justify-content:center; font-size: 32px; flex-shrink: 0; }
        .rc-school-name { font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; }
        .rc-school-sub { font-size: 13px; opacity: 0.85; margin-top: 4px; }
        .rc-card-title { text-align: center; margin-top: 20px; }
        .rc-card-title h2 { font-size: 18px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; opacity: 0.9; }
        .rc-divider { width: 60px; height: 3px; background: rgba(255,255,255,0.5); margin: 8px auto; border-radius: 2px; }

        /* Student Info */
        .rc-info { padding: 24px 32px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
        .rc-info-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .rc-info-item label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; color: #64748b; }
        .rc-info-item span { display: block; font-size: 14px; font-weight: 600; color: #1e293b; margin-top: 3px; }

        /* Results Table */
        .rc-body { padding: 24px 32px; }
        .rc-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        .rc-table th { background: #1e3a8a; color: #fff; padding: 10px 12px; text-align: left; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .rc-table td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; }
        .rc-table tbody tr:hover { background: #f8fafc; }
        .rc-table tbody tr:last-child td { border-bottom: none; }

        /* Grade badges */
        .gb { display: inline-block; padding: 3px 10px; border-radius: 4px; font-weight: 700; font-size: 12px; }
        .gb-A { background: #dcfce7; color: #166534; }
        .gb-B { background: #dbeafe; color: #1e40af; }
        .gb-C { background: #cffafe; color: #155e75; }
        .gb-D { background: #fef9c3; color: #713f12; }
        .gb-E, .gb-S { background: #f1f5f9; color: #475569; }
        .gb-F { background: #fee2e2; color: #991b1b; }

        /* Summary box */
        .rc-summary { margin-top: 20px; background: linear-gradient(135deg, #eff6ff, #dbeafe); border: 1px solid #bfdbfe; border-radius: 10px; padding: 20px; }
        .rc-summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; text-align: center; }
        .rss-item label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; color: #3b82f6; }
        .rss-item .rss-val { display: block; font-size: 24px; font-weight: 800; color: #1e3a8a; margin-top: 4px; }

        /* Division */
        .div-I    { color: #16a34a !important; }
        .div-II   { color: #2563eb !important; }
        .div-III  { color: #d97706 !important; }
        .div-IV   { color: #dc2626 !important; }
        .div-0    { color: #6b7280 !important; }

        /* Footer */
        .rc-footer { padding: 20px 32px; border-top: 1px solid #e2e8f0; }
        .rc-sigs { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-top: 16px; }
        .rc-sig { text-align: center; }
        .rc-sig-line { border-top: 1.5px solid #cbd5e1; padding-top: 6px; margin-top: 32px; font-size: 12px; color: #64748b; }
        .rc-printed { text-align: center; font-size: 11px; color: #94a3b8; margin-top: 16px; }

        /* Print controls */
        .print-controls { max-width: 800px; margin: 0 auto 16px; display: flex; gap: 10px; justify-content: flex-end; padding: 0 4px; }
        .print-btn { padding: 8px 20px; border-radius: 8px; border: none; font-family: inherit; font-size: 14px; font-weight: 600; cursor: pointer; }
        .print-btn-primary { background: #1e3a8a; color: #fff; }
        .print-btn-back { background: #f1f5f9; color: #475569; text-decoration: none; display:inline-flex; align-items:center; gap:6px; }

        @media print {
            body { background: white; }
            .print-controls { display: none; }
            .rc-page { box-shadow: none; border-radius: 0; margin: 0; }
        }
    </style>
</head>
<body>

<div class="print-controls">
    <a href="javascript:history.back()" class="print-btn print-btn-back">
        ← {{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
    </a>
    <button class="print-btn print-btn-primary" onclick="window.print()">
        🖨 {{ app()->getLocale() === 'sw' ? 'Chapisha' : 'Print' }}
    </button>
</div>

<div class="rc-page">
    <!-- Header -->
    <div class="rc-header">
        <div class="rc-header-inner">
            <div class="rc-logo">🎓</div>
            <div>
                <div class="rc-school-name">Londoni Secondary School</div>
                <div class="rc-school-sub">
                    P.O. Box 123, Dar es Salaam, Tanzania &nbsp;|&nbsp;
                    Tel: +255 22 000 0000 &nbsp;|&nbsp; info@londoniss.ac.tz
                </div>
            </div>
        </div>
        <div class="rc-card-title">
            <h2>{{ app()->getLocale() === 'sw' ? 'Kadi ya Matokeo ya Masomo' : 'Academic Report Card' }}</h2>
            <div class="rc-divider"></div>
            <div style="font-size:13px; opacity:0.85">
                {{ $exam->local_name }} — {{ $exam->term->academicYear->name ?? '' }}
            </div>
        </div>
    </div>

    <!-- Student Info -->
    <div class="rc-info">
        <div class="rc-info-grid">
            <div class="rc-info-item">
                <label>{{ app()->getLocale() === 'sw' ? 'Jina Kamili' : 'Full Name' }}</label>
                <span>{{ $student->full_name }}</span>
            </div>
            <div class="rc-info-item">
                <label>{{ app()->getLocale() === 'sw' ? 'Nambari ya Usajili' : 'Admission No' }}</label>
                <span>{{ $student->admission_number }}</span>
            </div>
            <div class="rc-info-item">
                <label>{{ app()->getLocale() === 'sw' ? 'Darasa / Mkondo' : 'Class / Stream' }}</label>
                <span>{{ $student->stream?->full_name ?? '—' }}</span>
            </div>
            <div class="rc-info-item">
                <label>{{ app()->getLocale() === 'sw' ? 'Jinsi' : 'Gender' }}</label>
                <span>{{ $student->gender === 'male' ? (app()->getLocale() === 'sw' ? 'Mvulana' : 'Male') : (app()->getLocale() === 'sw' ? 'Msichana' : 'Female') }}</span>
            </div>
            <div class="rc-info-item">
                <label>{{ app()->getLocale() === 'sw' ? 'Muhula' : 'Term' }}</label>
                <span>{{ $exam->term->name ?? '—' }}</span>
            </div>
            <div class="rc-info-item">
                <label>{{ app()->getLocale() === 'sw' ? 'Mwaka wa Masomo' : 'Academic Year' }}</label>
                <span>{{ $exam->academicYear->name ?? date('Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Results Table -->
    <div class="rc-body">
        <table class="rc-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ app()->getLocale() === 'sw' ? 'Somo' : 'Subject' }}</th>
                    <th>{{ app()->getLocale() === 'sw' ? 'Alama' : 'Marks' }}</th>
                    <th>{{ app()->getLocale() === 'sw' ? 'Daraja' : 'Grade' }}</th>
                    @if($levelType === 'o_level')
                    <th>{{ app()->getLocale() === 'sw' ? 'Pointi' : 'Points' }}</th>
                    @endif
                    <th>{{ app()->getLocale() === 'sw' ? 'Maelezo' : 'Remarks' }}</th>
                </tr>
            </thead>
            <tbody>
                @php $i = 1; @endphp
                @foreach($results as $result)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td><strong>{{ app()->getLocale() === 'sw' ? $result->subject->name_sw : $result->subject->name }}</strong></td>
                    <td>
                        @if($result->marks !== null)
                            <strong>{{ number_format($result->marks, 1) }}</strong>
                        @else
                            <span style="color:#94a3b8">—</span>
                        @endif
                    </td>
                    <td>
                        @if($result->grade)
                            <span class="gb gb-{{ $result->grade }}">{{ $result->grade }}</span>
                        @else —
                        @endif
                    </td>
                    @if($levelType === 'o_level')
                    <td>{{ $result->grade_point ?? '—' }}</td>
                    @endif
                    <td style="color:#64748b; font-size:12px">
                        @php
                            $remarks = [
                                'A' => (app()->getLocale() === 'sw' ? 'Bora Sana' : 'Excellent'),
                                'B' => (app()->getLocale() === 'sw' ? 'Nzuri' : 'Very Good'),
                                'C' => (app()->getLocale() === 'sw' ? 'Wastani' : 'Average'),
                                'D' => (app()->getLocale() === 'sw' ? 'Hafifu' : 'Below Average'),
                                'E' => (app()->getLocale() === 'sw' ? 'Duni' : 'Weak'),
                                'S' => (app()->getLocale() === 'sw' ? 'Ndogo' : 'Subsidiary'),
                                'F' => (app()->getLocale() === 'sw' ? 'Imefeli' : 'Fail'),
                            ];
                            echo $remarks[$result->grade] ?? '—';
                        @endphp
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Summary -->
        @if($summary)
        <div class="rc-summary">
            <div class="rc-summary-grid">
                <div class="rss-item">
                    <label>{{ app()->getLocale() === 'sw' ? 'Wastani' : 'Average' }}</label>
                    <span class="rss-val">{{ number_format($summary->average_marks, 1) }}%</span>
                </div>
                <div class="rss-item">
                    <label>{{ app()->getLocale() === 'sw' ? 'Divisheni' : 'Division' }}</label>
                    <span class="rss-val div-{{ $summary->division }}">{{ $summary->division }}</span>
                </div>
                <div class="rss-item">
                    <label>{{ app()->getLocale() === 'sw' ? 'Nafasi' : 'Position' }}</label>
                    <span class="rss-val">{{ $summary->position ?? '—' }}</span>
                </div>
                <div class="rss-item">
                    <label>{{ app()->getLocale() === 'sw' ? 'Masomo' : 'Subjects' }}</label>
                    <span class="rss-val">{{ $summary->subjects_count }}</span>
                </div>
            </div>
        </div>
        @endif

        <!-- Signatures -->
        <div class="rc-footer">
            <div class="rc-sigs">
                <div class="rc-sig">
                    <div class="rc-sig-line">{{ app()->getLocale() === 'sw' ? 'Mwalimu wa Darasa' : "Class Teacher's Signature" }}</div>
                </div>
                <div class="rc-sig">
                    <div class="rc-sig-line">{{ app()->getLocale() === 'sw' ? 'Mkurugenzi' : "Head Teacher's Signature" }}</div>
                </div>
                <div class="rc-sig">
                    <div class="rc-sig-line">{{ app()->getLocale() === 'sw' ? 'Mzazi / Mlezi' : "Parent/Guardian's Signature" }}</div>
                </div>
            </div>
            <div class="rc-printed">
                {{ app()->getLocale() === 'sw' ? 'Chapishwa:' : 'Printed:' }} {{ now()->format('d/m/Y H:i') }}
                &nbsp;&bull;&nbsp; Londoni Secondary School Management System
            </div>
        </div>
    </div>
</div>

</body>
</html>