<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Library ID Card – {{ $student->name }}</title>
<link href="https://fonts.googleapis.com/css2?family=Arial:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: Arial, sans-serif;
    background: #e8ecf0;
    min-height: 100vh;
    padding: 28px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
}

/* ── Controls (hidden on print) ── */
.controls {
    display: flex; align-items: center; gap: 12px;
    background: #fff; border-radius: 10px;
    padding: 14px 20px; box-shadow: 0 2px 12px rgba(0,0,0,.1);
    width: 100%; max-width: 680px;
    flex-wrap: wrap;
}
.controls h2 { font-size: 15px; font-weight: 700; color: #1a1a1a; flex: 1; }
.btn { display:inline-flex; align-items:center; gap:6px; padding:9px 18px; border-radius:7px; font-size:13px; font-weight:600; cursor:pointer; border:none; text-decoration:none; transition:all .2s; }
.btn-print  { background:#7b1d2e; color:#fff; }
.btn-print:hover  { background:#5c1522; }
.btn-back   { background:transparent; color:#64748b; border:1px solid #cbd5e1; }
.btn-back:hover   { background:#f1f5f9; }
.btn-settings { background:#1a6b3c; color:#fff; }
.btn-settings:hover { background:#145530; }

/* ── Settings panel ── */
.settings-panel {
    background: #fff; border-radius: 10px;
    padding: 22px 24px; box-shadow: 0 2px 12px rgba(0,0,0,.1);
    width: 100%; max-width: 680px;
    display: none;
}
.settings-panel.open { display: block; }
.settings-title { font-size: 14px; font-weight: 700; color: #1a1a1a; margin-bottom: 16px; display:flex; align-items:center; gap:8px; }
.settings-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.settings-grid .full { grid-column: 1/-1; }
.s-label { font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: .7px; display:block; margin-bottom:5px; }
.s-input { width:100%; padding:8px 11px; border:1px solid #e2e8f0; border-radius:6px; font-size:13px; color:#1a1a1a; }
.s-input:focus { outline:none; border-color:#1a6b3c; box-shadow:0 0 0 3px rgba(26,107,60,.1); }
.sig-upload-area {
    border: 2px dashed #cbd5e1; border-radius:8px; padding:14px;
    text-align:center; cursor:pointer; transition:border-color .2s;
    font-size:12px; color:#94a3b8; min-height:70px;
    display:flex; align-items:center; justify-content:center; flex-direction:column; gap:5px;
}
.sig-upload-area:hover { border-color:#1a6b3c; color:#1a6b3c; }
.sig-preview { max-height:55px; max-width:160px; object-fit:contain; }

/* ── Card wrapper ── */
.cards-row { display:flex; flex-direction:row; align-items:flex-start; gap:24px; justify-content:center; }
.card-set { display:flex; flex-direction:column; align-items:center; gap:0; }
.card-label { font-size:11px; font-weight:700; color:#64748b; letter-spacing:1.2px; text-transform:uppercase; margin-bottom:6px; align-self:flex-start; }

/* ── THE ID CARD — CR80 size 85.6 × 54 mm → scale ×3.78 = 323×204px ── */
.id-card {
    width: 323px;
    height: 408px; /* portrait orientation like real card */
    background: #fff;
    border: 1px solid #b0b8c4;
    box-shadow: 0 8px 32px rgba(0,0,0,.18);
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

/* ── FRONT ───────────────────────────────── */
.front-header {
    background: linear-gradient(135deg, #b8d4e8 0%, #c8dff0 50%, #b0cce0 100%);
    padding: 10px 14px 8px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    min-height: 90px;
}

.school-logo {
    width: 54px; height: 54px; flex-shrink: 0;
    border-radius: 50%;
    background: #fff;
    border: 2px solid rgba(0,0,0,.12);
    display: flex; align-items:center; justify-content:center;
    overflow:hidden;
    box-shadow: 0 2px 6px rgba(0,0,0,.15);
}

.school-logo img { width:100%; height:100%; object-fit:contain; }
.school-logo-placeholder {
    width:100%; height:100%;
    display:flex; flex-direction:column; align-items:center; justify-content:center;
    font-size:8px; font-weight:700; color:#1a6b3c; text-align:center; line-height:1.3; padding:4px;
}

.school-info { flex:1; }
.school-name {
    font-size: 10px; font-weight: 800;
    color: #1a3a5c;
    line-height: 1.25;
    text-transform: uppercase;
    letter-spacing: .3px;
    margin-bottom: 1px;
}
.school-campus {
    font-size: 9px; font-weight: 700;
    color: #2a5a8c; letter-spacing: .3px;
    text-transform: uppercase;
}

.front-divider {
    background: #2a5a8c;
    text-align: center;
    padding: 5px 0;
    font-size: 11px;
    font-weight: 900;
    color: #fff;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.front-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 14px 16px 10px;
    gap: 10px;
}

/* Photo box */
.photo-box {
    width: 100px; height: 120px;
    border: 2px solid #2a5a8c;
    background: #f8fafc;
    display: flex; align-items:center; justify-content:center;
    overflow: hidden;
    flex-shrink: 0;
}
.photo-box img { width:100%; height:100%; object-fit:cover; }
.photo-placeholder {
    display:flex; flex-direction:column; align-items:center; justify-content:center;
    gap:5px; color:#94a3b8; width:100%; height:100%;
}
.photo-placeholder i { font-size:28px; }
.photo-placeholder span { font-size:9px; font-weight:600; text-align:center; line-height:1.3; }

.student-info { text-align:center; width:100%; }
.student-name {
    font-size: 14px; font-weight: 800;
    color: #1a1a1a;
    margin-bottom: 4px;
    line-height: 1.2;
}
.student-course {
    font-size: 10.5px; font-weight: 700;
    color: #1a3a5c; margin-bottom: 2px;
}
.student-label {
    font-size: 10px; color: #64748b;
    margin-bottom: 8px;
}

/* Signature area */
.sig-area {
    width: 100%; border-top: 1px solid #1a1a1a;
    padding-top: 3px;
    text-align: center;
}
.sig-img-wrap {
    height: 36px; display:flex; align-items:center; justify-content:center; margin-bottom:2px;
}
.sig-img-wrap img { max-height:36px; max-width:120px; object-fit:contain; }
.sig-label-txt { font-size: 9px; color: #64748b; }

/* ── BACK ────────────────────────────────── */
.back-card {
    width: 323px;
    height: 408px;
    background: #fff;
    border: 1px solid #b0b8c4;
    box-shadow: 0 8px 32px rgba(0,0,0,.18);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.back-top {
    background: linear-gradient(135deg, #b8d4e8 0%, #c8dff0 100%);
    padding: 7px 14px;
}

.back-contact {
    font-size: 11px; font-weight: 700;
    color: #e53e3e; letter-spacing: .5px;
}

.back-body {
    flex: 1;
    padding: 8px 14px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.back-note {
    font-size: 8.5px; line-height: 1.55; color: #1a1a1a;
    text-align: justify;
}

.back-note .note-label {
    font-weight: 900; color: #e53e3e;
}

.back-note .note-bold { font-weight: 900; }

.back-qr-section {
    display:flex; flex-direction:column; align-items:center; gap:4px;
}
.back-qr-box {
    width: 148px; height: 148px;
    background: #fff; border: 2px solid #2a5a8c;
    padding: 4px;
    display:flex; align-items:center; justify-content:center;
    overflow: hidden;
}
.back-qr-box canvas, .back-qr-box img { width:140px !important; height:140px !important; display:block; }

.back-student-id {
    font-size: 11px; font-weight: 700;
    color: #1a3a5c; letter-spacing: .8px;
    text-align: center;
}

.back-footer {
    border-top: 1px solid #e2e8f0;
    padding: 6px 14px 8px;
    text-align: center;
}

.librarian-sig-wrap {
    height: 32px; display:flex; align-items:center; justify-content:center; margin-bottom:1px;
}
.librarian-sig-wrap img { max-height:32px; max-width:120px; object-fit:contain; }

.librarian-name-line {
    font-size: 11px; font-weight: 700; color: #1a1a1a;
}
.librarian-title-line {
    font-size: 10px; font-weight: 700; color: #1a1a1a;
    letter-spacing: .5px; text-transform:uppercase;
}

/* ── Print media ── */
@media print {
    body { background:#fff; padding:10px; gap:8px; }
    .controls, .settings-panel, .card-label { display:none !important; }
    .cards-row { gap:12px; }
    .card-set + .card-set { margin-top:0; }
    * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
}
</style>
</head>
<body>

<!-- Controls -->
<div class="controls" id="controlBar">
    <h2><i class="fas fa-id-card" style="color:#7b1d2e;margin-right:6px;"></i>Library ID Card – {{ $student->name }}</h2>
    <a href="{{ route('students.index') }}" class="btn btn-back"><i class="fas fa-arrow-left"></i> Back</a>
    <button onclick="toggleSettings()" class="btn btn-settings"><i class="fas fa-cog"></i> Card Settings</button>
    <button onclick="window.print()" class="btn btn-print"><i class="fas fa-print"></i> Print</button>
</div>

<!-- Settings Panel -->
<div class="settings-panel" id="settingsPanel">
    <div class="settings-title"><i class="fas fa-sliders-h" style="color:#1a6b3c;"></i> Customize ID Card Info</div>
    <div class="settings-grid">
        <div>
            <label class="s-label">School Name (Line 1)</label>
            <input type="text" class="s-input" id="set-school1" value="ILOCOS SUR POLYTECHNIC STATE COLLEGE" oninput="applySettings()">
        </div>
        <div>
            <label class="s-label">Campus Name</label>
            <input type="text" class="s-input" id="set-campus" value="TAGUDIN CAMPUS" oninput="applySettings()">
        </div>
        <div>
            <label class="s-label">Card Title</label>
            <input type="text" class="s-input" id="set-card-title" value="LIBRARY IDENTIFICATION CARD" oninput="applySettings()">
        </div>
        <div>
            <label class="s-label">Contact Number</label>
            <input type="text" class="s-input" id="set-contact" value="09706444192" oninput="applySettings()">
        </div>
        <div>
            <label class="s-label">Librarian Name</label>
            <input type="text" class="s-input" id="set-librarian" value="Juby L. Pangan" oninput="applySettings()">
        </div>
        <div>
            <label class="s-label">Librarian Title</label>
            <input type="text" class="s-input" id="set-lib-title" value="COLLEGE LIBRARIAN" oninput="applySettings()">
        </div>
        <div>
            <label class="s-label">Note Text (Back)</label>
            <textarea class="s-input full" id="set-note" rows="4" oninput="applySettings()" style="resize:vertical;">Note: Always use OWN library card in any transactions in the library. All library materials borrowed under the name of this borrower shall be under his/her care. A lost or damaged book must be reported at once by this borrower otherwise borrowing privileges shall be suspended. This borrower must surrender this card upon signing of clearance and to be retrieved after periodic exams or upon re-enrolment. Please be guided</textarea>
        </div>
        <div>
            <label class="s-label">Student Photo</label>
            <div class="sig-upload-area" onclick="document.getElementById('photoUpload').click()">
                <img id="photoPreviewThumb" class="sig-preview" style="display:none;">
                <div id="photoPlaceholder"><i class="fas fa-camera" style="font-size:18px;"></i><span>Click to upload student photo</span></div>
            </div>
            <input type="file" id="photoUpload" accept="image/*" style="display:none;" onchange="loadPhoto(this)">
        </div>
        <div>
            <label class="s-label">Librarian Signature</label>
            <div class="sig-upload-area" onclick="document.getElementById('sigUpload').click()">
                <img id="sigPreviewThumb" class="sig-preview" style="display:none;">
                <div id="sigPlaceholder"><i class="fas fa-signature" style="font-size:18px;"></i><span>Click to upload signature image</span></div>
            </div>
            <input type="file" id="sigUpload" accept="image/*" style="display:none;" onchange="loadSig(this)">
        </div>
    </div>
</div>

<!-- ═══ CARDS: FRONT + BACK SIDE BY SIDE ═══ -->
<div class="cards-row">

<!-- ═══ FRONT ═══ -->
<div class="card-set">
    <div class="card-label">Front Side</div>
    <div class="id-card">

        <!-- Lanyard stripe -->
        <div style="height:5px;background:linear-gradient(90deg,#1a6b3c 0%,#1a6b3c 38%,#f0be2a 53%,#fff 63%,#9b2d40 73%,#9b2d40 100%);"></div>
        <!-- Header: sky-blue with logo + school name -->
        <div class="front-header">
            <div class="school-logo" id="logoBox">
                <img src="data:image/webp;base64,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" alt="ISPSC Seal" style="width:100%;height:100%;object-fit:contain;">
                <div class="school-logo-placeholder" style="display:none;">
                    <i class="fas fa-university" style="font-size:18px;color:#1a6b3c;"></i>
                    <span>ISPSC</span>
                </div>
            </div>
            <div class="school-info">
                <div class="school-name" id="dispSchool1">ILOCOS SUR POLYTECHNIC STATE COLLEGE</div>
                <div class="school-campus" id="dispCampus">TAGUDIN CAMPUS</div>
            </div>
        </div>

        <!-- "LIBRARY IDENTIFICATION CARD" title bar -->
        <div class="front-divider" id="dispCardTitle">LIBRARY IDENTIFICATION CARD</div>

        <!-- Body: photo + student info + signature -->
        <div class="front-body">

            <!-- Photo box -->
            <div class="photo-box" id="photoBox">
                <div class="photo-placeholder" id="photoPlaceholderBox">
                    <i class="fas fa-user"></i>
                    <span>Student<br>Photo</span>
                </div>
            </div>

            <!-- Student info -->
            <div class="student-info">
                <div class="student-name">{{ $student->name }}</div>
                <div class="student-course">{{ $student->course }}</div>
                <div class="student-label">Course</div>
            </div>

            <!-- Student Signature area -->
            <div class="sig-area">
                <div class="sig-img-wrap">
                    <span style="font-size:9px;color:#94a3b8;font-style:italic;">(student signature here)</span>
                </div>
                <div class="sig-label-txt">Signature</div>
            </div>

        </div>
    </div>
</div>

<!-- ═══ BACK ═══ -->
<div class="card-set">
    <div class="card-label">Back Side</div>
    <div class="back-card">

        <!-- Top blue band: contact number -->
        <div class="back-top">
            <div class="back-contact">CONTACT NO.: &nbsp;<span id="dispContact">09706444192</span></div>
        </div>

        <!-- Body: note text -->
        <div class="back-body">
            <div class="back-note" id="dispNote">
                <span class="note-label">Note: </span>Always use <span class="note-bold">OWN</span> library card in any transactions in the library. All library materials borrowed under the name of this borrower shall be under his/her care. A lost or damaged book must be reported at once by this borrower otherwise borrowing privileges shall be suspended. This borrower must surrender this card upon signing of clearance and to be retrieved after periodic exams or upon re-enrolment. Please be guided
            </div>

            <!-- QR Code centered -->
            <div class="back-qr-section">
                <div class="back-qr-box" id="backQrBox"></div>
                <div class="back-student-id">{{ $student->student_id }}</div>
            </div>
        </div>

        <!-- Footer: librarian signature + name + title -->
        <div class="back-footer">
            <div class="librarian-sig-wrap" id="libSigWrap">
                <span style="font-size:9px;color:#94a3b8;font-style:italic;">(librarian signature)</span>
            </div>
            <div class="librarian-name-line" id="dispLibName">Juby L. Pangan</div>
            <div class="librarian-title-line" id="dispLibTitle">COLLEGE LIBRARIAN</div>
        </div>

    </div>
</div>

</div>{{-- end .cards-row --}}

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
// ── Generate QR code — render directly into #backQrBox ────
(function(){
    const box = document.getElementById('backQrBox');
    if (!box) return;
    new QRCode(box, {
        text: '{{ $student->student_id }}',
        width: 140,
        height: 140,
        colorDark: '#000000',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
    });
})();

// ── Settings panel toggle ─────────────────────────────────
function toggleSettings() {
    document.getElementById('settingsPanel').classList.toggle('open');
}

// ── Apply settings to card + save to localStorage ─────────
function applySettings() {
    const vals = {
        school1:    document.getElementById('set-school1').value,
        campus:     document.getElementById('set-campus').value,
        cardTitle:  document.getElementById('set-card-title').value,
        contact:    document.getElementById('set-contact').value,
        librarian:  document.getElementById('set-librarian').value,
        libTitle:   document.getElementById('set-lib-title').value,
        note:       document.getElementById('set-note').value,
    };

    document.getElementById('dispSchool1').textContent   = vals.school1;
    document.getElementById('dispCampus').textContent    = vals.campus;
    document.getElementById('dispCardTitle').textContent = vals.cardTitle;
    document.getElementById('dispContact').textContent   = vals.contact;
    document.getElementById('dispLibName').textContent   = vals.librarian;
    document.getElementById('dispLibTitle').textContent  = vals.libTitle;

    // Note text
    const noteEl = document.getElementById('dispNote');
    const noteStart = vals.note.startsWith('Note:') ? vals.note.substring(5).trim() : vals.note;
    noteEl.innerHTML = '<span class="note-label">Note: </span>' + noteStart.replace(/OWN/g,'<span class="note-bold">OWN</span>');

    // Save to localStorage so it persists across students
    try { localStorage.setItem('ispsc_card_settings', JSON.stringify(vals)); } catch(e){}
}

// ── Load saved settings on page load ──────────────────────
(function loadSavedSettings() {
    try {
        const saved = localStorage.getItem('ispsc_card_settings');
        if (!saved) return;
        const vals = JSON.parse(saved);
        const map = {
            'set-school1':    vals.school1,
            'set-campus':     vals.campus,
            'set-card-title': vals.cardTitle,
            'set-contact':    vals.contact,
            'set-librarian':  vals.librarian,
            'set-lib-title':  vals.libTitle,
            'set-note':       vals.note,
        };
        Object.entries(map).forEach(([id, val]) => {
            if (val !== undefined) document.getElementById(id).value = val;
        });
        applySettings();
    } catch(e){}
})();

// ── Student photo upload ──────────────────────────────────
function loadPhoto(input) {
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = (e) => {
        const box   = document.getElementById('photoBox');
        const thumb = document.getElementById('photoPreviewThumb');
        const ph    = document.getElementById('photoPlaceholder');
        const phBox = document.getElementById('photoPlaceholderBox');

        // Update card photo
        let img = box.querySelector('.photo-uploaded');
        if (!img) {
            img = document.createElement('img');
            img.className = 'photo-uploaded';
            img.style.cssText = 'width:100%;height:100%;object-fit:cover;';
            if (phBox) phBox.style.display = 'none';
            box.appendChild(img);
        }
        img.src = e.target.result;

        // Update thumb in settings
        thumb.src = e.target.result;
        thumb.style.display = 'block';
        if (ph) ph.style.display = 'none';
    };
    reader.readAsDataURL(input.files[0]);
}

// ── Librarian signature upload ────────────────────────────
function loadSig(input) {
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = (e) => {
        const wrap  = document.getElementById('libSigWrap');
        const thumb = document.getElementById('sigPreviewThumb');
        const ph    = document.getElementById('sigPlaceholder');

        // Update card signature
        let img = wrap.querySelector('.sig-uploaded');
        if (!img) {
            img = document.createElement('img');
            img.className = 'sig-uploaded';
            img.style.cssText = 'max-height:40px;max-width:130px;object-fit:contain;';
            wrap.innerHTML = '';
            wrap.appendChild(img);
        }
        img.src = e.target.result;

        // Update thumb in settings
        thumb.src = e.target.result;
        thumb.style.display = 'block';
        if (ph) ph.style.display = 'none';
    };
    reader.readAsDataURL(input.files[0]);
}
</script>
</body>
</html>
