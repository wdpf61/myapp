<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Course Enrollment Slip</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* Bootstrap 5 CSS is loaded from CDN. No JavaScript is used. */
body{background:#eef2f7;color:#243247;font-family:system-ui,-apple-system,"Segoe UI",sans-serif}
.document-wrap{max-width:980px;margin:36px auto;padding:0 14px}
.paper{background:#fff;border:1px solid #dbe2ea;border-radius:14px;box-shadow:0 12px 35px rgba(20,35,60,.08);padding:38px}
.brand{font-weight:800;letter-spacing:.04em;color:#183b63}
.doc-title{font-size:1.65rem;font-weight:800;letter-spacing:.03em}
.muted{color:#718096}
.section-title{font-size:.82rem;font-weight:800;text-transform:uppercase;letter-spacing:.09em;color:#52708e;margin-bottom:12px}
.info-box{background:#f7f9fc;border:1px solid #e5ebf2;border-radius:10px;padding:15px;height:100%}
.table thead th{background:#edf3f9;color:#38536e;font-size:.78rem;text-transform:uppercase;letter-spacing:.04em}
.total-box{max-width:330px;margin-left:auto;background:#f7f9fc;border:1px solid #e5ebf2;border-radius:10px;padding:16px}
.stamp{display:inline-block;border:2px solid #16805d;color:#16805d;border-radius:6px;padding:5px 12px;font-weight:800;letter-spacing:.12em;transform:rotate(-5deg)}
.signature{border-top:1px solid #9aa9b8;padding-top:8px;text-align:center;color:#718096;font-size:.85rem}
.db-note{margin-top:22px;background:#eef7ff;border-left:4px solid #3182ce;padding:14px 16px;border-radius:6px;font-size:.9rem}
@media print{body{background:#fff}.document-wrap{margin:0;max-width:none;padding:0}.paper{border:0;box-shadow:none;border-radius:0;padding:20px}.no-print{display:none!important}}
</style>
</head>
<body>
<div class="document-wrap">
  <div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <span class="small muted">DATABASE DESIGN CLASS • DOCUMENT TEMPLATE</span>
    <span class="small muted">HTML + CSS + Bootstrap • No JavaScript</span>
  </div>
  <main class="paper">
    
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4"><div><div class="brand fs-3">BRIGHT FUTURE INSTITUTE</div><div class="muted">Office of the Registrar • Chattogram<br>registrar@bfi.example</div></div><div class="text-end"><div class="doc-title">COURSE ENROLLMENT</div><strong class="fs-5">ENR-2027-0108</strong></div></div><hr>
<div class="row g-3 mb-4"><div class="col-md-7"><div class="info-box"><div class="section-title">Student</div><strong>Nusrat Jahan</strong><br>Student ID: STU-2026-0148<br>Program: BSc in Computer Science<br>Batch: 2026</div></div><div class="col-md-5"><div class="info-box"><div class="section-title">Registration period</div>Academic year: <strong>2026–2027</strong><br>Semester: <strong>Spring 2027</strong><br>Registration date: <strong>08 Dec 2026</strong><br>Status: <strong class="text-success">Confirmed</strong></div></div></div>
<div class="section-title">Registered courses</div><table class="table table-bordered align-middle"><thead><tr><th>Course code</th><th>Course title</th><th>Instructor</th><th>Section</th><th class="text-end">Credits</th></tr></thead><tbody><tr><td>CSE-101</td><td>Introduction to Programming</td><td>Mr. Hasan</td><td>A</td><td class="text-end">3.0</td></tr><tr><td>CSE-103</td><td>Database Fundamentals</td><td>Ms. Sultana</td><td>B</td><td class="text-end">3.0</td></tr><tr><td>MAT-105</td><td>Discrete Mathematics</td><td>Dr. Karim</td><td>A</td><td class="text-end">3.0</td></tr><tr><td>ENG-101</td><td>Academic English</td><td>Mr. Rahman</td><td>C</td><td class="text-end">2.0</td></tr></tbody></table>
<div class="total-box"><div class="d-flex justify-content-between"><span>Registered courses</span><strong>4</strong></div><div class="d-flex justify-content-between fs-5"><strong>Total credits</strong><strong>11.0</strong></div></div>
<div class="row mt-5 g-4"><div class="col-6"><div class="signature">Student's signature</div></div><div class="col-6"><div class="signature">Registrar's signature</div></div></div>

    <div class="db-note"><strong>Database relationship learning:</strong> Suggested tables: students, programs, courses, instructors, semesters, course_sections, enrollments. Students and course_sections have a many-to-many relationship, resolved by enrollments. Put student_id and section_id in enrollments and add a unique constraint so a student cannot enroll in the same section twice.</div>
    <div class="text-center small muted mt-4">This is a fictional classroom sample. Replace the sample data with your own.</div>
  </main>
</div>
</body>
</html>