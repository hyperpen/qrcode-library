@extends('layouts.app')
@section('title', 'Dashboard – ISPSC Library')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Overview of library activity')

@section('top-bar-actions')
    <a href="{{ route('students.create') }}" class="btn btn-mr btn-sm">
        <i class="fas fa-plus"></i> Add Student
    </a>
@endsection

@push('styles')
<style>
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px;margin-bottom:24px;}
.stat-card{background:#fff;border:1px solid #dde1e7;border-radius:10px;padding:20px;position:relative;overflow:hidden;border-left:4px solid transparent;box-shadow:0 1px 4px rgba(0,0,0,.05);transition:transform .15s,box-shadow .15s;}
.stat-card:hover{transform:translateY(-2px);box-shadow:0 5px 16px rgba(0,0,0,.1);}
.stat-card.g{border-left-color:#2e7d32;}.stat-card.m{border-left-color:#7b1c2c;}.stat-card.y{border-left-color:#c9a000;}.stat-card.b{border-left-color:#1d4ed8;}
.stat-lbl{font-size:10.5px;font-weight:600;text-transform:uppercase;letter-spacing:.6px;color:var(--t3);margin-bottom:8px;}
.stat-val{font-size:34px;font-weight:800;line-height:1;margin-bottom:5px;}
.stat-card.g .stat-val{color:#2e7d32;}.stat-card.m .stat-val{color:#7b1c2c;}.stat-card.y .stat-val{color:#c9a000;}.stat-card.b .stat-val{color:#1d4ed8;}
.stat-sub{font-size:11.5px;color:var(--t4);}
.stat-ico{position:absolute;top:18px;right:18px;font-size:24px;opacity:.09;}
.content-grid{display:grid;grid-template-columns:1fr 330px;gap:16px;}
.dash-tbl{width:100%;border-collapse:collapse;}
.dash-tbl th{font-size:10.5px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--t3);padding:10px 14px;border-bottom:2px solid #eaecf0;text-align:left;background:#fafbfc;}
.dash-tbl td{padding:11px 14px;font-size:13.5px;border-bottom:1px solid #f3f4f6;color:var(--t2);}
.dash-tbl tr:last-child td{border-bottom:none;}
.dash-tbl tbody tr:hover td{background:#f8f9fb;}
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:600;}
.b-in{background:#dcfce7;color:#166534;border:1px solid #bbf7d0;}
.b-out{background:#fef2f2;color:#991b1b;border:1px solid #fecaca;}
.act-item{display:flex;align-items:center;gap:11px;padding:10px 0;border-bottom:1px solid #f3f4f6;}
.act-item:last-child{border-bottom:none;}
.act-av{width:36px;height:36px;border-radius:8px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#fff;}
.act-name{font-size:13.5px;font-weight:600;color:var(--t1);}
.act-det{font-size:11.5px;color:var(--t4);margin-top:1px;}
.act-t{font-size:11.5px;color:var(--t4);margin-left:auto;}
</style>
@endpush

@section('content')
<div class="stats-grid">
    <div class="stat-card g"><i class="fas fa-users stat-ico"></i>
        <div class="stat-lbl">Total Students</div>
        <div class="stat-val">{{ $totalStudents }}</div>
        <div class="stat-sub">Registered</div>
    </div>
    <div class="stat-card m"><i class="fas fa-sign-in-alt stat-ico"></i>
        <div class="stat-lbl">Today's Visits</div>
        <div class="stat-val">{{ $todayLogs }}</div>
        <div class="stat-sub">{{ now()->format('M d, Y') }}</div>
    </div>
    <div class="stat-card y"><i class="fas fa-door-open stat-ico"></i>
        <div class="stat-lbl">Currently Inside</div>
        <div class="stat-val">{{ $currentlyInside }}</div>
        <div class="stat-sub">Active now</div>
    </div>
    <div class="stat-card b"><i class="fas fa-chart-bar stat-ico"></i>
        <div class="stat-lbl">Total Logs</div>
        <div class="stat-val">{{ $totalLogs }}</div>
        <div class="stat-sub">All time</div>
    </div>
</div>

<div class="content-grid">
    <div class="card" style="padding:0;overflow:hidden;">
        <div class="card-hd" style="padding:16px 20px 12px;">
            <span class="card-ttl">Recent Log Entries</span>
            <a href="{{ route('logs.index') }}" class="btn btn-out btn-sm">View All</a>
        </div>
        @if($recentLogs->isEmpty())
            <div style="text-align:center;padding:48px 20px;color:var(--t4);">
                <i class="fas fa-clipboard" style="font-size:36px;margin-bottom:12px;display:block;opacity:.25;"></i>
                <p style="font-size:14px;color:var(--t3);">No logs recorded yet</p>
            </div>
        @else
        <table class="dash-tbl">
            <thead><tr><th>Student</th><th>Course</th><th>Type</th><th>Time</th></tr></thead>
            <tbody>
                @foreach($recentLogs as $log)
                <tr>
                    <td>
                        <div style="font-weight:600;color:var(--t1);">{{ $log->student_name }}</div>
                        <div style="font-size:11px;color:var(--t4);">{{ $log->student_id }}</div>
                    </td>
                    <td style="color:var(--t3);font-size:12.5px;">{{ $log->course }}</td>
                    <td>
                        <span class="badge {{ $log->type==='IN' ? 'b-in' : 'b-out' }}">
                            <i class="fas fa-{{ $log->type==='IN' ? 'sign-in-alt' : 'sign-out-alt' }}"></i>
                            {{ $log->type }}
                        </span>
                    </td>
                    <td style="font-weight:600;font-variant-numeric:tabular-nums;">
                        {{ \Carbon\Carbon::parse($log->created_at)->format('h:i A') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    <div style="display:flex;flex-direction:column;gap:14px;">
        <div class="card">
            <div class="card-hd">
                <span class="card-ttl" style="font-size:13px;">Currently Inside</span>
                <span class="badge b-in">{{ $currentlyInside }}</span>
            </div>
            @forelse($studentsInside as $s)
            <div class="act-item">
                <div class="act-av" style="background:linear-gradient(135deg,var(--gr),var(--grL))">
                    {{ strtoupper(substr($s->student_name,0,2)) }}
                </div>
                <div>
                    <div class="act-name">{{ $s->student_name }}</div>
                    <div class="act-det">{{ $s->course }} · {{ $s->year }}</div>
                </div>
                <div class="act-t">{{ \Carbon\Carbon::parse($s->created_at)->format('h:i A') }}</div>
            </div>
            @empty
            <p style="font-size:13px;color:var(--t4);text-align:center;padding:16px 0;">Library is empty</p>
            @endforelse
        </div>

        <div class="card">
            <div class="card-hd" style="margin-bottom:12px;"><span class="card-ttl" style="font-size:13px;">Today's Summary</span></div>
            <div style="display:flex;flex-direction:column;gap:11px;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:13px;color:var(--t2);"><i class="fas fa-sign-in-alt" style="color:var(--gr);margin-right:8px;width:14px;"></i>Check-ins</span>
                    <span style="font-size:18px;font-weight:800;color:var(--gr);">{{ $todayIns }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:13px;color:var(--t2);"><i class="fas fa-sign-out-alt" style="color:#dc2626;margin-right:8px;width:14px;"></i>Check-outs</span>
                    <span style="font-size:18px;font-weight:800;color:#dc2626;">{{ $todayOuts }}</span>
                </div>
                <div style="border-top:1px solid #eaecf0;padding-top:11px;display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:13px;color:var(--t2);"><i class="fas fa-user-plus" style="color:#1d4ed8;margin-right:8px;width:14px;"></i>New Students</span>
                    <span style="font-size:18px;font-weight:800;color:#1d4ed8;">{{ $newStudentsToday }}</span>
                </div>
            </div>
        </div>

        <div class="card" style="border-left:4px solid var(--gr);">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:11px;">
                <div style="width:34px;height:34px;background:linear-gradient(135deg,var(--gr),var(--grL));border-radius:7px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;flex-shrink:0;">
                    <i class="fas fa-microchip"></i>
                </div>
                <div>
                    <div style="font-size:13px;font-weight:700;color:var(--t1);">ESP32-CAM Ready</div>
                    <div style="font-size:10.5px;color:var(--t4);">IoT Integration</div>
                </div>
            </div>
            <code style="display:block;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:5px;padding:7px 11px;font-size:11.5px;color:var(--grD);margin-bottom:9px;">POST /api/scan</code>
            <a href="{{ route('api.docs') }}" class="btn btn-out btn-sm" style="width:100%;justify-content:center;">
                <i class="fas fa-book"></i> View API Docs
            </a>
        </div>
    </div>
</div>
@endsection
