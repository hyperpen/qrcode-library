@extends('layouts.app')
@section('title','Register Student')
@section('page-title','Register Student')
@section('page-subtitle','Add a new student to the library system')

@section('top-bar-actions')
    <a href="{{ route('students.index') }}" class="btn btn-out"><i class="fas fa-arrow-left"></i> Back</a>
@endsection

@push('styles')
<style>
.reg-layout { display:grid; grid-template-columns:1fr 360px; gap:22px; max-width:920px; }
.form-grid   { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
.form-grid .full { grid-column:1/-1; }

/* ── ID Card Preview ─────────────────────── */
.prev-wrap { background:#ffffff; border:1px solid #dde1e7; border-radius:10px; padding:20px; position:sticky; top:80px; height:fit-content; }
.id-card-prev {
    background:linear-gradient(145deg,#1a3a5c 0%,#1e4976 55%,#2563a8 100%);
    border-radius:13px; padding:18px; position:relative; overflow:hidden;
    min-height:190px; margin-bottom:14px;
    border:1px solid rgba(99,179,237,.25);
    box-shadow:0 6px 24px rgba(26,58,92,.35);
}
.id-card-prev::after { content:''; position:absolute; top:-40px; right:-40px; width:130px; height:130px; border-radius:50%; background:rgba(230,184,0,.06); }
.id-stripe { height:3px; background:linear-gradient(90deg,#63b3ed,#fff,#63b3ed); border-radius:2px; margin-bottom:13px; }
.id-school  { font-size:8px; font-weight:700; letter-spacing:2px; color:rgba(255,255,255,.45); text-transform:uppercase; margin-bottom:13px; display:flex; align-items:center; gap:7px; }
.id-school-line { flex:1; height:1px; background:rgba(255,255,255,.12); }
.id-body    { display:flex; align-items:flex-end; gap:12px; }
.id-avatar  { width:52px; height:52px; border-radius:9px; flex-shrink:0; background:rgba(99,179,237,.2); border:2px solid rgba(99,179,237,.5); display:flex; align-items:center; justify-content:center; font-family:'Inter',sans-serif; font-size:18px; font-weight:800; color:#63b3ed; }
.id-name    { font-family:'Syne',sans-serif; font-size:15px; font-weight:800; color:#fff; margin-bottom:3px; line-height:1.2; }
.id-course  { font-size:9.5px; color:rgba(255,255,255,.6); margin-bottom:2px; }
.id-num     { font-size:11px; color:#63b3ed; font-weight:600; }
.id-qr-box  { position:absolute; bottom:12px; right:12px; width:52px; height:52px; background:#fff; border-radius:6px; display:flex; align-items:center; justify-content:center; overflow:hidden; }
.id-qr-box canvas { width:46px !important; height:46px !important; }

/* ── Success overlay ─────────────────────── */
.s-overlay { position:fixed; inset:0; background:rgba(0,0,0,.82); backdrop-filter:blur(8px); z-index:2000; display:flex; align-items:center; justify-content:center; opacity:0; pointer-events:none; transition:opacity .35s; }
.s-overlay.show { opacity:1; pointer-events:all; }
.s-modal { background:#ffffff; border:1px solid #dde1e7; border-radius:18px; padding:36px; text-align:center; max-width:400px; width:90%; transform:scale(.92); transition:transform .35s; }
.s-overlay.show .s-modal { transform:scale(1); }
.s-icon { width:68px; height:68px; border-radius:50%; background:linear-gradient(135deg,#2e7d32,#388e3c); display:flex; align-items:center; justify-content:center; font-size:27px; color:#fff; margin:0 auto 16px; box-shadow:0 8px 26px rgba(46,125,50,.4); }
</style>
@endpush

@section('content')
<div class="reg-layout">

    {{-- ── Form ── --}}
    <div class="card">
        <div class="card-hd">
            <span class="card-ttl"><i class="fas fa-user-plus" style="color:var(--green);margin-right:8px;"></i>Student Registration</span>
        </div>

        @if($errors->any())
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i>
                <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
            </div>
        @endif

        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group full">
                    <label class="form-label">Student ID *</label>
                    <input type="text" name="student_id" class="form-control"
                           placeholder="e.g. 2024-00123"
                           value="{{ old('student_id') }}" required oninput="updatePreview()">
                </div>

                <div class="form-group full">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" id="inp-name" class="form-control"
                           placeholder="e.g. Juan Dela Cruz"
                           value="{{ old('name') }}" required oninput="updatePreview()">
                </div>

                <div class="form-group full">
                    <label class="form-label">Course / Program *</label>
                    @include('partials.course-select', ['selected' => old('course','')])
                </div>

                <div class="form-group full">
                    <label class="form-label">Year / Grade Level *</label>
                    <select name="year" id="inp-year" class="form-control" required onchange="updatePreview()">
                        <option value="">— Select Year / Grade Level —</option>
                        <optgroup label="Graduate">
                            <option value="1st Year Graduate" {{ old('year')=='1st Year Graduate'?'selected':'' }}>1st Year Graduate</option>
                            <option value="2nd Year Graduate" {{ old('year')=='2nd Year Graduate'?'selected':'' }}>2nd Year Graduate</option>
                        </optgroup>
                        <optgroup label="College">
                            <option value="1st Year" {{ old('year')=='1st Year'?'selected':'' }}>1st Year</option>
                            <option value="2nd Year" {{ old('year')=='2nd Year'?'selected':'' }}>2nd Year</option>
                            <option value="3rd Year" {{ old('year')=='3rd Year'?'selected':'' }}>3rd Year</option>
                            <option value="4th Year" {{ old('year')=='4th Year'?'selected':'' }}>4th Year</option>
                            <option value="5th Year" {{ old('year')=='5th Year'?'selected':'' }}>5th Year</option>
                        </optgroup>
                        <optgroup label="Senior High School">
                            <option value="Grade 11" {{ old('year')=='Grade 11'?'selected':'' }}>Grade 11</option>
                            <option value="Grade 12" {{ old('year')=='Grade 12'?'selected':'' }}>Grade 12</option>
                        </optgroup>

                    </select>
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:8px;padding-top:18px;border-top:1px solid var(--border);">
                <a href="{{ route('students.index') }}" class="btn btn-out" style="flex:1;justify-content:center;">Cancel</a>
                <button type="submit" class="btn btn-mr" style="flex:2;justify-content:center;"><i class="fas fa-save"></i> Register Student</button>
            </div>
        </form>
    </div>

    {{-- ── Live Preview ── --}}
    <div class="prev-wrap">
        <div style="font-family:'Syne',sans-serif;font-size:13.5px;font-weight:700;margin-bottom:14px;">
            <i class="fas fa-id-card" style="color:var(--yellow);margin-right:7px;"></i>ID Card Preview
        </div>
        <div class="id-card-prev">
            <div class="id-stripe"></div>
            <div class="id-school"><span>Library System</span><div class="id-school-line"></div></div>
            <div class="id-body">
                <div class="id-avatar" id="prevAv">?</div>
                <div>
                    <div class="id-name"   id="prevName">Full Name</div>
                    <div class="id-course" id="prevCourse">Course · Year</div>
                    <div class="id-num"    id="prevId">ID Number</div>
                </div>
            </div>
            <div class="id-qr-box" id="prevQr"></div>
        </div>
        <p style="font-size:11px;color:var(--text-muted);text-align:center;line-height:1.7;">
            After saving, a QR code is generated and you can print the ID card.
        </p>
    </div>
</div>

{{-- ── Success overlay ── --}}
@if(session('new_student'))
<div class="s-overlay show" id="successOverlay">
    <div class="s-modal">
        <div class="s-icon"><i class="fas fa-check"></i></div>
        <div style="font-family:'Syne',sans-serif;font-size:20px;font-weight:800;margin-bottom:5px;">{{ session('new_student.name') }}</div>
        <p style="font-size:13px;color:var(--text-secondary);margin-bottom:3px;">Successfully registered!</p>
        <p style="font-size:11.5px;color:var(--text-muted);margin-bottom:18px;">{{ session('new_student.student_id') }} · {{ session('new_student.year') }}</p>
        <div style="display:flex;justify-content:center;margin-bottom:20px;">
            <canvas id="sucQr" width="150" height="150" style="border-radius:9px;border:4px solid #fff;box-shadow:0 4px 18px rgba(0,0,0,.35);"></canvas>
        </div>
        <div style="display:flex;flex-direction:column;gap:9px;">
            <a href="{{ route('students.print', session('new_student.id')) }}" class="btn btn-yw" style="justify-content:center;" target="_blank"><i class="fas fa-print"></i> Print ID Card</a>
            <button onclick="document.getElementById('successOverlay').classList.remove('show')" class="btn btn-out" style="justify-content:center;"><i class="fas fa-user-plus"></i> Register Another</button>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
let _prevId = '';

function updatePreview() {
    const name     = document.querySelector('[name="name"]')?.value || 'Full Name';
    const idVal    = document.querySelector('[name="student_id"]')?.value || 'ID Number';
    const cSel     = document.getElementById('inp-course');
    const ySel     = document.getElementById('inp-year');
    const cTxt     = cSel?.options[cSel.selectedIndex]?.text || 'Course';
    const yTxt     = ySel?.value || 'Year';

    document.getElementById('prevAv').textContent     = name.substring(0,2).toUpperCase();
    document.getElementById('prevName').textContent   = name;
    document.getElementById('prevCourse').textContent = `${cTxt} · ${yTxt}`;
    document.getElementById('prevId').textContent     = idVal;

    if (idVal && idVal !== 'ID Number' && idVal !== _prevId && idVal.length > 2) {
        _prevId = idVal;
        const wrap = document.getElementById('prevQr');
        wrap.innerHTML = '';
        const tmp = document.createElement('div'); tmp.style.display='none'; document.body.appendChild(tmp);
        new QRCode(tmp,{text:idVal,width:46,height:46,colorDark:'#0e1108',colorLight:'#fff',correctLevel:QRCode.CorrectLevel.H});
        setTimeout(()=>{
            const src = tmp.querySelector('canvas') || tmp.querySelector('img');
            if (src) {
                const cv = document.createElement('canvas'); cv.width=46; cv.height=46;
                const cx = cv.getContext('2d');
                src.tagName==='CANVAS' ? cx.drawImage(src,0,0,46,46)
                    : (()=>{const i=new Image();i.onload=()=>cx.drawImage(i,0,0,46,46);i.src=src.src;})();
                wrap.appendChild(cv);
            }
            tmp.remove();
        }, 120);
    }
}

@if(session('new_student'))
(function(){
    const tmp = document.createElement('div'); tmp.style.display='none'; document.body.appendChild(tmp);
    new QRCode(tmp,{text:'{{ session("new_student.student_id") }}',width:150,height:150,colorDark:'#0e1108',colorLight:'#fff',correctLevel:QRCode.CorrectLevel.H});
    setTimeout(()=>{
        const src = tmp.querySelector('canvas') || tmp.querySelector('img');
        if (src) {
            const cv = document.getElementById('sucQr'); const cx = cv.getContext('2d');
            src.tagName==='CANVAS' ? cx.drawImage(src,0,0,150,150)
                : (()=>{const i=new Image();i.onload=()=>cx.drawImage(i,0,0,150,150);i.src=src.src;})();
        }
        tmp.remove();
    }, 150);
})();
@endif
</script>
@endpush
