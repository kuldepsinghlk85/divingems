@extends('layouts.admin')

@section('title', 'Activity Audit Log — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Activity Log')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Security & Activity Audit Log</h1>
            <p class="admin-page-sub">Chronological immutable record of administrator actions, catalogue edits, and order updates.</p>
        </div>
    </div>

    <div class="admin-card">
        <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px;">System Activity Trail ({{ $logs->total() }})</h2>

        @if($logs->count() > 0)
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 170px;">Timestamp</th>
                        <th>Administrator</th>
                        <th>Module / Scope</th>
                        <th>Action Performed</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                        <tr>
                            <td style="font-size: 0.82rem; color: #7A7670;">
                                {{ $log->created_at->format('M d, Y H:i:s') }}
                            </td>
                            <td>
                                <strong>{{ $log->user ? $log->user->name : 'System / Auto' }}</strong>
                            </td>
                            <td>
                                <span style="background: #FAF9F6; border: 1px solid #E8E5DF; padding: 2px 7px; border-radius: 3px; font-size: 0.78rem; font-family: monospace;">
                                    {{ $log->module ?? 'General' }}
                                </span>
                            </td>
                            <td>
                                {{ $log->action }}
                                @if($log->record_id)
                                    <span style="font-size: 0.78rem; color: #A67C37;">#{{ $log->record_id }}</span>
                                @endif
                            </td>
                            <td style="font-size: 0.8rem; color: #7A7670; font-family: monospace;">
                                {{ $log->ip_address ?? '127.0.0.1' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top: 20px;">
                {{ $logs->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 40px; color: #7A7670;">
                <p>No activity records logged yet.</p>
            </div>
        @endif
    </div>

@endsection
