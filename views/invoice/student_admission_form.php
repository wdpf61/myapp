<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Admission Form</title>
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
    
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4"><div><div class="brand fs-3">BRIGHT FUTURE INSTITUTE</div><div class="muted">Admissions Office • Chattogram, Bangladesh<br>admission@bfi.example</div></div><div class="text-end"><div class="doc-title">ADMISSION FORM</div><strong class="fs-5">Application: APP-2026-0318</strong></div></div><hr>
<div class="row g-3 mb-3"><div class="col-md-8"><div class="info-box"><div class="section-title">Applicant details</div><div class="row g-3"><div class="col-sm-6">Full name<br><strong>Farhan Ahmed</strong></div><div class="col-sm-6">Date of birth<br><strong>15 May 2008</strong></div><div class="col-sm-6">Gender<br><strong>Male</strong></div><div class="col-sm-6">National ID / Birth reg.<br><strong>2008123456789</strong></div><div class="col-sm-6">Mobile<br><strong>01700-123456</strong></div><div class="col-sm-6">Email<br><strong>farhan@example.com</strong></div></div></div></div><div class="col-md-4"><div class="info-box"><div class="section-title">Application</div>Applied on<br><strong>08 Dec 2026</strong><br><br>Program<br><strong>Diploma in IT</strong><br><br>Intake<br><strong>Spring 2027</strong></div></div></div>
<div class="row g-3"><div class="col-md-6"><div class="info-box"><div class="section-title">Present address</div>House 12, Road 3<br>Halishahar, Chattogram<br>Bangladesh</div></div><div class="col-md-6"><div class="info-box"><div class="section-title">Guardian information</div><strong>Mahmud Ahmed</strong><br>Relationship: Father<br>Mobile: 01800-111222<br>Occupation: Business</div></div></div>
<div class="section-title mt-4">Previous education</div><table class="table table-bordered"><thead><tr><th>Exam</th><th>Institution</th><th>Board</th><th>Passing year</th><th>Result</th></tr></thead><tbody><tr><td>SSC</td><td>Halishahar High School</td><td>Chattogram</td><td>2025</td><td>GPA 4.80</td></tr></tbody></table>
<div class="row mt-5 g-4"><div class="col-4"><div class="signature">Applicant</div></div><div class="col-4"><div class="signature">Guardian</div></div><div class="col-4"><div class="signature">Admission officer</div></div></div>

    <div class="db-note"><strong>Database relationship learning:</strong> Suggested tables: applicants, guardians, applicant_guardians, addresses, programs, intakes, applications, education_records, documents. Separate guardian and education tables because one applicant may have multiple guardians and multiple previous education records. After approval, create a student record linked to the accepted application.</div>
    <div class="text-center small muted mt-4">This is a fictional classroom sample. Replace the sample data with your own.</div>
  </main>
</div>
</body>
</html>