<?php /* is-basvurularim.php — Başvurular listesi (logolu + durum rozetleri) */ ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>İş Başvurularım — craiglist modern</title>

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,500,0,0" rel="stylesheet">

<style>
  :root{
    --bg:#f6f5ff; --panel:#ffffff; --panel-2:#faf9ff; --text:#1a1433; --muted:#585a6a;
    --brand:#7c3aed; --brand-2:#8b5cf6; --line:#e9e6ff; --radius:16px; --shadow:0 10px 30px rgba(30,22,84,.12);
    --danger:#e11d48; --success:#16a34a; --warn:#f59e0b;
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

  /* Kart */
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
  .company{display:flex; gap:8px; flex-wrap:wrap; align-items:center}
  .pos{font-weight:800}
  .light{color:var(--muted); font-size:14px}

  .right{display:grid; gap:10px; justify-items:end}
  .badge{
    font-weight:800; padding:6px 10px; border-radius:999px; font-size:13px; color:#fff;
    display:inline-flex; align-items:center; gap:6px;
  }
  .badge.red{ background:linear-gradient(135deg,#f43f5e,#e11d48) }       /* reddedildi */
  .badge.green{ background:linear-gradient(135deg,#22c55e,#16a34a) }    /* görüşmeye çağırıldı */
  .badge.yellow{ background:linear-gradient(135deg,#fbbf24,#f59e0b) }   /* inceleniyor */

  .btn{
    border:1px solid var(--line); background:var(--panel); color:var(--text);
    padding:8px 12px; border-radius:12px; cursor:pointer; transition:.18s; font-weight:700;
  }
  .btn:hover{transform:translateY(-1px); box-shadow:var(--shadow)}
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
  <div class="title">İş Başvurularım</div>
  <p class="sub">Başvurulan pozisyonlar, firma ve son durum.</p>
</div>

<div class="wrap" id="list"><!-- JS kartları basacak --></div>

<script>
/* Firma logoları (Wikimedia vs.) — yüklenemezse monogram fallback */
const LOGOS = {
  ford: "https://upload.wikimedia.org/wikipedia/commons/3/3e/Ford_logo_flat.svg",
  arcelik: "https://upload.wikimedia.org/wikipedia/commons/4/4a/Ar%C3%A7elik_logo.svg",
  tofas: "https://upload.wikimedia.org/wikipedia/commons/2/27/Tofa%C5%9F_logo.svg",
  aselsan: "https://upload.wikimedia.org/wikipedia/commons/9/93/Aselsan_logo.svg",
  siemens: "https://upload.wikimedia.org/wikipedia/commons/1/15/Siemens_AG_logo.svg",
  bosch: "https://upload.wikimedia.org/wikipedia/commons/1/16/Bosch-logo.svg"
};

/* Örnek başvurular — front-only */
const APPS = [
  { firm:"Ford Otosan", key:"ford",       position:"Üretim Mühendisi",     appliedAt:"2025-10-05", status:"inceleniyor" },
  { firm:"Arçelik",     key:"arcelik",    position:"AR-GE Yazılım Uzmanı", appliedAt:"2025-09-29", status:"gorusme" },
  { firm:"Tofaş",       key:"tofas",      position:"Kalite Mühendisi",     appliedAt:"2025-09-20", status:"reddedildi" },
  { firm:"ASELSAN",     key:"aselsan",    position:"Gömülü Yazılım",       appliedAt:"2025-09-18", status:"inceleniyor" },
  { firm:"Siemens",     key:"siemens",    position:"Data Engineer",        appliedAt:"2025-09-10", status:"gorusme" },
  { firm:"Bosch",       key:"bosch",      position:"DevOps Mühendisi",     appliedAt:"2025-08-30", status:"reddedildi" }
];

const list = document.getElementById('list');

function fmtDate(iso){
  try{
    const d = new Date(iso + 'T12:00:00'); // TZ sürprizi olmasın
    return d.toLocaleDateString('tr-TR',{year:'numeric',month:'2-digit',day:'2-digit'});
  }catch(e){ return iso; }
}

function logoHTML(key, firm){
  const url = LOGOS[key] || "";
  const initials = firm.split(/\s+/).map(w=>w[0]).slice(0,2).join('').toUpperCase();
  return `
    <div class="logoBox">
      ${url ? `<img src="${url}" alt="${firm} logosu" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">` : ""}
      <div class="fallback" style="display:${url?'none':'grid'}">${initials}</div>
    </div>`;
}

function badge(status){
  if(status === "reddedildi") return `<span class="badge red"><span class="ms">block</span> Reddedildi</span>`;
  if(status === "gorusme")    return `<span class="badge green"><span class="ms">event_available</span> Görüşmeye çağırıldı</span>`;
  return `<span class="badge yellow"><span class="ms">hourglass_top</span> İnceleniyor</span>`;
}

function card(app){
  return `
  <article class="card">
    ${logoHTML(app.key, app.firm)}
    <div class="meta">
      <div class="pos">${escapeHtml(app.position)}</div>
      <div class="company">
        <span>${escapeHtml(app.firm)}</span>
        <span class="light">• Başvuru: ${fmtDate(app.appliedAt)}</span>
      </div>
    </div>
    <div class="right">
      ${badge(app.status)}
      <button class="btn" type="button"><span class="ms">open_in_new</span> Detaylara Git</button>
    </div>
  </article>`;
}

function render(){ list.innerHTML = APPS.map(card).join(""); }
render();

/* helpers */
function escapeHtml(s){ return (s??"").replace(/[&<>"']/g,m=>({ "&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#39;" }[m])); }
</script>
</body>
</html>
