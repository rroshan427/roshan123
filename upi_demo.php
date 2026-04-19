<?php
require_once __DIR__ . '/includes/header.php';
?>
<h1>UPI QR Demo</h1>
<p>Generate a UPI QR using `ajax/generate_upi.php`.</p>
<form id="upiForm">
  <label>Payee Address (pa) <input name="pa" required value="test@upi"></label><br>
  <label>Payee Name (pn) <input name="pn" value="Demo Shop"></label><br>
  <label>Amount (am) <input name="am" value="100.00"></label><br>
  <label>Note (tn) <input name="tn" value="Order123"></label><br>
  <button type="submit">Generate QR</button>
</form>
<div id="result" style="margin-top:1rem"></div>

<script>
document.getElementById('upiForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const form = e.target;
  const params = new URLSearchParams(new FormData(form));
  const url = '/restaurant-system/ajax/generate_upi.php?' + params.toString();
  const resEl = document.getElementById('result');
  resEl.innerHTML = 'Generating...';
  try {
    const r = await fetch(url);
    const j = await r.json();
    if (!j.ok) {
      resEl.innerHTML = '<pre style="color:red">' + (j.error || JSON.stringify(j)) + '</pre>';
      return;
    }
    const img = document.createElement('img');
    img.src = j.qr;
    img.alt = j.upi;
    img.style.maxWidth = '320px';
    resEl.innerHTML = '';
    resEl.appendChild(img);
    const p = document.createElement('p'); p.textContent = j.upi; resEl.appendChild(p);
    // Add button to open printable invoice with the QR embedded
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.textContent = 'Open printable invoice';
    btn.style.marginTop = '8px';
    btn.addEventListener('click', function(){
      // POST upi and qr data to invoice_print.php in a new tab
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = '/restaurant-system/invoice_print.php';
      form.target = '_blank';
      const i1 = document.createElement('input'); i1.type = 'hidden'; i1.name = 'upi'; i1.value = j.upi; form.appendChild(i1);
      const i2 = document.createElement('input'); i2.type = 'hidden'; i2.name = 'qr'; i2.value = j.qr; form.appendChild(i2);
      document.body.appendChild(form);
      form.submit();
      document.body.removeChild(form);
    });
    resEl.appendChild(btn);
  } catch (err) {
    resEl.innerHTML = '<pre style="color:red">' + err.message + '</pre>';
  }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php';
