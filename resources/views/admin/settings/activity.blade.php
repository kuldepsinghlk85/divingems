@extends('layouts.admin')

@section('title', 'Activity Logs — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Activity Logs')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Activity Logs</h1>
            <p class="admin-page-sub">Record of logins and product modifications ({{ $logs->total() }}).</p>
        </div>
        <div class="admin-header-buttons">
            @if($logs->total() > 0)
                <form action="{{ route('admin.activity.clear') }}" method="POST" onsubmit="return confirm('Are you sure you want to clear all activity logs?');" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-admin-white" style="display: inline-flex; align-items: center; gap: 6px; color: #DC2626;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                        Clear
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20;">
            {{ session('success') }}
        </div>
    @endif

    <div class="admin-card" style="padding: 0; overflow: hidden; border: 1.5px solid #EAE0CE;">
        @if($logs->count() > 0)
            <table class="admin-table">
                <thead>
                    <tr style="background: #FAF7F2; border-bottom: 1.5px solid #EAE0CE;">
                        <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: #78716C; padding: 14px 20px; width: 180px;">TIME</th>
                        <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: #78716C; padding: 14px 20px; width: 160px;">USER</th>
                        <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: #78716C; padding: 14px 20px; width: 220px;">ACTION</th>
                        <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: #78716C; padding: 14px 20px;">DETAIL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                        <tr style="border-bottom: 1px solid #FAF7F2;">
                            <td style="font-size: 0.84rem; color: #78716C; padding: 14px 20px; font-family: monospace;">
                                {{ $log->created_at->format('d/m/Y, h:i A') }}
                            </td>
                            <td style="font-size: 0.88rem; font-weight: 600; color: #141414; padding: 14px 20px;">
                                {{ $log->admin_name ?: ($log->user ? $log->user->name : 'Admin') }}
                            </td>
                            <td style="font-size: 0.85rem; color: #141414; padding: 14px 20px;">
                                <span style="background: #F5EFEB; color: #785A28; font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 4px; letter-spacing: 0.02em;">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td style="font-size: 0.84rem; color: #57534E; padding: 14px 20px;">
                                @if($log->entity_type)
                                    <strong>{{ $log->entity_type }}:</strong>
                                @endif
                                {{ is_array($log->details) ? json_encode($log->details) : ($log->details ?: 'Completed successfully.') }}
                                @if($log->ip_address)
                                    <span style="font-size: 0.76rem; color: #A8A29E; margin-left: 8px;">(IP: {{ $log->ip_address }})</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="padding: 16px 20px; border-top: 1px solid #EAE0CE;">
                {{ $logs->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 60px 20px; color: #78716C;">
                <p style="font-size: 1rem; color: #57534E; margin: 0;">No logs available yet.</p>
            </div>
        @endif
    </div>

@endsection
