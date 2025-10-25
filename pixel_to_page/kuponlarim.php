<?php /* kuponlarim.php — Kupon listesi (logolar + yeşil aksiyon) */ ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Kuponlarım — craiglist modern</title>

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,500,0,0" rel="stylesheet">

<style>
  :root{
    --bg:#f6f5ff; --panel:#ffffff; --panel-2:#faf9ff; --text:#1a1433; --muted:#585a6a;
    --brand:#7c3aed; --brand-2:#8b5cf6; --line:#e9e6ff; --radius:16px; --shadow:0 10px 30px rgba(30,22,84,.12);
    --success:#16a34a; --success-2:#22c55e;
  }
  *{box-sizing:border-box}
  html,body{margin:0; padding:0; background:var(--bg); color:var(--text); font:16px/1.6 Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif}
  a{text-decoration:none; color:inherit}
  .ms{font-family:"Material Symbols Rounded"; vertical-align:-6px}

  /* Top */
  .topbar{position:sticky; top:0; z-index:40; background:rgba(255,255,255,.85); backdrop-filter:blur(8px); border-bottom:1px solid var(--line)}
  .topbar-inner{max-width:1100px; margin:0 auto; padding:12px 16px; display:flex; align-items:center; gap:12px}
  .back{display:inline-flex; align-items:center; gap:8px; border:1px solid var(--line); background:var(--panel); padding:8px 12px; border-radius:999px; box-shadow:var(--shadow); transition:.2s; color:#2f2460}
  .back:hover{transform:translateX(-2px)}

  .header{max-width:1100px; margin:18px auto 0; padding:0 16px 8px}
  .title{font-size:28px; margin:8px 0 2px; font-weight:800}
  .sub{color:var(--muted); margin:0}

  .wrap{max-width:1100px; margin:24px auto 48px; padding:0 16px; display:grid; gap:12px}

  /* Kupon kartı */
  .coupon{
    background:var(--panel); border:1px solid var(--line); border-radius:var(--radius); box-shadow:var(--shadow);
    padding:14px; display:grid; grid-template-columns:92px 1fr auto; gap:14px; align-items:center;
    transition:.18s transform, .18s box-shadow, .18s border-color;
  }
  .coupon:hover{ transform:translateY(-2px); box-shadow:0 16px 32px rgba(124,58,237,.14); border-color:#dcd6fe; }

  .logoBox{
    width:92px; height:64px; display:grid; place-items:center; border:1px solid var(--line);
    border-radius:12px; background:linear-gradient(180deg,#fff,#fbfaff); overflow:hidden;
  }
  .logoBox img{max-width:90%; max-height:52px; object-fit:contain}
  .logoBox .fallback{
    width:100%; height:100%; display:grid; place-items:center; font-weight:800; color:#4b3aa0;
    background:linear-gradient(135deg,#ede9fe,#faf5ff);
  }

  .info{display:grid; gap:6px}
  .name{display:flex; align-items:center; gap:8px; font-weight:800}
  .code{font-family:ui-monospace, SFMono-Regular, Menlo, monospace; background:var(--panel-2); border:1px solid var(--line); padding:2px 8px; border-radius:8px}
  .desc{color:var(--muted)}
  .meta{display:flex; gap:10px; flex-wrap:wrap; color:#4a3b88; font-size:14px}
  .badge{padding:4px 8px; border:1px solid var(--line); background:var(--panel-2); border-radius:999px; font-weight:700; font-size:12px; color:#4a3b88}

  .actions{display:flex; align-items:center}
  .btn{
    border:1px solid var(--line); background:var(--panel); color:var(--text);
    padding:10px 14px; border-radius:12px; cursor:pointer; transition:.2s; font-weight:700
  }
  .btn.success{border:none; background:linear-gradient(135deg,var(--success),var(--success-2)); color:#fff}
  .btn.success:active{transform:scale(.98)}
</style>
</head>
<body>

<!-- Geri -->
<div class="topbar">
  <div class="topbar-inner">
    <a class="back" href="index.php" onclick="event.preventDefault(); if(history.length>1){history.back();} else {window.location.href='index.php';}">
      <span class="ms">chevron_left</span> Geri dön
    </a>
  </div>
</div>

<!-- Başlık -->
<div class="header">
  <div class="title">Kuponlarım</div>
  <p class="sub">Kullanıma hazır indirimlerin.</p>
</div>

<div class="wrap" id="list"><!-- JS dolduracak --></div>

<script>
/* Firma logoları (Wikimedia vs.) — yüklenemezse monogram fallback */
const LOGOS = {
  yemeksepeti: "https://upload.wikimedia.org/wikipedia/commons/0/0f/Delivery_Hero_Logo.svg",
  trendyol: "https://upload.wikimedia.org/wikipedia/commons/5/5a/Trendyol_logo.svg",
  hepsiburada: "https://upload.wikimedia.org/wikipedia/commons/2/2a/Hepsiburada_logo_2021.svg",
  getir: "https://upload.wikimedia.org/wikipedia/commons/3/36/Getir_logo_2021.svg",
  amazon: "https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg",
  mcdonalds: "https://upload.wikimedia.org/wikipedia/commons/3/36/McDonald%27s_Golden_Arches.svg"
};

/* Örnek kupon verisi — front yalnız */
const COUPONS = [
  { firm:"Yemeksepeti", code:"SEPETTE101", desc:"%30 indirim (150₺ üzeri)", codeHint:"restoran seçili"},
  { firm:"Trendyol", code:"TYKARGO", desc:"Kargoda %50 indirim", codeHint:"sepet > 400₺"},
  { firm:"Hepsiburada", code:"HB20", desc:"Elektronikte %20 indirim", codeHint:"seçili ürünler"},
  { firm:"Getir", code:"GETIR10", desc:"İlk siparişe 100₺ indirim", codeHint:"yeni kullanıcı"},
  { firm:"Amazon", code:"AMZPRIME7", desc:"Prime’da 7 gün ücretsiz", codeHint:"deneme"},
  { firm:"McDonald's", code:"BIGMAC25", desc:"Big Mac menüde %25", codeHint:"şube katılımı"}
];

/* Firma adını -> logo anahtarı */
function firmKey(name){
  const k = name.toLowerCase().replace(/[^\wğüşıöç]/g,'');
  if(k.includes('yemek')) return 'yemeksepeti';
  if(k.includes('trendy')) return 'trendyol';
  if(k.includes('hepsi')) return 'hepsiburada';
  if(k.includes('getir')) return 'getir';
  if(k.includes('amazon')) return 'amazon';
  if(k.includes('mc')) return 'mcdonalds';
  return '';
}

const list = document.getElementById('list');

function logoHTML(code, firm){
  const url = LOGOS[code] || "";
  const initials = firm.split(/\s+/).map(w=>w[0]).slice(0,2).join('').toUpperCase();
  return `
    <div class="logoBox">
      ${url ? `<img src="${url}" alt="${firm} logosu" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">` : ""}
      <div class="fallback" style="display:${url?'none':'grid'}">${initials}</div>
    </div>`;
}

function card(c){
  const k = firmKey(c.firm);
  return `
  <article class="coupon">
    ${logoHTML(k, c.firm)}
    <div class="info">
      <div class="name">
        <span class="badge">${c.firm}</span>
        <span class="code">${escapeHtml(c.code)}</span>
      </div>
      <div class="desc">${escapeHtml(c.desc)}</div>
      <div class="meta"><span>🛈 ${escapeHtml(c.codeHint||"")}</span></div>
    </div>
    <div class="actions">
      <button class="btn success" data-use="${escapeHtml(c.code)}"><span class="ms">check_circle</span> Kuponu Kullan</button>
    </div>
  </article>`;
}

function render(){ list.innerHTML = COUPONS.map(card).join(""); }
render();

/* Front-only: butona basınca ufak bir “kullanıldı” animasyonu */
list.addEventListener('click', (e)=>{
  const btn = e.target.closest('button[data-use]');
  if(!btn) return;
  const code = btn.dataset.use;
  btn.animate([{transform:'scale(1)'},{transform:'scale(0.98)'},{transform:'scale(1)'}],{duration:200});
  btn.innerHTML = '<span class="ms">done_all</span> Kullanıldı';
  btn.disabled = true;
});

/* helpers */
function escapeHtml(s){ return (s??"").replace(/[&<>"']/g,m=>({ "&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#39;" }[m])); }
</script>
</body>
</html>
