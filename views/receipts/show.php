
<?php 

//  print_r($receipt_detail);

?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Fee Payslip</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Bootstrap 5 CSS is loaded from CDN. No JavaScript is used. */
        body {
            background: #eef2f7;
            color: #243247;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif
        }

        .document-wrap {
            max-width: 980px;
            margin: 36px auto;
            padding: 0 14px
        }

        .paper {
            background: #fff;
            border: 1px solid #dbe2ea;
            border-radius: 14px;
            box-shadow: 0 12px 35px rgba(20, 35, 60, .08);
            padding: 38px
        }

        .brand {
            font-weight: 800;
            letter-spacing: .04em;
            color: #183b63
        }

        .doc-title {
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: .03em
        }

        .muted {
            color: #718096
        }

        .section-title {
            font-size: .82rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .09em;
            color: #52708e;
            margin-bottom: 12px
        }

        .info-box {
            background: #f7f9fc;
            border: 1px solid #e5ebf2;
            border-radius: 10px;
            padding: 15px;
            height: 100%
        }

        .table thead th {
            background: #edf3f9;
            color: #38536e;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em
        }

        .total-box {
            max-width: 330px;
            margin-left: auto;
            background: #f7f9fc;
            border: 1px solid #e5ebf2;
            border-radius: 10px;
            padding: 16px
        }

        .stamp {
            display: inline-block;
            border: 2px solid #16805d;
            color: #16805d;
            border-radius: 6px;
            padding: 5px 12px;
            font-weight: 800;
            letter-spacing: .12em;
            transform: rotate(-5deg)
        }

        .signature {
            border-top: 1px solid #9aa9b8;
            padding-top: 8px;
            text-align: center;
            color: #718096;
            font-size: .85rem
        }

        .db-note {
            margin-top: 22px;
            background: #eef7ff;
            border-left: 4px solid #3182ce;
            padding: 14px 16px;
            border-radius: 6px;
            font-size: .9rem
        }

        @media print {
            body {
                background: #fff
            }

            .document-wrap {
                margin: 0;
                max-width: none;
                padding: 0
            }

            .paper {
                border: 0;
                box-shadow: none;
                border-radius: 0;
                padding: 20px
            }

            .no-print {
                display: none !important
            }
        }
    </style>
</head>

<body>
    <div class="document-wrap">
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <span class="small muted">DATABASE DESIGN CLASS • DOCUMENT TEMPLATE</span>
            <span class="small muted">HTML + CSS + Bootstrap • No JavaScript</span>
        </div>
        <main class="paper">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                <div>
                    <div class="brand fs-3">BRIGHT FUTURE INSTITUTE</div>
                    <div class="muted">College Road, Chattogram, Bangladesh<br>Accounts Office • accounts@bfi.example</div>
                </div>
                <div class="text-end">
                    <div class="doc-title">STUDENT FEE RECEIPT</div><span class="badge text-bg-success mt-2">PAYMENT RECEIVED</span>
                </div>
            </div>
            <hr>
            <div class="row g-3 mb-4">
                <div class="col-md-7">
                    <div class="info-box">
                        <div class="section-title">Student information</div>
                        <div class="row">
                            <div class="col-6"><span class="muted small">Student name</span><br><strong> <?php echo $receipt->student ?> </strong></div>
                            <div class="col-6"><span class="muted small">Student ID</span><br><strong>STU-2026-0148</strong></div>
                            <div class="col-6 mt-3"><span class="muted small">Department</span><br><strong><?php echo $receipt->department ?></strong></div>
                            <div class="col-6 mt-3"><span class="muted small">Batch / Semester</span><br><strong><?php echo $receipt->academic_year ?></strong></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="info-box">
                        <div class="section-title">Receipt details</div>Receipt No.: <strong>FEE-00621</strong><br>Payment date: <strong>08 Dec 2026</strong><br>Academic year: <strong>2026–2027</strong><br>Payment method: <strong>Bank</strong><br>Transaction: <strong>TXN-883920</strong>
                    </div>
                </div>
            </div>
            <div class="section-title">Fee breakdown</div>
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Fee head</th>
                        <th>Period</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $sum=0; foreach($receipt_detail as $detail):  $sum+=  $detail->amount;?>
                    <tr>
                        <td><?= $detail->fee ?></td>
                        <td><?= $detail->period ?></td>
                        <td><?= $detail->amount ?></td>
                    </tr>
                     <?php endforeach ?>
                </tbody>
            </table>
            <div class="total-box">
                <div class="d-flex justify-content-between"><span>Total payable</span><strong>৳ <?php echo $sum ?></strong></div>
                <div class="d-flex justify-content-between"><span>Previous due</span><span>৳2,000.00</span></div>
                <div class="d-flex justify-content-between"><span>Amount received</span><strong>৳15,000.00</strong></div>
                <hr>
                <div class="d-flex justify-content-between fs-5"><strong>Remaining due</strong><strong>৳6,000.00</strong></div>
            </div>
            <div class="d-flex justify-content-between align-items-end mt-5">
                <div class="small muted">In words: Fifteen thousand taka only (received).</div>
                <div class="signature" style="width:220px">Accounts officer</div>
            </div>

            <div class="db-note"><strong>Database relationship learning:</strong> Suggested tables: students, departments, programs, semesters, fee_types, student_fee_charges, payments, payment_details. A student can have many fee charges and many payments. Use payment_details to allocate one payment across one or more fee charges.</div>
            <div class="text-center small muted mt-4">This is a fictional classroom sample. Replace the sample data with your own.</div>
        </main>
    </div>
</body>

</html>