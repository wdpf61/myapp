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
                        <strong>
                            <select class="form-select" name="customer_id" id="customer_id">
                                <option selected disabled value="">Select a Customer</option>

                                <?php foreach ($customers as $customer): ?>
                                    <option value="<?= $customer->id ?>"><?= $customer->name  ?> </option>
                                <?php endforeach ?>
                            </select>


                        </strong>
                        <br><span> <textarea class="form-control" name="address" id="address"></textarea> </span><br>
                        Phone:<span id="phone">
                            01800-123456
                        </span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-box">
                        <div class="section-title">Invoice details</div>
                        <div class="d-flex justify-content-between"><span>Invoice No.</span><strong>INV-2026-0081</strong></div>
                        <div class="d-flex justify-content-between"><span>Invoice date</span><strong id="date"><?php echo date("d-M-Y") ?></strong></div>
                        <div class="d-flex justify-content-between"><span>Due date</span><strong id="delivery_date"><?php echo date("d-M-Y", strtotime("+3 days")) ?></strong></div>
                        <div class="d-flex justify-content-between"><span>Payment method</span><strong>
                                <select class="form-control" name="payment_mehod" id="payment_mehod">
                                    <option value="Bkash">Bkash</option>
                                    <option value="Nagad">Nagad</option>
                                    <option value="Bank">Bank</option>
                                </select>
                            </strong></div>
                    </div>
                </div>
            </div>
            <div class="section-title">Items purchased</div>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>

                            <th>Item / Description</th>
                            <th>SKU</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Unit price</th>
                            <th class="text-end">Amount</th>
                            <th class="text-end">action</th>
                        </tr>
                        <tr>

                            <th>
                                <select class="form-select" name="product_id" id="product_id">
                                    <option selected disabled value="">Select a Product</option>

                                    <?php foreach ($products as $product): ?>
                                        <option value="<?= $product->id ?>"><?= $product->name  ?> </option>
                                    <?php endforeach ?>
                                </select>

                            </th>
                            <th><input class="form-control" type="text" id="sku" readonly></th>
                            <th class="text-end"> <input class="form-control" type="num" id="qty" min="1" value="1"></th>
                            <th class="text-end"><input class="form-control" type="num" id="price" value="0" readonly></th>
                            <th class="text-end"><input class="form-control" type="num" id="total_price" value="0" readonly></th>
                            <th class="text-end"> <input class="btn btn-primary" type="button" id="btn_add" value="add"></th>
                        </tr>
                    </thead>
                    <tbody id="all_cart">
                        <tr>
                            <td>Wireless Mouse</td>
                            <td>ACC-014</td>
                            <td class="text-end">2</td>
                            <td class="text-end">৳650.00</td>
                            <td class="text-end">৳1,300.00</td>
                            <td class="text-end">Remove</td>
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
            <div class="d-flex justify-content-end"><button id="btn_submit" class="btn btn-info">Submit</button></div>
        </main>
    </div>
    <script>
        let cart = [];

        document.getElementById("customer_id").addEventListener("change", function() {
            let id = this.value;
            fetch(`http://localhost/batch73/myapp/api/customer/find/${id}`)
                .then(res => res.json())
                .then(data => {
                    console.log(data);
                    document.getElementById("phone").innerText = data.customer.phone;
                    document.getElementById("address").value = data.customer.address;

                })
                .catch(err => console.log(err))

        });

        document.getElementById("product_id").addEventListener("change", function() {
            let id = this.value;
            fetch(`http://localhost/batch73/myapp/api/product/find/${id}`)
                .then(res => res.json())
                .then(data => {
                    console.log(data);
                    document.getElementById("qty").value = 1;
                    document.getElementById("sku").value = data.prodcut.sku;
                    document.getElementById("price").value = data.prodcut.price;
                    document.getElementById("total_price").value = data.prodcut.price;
                })
                .catch(err => console.log(err))

        });

        document.getElementById("qty").addEventListener("keyup", function() {
            let qty = this.value;
            let price = document.getElementById("price").value;
            document.getElementById("total_price").value = qty * price;

        })


        document.getElementById("btn_add").addEventListener("click", function() {

            let product = document.getElementById("product_id");
            let id = product.value;
            let name = product.options[product.selectedIndex].text;
            let price = document.getElementById("price").value;
            let qty = document.getElementById("qty").value;
            let sku = document.getElementById("sku").value;
            let total_price = document.getElementById("total_price").value;

            console.log(id, name, price, qty, sku);
            cart.push({
                id,
                name,
                price,
                qty,
                sku,
                total_price
            })

            printCart()
        })

        function printCart() {
            let html = "";
            if (cart.length != 0) {
                cart.forEach((item) => {
                    html += `
                 
                      <tr>
                            <td>${item.name}</td>
                            <td>${item.sku}</td>
                            <td>${item.qty}</td>
                            <td>${item.price}</td>
                            <td>${item.total_price}</td>
                            <td class="text-end">
                             <button onclick='itemDel(${item.id})' class='btn btn-danger'>Del</button>
                             </td>
                        </tr>
                 `;
                });

            } else {
                html += `
                     <tr>
                            <td colspan="6">item not found</td>
                    
                    </tr>
                `;
            }
            document.getElementById("all_cart").innerHTML = html;
        }


        function itemDel(id) {
            cart = cart.filter((item) => item.id != id);
            printCart()
        }

       
    document.getElementById("btn_submit").addEventListener("click", function() {
      
       
       
     


    })


    </script>
</body>

</html>