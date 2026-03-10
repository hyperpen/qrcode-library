@extends('layouts.app')
@section('title', 'IoT API Docs – ISPSC Library')
@section('page-title', 'IoT API Documentation')
@section('page-subtitle', 'ESP32-CAM integration guide')

@push('styles')
<style>
.api-wrap{display:grid;grid-template-columns:210px 1fr;gap:22px;max-width:980px;}
.api-nav{background:#fff;border:1px solid #dde1e7;border-radius:10px;padding:16px;position:sticky;top:80px;height:fit-content;box-shadow:0 1px 4px rgba(0,0,0,.05);}
.api-nav-hd{font-size:9.5px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--t4);margin-bottom:10px;}
.api-nav a{display:block;padding:8px 12px;border-radius:6px;font-size:13px;color:var(--t2);text-decoration:none;transition:all .15s;margin-bottom:2px;}
.api-nav a:hover{background:#f3f4f6;color:var(--t1);}
.api-nav a.on{background:#f0fdf4;color:var(--gr);font-weight:600;}
.api-sec{margin-bottom:32px;}
.api-ttl{font-size:19px;font-weight:800;color:var(--t1);margin-bottom:6px;}
.api-desc{font-size:13.5px;color:var(--t2);line-height:1.75;margin-bottom:16px;}
.endpoint-card{background:#fff;border:1px solid #dde1e7;border-radius:10px;overflow:hidden;margin-bottom:14px;box-shadow:0 1px 4px rgba(0,0,0,.05);}
.ep-header{display:flex;align-items:center;gap:11px;padding:14px 18px;border-bottom:1px solid #eaecf0;background:#fafbfc;}
.method{padding:4px 10px;border-radius:5px;font-size:11.5px;font-weight:800;letter-spacing:.5px;text-transform:uppercase;flex-shrink:0;}
.m-post{background:#dcfce7;color:#166534;border:1px solid #bbf7d0;}
.m-get{background:#dbeafe;color:#1e40af;border:1px solid #bfdbfe;}
.ep-path{font-family:'Courier New',monospace;font-size:13.5px;font-weight:700;color:var(--t1);}
.ep-body{padding:16px 18px;}
.ep-sub{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--t4);margin-bottom:8px;margin-top:14px;}
.ep-sub:first-child{margin-top:0;}
pre{background:#f8f9fa;border:1px solid #eaecf0;border-radius:7px;padding:12px 14px;font-size:12.5px;color:#1e293b;overflow-x:auto;font-family:'Courier New',monospace;line-height:1.65;}
.param-tbl{width:100%;border-collapse:collapse;font-size:13px;}
.param-tbl th{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--t4);padding:8px 12px;border-bottom:1px solid #eaecf0;text-align:left;background:#fafbfc;}
.param-tbl td{padding:9px 12px;border-bottom:1px solid #f3f4f6;color:var(--t2);}
.param-tbl tr:last-child td{border-bottom:none;}
.req-badge{background:#fef2f2;color:#991b1b;font-size:10px;font-weight:700;padding:1px 6px;border-radius:4px;border:1px solid #fecaca;}
.opt-badge{background:#f0fdf4;color:#166534;font-size:10px;font-weight:700;padding:1px 6px;border-radius:4px;border:1px solid #bbf7d0;}
code{background:#f1f5f9;padding:2px 6px;border-radius:4px;font-size:12px;color:var(--gr);font-family:'Courier New',monospace;}
.info-box{background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:13px 16px;font-size:13px;color:#166534;display:flex;gap:9px;align-items:flex-start;}
.warn-box{background:#fefce8;border:1px solid #fde68a;border-radius:8px;padding:13px 16px;font-size:13px;color:#92400e;display:flex;gap:9px;align-items:flex-start;}
.arduino-box{background:#fff8f0;border:1px solid #fed7aa;border-radius:8px;padding:13px 16px;}
</style>
@endpush

@section('content')
<div class="api-wrap">

    {{-- Sidebar Nav --}}
    <div class="api-nav">
        <div class="api-nav-hd">Contents</div>
        <a href="#overview"    class="on">Overview</a>
        <a href="#scan">POST /api/scan</a>
        <a href="#student">GET /api/student</a>
        <a href="#status">GET /api/status</a>
        <a href="#arduino">Arduino Code</a>
        <a href="#errors">Error Codes</a>
    </div>

    {{-- Content --}}
    <div>

        {{-- Overview --}}
        <div class="api-sec" id="overview">
            <div class="api-ttl">Overview</div>
            <div class="api-desc">
                Connect your ESP32-CAM QR scanner to this library system using the REST API below.
                All endpoints accept and return JSON. No authentication is required for local network use.
            </div>
            <div class="info-box">
                <i class="fas fa-circle-info" style="margin-top:2px;flex-shrink:0;"></i>
                <div>Base URL: <code>http://&lt;your-server-ip&gt;/api</code><br>
                All requests should include <code>Content-Type: application/json</code></div>
            </div>
        </div>

        {{-- POST /api/scan --}}
        <div class="api-sec" id="scan">
            <div class="api-ttl">Scan QR Code</div>
            <div class="api-desc">Called by ESP32-CAM when it reads a student QR code. Automatically toggles IN/OUT.</div>
            <div class="endpoint-card">
                <div class="ep-header">
                    <span class="method m-post">POST</span>
                    <span class="ep-path">/api/scan</span>
                </div>
                <div class="ep-body">
                    <div class="ep-sub">Request Body</div>
                    <table class="param-tbl">
                        <thead><tr><th>Field</th><th>Type</th><th>Required</th><th>Description</th></tr></thead>
                        <tbody>
                            <tr><td><code>student_id</code></td><td>string</td><td><span class="req-badge">Required</span></td><td>Student ID encoded in QR code</td></tr>
                            <tr><td><code>device_id</code></td><td>string</td><td><span class="opt-badge">Optional</span></td><td>ESP32 device identifier</td></tr>
                        </tbody>
                    </table>
                    <div class="ep-sub">Example Request</div>
<pre>{
  "student_id": "E23-00383",
  "device_id": "ESP32-CAM-01"
}</pre>
                    <div class="ep-sub">Success Response <span style="color:var(--gr);font-size:11px;">200 OK</span></div>
<pre>{
  "success": true,
  "type": "IN",
  "student": {
    "name": "Jhun Lander Lustina",
    "course": "BSIT",
    "year": "2nd Year"
  },
  "message": "Entry recorded successfully"
}</pre>
                </div>
            </div>
        </div>

        {{-- GET /api/student --}}
        <div class="api-sec" id="student">
            <div class="api-ttl">Get Student Info</div>
            <div class="api-desc">Retrieve student details by ID — useful for display on an LCD or serial monitor.</div>
            <div class="endpoint-card">
                <div class="ep-header">
                    <span class="method m-get">GET</span>
                    <span class="ep-path">/api/student/{student_id}</span>
                </div>
                <div class="ep-body">
                    <div class="ep-sub">Example</div>
                    <pre>GET /api/student/E23-00383</pre>
                    <div class="ep-sub">Response</div>
<pre>{
  "success": true,
  "student": {
    "id": 1,
    "name": "Jhun Lander Lustina",
    "student_id": "E23-00383",
    "course": "BSIT",
    "year": "2nd Year",
    "status": "IN"
  }
}</pre>
                </div>
            </div>
        </div>

        {{-- GET /api/status --}}
        <div class="api-sec" id="status">
            <div class="api-ttl">System Status</div>
            <div class="api-desc">Check if the server is reachable. Good for ESP32 startup ping.</div>
            <div class="endpoint-card">
                <div class="ep-header">
                    <span class="method m-get">GET</span>
                    <span class="ep-path">/api/status</span>
                </div>
                <div class="ep-body">
                    <div class="ep-sub">Response</div>
<pre>{
  "success": true,
  "status": "online",
  "time": "2026-03-05T14:30:00+08:00"
}</pre>
                </div>
            </div>
        </div>

        {{-- Arduino Code --}}
        <div class="api-sec" id="arduino">
            <div class="api-ttl">Arduino / ESP32 Code</div>
            <div class="api-desc">Paste this into Arduino IDE. Update <code>WIFI_SSID</code>, <code>WIFI_PASS</code>, and <code>SERVER_IP</code>.</div>
            <div class="arduino-box">
<pre style="background:transparent;border:none;padding:0;font-size:12px;">#include &lt;WiFi.h&gt;
#include &lt;HTTPClient.h&gt;
#include &lt;ArduinoJson.h&gt;

const char* WIFI_SSID = "YourWiFiName";
const char* WIFI_PASS = "YourPassword";
const char* SERVER_IP = "192.168.1.100";

void scanAndLog(String studentId) {
  if (WiFi.status() != WL_CONNECTED) return;

  HTTPClient http;
  http.begin(String("http://") + SERVER_IP + "/api/scan");
  http.addHeader("Content-Type", "application/json");

  String body = "{\"student_id\":\"" + studentId + "\"}";
  int code = http.POST(body);

  if (code == 200) {
    String response = http.getString();
    Serial.println("Logged: " + response);
  }
  http.end();
}</pre>
            </div>
        </div>

        {{-- Errors --}}
        <div class="api-sec" id="errors">
            <div class="api-ttl">Error Codes</div>
            <table class="param-tbl" style="background:#fff;border:1px solid #dde1e7;border-radius:8px;overflow:hidden;">
                <thead><tr><th>Code</th><th>Meaning</th><th>Solution</th></tr></thead>
                <tbody>
                    <tr><td><code>404</code></td><td>Student not found</td><td>Register student first in the system</td></tr>
                    <tr><td><code>422</code></td><td>Validation error</td><td>Check that <code>student_id</code> is included</td></tr>
                    <tr><td><code>500</code></td><td>Server error</td><td>Check Laravel logs at <code>storage/logs</code></td></tr>
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
// Highlight active nav item on scroll
const sections = document.querySelectorAll('.api-sec');
const navLinks  = document.querySelectorAll('.api-nav a');
window.addEventListener('scroll', () => {
    let cur = '';
    sections.forEach(s => { if (window.scrollY >= s.offsetTop - 90) cur = s.id; });
    navLinks.forEach(a => {
        a.classList.toggle('on', a.getAttribute('href') === '#' + cur);
    });
});
</script>
@endpush
