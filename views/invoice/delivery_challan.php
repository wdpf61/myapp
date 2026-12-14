<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Delivery Challan</title>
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
    
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4"><div><div class="brand fs-3">CITYLINE DISTRIBUTION</div><div class="muted">Warehouse: Tejgaon Industrial Area, Dhaka<br>Phone: 02-9000000</div></div><div class="text-end"><div class="doc-title">DELIVERY CHALLAN</div><strong class="fs-5">DC-2026-0197</strong></div></div><hr>
<div class="row g-3 mb-4"><div class="col-md-6"><div class="info-box"><div class="section-title">Deliver to</div><strong>Green Valley School</strong><br>Customer ID: CUS-0088<br>Uttara, Dhaka<br>Contact: 01711-222333</div></div><div class="col-md-6"><div class="info-box"><div class="section-title">Dispatch details</div>Dispatch date: <strong>08 Dec 2026</strong><br>Related order: <strong>SO-2026-0144</strong><br>Vehicle: <strong>Covered Van</strong><br>Driver: <strong>Karim Uddin</strong></div></div></div>
<div class="section-title">Delivered goods</div><table class="table table-bordered"><thead><tr><th>#</th><th>Description</th><th>SKU</th><th class="text-end">Ordered qty</th><th class="text-end">Delivered qty</th><th>Condition</th></tr></thead><tbody><tr><td>1</td><td>Whiteboard Marker</td><td>ST-101</td><td class="text-end">100</td><td class="text-end">60</td><td>Good</td></tr><tr><td>2</td><td>A4 Paper (Ream)</td><td>ST-205</td><td class="text-end">40</td><td class="text-end">40</td><td>Good</td></tr><tr><td>3</td><td>File Folder</td><td>ST-309</td><td class="text-end">50</td><td class="text-end">50</td><td>Good</td></tr></tbody></table>
<div class="alert alert-light border mt-3"><strong>Delivery note:</strong> 40 marker units remain pending and will be delivered separately.</div>
<div class="row mt-5 g-4"><div class="col-4"><div class="signature">Prepared by</div></div><div class="col-4"><div class="signature">Delivered by</div></div><div class="col-4"><div class="signature">Received by</div></div></div>

    <div class="db-note"><strong>Database relationship learning:</strong> Suggested tables: customers, sales_orders, sales_order_items, delivery_challans, delivery_challan_items, products, employees/vehicles. One sales order may have multiple delivery challans (partial delivery); each challan has many delivered-item rows. Keep ordered quantity on the order line and delivered quantity on each challan line.</div>
    <div class="text-center small muted mt-4">This is a fictional classroom sample. Replace the sample data with your own.</div>
  </main>
</div>
</body>
</html>