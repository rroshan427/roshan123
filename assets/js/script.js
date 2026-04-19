// Basic AJAX helper and keyboard shortcuts
document.addEventListener('keydown', function(e){
  if (e.altKey && e.key === 'k') {
    window.location = '/restaurant-system/kot.php';
  }
});
function ajax(url, opts){
  return fetch(url, opts).then(async r=>{
    const text = await r.text();
    try { return JSON.parse(text); } catch(e) { throw new Error('Invalid JSON response'); }
  });
}

function postJSON(url, body){
  return ajax(url, { method: 'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(body) });
}
