@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Matangazo' : 'Announcements')
@section('page-title', app()->getLocale() === 'sw' ? 'Simamia Matangazo' : 'Announcements')

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

<div class="row g-4">

    {{-- Post new announcement --}}
    <div class="col-lg-5">
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-megaphone-fill me-2" style="color:#d97706"></i>
                    {{ $sw ? 'Andika Tangazo' : 'Post Announcement' }}
                </h5>
            </div>
            <div class="lsms-card-body">
                <form method="POST" action="{{ route('teacher.announcements.store') }}" class="lsms-form">
                    @csrf
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ $sw ? 'Kichwa' : 'Title' }} *</label>
                        <input type="text" name="title" value="{{ old('title') }}"
                               class="form-control-lsms @error('title') is-invalid @enderror"
                               placeholder="{{ $sw ? 'Kichwa cha tangazo...' : 'Announcement title...' }}" required>
                        @error('title')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ $sw ? 'Ujumbe' : 'Message' }} *</label>
                        <textarea name="content" rows="4" class="form-control-lsms @error('content') is-invalid @enderror"
                                  placeholder="{{ $sw ? 'Andika ujumbe...' : 'Write your message...' }}"
                                  required>{{ old('content') }}</textarea>
                        @error('content')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ $sw ? 'Walengwa' : 'Audience' }} *</label>
                        <select name="audience" class="form-select-lsms" required>
                            <option value="students" {{ old('audience')==='students' ? 'selected' : '' }}>
                                {{ $sw ? 'Wanafunzi' : 'Students' }}
                            </option>
                            <option value="all" {{ old('audience')==='all' ? 'selected' : '' }}>
                                {{ $sw ? 'Wote' : 'Everyone' }}
                            </option>
                            <option value="parents" {{ old('audience')==='parents' ? 'selected' : '' }}>
                                {{ $sw ? 'Wazazi' : 'Parents' }}
                            </option>
                        </select>
                    </div>
                    <button type="submit" class="btn-lsms-primary w-100">
                        <i class="bi bi-send-fill me-2"></i>
                        {{ $sw ? 'Tuma Tangazo' : 'Post Announcement' }}
                    </button>
                </form>
            </div>
        </div>

        {{-- School notices --}}
        @if($schoolNotices->count())
        <div class="lsms-card mt-4">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-building me-2"></i>
                    {{ $sw ? 'Matangazo ya Shule' : 'School Notices' }}
                </h5>
            </div>
            <div class="lsms-card-body p-0">
                @foreach($schoolNotices as $n)
                <div style="padding:12px 18px;border-bottom:1px solid #f1f5f9">
                    <div style="font-size:13px;font-weight:700;margin-bottom:3px">{{ $n->title }}</div>
                    <div style="font-size:12px;color:#64748b">{{ Str::limit($n->content, 80) }}</div>
                    <div style="font-size:11px;color:#94a3b8;margin-top:4px">{{ $n->created_at->diffForHumans() }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- My announcements --}}
    <div class="col-lg-7">
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-list-ul me-2"></i>
                    {{ $sw ? 'Matangazo Yangu' : 'My Announcements' }}
                    <span class="ms-2 lsms-badge lsms-badge-orange">{{ $myAnnouncements->total() }}</span>
                </h5>
            </div>
            <div class="lsms-card-body p-0">
                @forelse($myAnnouncements as $n)
                <div style="padding:14px 18px;border-bottom:1px solid #f1f5f9">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px">
                        <div style="flex:1">
                            <div style="font-size:14px;font-weight:700;margin-bottom:4px">{{ $n->title }}</div>
                            <div style="font-size:13px;color:#475569;margin-bottom:8px">{{ $n->content }}</div>
                            <div style="display:flex;gap:8px;align-items:center">
                                @php
                                    $audColors = ['all'=>'lsms-badge-blue','students'=>'lsms-badge-green','parents'=>'lsms-badge-orange'];
                                    $audLabels = ['all'=>($sw?'Wote':'Everyone'),'students'=>($sw?'Wanafunzi':'Students'),'parents'=>($sw?'Wazazi':'Parents')];
                                @endphp
                                <span class="lsms-badge {{ $audColors[$n->audience] ?? '' }}">
                                    {{ $audLabels[$n->audience] ?? $n->audience }}
                                </span>
                                <span style="font-size:11px;color:#94a3b8">
                                    <i class="bi bi-clock me-1"></i>{{ $n->created_at->diffForHumans() }}
                                </span>
                                @if($n->is_active)
                                <span class="status-badge status-active" style="font-size:10px;padding:2px 8px">
                                    {{ $sw ? 'Hai' : 'Active' }}
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="empty-state py-5">
                    <i class="bi bi-megaphone"></i>
                    <p>{{ $sw ? 'Bado haujatuma tangazo lolote.' : 'No announcements posted yet.' }}</p>
                </div>
                @endforelse
            </div>
            @if($myAnnouncements->hasPages())
            <div class="lsms-card-body border-top">{{ $myAnnouncements->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection