<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Library Issue Slip</title>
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
          <div class="brand fs-3">CENTRAL CAMPUS LIBRARY</div>
          <div class="muted">Bright Future Institute • Chattogram<br>library@bfi.example</div>
        </div>
        <div class="text-end">
          <div class="doc-title">BOOK ISSUE SLIP</div><strong class="fs-5">ISS-2026-0452</strong>
        </div>
      </div>
      <hr>
      <div class="row g-3 mb-4">
        <div class="col-md-7">
          <div class="info-box">
            <div class="section-title">Borrower</div><strong>Nusrat Jahan</strong><br>Member ID: LIB-M-0148<br>Student ID: STU-2026-0148<br>Department: Computer Science
          </div>
        </div>
        <div class="col-md-5">
          <div class="info-box">
            <div class="section-title">Issue information</div>Issue date: <strong>08 Dec 2026</strong><br>Due date: <strong>22 Dec 2026</strong><br>Issued by: <strong>Library Desk 02</strong>
          </div>
        </div>
      </div>
      <div class="section-title">Books issued</div>
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>#</th>
            <th>Book title</th>
            <th>Accession no.</th>
            <th>Author</th>
            <th>Return status</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>Learning SQL</td>
            <td>BK-00192</td>
            <td>Alan Beaulieu</td>
            <td>Not returned</td>
          </tr>
          <tr>
            <td>2</td>
            <td>PHP & MySQL Web Development</td>
            <td>BK-00411</td>
            <td>Luke Welling</td>
            <td>Not returned</td>
          </tr>
          <tr>
            <td>3</td>
            <td>Database System Concepts</td>
            <td>BK-00608</td>
            <td>Silberschatz et al.</td>
            <td>Not returned</td>
          </tr>
        </tbody>
      </table>
      <div class="row mt-5 g-4">
        <div class="col-6">
          <div class="signature">Borrower's signature</div>
        </div>
        <div class="col-6">
          <div class="signature">Librarian's signature</div>
        </div>
      </div>
      <p class="small muted mt-4">Please return all books on or before the due date. Lost or damaged books are subject to library policy.</p>

      <div class="db-note"><strong>Database relationship learning:</strong> Suggested tables: students, library_members, books, book_copies, authors, book_authors, issue_transactions, issue_items, returns. A title can have multiple physical copies; issue_items should reference a specific book_copy_id. A member can have many issue transactions.</div>
      <div class="text-center small muted mt-4">This is a fictional classroom sample. Replace the sample data with your own.</div>
    </main>
  </div>
</body>

</html>