<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Purchase Order</title>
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
    
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4"><div><div class="brand fs-3">NORTHSTAR MART</div><div class="muted">Procurement Department<br>Dhaka, Bangladesh • procurement@northstar.example</div></div><div class="text-end"><div class="doc-title">PURCHASE ORDER</div><strong class="fs-5">PO-2026-0034</strong></div></div><hr>
<div class="row g-3 mb-4"><div class="col-md-6"><div class="info-box"><div class="section-title">Supplier</div><strong>TechSource Distributors</strong><br>Supplier ID: SUP-021<br>32 Nawabpur Road, Dhaka<br>Contact: 01900-111222</div></div><div class="col-md-6"><div class="info-box"><div class="section-title">Order information</div>Order date: <strong>08 Dec 2026</strong><br>Expected delivery: <strong>15 Dec 2026</strong><br>Payment terms: <strong>Net 15 days</strong><br>Prepared by: <strong>Procurement Team</strong></div></div></div>
<div class="section-title">Order lines</div><table class="table table-bordered"><thead><tr><th>Line</th><th>Product</th><th>Product code</th><th class="text-end">Quantity</th><th class="text-end">Unit cost</th><th class="text-end">Line total</th></tr></thead><tbody><tr><td>1</td><td>Keyboard</td><td>KB-010</td><td class="text-end">20</td><td class="text-end">৳850</td><td class="text-end">৳17,000</td></tr><tr><td>2</td><td>USB Hub</td><td>HUB-004</td><td class="text-end">10</td><td class="text-end">৳600</td><td class="text-end">৳6,000</td></tr><tr><td>3</td><td>Monitor Stand</td><td>MS-009</td><td class="text-end">5</td><td class="text-end">৳1,200</td><td class="text-end">৳6,000</td></tr></tbody></table>
<div class="total-box"><div class="d-flex justify-content-between"><span>Subtotal</span><strong>৳29,000</strong></div><div class="d-flex justify-content-between"><span>Delivery</span><span>৳500</span></div><hr><div class="d-flex justify-content-between fs-5"><strong>Order total</strong><strong>৳29,500</strong></div></div>
<p class="mt-4 small muted">Please mention the purchase order number on the delivery challan and supplier invoice.</p>
<div class="row mt-5 g-4"><div class="col-6"><div class="signature">Prepared by</div></div><div class="col-6"><div class="signature">Approved by</div></div></div>

    <div class="db-note"><strong>Database relationship learning:</strong> Suggested tables: suppliers, products, purchase_orders, purchase_order_items, employees. One supplier can receive many purchase orders; each order has many line items; each line item references one product. Later, goods_receipts can record partial deliveries against an order.</div>
    <div class="text-center small muted mt-4">This is a fictional classroom sample. Replace the sample data with your own.</div>
  </main>
</div>
</body>
</html>