<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Item Invoice</title>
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

        <main class="paper">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                <div>
                    <div class="brand fs-3">NORTHSTAR MART</div>
                    <div class="muted">House 18, Road 4, Dhaka, Bangladesh<br>Phone: 01700-000111 • hello@northstar.example</div>
                </div>
                <div class="text-end">
                    <div class="doc-title">TAX INVOICE</div>
                    <div class="stamp mt-2">PAID</div>
                </div>
            </div>
            <hr>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="info-box">
                        <div class="section-title">Bill to</div>
                        <strong><?php echo $order->name ?></strong>
                        <br>Customer ID: CUS-1042<br>
                       <?php echo $order->address ?><br>
                       <?php echo $order->phone ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-box">
                        <div class="section-title">Invoice details</div>
                        <div class="d-flex justify-content-between"><span>Invoice No.</span><strong>INV-2026-0081</strong></div>
                        <div class="d-flex justify-content-between"><span>Invoice date</span><strong><?php echo date("d-M-Y", strtotime($order->date))  ?></strong></div>
                        <div class="d-flex justify-content-between"><span>Due date</span><strong><?php echo date("d-M-Y", strtotime($order->delivery_date))  ?></strong></div>
                        <div class="d-flex justify-content-between"><span>Payment method</span><strong><?php echo $order->payment_method ?></strong></div>
                    </div>
                </div>
            </div>
            <div class="section-title">Items purchased</div>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Item / Description</th>
                            <th>SKU</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Unit price</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Wireless Mouse</td>
                            <td>ACC-014</td>
                            <td class="text-end">2</td>
                            <td class="text-end">৳650.00</td>
                            <td class="text-end">৳1,300.00</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>USB-C Cable</td>
                            <td>CBL-022</td>
                            <td class="text-end">3</td>
                            <td class="text-end">৳250.00</td>
                            <td class="text-end">৳750.00</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Notebook A5</td>
                            <td>STN-003</td>
                            <td class="text-end">4</td>
                            <td class="text-end">৳80.00</td>
                            <td class="text-end">৳320.00</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="total-box">
                <div class="d-flex justify-content-between"><span>Subtotal</span><strong>৳2,370.00</strong></div>
                <div class="d-flex justify-content-between"><span>Discount</span><span>৳120.00</span></div>
                <div class="d-flex justify-content-between"><span>VAT (5%)</span><span>৳112.50</span></div>
                <hr>
                <div class="d-flex justify-content-between fs-5"><strong>Total</strong><strong>৳2,362.50</strong></div>
                <div class="d-flex justify-content-between text-success"><span>Paid</span><strong>৳2,362.50</strong></div>
                <div class="d-flex justify-content-between"><span>Due</span><strong>৳0.00</strong></div>
            </div>
            <div class="row mt-5 g-4">
                <div class="col-6">
                    <div class="signature">Customer signature</div>
                </div>
                <div class="col-6">
                    <div class="signature">Authorized signature</div>
                </div>
            </div>

            <div class="db-note"><strong>Database relationship learning:</strong> Suggested tables: customers, invoices, invoice_items, products, payments. One customer has many invoices; one invoice has many invoice_items; each invoice_item references one product. Store invoice_id and product_id as foreign keys, not repeated product/customer details in every item row.</div>
            <div class="text-center small muted mt-4">This is a fictional classroom sample. Replace the sample data with your own.</div>
        </main>
    </div>
</body>

</html>