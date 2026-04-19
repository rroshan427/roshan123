<?php
require_once __DIR__ . '/includes/header.php';
?>
<h1>Menu</h1>
<p>Random selection of today's items — click to add to KOT.</p>
<div id="menu" style="display:flex;flex-wrap:wrap;gap:12px"></div>
<div id="kotResult" style="margin-top:1rem"></div>

<script>
async function loadMenu(){
  const res = await fetch('/restaurant-system/ajax/get_item.php?random=8');
  const j = await res.json();
  const container = document.getElementById('menu');
  container.innerHTML = '';
  if (!j.ok) { container.textContent = j.error || 'Failed to load'; return; }
  j.items.forEach(item => {
    const card = document.createElement('div');
    card.style.border = '1px solid #ddd';
    card.style.padding = '8px';
    card.style.width = '180px';
    card.innerHTML = `<strong>${item.name}</strong><div>${item.category}</div><div>₹ ${item.price}</div>`;
    const qty = document.createElement('input'); qty.type = 'number'; qty.value = 1; qty.min = 1; qty.style.width = '60px'; qty.style.marginTop='6px';
    const btn = document.createElement('button'); btn.textContent = 'Add to KOT'; btn.style.display='block'; btn.style.marginTop='6px';
    btn.addEventListener('click', async ()=>{
      const payload = { items: [{ id: item.id, name: item.name, price: item.price, qty: parseInt(qty.value||1) }] };
      const r = await postJSON('/restaurant-system/ajax/save_kot.php', payload);
      const resEl = document.getElementById('kotResult');
      if (!r.ok) resEl.innerHTML = '<pre style="color:red">'+(r.error||JSON.stringify(r))+'</pre>';
      else resEl.innerHTML = '<div style="color:green">KOT saved: '+r.kot_id+' — Total ₹'+r.total+'</div>';
    });
    card.appendChild(qty);
    card.appendChild(btn);
    container.appendChild(card);
  });
}
loadMenu();
</script>

<?php require_once __DIR__ . '/includes/footer.php';
