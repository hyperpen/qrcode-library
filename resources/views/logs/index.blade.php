@extends('layouts.app')
@section('title', 'Logbook – ISPSC Library')
@section('page-title', 'Logbook')
@section('page-subtitle', 'Student entry and exit records')

@section('top-bar-actions')
    <button onclick="openModal('manualLogModal')" class="btn btn-out btn-sm">
        <i class="fas fa-pen"></i> Manual Entry
    </button>
    <a href="{{ route('logs.export') }}" class="btn btn-gr btn-sm">
        <i class="fas fa-file-csv"></i> Export CSV
    </a>
@endsection

@push('styles')
<style>
.filter-bar{display:flex;gap:10px;margin-bottom:18px;flex-wrap:wrap;align-items:center;}
.si-wrap{position:relative;flex:1;min-width:200px;}
.si-wrap i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--t4);font-size:13px;pointer-events:none;}
.si{width:100%;background:#fff;border:1px solid var(--ibd);border-radius:var(--rs);padding:10px 12px 10px 36px;color:var(--t1);font-size:13.5px;font-family:'Inter',sans-serif;}
.si:focus{outline:none;border-color:var(--gr);box-shadow:0 0 0 3px rgba(46,125,50,.1);}
.fsel{background:#fff;border:1px solid var(--ibd);border-radius:var(--rs);padding:10px 12px;color:var(--t1);font-size:13px;font-family:'Inter',sans-serif;min-width:120px;}
.fsel:focus{outline:none;border-color:var(--gr);}

.log-stats{display:flex;gap:12px;margin-bottom:18px;flex-wrap:wrap;}
.ls{flex:1;min-width:130px;background:#fff;border:1px solid #dde1e7;border-radius:var(--rs);padding:13px 15px;display:flex;align-items:center;gap:10px;box-shadow:0 1px 3px rgba(0,0,0,.04);}
.ls-ico{width:34px;height:34px;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0;}
.ls-val{font-size:22px;font-weight:800;line-height:1;}
.ls-lbl{font-size:11px;color:var(--t4);margin-top:2px;}

.log-tbl{width:100%;border-collapse:collapse;}
.log-tbl th{font-size:10.5px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--t3);padding:10px 14px;border-bottom:2px solid #eaecf0;text-align:left;background:#fafbfc;}
.log-tbl td{padding:11px 14px;font-size:13.5px;border-bottom:1px solid #f3f4f6;color:var(--t2);}
.log-tbl tr:last-child td{border-bottom:none;}
.log-tbl tbody tr:hover td{background:#f8f9fb;}
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:600;}
.b-in{background:#dcfce7;color:#166534;border:1px solid #bbf7d0;}
.b-out{background:#fef2f2;color:#991b1b;border:1px solid #fecaca;}
.s-av{width:28px;height:28px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff;flex-shrink:0;}
</style>
@endpush

@section('content')

{{-- Log Stats --}}
<div class="log-stats">
    <div class="ls">
        <div class="ls-ico" style="background:#eff6ff;color:#1d4ed8;"><i class="fas fa-list"></i></div>
        <div><div class="ls-val" style="color:#1d4ed8;">{{ $totalLogs }}</div><div class="ls-lbl">Today's Total</div></div>
    </div>
    <div class="ls">
        <div class="ls-ico" style="background:#f0fdf4;color:var(--gr);"><i class="fas fa-sign-in-alt"></i></div>
        <div><div class="ls-val" style="color:var(--gr);">{{ $insLogs }}</div><div class="ls-lbl">Check-ins</div></div>
    </div>
    <div class="ls">
        <div class="ls-ico" style="background:#fef2f2;color:#dc2626;"><i class="fas fa-sign-out-alt"></i></div>
        <div><div class="ls-val" style="color:#dc2626;">{{ $outsLogs }}</div><div class="ls-lbl">Check-outs</div></div>
    </div>
    <div class="ls">
        <div class="ls-ico" style="background:#fefce8;color:var(--ywD);"><i class="fas fa-door-open"></i></div>
        <div><div class="ls-val" style="color:var(--ywD);">{{ $insLogs - $outsLogs }}</div><div class="ls-lbl">Inside Now</div></div>
    </div>
</div>

{{-- Filters --}}
<div class="filter-bar">
    <div class="si-wrap">
        <i class="fas fa-search"></i>
        <input type="text" class="si" id="searchInput" placeholder="Search by name or ID..." oninput="filterLogs()">
    </div>
    <select class="fsel" id="typeFilter" onchange="filterLogs()">
        <option value="">All Types</option>
        <option value="IN">IN</option>
        <option value="OUT">OUT</option>
    </select>
    <input type="date" class="fsel" id="dateFilter" value="{{ now()->format('Y-m-d') }}" onchange="filterLogs()">
    <button onclick="clearFilters()" class="btn btn-out btn-sm"><i class="fas fa-times"></i></button>
</div>

{{-- Table --}}
<div class="card" style="padding:0;overflow:hidden;">
    <table class="log-tbl" id="logTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Student</th>
                <th>Course</th>
                <th>Year</th>
                <th>Type</th>
                <th>Date</th>
                <th>Time</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
            <tr data-name="{{ strtolower($log->student_name) }}"
                data-id="{{ strtolower($log->student_id) }}"
                data-type="{{ $log->type }}"
                data-date="{{ \Carbon\Carbon::parse($log->created_at)->format('Y-m-d') }}">
                <td style="color:var(--t4);font-size:12px;font-weight:500;">{{ $loop->iteration }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <div class="s-av" style="background:linear-gradient(135deg,{{ $log->type==='IN' ? 'var(--gr),var(--grL)' : 'var(--mr),var(--mrL)' }})">
                            {{ strtoupper(substr($log->student_name,0,2)) }}
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:13px;color:var(--t1);">{{ $log->student_name }}</div>
                            <div style="font-size:10.5px;color:var(--t4);">{{ $log->student_id }}</div>
                        </div>
                    </div>
                </td>
                <td style="font-size:12.5px;color:var(--t3);">{{ $log->course }}</td>
                <td style="font-size:12.5px;color:var(--t3);">{{ $log->year }}</td>
                <td>
                    <span class="badge {{ $log->type==='IN' ? 'b-in' : 'b-out' }}">
                        <i class="fas fa-{{ $log->type==='IN' ? 'sign-in-alt' : 'sign-out-alt' }}"></i>
                        {{ $log->type }}
                    </span>
                </td>
                <td style="font-size:12.5px;color:var(--t3);">{{ \Carbon\Carbon::parse($log->created_at)->format('M d, Y') }}</td>
                <td style="font-weight:600;font-variant-numeric:tabular-nums;">{{ \Carbon\Carbon::parse($log->created_at)->format('h:i:s A') }}</td>
                <td>
                    <form method="POST" action="{{ route('logs.destroy', $log->id) }}" onsubmit="return confirm('Delete this log?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-del btn-sm" style="padding:4px 9px;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;padding:52px 20px;color:var(--t4);">
                    <i class="fas fa-clipboard" style="font-size:36px;display:block;margin-bottom:12px;opacity:.2;"></i>
                    <span style="font-size:14px;color:var(--t3);">No log entries found</span>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Manual Entry Modal --}}
<div class="modal-overlay" id="manualLogModal">
    <div class="modal" style="max-width:420px;">
        <div class="modal-header">
            <span class="modal-title"><i class="fas fa-pen" style="margin-right:7px;color:var(--gr);"></i>Manual Log Entry</span>
            <button class="modal-close" onclick="closeModal('manualLogModal')"><i class="fas fa-times"></i></button>
        </div>
        <form method="POST" action="{{ route('logs.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Student ID</label>
                <input type="text" name="student_id" class="form-control" placeholder="e.g. 2024-00101" required>
            </div>
            <div class="form-group">
                <label class="form-label">Entry Type</label>
                <select name="type" class="form-control" required>
                    <option value="IN">IN – Entering library</option>
                    <option value="OUT">OUT – Leaving library</option>
                </select>
            </div>
            <div style="display:flex;gap:9px;padding-top:14px;border-top:1px solid #eaecf0;">
                <button type="button" onclick="closeModal('manualLogModal')" class="btn btn-out" style="flex:1;justify-content:center;">Cancel</button>
                <button type="submit" class="btn btn-mr" style="flex:2;justify-content:center;"><i class="fas fa-save"></i> Save Entry</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function filterLogs() {
    const s = document.getElementById('searchInput').value.toLowerCase();
    const t = document.getElementById('typeFilter').value;
    const d = document.getElementById('dateFilter').value;
    document.querySelectorAll('#logTable tbody tr[data-name]').forEach(row => {
        const nm = row.dataset.name.includes(s) || row.dataset.id.includes(s);
        const tm = !t || row.dataset.type === t;
        const dm = !d || row.dataset.date === d;
        row.style.display = nm && tm && dm ? '' : 'none';
    });
}
function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('typeFilter').value  = '';
    document.getElementById('dateFilter').value  = '{{ now()->format("Y-m-d") }}';
    filterLogs();
}
</script>
@endpush
