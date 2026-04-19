<?php
// Simple printable invoice view that accepts POSTed `upi` and `qr` (base64 data URI)
$upi = $_POST['upi'] ?? ($_GET['upi'] ?? '');
$qr  = $_POST['qr']  ?? ($_GET['qr']  ?? '');
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Invoice - Print</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;margin:20px;color:#111}
    .invoice{max-width:720px;margin:0 auto;border:1px solid #ddd;padding:20px}
    .header{display:flex;justify-content:space-between;align-items:center}
    .qr{margin-top:16px}
    .print-btn{position:fixed;right:20px;top:20px}
  </style>
</head>
<body>
<button class="print-btn" onclick="window.print()">Print</button>
<div class="invoice">
  <div class="header">
    <div>
      <h2>Demo Shop</h2>
      <div>Invoice</div>
    </div>
    <div>
      <small>www.example.com</small>
    </div>
  </div>
  <hr>
  <div>
    <strong>UPI:</strong>
    <div><?php echo htmlspecialchars($upi); ?></div>
  </div>
  <div class="qr">
    <?php if ($qr): ?>
      <img src="<?php echo htmlspecialchars($qr); ?>" alt="QR" style="max-width:320px;">
    <?php else: ?>
      <div style="color:#a00">No QR data provided.</div>
    <?php endif; ?>
  </div>
  <hr>
  <footer>
    <small>Thank you for your business.</small>
  </footer>
</div>
</body>
</html>
