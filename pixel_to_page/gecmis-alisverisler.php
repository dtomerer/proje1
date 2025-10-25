<?php /* gecmis-alisverisler.php — geçmiş alışverişler (kartlar, hover, logolar) */ ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Geçmiş Alışverişlerim — craiglist modern</title>

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,500,0,0" rel="stylesheet">

<style>
  :root{
    --bg:#f6f5ff; --panel:#ffffff; --panel-2:#faf9ff; --text:#1a1433; --muted:#585a6a;
    --brand:#7c3aed; --brand-2:#8b5cf6; --line:#e9e6ff; --radius:16px; --shadow:0 10px 30px rgba(30,22,84,.12);
    --danger:#e11d48; /* kırmızı */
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
  .card{
    background:var(--panel); border:1px solid var(--line); border-radius:var(--radius); box-shadow:var(--shadow);
    padding:14px; display:grid; grid-template-columns:92px 1fr auto; gap:14px; align-items:center;
    transition:.18s transform, .18s box-shadow, .18s border-color;
  }
  .card:hover{ transform:translateY(-2px); box-shadow:0 16px 32px rgba(124,58,237,.14); border-color:#dcd6fe; }
  .logoBox{
    width:92px; height:64px; display:grid; place-items:center; border:1px solid var(--line);
    border-radius:12px; background:linear-gradient(180deg,#fff,#fbfaff); overflow:hidden;
  }
  .logoBox img{max-width:90%; max-height:52px; object-fit:contain}
  .logoBox .fallback{
    width:100%; height:100%; display:grid; place-items:center; font-weight:800; color:#4b3aa0;
    background:linear-gradient(135deg,#ede9fe,#faf5ff);
  }

  .meta{display:grid; gap:6px}
  .row{display:flex; gap:12px; flex-wrap:wrap; color:var(--muted)}
  .row b{color:var(--text)}
  .truck{white-space:nowrap}
  .price{
    font-weight:800; color:var(--danger); font-size:18px; white-space:nowrap;
  }
  .receipt{
    grid-column:1 / -1; /* alt satır tüm genişlik */
    display:flex; align-items:center; gap:8px; color:#6b5fb5; padding:6px 4px 0 2px;
  }
  .receipt .ms{font-size:20px}

  .badge{padding:4px 8px; border:1px solid var(--line); background:var(--panel-2); border-radius:999px; font-weight:700; font-size:12px; color:#4a3b88}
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
  <div class="title">Geçmiş Alışverişlerim</div>
  <p class="sub">Son işlemler tek bakışta. Kartlara gelince detaylar belirginleşir.</p>
</div>

<div class="wrap" id="list"><!-- JS kartları basacak --></div>

<script>
/* Logolar — mümkün olduğunca Wikimedia/marka kaynakları; yüklenemezse fallback monogram gösterilir */
const LOGOS = {
  bubilet: "https://upload.wikimedia.org/wikipedia/commons/1/1b/Ticket_Icon.svg",           // yerinde bilet simgesi
  yemeksepeti: "https://upload.wikimedia.org/wikipedia/commons/0/0f/Delivery_Hero_Logo.svg", // Yemeksepeti -> Delivery Hero grubu
  hp: "https://upload.wikimedia.org/wikipedia/commons/2/2a/HP_logo_2012.svg",
  vatan: "https://upload.wikimedia.org/wikipedia/commons/1/1b/Shopping_cart_font_awesome.svg", // generic alışveriş simgesi
  mcdonalds: "https://upload.wikimedia.org/wikipedia/commons/3/36/McDonald%27s_Golden_Arches.svg"
};

/* Örnek veri — front-only */
const ORDERS = [
  {
    firm:"Bubilet", code:"bubilet", deliveredAt:"2025-10-12",
    address:"Serdivan/SAKARYA, Çark Cad. No:20, Kat:2",
    price: 350.00, unit:"TRY", note:"Konser bileti"
  },
  {
    firm:"Yemeksepeti", code:"yemeksepeti", deliveredAt:"2025-10-10",
    address:"Kocaeli Teknokent, A Blok",
    price: 189.90, unit:"TRY", note:"Akşam yemeği"
  },
  {
    firm:"HP", code:"hp", deliveredAt:"2025-09-28",
    address:"Sakarya, Üniversite Mah. 123. Sk. No:7",
    price: 14999.00, unit:"TRY", note:"HP Pavilion 15"
  },
  {
    firm:"Vatan Bilgisayar", code:"vatan", deliveredAt:"2025-09-15",
    address:"İstanbul, İçerenköy Mağazası",
    price: 799.00, unit:"TRY", note:"Mekanik klavye"
  },
  {
    firm:"McDonald's", code:"mcdonalds", deliveredAt:"2025-09-02",
    address:"Adapazarı Şubesi",
    price: 124.00, unit:"TRY", note:"Menü"
  }
];

const list = document.getElementById('list');
function fmtDate(iso){
  try{
    const d = new Date(iso + 'T12:00:00'); // TZ kayması yaşamamak için
    return d.toLocaleDateString('tr-TR',{year:'numeric',month:'2-digit',day:'2-digit'});
  }catch(e){ return iso; }
}
function fmtTRY(v){ return new Intl.NumberFormat('tr-TR',{style:'currency',currency:'TRY'}).format(v); }

function logoHTML(code, firm){
  const url = LOGOS[code] || "";
  const initials = firm.split(/\s+/).map(w=>w[0]).slice(0,2).join('').toUpperCase();
  return `
    <div class="logoBox">
      ${url ? `<img src="${url}" alt="${firm} logosu" onerror="this.replaceWith(this.nextElementSibling)">` : ""}
      <div class="fallback">${initials}</div>
    </div>`;
}

function card(o){
  return `
  <article class="card">
    ${logoHTML(o.code, o.firm)}
    <div class="meta">
      <div class="row"><span class="badge">${o.firm}</span> <span class="truck">🚚 Teslim: <b>${fmtDate(o.deliveredAt)}</b></span></div>
      <div class="row"><span>📍 Adres:</span> <b>${escapeHtml(o.address)}</b></div>
      <div class="row" style="margin-top:2px; color:#4a3b88"><span>📝</span> <span>${escapeHtml(o.note||"")}</span></div>

      <div class="receipt"><span class="ms">description</span> <span> Dekont görüntüle</span></div>
    </div>
    <div class="price">- ${fmtTRY(o.price)}</div>
  </article>`;
}

function render(){ list.innerHTML = ORDERS.map(card).join(""); }
render();

/* helpers */
function escapeHtml(s){ return (s??"").replace(/[&<>"']/g,m=>({ "&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#39;" }[m])); }
</script>
</body>
</html>
