@extends('layouts.app')

@section('title', 'Students – ISPSC Library')
@section('page-title', 'All Students')
@section('page-subtitle', 'Manage registered library members')

@section('top-bar-actions')
    <a href="{{ route('students.create') }}" class="btn btn-mr btn-sm">
        <i class="fas fa-user-plus"></i> Register Student
    </a>
@endsection

@push('styles')
<style>
    /* ── Search bar ── */
    .search-row {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .si-wrap {
        position: relative;
        flex: 1;
        min-width: 200px;
    }

    .si-wrap i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--t4);
        font-size: 13px;
        pointer-events: none;
    }

    .si {
        width: 100%;
        background: #ffffff;
        border: 1px solid var(--ibd);
        border-radius: var(--rs);
        padding: 10px 12px 10px 36px;
        color: var(--t1);
        font-size: 13.5px;
        font-family: 'Inter', sans-serif;
        transition: border-color .15s, box-shadow .15s;
    }

    .si:focus {
        outline: none;
        border-color: var(--gr);
        box-shadow: 0 0 0 3px rgba(45,139,55,.1);
    }

    .fsel {
        background: #ffffff;
        border: 1px solid var(--ibd);
        border-radius: var(--rs);
        padding: 10px 12px;
        color: var(--t1);
        font-size: 13px;
        font-family: 'Inter', sans-serif;
        min-width: 140px;
        cursor: pointer;
    }

    .fsel:focus {
        outline: none;
        border-color: var(--gr);
    }

    /* ── Student grid ── */
    .students-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
        gap: 16px;
    }

    /* ── Student card ── */
    .student-card {
        background: #ffffff;
        border: 1px solid #dde1e7;
        border-radius: 10px;
        padding: 18px;
        box-shadow: 0 2px 8px rgba(0,0,0,.07);
        border-top: 3px solid var(--mr);
        transition: transform .15s, box-shadow .15s, border-color .15s;
        cursor: default;
    }

    .student-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0,0,0,.12);
        border-color: var(--mr);
    }

    /* Card header: avatar + name/id */
    .sc-header {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 14px;
    }

    .sc-avatar {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--mr), var(--mrL));
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Inter', sans-serif;
        font-weight: 800;
        font-size: 15px;
        color: #fff;
        flex-shrink: 0;
        letter-spacing: -.5px;
    }

    .sc-name {
        font-size: 14px;
        font-weight: 700;
        color: var(--t1);
        margin-bottom: 3px;
        line-height: 1.3;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sc-id {
        font-size: 11.5px;
        color: var(--t4);
        font-weight: 500;
    }

    /* Tags row */
    .sc-tags {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .sc-tag {
        background: #f4f5f7;
        border: 1px solid #dde1e7;
        border-radius: 5px;
        padding: 3px 9px;
        font-size: 11px;
        color: var(--t2);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* Action buttons */
    .sc-actions {
        display: flex;
        gap: 6px;
        padding-top: 12px;
        border-top: 1px solid #eaecf0;
    }

    .sc-btn {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 7px 4px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid #d0d5dd;
        background: #f7f8fa;
        color: var(--t2);
        text-decoration: none;
        transition: all .15s;
        white-space: nowrap;
    }

    .sc-btn:hover          { background: #e9ecef; color: var(--t1); }
    .sc-btn.qr:hover       { border-color: #1d4ed8; color: #1d4ed8; background: #eff6ff; }
    .sc-btn.edit:hover     { border-color: var(--gr); color: var(--gr); background: #f0fdf4; }
    .sc-btn.print:hover    { border-color: var(--ywD); color: var(--ywD); background: #fefce8; }
    .sc-btn.delete:hover   { border-color: #dc2626; color: #dc2626; background: #fef2f2; }

    /* Empty state */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 70px 20px;
        color: var(--t4);
    }

    .empty-state i    { font-size: 52px; margin-bottom: 16px; display: block; opacity: .25; }
    .empty-state p    { font-size: 15px; margin-bottom: 20px; color: var(--t3); }

    /* QR modal extras */
    .qr-av {
        width: 58px; height: 58px;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--mr), var(--mrL));
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 20px; color: #fff;
        margin: 0 auto 12px;
    }

    #qrCanvas {
        border-radius: 10px;
        border: 3px solid var(--mr);
        box-shadow: 0 4px 16px rgba(122,26,36,.2);
    }
</style>
@endpush

@section('content')

{{-- Search + Filter --}}
<div class="search-row">
    <div class="si-wrap">
        <i class="fas fa-search"></i>
        <input type="text" class="si" id="searchInput"
               placeholder="Search by name, ID, or course..."
               oninput="filterStudents()">
    </div>
    <select class="fsel" id="courseFilter" onchange="filterStudents()">
        <option value="">All Courses</option>
        @foreach($courses as $course)
            <option value="{{ $course }}">{{ $course }}</option>
        @endforeach
    </select>
    <select class="fsel" id="yearFilter" onchange="filterStudents()">
        <option value="">All Years</option>
        <option value="1st Year">1st Year</option>
        <option value="2nd Year">2nd Year</option>
        <option value="3rd Year">3rd Year</option>
        <option value="4th Year">4th Year</option>
        <option value="Grade 11">Grade 11</option>
        <option value="Grade 12">Grade 12</option>
    </select>

    {{-- Sort buttons --}}
    <div style="display:flex;gap:6px;flex-shrink:0;">
        <a href="{{ request()->fullUrlWithQuery(['sort' => 'recent']) }}"
           class="btn btn-sm {{ $sort === 'recent' ? 'btn-mr' : 'btn-out' }}"
           title="Most recently added first"
           style="gap:5px;">
            <i class="fas fa-clock"></i> Recent
        </a>
        <a href="{{ request()->fullUrlWithQuery(['sort' => 'az']) }}"
           class="btn btn-sm {{ $sort === 'az' ? 'btn-mr' : 'btn-out' }}"
           title="Sort A → Z by name"
           style="gap:5px;">
            <i class="fas fa-arrow-down-a-z"></i> A–Z
        </a>
        <a href="{{ request()->fullUrlWithQuery(['sort' => 'za']) }}"
           class="btn btn-sm {{ $sort === 'za' ? 'btn-mr' : 'btn-out' }}"
           title="Sort Z → A by name"
           style="gap:5px;">
            <i class="fas fa-arrow-up-a-z"></i> Z–A
        </a>
    </div>
</div>

{{-- Students Grid --}}
<div class="students-grid" id="studentsGrid">
    @forelse($students as $student)
    <div class="student-card"
         data-name="{{ strtolower($student->name) }}"
         data-id="{{ strtolower($student->student_id) }}"
         data-course="{{ strtolower($student->course) }}"
         data-year="{{ $student->year }}">

        {{-- Header --}}
        <div class="sc-header">
            <div class="sc-avatar">{{ strtoupper(substr($student->name, 0, 2)) }}</div>
            <div style="flex:1;min-width:0;">
                <div class="sc-name">{{ $student->name }}</div>
                <div class="sc-id"><i class="fas fa-id-card" style="margin-right:3px;"></i>{{ $student->student_id }}</div>
            </div>
        </div>

        {{-- Tags --}}
        <div class="sc-tags">
            <span class="sc-tag"><i class="fas fa-graduation-cap"></i> {{ $student->course }}</span>
            <span class="sc-tag"><i class="fas fa-layer-group"></i> {{ $student->year }}</span>
        </div>

        {{-- Actions --}}
        <div class="sc-actions">
            <button class="sc-btn qr"
                onclick="openQR({{ $student->id }}, '{{ addslashes($student->name) }}', '{{ $student->student_id }}', '{{ addslashes($student->course) }}', '{{ $student->year }}')">
                <i class="fas fa-qrcode"></i> QR Code
            </button>
            <a href="{{ route('students.edit', $student->id) }}" class="sc-btn edit">
                <i class="fas fa-pen"></i> Edit
            </a>
            <a href="{{ route('students.print', $student->id) }}" class="sc-btn print" target="_blank" style="flex:none;padding:7px 10px;">
                <i class="fas fa-print"></i>
            </a>
            <button class="sc-btn delete"
                onclick="confirmDelete({{ $student->id }}, '{{ addslashes($student->name) }}')"
                style="flex:none;padding:7px 10px;">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
    @empty
    <div class="empty-state">
        <i class="fas fa-user-slash"></i>
        <p>No students registered yet.</p>
        <a href="{{ route('students.create') }}" class="btn btn-mr">
            <i class="fas fa-user-plus"></i> Register First Student
        </a>
    </div>
    @endforelse
</div>

{{-- ── QR Modal ── --}}
<div class="modal-overlay" id="qrModal">
    <div class="modal" style="max-width:420px;">
        <div class="modal-header">
            <span class="modal-title">Student QR Code</span>
            <button class="modal-close" onclick="closeModal('qrModal')"><i class="fas fa-times"></i></button>
        </div>

        <div style="text-align:center;margin-bottom:20px;">
            <div class="qr-av" id="qrAv"></div>
            <div id="qrName" style="font-size:17px;font-weight:700;color:var(--t1);"></div>
            <div id="qrMeta" style="font-size:12.5px;color:var(--t3);margin-top:4px;"></div>
        </div>

        <div style="display:flex;justify-content:center;margin-bottom:14px;">
            <canvas id="qrCanvas" width="200" height="200"></canvas>
        </div>

        <p style="text-align:center;font-size:11.5px;color:var(--t4);margin-bottom:18px;">
            Scan with ESP32-CAM to log library entry / exit
        </p>

        <div style="display:flex;gap:9px;">
            <button onclick="downloadQR()" class="btn btn-out" style="flex:1;justify-content:center;">
                <i class="fas fa-download"></i> Download
            </button>
            <a id="printIdLink" href="#" class="btn btn-mr" style="flex:1;justify-content:center;" target="_blank">
                <i class="fas fa-id-card"></i> Print ID Card
            </a>
        </div>
    </div>
</div>

{{-- ── Delete Modal ── --}}
<div class="modal-overlay" id="deleteModal">
    <div class="modal" style="max-width:360px;">
        <div class="modal-header">
            <span class="modal-title" style="color:#dc2626;">
                <i class="fas fa-triangle-exclamation" style="margin-right:6px;"></i>Remove Student
            </span>
            <button class="modal-close" onclick="closeModal('deleteModal')"><i class="fas fa-times"></i></button>
        </div>
        <p style="font-size:13.5px;color:var(--t2);margin-bottom:6px;">
            Are you sure you want to remove <strong id="deleteStudentName" style="color:var(--t1);"></strong>?
        </p>
        <p style="font-size:12px;color:var(--t4);margin-bottom:22px;">
            This will also delete all associated log entries. This action cannot be undone.
        </p>
        <form id="deleteForm" method="POST">
            @csrf @method('DELETE')
            <div style="display:flex;gap:9px;">
                <button type="button" onclick="closeModal('deleteModal')" class="btn btn-out" style="flex:1;justify-content:center;">
                    Cancel
                </button>
                <button type="submit" class="btn btn-del" style="flex:1;justify-content:center;">
                    <i class="fas fa-trash"></i> Remove
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
let currentStudentId = null;

function openQR(id, name, studentId, course, year) {
    currentStudentId = id;
    document.getElementById('qrAv').textContent        = name.substring(0,2).toUpperCase();
    document.getElementById('qrName').textContent      = name;
    document.getElementById('qrMeta').textContent      = studentId + ' · ' + course + ' · ' + year;
    document.getElementById('printIdLink').href        = '/students/' + id + '/print';

    const canvas = document.getElementById('qrCanvas');
    const ctx    = canvas.getContext('2d');
    ctx.clearRect(0, 0, 200, 200);

    const tmp = document.createElement('div');
    tmp.style.display = 'none';
    document.body.appendChild(tmp);

    new QRCode(tmp, {
        text:         studentId,
        width:        200,
        height:       200,
        colorDark:    '#0f172a',
        colorLight:   '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
    });

    setTimeout(() => {
        const src = tmp.querySelector('canvas') || tmp.querySelector('img');
        if (src) {
            if (src.tagName === 'CANVAS') {
                ctx.drawImage(src, 0, 0, 200, 200);
            } else {
                const img = new Image();
                img.onload = () => ctx.drawImage(img, 0, 0, 200, 200);
                img.src    = src.src;
            }
        }
        tmp.remove();
    }, 120);

    openModal('qrModal');
}

function downloadQR() {
    const canvas = document.getElementById('qrCanvas');
    const link   = document.createElement('a');
    link.download = 'qr-student-' + currentStudentId + '.png';
    link.href     = canvas.toDataURL();
    link.click();
}

function confirmDelete(id, name) {
    document.getElementById('deleteStudentName').textContent = name;
    document.getElementById('deleteForm').action             = '/students/' + id;
    openModal('deleteModal');
}

function filterStudents() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const course = document.getElementById('courseFilter').value.toLowerCase();
    const year   = document.getElementById('yearFilter').value;

    document.querySelectorAll('.student-card').forEach(card => {
        const nm = card.dataset.name.includes(search)
                || card.dataset.id.includes(search)
                || card.dataset.course.includes(search);
        const cm = !course || card.dataset.course.includes(course);
        const ym = !year   || card.dataset.year === year;
        card.style.display = (nm && cm && ym) ? '' : 'none';
    });
}
</script>
@endpush
