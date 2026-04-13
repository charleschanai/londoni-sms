@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Matangazo' : 'Notices')
@section('page-title', app()->getLocale() === 'sw' ? 'Simamia Matangazo' : 'Manage Notices')

@section('content')
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-megaphone-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Matangazo Yote' : 'All Notices' }}
        </h5>
        <a href="{{ route('admin.notices.create') }}" class="btn-lsms-primary">
            <i class="bi bi-plus-circle-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Tangazo Jipya' : 'New Notice' }}
        </a>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Kichwa' : 'Title' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Walengwa' : 'Audience' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Mwandishi' : 'Author' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Hali' : 'Status' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Tarehe' : 'Date' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Vitendo' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notices as $i => $notice)
                    <tr>
                        <td>{{ $notices->firstItem() + $i }}</td>
                        <td>
                            <span class="fw-600">{{ Str::limit($notice->title, 50) }}</span>
                            <br><span class="text-muted small">{{ Str::limit($notice->content, 60) }}</span>
                        </td>
                        <td>
                            @php $audienceColors = ['all'=>'lsms-badge-blue','teachers'=>'lsms-badge-green','students'=>'lsms-badge-orange','parents'=>'']; @endphp
                            <span class="lsms-badge {{ $audienceColors[$notice->audience] ?? '' }}">
                                @switch($notice->audience)
                                    @case('all')      {{ app()->getLocale() === 'sw' ? 'Wote' : 'Everyone' }} @break
                                    @case('teachers') {{ app()->getLocale() === 'sw' ? 'Walimu' : 'Teachers' }} @break
                                    @case('students') {{ app()->getLocale() === 'sw' ? 'Wanafunzi' : 'Students' }} @break
                                    @case('parents')  {{ app()->getLocale() === 'sw' ? 'Wazazi' : 'Parents' }} @break
                                @endswitch
                            </span>
                        </td>
                        <td>{{ $notice->creator->name ?? '—' }}</td>
                        <td>
                            @if($notice->is_active)
                                <span class="status-badge status-active">{{ app()->getLocale() === 'sw' ? 'Hai' : 'Active' }}</span>
                            @else
                                <span class="status-badge status-inactive">{{ app()->getLocale() === 'sw' ? 'Imezimwa' : 'Inactive' }}</span>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $notice->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.notices.edit', $notice) }}" class="action-btn action-btn-warning">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.notices.destroy', $notice) }}" class="d-inline"
                                      onsubmit="return confirm('{{ app()->getLocale() === 'sw' ? 'Futa tangazo?' : 'Delete notice?' }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-btn action-btn-danger">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5">
                        <div class="empty-state"><i class="bi bi-megaphone"></i>
                            <p>{{ app()->getLocale() === 'sw' ? 'Hakuna matangazo.' : 'No notices yet.' }}</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($notices->hasPages())
    <div class="lsms-card-body border-top">{{ $notices->links() }}</div>
    @endif
</div>
@endsection
