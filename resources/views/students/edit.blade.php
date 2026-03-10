@extends('layouts.app')
@section('title','Edit Student')
@section('page-title','Edit Student')
@section('page-subtitle','Update student profile information')

@section('top-bar-actions')
    <a href="{{ route('students.index') }}" class="btn btn-out btn-sm">
        <i class="fas fa-arrow-left"></i> Back to Students
    </a>
@endsection

@push('styles')
<style>
.edit-layout { display:grid; grid-template-columns:1fr 360px; gap:22px; max-width:920px; }

/* ── Student Banner ── */
.stu-banner {
    display:flex; align-items:center; gap:16px;
    background:#fff;
    border:1px solid #dde1e7;
    border-left:4px solid var(--gr);
    border-radius:10px;
    padding:16px 20px;
    margin-bottom:20px;
    box-shadow:0 1px 4px rgba(0,0,0,.05);
}
.stu-av {
    width:50px; height:50px; border-radius:12px; flex-shrink:0;
    background:linear-gradient(135deg,var(--mr),var(--mrL));
    display:flex; align-items:center; justify-content:center;
    font-size:17px; font-weight:800; color:#fff;
    font-family:'Inter',sans-serif;
}
.stu-name { font-size:17px; font-weight:800; color:var(--t1); line-height:1.2; }
.stu-meta { font-size:12px; color:var(--t3); margin-top:2px; }
.stu-id   { font-size:11px; color:var(--gr); font-weight:600; margin-top:3px; }

.unsaved-badge {
    margin-left:auto; display:none; align-items:center; gap:5px;
    background:#fefce8; border:1px solid #fde68a;
    color:#92400e; font-size:11px; font-weight:600;
    padding:4px 12px; border-radius:20px; flex-shrink:0;
}
.unsaved-badge.show { display:flex; }

/* ── ID Card Preview ── */
.prev-wrap {
    background:#fff;
    border:1px solid #dde1e7;
    border-radius:10px;
    padding:18px;
    position:sticky; top:80px; height:fit-content;
    box-shadow:0 1px 4px rgba(0,0,0,.05);
}
.prev-label {
    font-size:13px; font-weight:700; color:var(--t1);
    margin-bottom:14px;
    display:flex; align-items:center; gap:7px;
}
.id-card-prev {
    background:linear-gradient(145deg,#1a3a5c 0%,#1e4976 55%,#2563a8 100%);
    border-radius:13px; padding:18px; position:relative; overflow:hidden;
    min-height:190px; margin-bottom:14px;
    border:1px solid rgba(99,179,237,.25);
    box-shadow:0 6px 24px rgba(26,58,92,.35);
}
.id-card-prev::after {
    content:''; position:absolute; top:-40px; right:-40px;
    width:130px; height:130px; border-radius:50%;
    background:rgba(99,179,237,.06);
    pointer-events:none;
}
.id-stripe  { height:3px; background:linear-gradient(90deg,#63b3ed,#fff,#63b3ed); border-radius:2px; margin-bottom:13px; }
.id-school  { font-size:8px; font-weight:700; letter-spacing:2px; color:rgba(255,255,255,.45); text-transform:uppercase; margin-bottom:13px; display:flex; align-items:center; gap:7px; }
.id-school-line { flex:1; height:1px; background:rgba(255,255,255,.12); }
.id-body    { display:flex; align-items:flex-end; gap:12px; }
.id-avatar  { width:52px; height:52px; border-radius:9px; flex-shrink:0; background:rgba(99,179,237,.2); border:2px solid rgba(99,179,237,.5); display:flex; align-items:center; justify-content:center; font-size:18px; font-weight:800; color:#63b3ed; }
.id-name    { font-size:15px; font-weight:800; color:#fff; margin-bottom:3px; line-height:1.2; }
.id-course  { font-size:9.5px; color:rgba(255,255,255,.6); margin-bottom:2px; }
.id-num     { font-size:11px; color:#63b3ed; font-weight:600; }
.id-qr-box  { position:absolute; bottom:12px; right:12px; width:52px; height:52px; background:#fff; border-radius:6px; display:flex; align-items:center; justify-content:center; overflow:hidden; }
.id-qr-box canvas { width:46px !important; height:46px !important; }

/* ── Mini log table ── */
.mini-tbl   { width:100%; border-collapse:collapse; }
.mini-tbl th { font-size:10px; font-weight:600; letter-spacing:.8px; text-transform:uppercase; color:var(--t4); padding:8px 11px; border-bottom:2px solid #eaecf0; text-align:left; background:#fafbfc; }
.mini-tbl td { padding:9px 11px; font-size:12px; border-bottom:1px solid #f3f4f6; color:var(--t2); }
.mini-tbl tr:last-child td { border-bottom:none; }
.mini-tbl tbody tr:hover td { background:#f8f9fb; }
.badge { display:inline-flex; align-items:center; gap:4px; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:600; }
.b-in  { background:#dcfce7; color:#166534; border:1px solid #bbf7d0; }
.b-out { background:#fef2f2; color:#991b1b; border:1px solid #fecaca; }

/* ── Locked field ── */
.field-locked { background:#f8f9fa !important; color:var(--t3) !important; cursor:not-allowed; }

/* ── Changed highlight ── */
.inp-changed { border-color:#f0c020 !important; box-shadow:0 0 0 3px rgba(240,192,32,.12) !important; }
</style>
@endpush

@section('content')

{{-- Student Banner --}}
<div class="stu-banner">
    <div class="stu-av" id="bannerAv">{{ strtoupper(substr($student->name,0,2)) }}</div>
    <div>
        <div class="stu-name" id="bannerName">{{ $student->name }}</div>
        <div class="stu-meta" id="bannerMeta">{{ $student->course }} · {{ $student->year }}</div>
        <div class="stu-id"><i class="fas fa-id-card"></i>&nbsp;{{ $student->student_id }}</div>
    </div>
    <div class="unsaved-badge" id="unsavedBadge">
        <i class="fas fa-pencil-alt"></i> Unsaved changes
    </div>
</div>

<div class="edit-layout">

    {{-- ── Form ── --}}
    <div class="card">
        <div class="card-hd">
            <span class="card-ttl">
                <i class="fas fa-user-edit" style="color:var(--gr);margin-right:8px;"></i>Edit Student Profile
            </span>
            <span style="font-size:11px;color:var(--t4);">
                Registered: {{ $student->created_at->format('M d, Y') }}
            </span>
        </div>

        @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:12px 14px;margin-bottom:16px;display:flex;gap:10px;color:#991b1b;font-size:13px;">
                <i class="fas fa-exclamation-circle" style="margin-top:2px;flex-shrink:0;"></i>
                <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
            </div>
        @endif

        <form action="{{ route('students.update', $student->id) }}" method="POST" id="editForm">
            @csrf
            @method('PUT')

            {{-- Student ID — read only --}}
            <div class="form-group">
                <label class="form-label">
                    Student ID
                    <span style="font-size:9.5px;color:var(--t4);text-transform:none;letter-spacing:0;margin-left:8px;font-weight:400;">
                        <i class="fas fa-lock"></i> Cannot be changed (embedded in QR code)
                    </span>
                </label>
                <input type="text" value="{{ $student->student_id }}"
                       class="form-control field-locked" readonly>
            </div>

            {{-- Full Name --}}
            <div class="form-group">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" id="inp-name" class="form-control"
                       value="{{ old('name', $student->name) }}" required
                       placeholder="e.g. Jhun Lander Lustina"
                       oninput="trackChange(this,'{{ addslashes($student->name) }}'); updatePreview()">
            </div>

            {{-- Course --}}
            <div class="form-group">
                <label class="form-label">Course / Program *</label>
                @include('partials.course-select', ['selected' => old('course', $student->course)])
            </div>

            {{-- Year --}}
            <div class="form-group">
                <label class="form-label">Year / Grade Level *</label>
                <select name="year" id="inp-year" class="form-control" required
                        onchange="trackChange(this,'{{ $student->year }}'); updatePreview()">
                    <option value="">— Select Year / Grade Level —</option>
                    <optgroup label="Graduate">
                        <option value="1st Year Graduate" {{ old('year',$student->year)=='1st Year Graduate'?'selected':'' }}>1st Year Graduate</option>
                        <option value="2nd Year Graduate" {{ old('year',$student->year)=='2nd Year Graduate'?'selected':'' }}>2nd Year Graduate</option>
                    </optgroup>
                    <optgroup label="College">
                        <option value="1st Year" {{ old('year',$student->year)=='1st Year'?'selected':'' }}>1st Year</option>
                        <option value="2nd Year" {{ old('year',$student->year)=='2nd Year'?'selected':'' }}>2nd Year</option>
                        <option value="3rd Year" {{ old('year',$student->year)=='3rd Year'?'selected':'' }}>3rd Year</option>
                        <option value="4th Year" {{ old('year',$student->year)=='4th Year'?'selected':'' }}>4th Year</option>
                        <option value="5th Year" {{ old('year',$student->year)=='5th Year'?'selected':'' }}>5th Year</option>
                    </optgroup>
                    <optgroup label="Senior High School">
                        <option value="Grade 11" {{ old('year',$student->year)=='Grade 11'?'selected':'' }}>Grade 11</option>
                        <option value="Grade 12" {{ old('year',$student->year)=='Grade 12'?'selected':'' }}>Grade 12</option>
                    </optgroup>

                </select>
            </div>

            <div style="display:flex;gap:9px;margin-top:8px;padding-top:18px;border-top:1px solid #eaecf0;">
                <a href="{{ route('students.index') }}" class="btn btn-out" style="flex:1;justify-content:center;">
                    Cancel
                </a>
                <button type="button" id="resetBtn" onclick="resetForm()"
                        class="btn btn-out" style="display:none;justify-content:center;">
                    <i class="fas fa-undo"></i> Reset
                </button>
                <button type="submit" class="btn btn-gr" style="flex:2;justify-content:center;">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </form>
    </div>

    {{-- ── Right column ── --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        {{-- ID Card Preview --}}
        <div class="prev-wrap">
            <div class="prev-label">
                <i class="fas fa-id-card" style="color:var(--ywD);"></i> ID Card Preview
            </div>
            <div class="id-card-prev">
                <div class="id-stripe"></div>
                <div class="id-school">
                    <span>Library System</span>
                    <div class="id-school-line"></div>
                </div>
                <div class="id-body">
                    <div class="id-avatar" id="prevAv">{{ strtoupper(substr($student->name,0,2)) }}</div>
                    <div>
                        <div class="id-name"   id="prevName">{{ $student->name }}</div>
                        <div class="id-course" id="prevCourse">{{ $student->course }} · {{ $student->year }}</div>
                        <div class="id-num">{{ $student->student_id }}</div>
                    </div>
                </div>
                <div class="id-qr-box" id="prevQr"></div>
            </div>
            <a href="{{ route('students.print', $student->id) }}"
               class="btn btn-yw btn-sm"
               style="width:100%;justify-content:center;" target="_blank">
                <i class="fas fa-print"></i> Print ID Card
            </a>
        </div>

        {{-- Recent Activity --}}
        <div class="card" style="padding:0;overflow:hidden;">
            <div class="card-hd" style="padding:14px 16px 10px;">
                <span class="card-ttl" style="font-size:13px;">Recent Activity</span>
                <span style="font-size:11px;color:var(--t4);">Last 5 logs</span>
            </div>
            @if($recentLogs->isEmpty())
                <div style="text-align:center;padding:24px 16px;color:var(--t4);">
                    <i class="fas fa-history" style="font-size:22px;display:block;margin-bottom:8px;opacity:.2;"></i>
                    <span style="font-size:12px;color:var(--t3);">No activity yet</span>
                </div>
            @else
                <table class="mini-tbl">
                    <thead>
                        <tr><th>Type</th><th>Date</th><th>Time</th></tr>
                    </thead>
                    <tbody>
                        @foreach($recentLogs as $log)
                        <tr>
                            <td>
                                <span class="badge {{ $log->type==='IN' ? 'b-in' : 'b-out' }}">
                                    <i class="fas fa-{{ $log->type==='IN' ? 'sign-in-alt' : 'sign-out-alt' }}"></i>
                                    {{ $log->type }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($log->created_at)->format('M d, Y') }}</td>
                            <td style="font-variant-numeric:tabular-nums;font-weight:600;">
                                {{ \Carbon\Carbon::parse($log->created_at)->format('h:i A') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="text-align:center;padding:10px 0;border-top:1px solid #f3f4f6;">
                    <a href="{{ route('logs.index') }}"
                       style="font-size:11.5px;color:var(--gr);text-decoration:none;font-weight:600;">
                        View all logs →
                    </a>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
const orig = {
    name:   '{{ addslashes($student->name) }}',
    course: '{{ addslashes($student->course) }}',
    year:   '{{ addslashes($student->year) }}',
};
let hasChanges = false;

// Generate QR on load
(function(){
    const wrap = document.getElementById('prevQr');
    const tmp  = document.createElement('div'); tmp.style.display='none'; document.body.appendChild(tmp);
    new QRCode(tmp,{text:'{{ $student->student_id }}',width:46,height:46,colorDark:'#0e1108',colorLight:'#fff',correctLevel:QRCode.CorrectLevel.H});
    setTimeout(()=>{
        const src = tmp.querySelector('canvas') || tmp.querySelector('img');
        if (src) {
            const cv=document.createElement('canvas'); cv.width=46; cv.height=46;
            const cx=cv.getContext('2d');
            src.tagName==='CANVAS' ? cx.drawImage(src,0,0,46,46)
                : (()=>{const i=new Image();i.onload=()=>cx.drawImage(i,0,0,46,46);i.src=src.src;})();
            wrap.appendChild(cv);
        }
        tmp.remove();
    },120);
})();

function trackChange(el, original) {
    el.classList.toggle('inp-changed', el.value !== original);
    checkChanges();
}

function checkChanges() {
    const cSel = document.getElementById('inp-course');
    hasChanges = document.getElementById('inp-name').value  !== orig.name   ||
                 (cSel?.value || '')                         !== orig.course ||
                 document.getElementById('inp-year').value  !== orig.year;
    document.getElementById('unsavedBadge').classList.toggle('show', hasChanges);
    document.getElementById('resetBtn').style.display = hasChanges ? 'flex' : 'none';
}

function updatePreview() {
    const name = document.getElementById('inp-name')?.value || 'Full Name';
    const cSel = document.getElementById('inp-course');
    const ySel = document.getElementById('inp-year');
    const cTxt = cSel?.options[cSel.selectedIndex]?.text || 'Course';
    const yTxt = ySel?.value || 'Year';

    document.getElementById('prevAv').textContent     = name.substring(0,2).toUpperCase();
    document.getElementById('prevName').textContent   = name;
    document.getElementById('prevCourse').textContent = `${cTxt} · ${yTxt}`;
    document.getElementById('bannerAv').textContent   = name.substring(0,2).toUpperCase();
    document.getElementById('bannerName').textContent = name;
    document.getElementById('bannerMeta').textContent = `${cTxt} · ${yTxt}`;

    if (cSel) cSel.classList.toggle('inp-changed', (cSel.value || '') !== orig.course);
    checkChanges();
}

function resetForm() {
    document.getElementById('inp-name').value  = orig.name;
    const cSel = document.getElementById('inp-course');
    if (cSel) cSel.value = orig.course;
    document.getElementById('inp-year').value  = orig.year;
    document.querySelectorAll('.inp-changed').forEach(el => el.classList.remove('inp-changed'));
    updatePreview();
}

window.addEventListener('beforeunload', e => { if (hasChanges) { e.preventDefault(); e.returnValue = ''; } });
document.getElementById('editForm').addEventListener('submit', () => { hasChanges = false; });
</script>
@endpush
