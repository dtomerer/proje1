<?php /* index.php — Craigslist modern (ikon + açıklama + logo şeritleri ile zenginleştirilmiş) */ ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>craiglist — modern</title>

<!-- Başlık fontu -->
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=UnifrakturMaguntia&display=swap" rel="stylesheet">

<style>
/* ========== TEMA & TEMEL ========== */
:root{
  --bg:#f6f5ff;
  --panel:#ffffff;
  --panel-2:#faf9ff;
  --text:#1a1433;
  --muted:#585a6a;
  --brand:#7c3aed;
  --brand-2:#8b5cf6;
  --brand-3:#a78bfa;
  --line:#e9e6ff;
  --radius:16px;
  --shadow:0 10px 30px rgba(30,22,84,.12);
}
*{box-sizing:border-box}
html,body{
  margin:0; padding:0; background:var(--bg); color:var(--text);
  font:16px/1.6 Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
  scroll-behavior:smooth;
}

/* ========== ÜST NAV ========== */
.topbar{
  position:sticky; top:0; z-index:60;
  background:rgba(255,255,255,.85);
  backdrop-filter:saturate(120%) blur(10px);
  border-bottom:1px solid var(--line);
}
.topbar-inner{
  max-width:1200px; margin:0 auto;
  display:grid; grid-template-columns:180px 1fr 180px; align-items:center; gap:12px;
  padding:12px 16px;
}
.logo{ display:flex; align-items:center; gap:10px; text-decoration:none; color:var(--text); }
.logo-badge{
  width:34px; height:34px; border-radius:10px;
  background:linear-gradient(135deg,var(--brand),var(--brand-2));
  display:grid; place-items:center; color:#fff; font-weight:800; box-shadow:var(--shadow);
}
.logo span{font-weight:800; letter-spacing:.2px}

.nav{
  justify-self:center; display:flex; gap:14px; padding:6px;
  background:var(--panel-2); border:1px solid var(--line); border-radius:999px;
}
.nav a{
  color:var(--muted); text-decoration:none; padding:8px 14px; border-radius:999px; transition:.25s;
  font-weight:700;
}
.nav a:hover{color:var(--text); background:#f0edff}
.nav a.active{
  color:#fff; background:linear-gradient(135deg,var(--brand),var(--brand-2));
  box-shadow:0 6px 18px rgba(124,58,237,.25)
}

.top-right{justify-self:end; display:flex; gap:10px}
.btn{
  border:1px solid var(--line); background:var(--panel); color:var(--text);
  padding:8px 12px; border-radius:10px; cursor:pointer; transition:.25s; font-weight:600;
}
.btn:hover{transform:translateY(-1px); box-shadow:var(--shadow)}
.btn.primary{border:none; background:linear-gradient(135deg,var(--brand),var(--brand-2)); color:#fff}

/* ========== HERO ========== */
.hero{
  position:relative; overflow:hidden; border-bottom:1px solid var(--line);
  background:linear-gradient(180deg,#faf8ff 0%,#f4f0ff 100%);
}
.hero::before{
  content:"";
  position:absolute; inset:-20% -10% auto -10%; height:60%;
  background:radial-gradient(45% 80% at 50% 0%, rgba(139,92,246,.28) 0%, rgba(139,92,246,0) 70%);
  filter: blur(12px);
  z-index:0;
}
.hero-inner{
  position:relative; max-width:1000px; margin:0 auto; padding:100px 16px 140px;
  z-index:2; text-align:center;
}
.title{
  font-family: "UnifrakturMaguntia", "Times New Roman", serif;
  font-size: clamp(54px, 7vw, 84px);
  font-weight: 400; color:#141118; letter-spacing:.2px; text-shadow:0 2px 0 rgba(0,0,0,.03);
  margin:0 0 18px;
}
.subtitle{
  font-size:clamp(18px, 2.2vw, 22px); color:#4a3b88; font-weight:600; min-height:28px;
  transition:opacity .5s ease;
}
.search{
  display:flex; gap:10px; align-items:center; background:var(--panel); border:1px solid var(--line);
  padding:10px; border-radius:999px; max-width:720px; margin:22px auto 0; box-shadow:var(--shadow);
}
.search input{
  flex:1; background:transparent; border:0; outline:none; color:var(--text); font-size:16px; padding:8px 12px;
}
.search button{
  background:linear-gradient(135deg,var(--brand),var(--brand-2)); color:#fff; border:0; padding:10px 18px; border-radius:12px; cursor:pointer; font-weight:800;
}

/* Dalgalı arka plan */
.waves{ position:absolute; left:0; right:0; bottom:-1px; overflow:hidden; line-height:0; z-index:1; }
.waves svg{ width:calc(160% + 1px); height:320px; display:block; }
.wave{ transform-origin:50% 100%; }
.wave1{ animation:waveMove1 14s ease-in-out infinite alternate; }
.wave2{ animation:waveMove2 18s ease-in-out infinite alternate; }
.wave3{ animation:waveMove3 22s ease-in-out infinite alternate; }
@keyframes waveMove1{ from{transform:translateX(0)  translateY(0)}    to{transform:translateX(-80px) translateY(8px)} }
@keyframes waveMove2{ from{transform:translateX(0)  translateY(0)}    to{transform:translateX(-60px) translateY(-6px)} }
@keyframes waveMove3{ from{transform:translateX(0)  translateY(0)}    to{transform:translateX(-40px) translateY(10px)} }
@media (prefers-reduced-motion: reduce){ .wave1,.wave2,.wave3{ animation:none; } }

/* ========== BÖLÜMLER ========== */
section{
  max-width:1200px; margin:0 auto; padding:64px 16px; scroll-margin-top:90px;
  background: linear-gradient(180deg, rgba(124,58,237,.04), rgba(124,58,237,0) 28%);
  border-radius:18px;
}
section h2{margin:0 0 8px; font-size:28px; display:flex; align-items:center; gap:10px}
.sec-sub{
  margin:6px 0 18px; color:#5a4e88; font-weight:700;
}
.grid{display:grid; gap:12px}
@media(min-width:900px){ .grid{grid-template-columns:repeat(3,1fr)} }

/* Kart + hover */
.card{
  background:transparent; border:1px solid transparent; box-shadow:none;
  padding:16px 18px; border-radius:14px;
  transition: background .35s ease, border-color .35s ease, transform .35s ease, box-shadow .35s ease;
}
.card:hover{
  background: linear-gradient(180deg, rgba(139,92,246,.08), rgba(139,92,246,.05));
  border-color:#d7cffd;
  transform: translateY(-3px);
  box-shadow: 0 10px 28px rgba(124,58,237,.18);
}
.card h3{margin:2px 0 8px; color:#231a47}
.card p{color:#4a3b88}
.pill{
  display:inline-block; padding:6px 10px; border-radius:999px; border:1px solid var(--line);
  color:#5a4e88; background:#f5f2ff; margin-right:6px; margin-top:6px; font-weight:700;
}

/* Logo şeridi */
.brand-row{
  display:flex; flex-wrap:wrap; gap:18px; align-items:center; margin-top:14px;
  padding:10px 0 0;
  border-top:1px dashed #e6e1ff;
}
.brand-row img{
  height:26px; width:auto; display:block;
  filter:grayscale(1) contrast(1.05);
  opacity:.85;
  transition:.25s;
}
.brand-row img:hover{ filter:none; opacity:1; transform:translateY(-1px); }

/* Bölüm özel zeminleri */
#isler{ background:linear-gradient(180deg, rgba(124,58,237,.06), rgba(124,58,237,0) 28%); }
#bilet{ background:linear-gradient(180deg, rgba(139,92,246,.06), rgba(124,58,237,0) 28%); }

/* Scroll reveal */
.reveal{ opacity:0; transform:translateY(12px);
  transition:opacity .6s cubic-bezier(.22,.61,.36,1), transform .6s cubic-bezier(.22,.61,.36,1);}
.reveal.visible{ opacity:1; transform:none; }

/* ========== YAN MENÜ (DRAWER) ========== */
.drawer-toggle{
  position:fixed; left:10px; top:96px; z-index:90;
  width:42px; height:42px; border-radius:10px; border:1px solid var(--line);
  display:grid; place-items:center; background:var(--panel); color:#3a2a7a; cursor:pointer; box-shadow:var(--shadow); transition:.25s;
  font-weight:900;
}
.drawer-toggle:hover{transform:translateX(1px)}
.drawer{ position:fixed; inset:0; z-index:100; pointer-events:none; }
.drawer.open{ pointer-events:auto }
.drawer-backdrop{ position:absolute; inset:0; background:rgba(24,16,64,.28); opacity:0; transition:.25s; }
.drawer.open .drawer-backdrop{ opacity:1 }
.drawer-panel{
  position:absolute; inset:0 auto 0 0; width:min(520px,92vw); background:var(--panel);
  transform:translateX(-100%); transition:transform .28s cubic-bezier(.22,.61,.36,1);
  border-right:1px solid var(--line); box-shadow:0 0 0 1px var(--line), 0 30px 60px rgba(22,10,66,.18);
  display:flex; flex-direction:column;
}
.drawer.open .drawer-panel{ transform:none }
.drawer-header{
  display:flex; align-items:center; justify-content:space-between; padding:16px; border-bottom:1px solid var(--line);
  background:linear-gradient(180deg,#faf8ff,#ffffff);
}
/* --- Drawer toggle: sabit mor, yavaş nabız --- */
.drawer-toggle{
  position:fixed; left:10px; top:96px; z-index:90;
  width:42px; height:42px; border-radius:10px;
  border:2px solid var(--brand);
  display:grid; place-items:center;
  background:linear-gradient(135deg,var(--brand),var(--brand-2));
  color:#fff;
  cursor:pointer;
  font-weight:900;
  box-shadow:0 0 18px 2px rgba(124,58,237,.25);
  animation:slowBeat 5.5s ease-in-out infinite;
}

.drawer-toggle:hover{ transform:scale(1.05); }
.drawer-toggle.active{ animation:none; }

@keyframes slowBeat{
  0%,100%{
    transform:scale(1);
    box-shadow:0 0 18px 2px rgba(124,58,237,.25);
  }
  50%{
    transform:scale(1.07);
    box-shadow:0 0 26px 5px rgba(139,92,246,.35);
  }
}


/* Dış halka nefesi */
@keyframes toggleRing{
  0%,100%{
    box-shadow: 0 0 0 0 rgba(124,58,237,.00);
    opacity:.0;
  }
  50%{
    box-shadow: 0 0 0 10px rgba(124,58,237,.10);
    opacity:.9;
  }
}


/* Kare ikonlu menü */
.menu{
  padding:16px;
  display:grid; gap:12px;
  grid-template-columns: repeat(2, minmax(0,1fr));
}
.menu a{
  text-decoration:none; color:var(--text);
  border:1px solid var(--line); background:linear-gradient(180deg,#ffffff,#fbfaff);
  border-radius:14px; box-shadow:var(--shadow);
  padding:14px; height:120px;
  display:flex; flex-direction:column; align-items:center; justify-content:center; gap:10px;
  transition:.25s;
}
.menu a:hover{
  transform:translateY(-2px); border-color:#dcd6fe;
  box-shadow:0 16px 32px rgba(124,58,237,.14);
}
.menu a .icon{ font-size:28px; line-height:1 }
.menu a .label{ text-align:center; font-weight:800 }
.menu a .sub{ font-size:12px; color:#muted; font-weight:600 }
/* Menü ikonları için mevcut kuralın yerine/beklentisine ek */
.menu a .icon{
  width:28px; height:28px;
  display:grid; place-items:center;
}
.menu a .icon svg{
  width:26px; height:26px;
  color:#7c3aed; /* istersen #8b5cf6 ya da currentColor bırak */
}
.logo span{
  font-weight:800;
  letter-spacing:.2px;
  background:linear-gradient(135deg,var(--brand),var(--brand-2));
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
}
/* Hero alt açıklama */
.tagline{
  font-size:clamp(17px, 2vw, 20px);
  font-weight:600;
  color:#5b4a8e;
  margin:8px 0 18px;
  opacity:.92;
  letter-spacing:.2px;
}




/* FOOTER */
footer{border-top:1px solid var(--line); color:#6a6b7b; padding:28px 16px; text-align:center; background:var(--panel)}
</style>
</head>
<body>

<!-- YAN MENÜ TETİK -->
<button class="drawer-toggle" id="openDrawerBtn" aria-label="Yan menüyü aç"><span id="drawerArrow">&lt;</span></button>

<!-- ÜST NAV -->
<header class="topbar" id="topbar">
  <div class="topbar-inner">
<a class="logo" href="#home" aria-label="craiglist-remastered anasayfa">
  <div class="logo-badge">c</div>
  <span>Craiglist-Remastered</span>
</a>


    <nav class="nav" id="mainNav" aria-label="Bölüm navigasyonu">
      <a href="#isler">İş ilanları</a>
      <a href="#konut">Kiralık/Satılık</a>
      <a href="#bilet">Otobüs &amp; Bilet</a>
      <a href="#borsa">Borsa</a>
      <a href="#topluluk">Topluluk</a>
      <a href="#guven">Güvenlik</a>
    </nav>

    <div class="top-right">
      <button class="btn">Giriş</button>
      <button class="btn primary">İlan Ver</button>
    </div>
  </div>
</header>

<!-- HERO -->
<section class="hero" id="home" aria-label="Giriş">
  <div class="hero-inner">
    <h1 class="title">“Craiglist”</h1>
    <p class="subtitle" id="changingText" aria-live="polite" aria-atomic="true" role="status"></p>
<p class="tagline">Aradığınız her şey tek bir yerde toplandı,<br>tıpkı eskiden olduğu gibi..</p>

    <form class="search" id="searchForm" action="" method="get" role="search">
      <input type="text" name="q" id="q" placeholder="Kiralık ev, iş ilanı, bilet..." aria-label="Site içi arama" value="<?php echo htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES); ?>" />
      <button type="submit">Ara</button>
    </form>
  </div>

  <!-- Mor dalga -->
  <div class="waves" aria-hidden="true">
    <svg viewBox="0 0 1440 320" preserveAspectRatio="none">
      <path class="wave wave1" fill="#c4b5fd" fill-opacity="0.55" d="M0,224L48,192C96,160,192,96,288,106.7C384,117,480,203,576,229.3C672,256,768,224,864,202.7C960,181,1056,171,1152,186.7C1248,203,1344,245,1392,266.7L1440,288L1440,320L0,320Z"></path>
      <path class="wave wave2" fill="#a78bfa" fill-opacity="0.65" d="M0,288L60,272C120,256,240,224,360,197.3C480,171,600,149,720,170.7C840,192,960,256,1080,256C1200,256,1320,192,1380,160L1440,128L1440,320L0,320Z"></path>
      <path class="wave wave3" fill="#8b5cf6" fill-opacity="0.5" d="M0,96L80,138.7C160,181,320,267,480,272C640,277,800,203,960,176C1120,149,1280,171,1360,181.3L1440,192L1440,320L0,320Z"></path>
    </svg>
  </div>
</section>

<!-- İŞLER -->
<section id="isler">
  <h2>💼 İş ilanları</h2>
  <p class="sec-sub">İşverenlerle çalışanları buluşturuyoruz.</p>

  <div class="grid">
    <article class="card">
      <h3>Yazılım Geliştirici</h3>
      <p>Uzaktan / Hibrit. PHP, JS, MySQL.</p>
      <span class="pill">Tam zamanlı</span><span class="pill">Uzaktan</span>
    </article>

    <article class="card">
      <h3>Diğer ilan örneği</h3>
      <p>Metin yer tutucu. Gerçek verilerle güncellenecek.</p>
      <span class="pill">Yarı zamanlı</span>
    </article>

    <article class="card">
      <h3>Stajyer</h3>
      <p>Yeni mezun programı.</p>
      <span class="pill">Staj</span>
    </article>
  </div>

  <!-- Kurumsal logo şeridi -->
  <div class="brand-row" aria-label="İşveren markaları">
    <img src="https://logo.clearbit.com/trendyol.com" alt="Trendyol logosu" />
    <img src="https://logo.clearbit.com/getir.com" alt="Getir logosu" />
    <img src="https://logo.clearbit.com/turkcell.com.tr" alt="Turkcell logosu" />
    <img src="https://logo.clearbit.com/hepsiburada.com" alt="Hepsiburada logosu" />
  </div>
</section>

<!-- KONUT -->
<section id="konut">
  <h2>🏠 Kiralık / Satılık</h2>
  <p class="sec-sub">Şehrinde aradığın evi kolayca bul.</p>

  <div class="grid">
    <article class="card"><h3>Merkezde 2+1</h3><p>Site içi, metroya yakın.</p></article>
    <article class="card"><h3>Stüdyo</h3><p>Öğrenci dostu.</p></article>
    <article class="card"><h3>Müstakil Ev</h3><p>Bahçeli, evcil dostu.</p></article>
  </div>
</section>

<!-- BİLETLER -->
<section id="bilet">
  <h2>🧳 Otobüs &amp; Seyahat</h2>
  <p class="sec-sub">İstediğiniz yere en uygun fiyatlarla seyahat edin.</p>

  <div class="grid">
    <article class="card"><h3>Sakarya → İstanbul</h3><p>Her saat başı kalkış.</p></article>
    <article class="card"><h3>İzmir → Ankara</h3><p>Hızlı hat.</p></article>
    <article class="card"><h3>Erken Rezervasyon</h3><p>%30’a varan indirim.</p></article>
  </div>

  <!-- Otobüs firmaları logo şeridi -->
  <div class="brand-row" aria-label="Otobüs/Seyahat markaları">
    <img src="https://logo.clearbit.com/obilet.com" alt="Obilet logosu" />
    <img src="https://logo.clearbit.com/kamilkoc.com.tr" alt="Kamil Koç logosu" />
    <img src="https://logo.clearbit.com/pamukkale.com.tr" alt="Pamukkale logosu" />
    <img src="https://logo.clearbit.com/flixbus.com" alt="FlixBus logosu" />
  </div>
</section>

<!-- BORSA -->
<section id="borsa">
  <h2>📈 Borsa &amp; Piyasa Panosu</h2>
  <p class="sec-sub">Takip listeni oluştur, gündemi yakala.</p>
  <div class="grid">
    <article class="card"><h3>BIST 100</h3><p>Örnek kart.</p></article>
    <article class="card"><h3>USD/TRY</h3><p>Örnek kart.</p></article>
    <article class="card"><h3>Kripto</h3><p>Örnek kart.</p></article>
  </div>
</section>

<!-- TOPLULUK -->
<section id="topluluk">
  <h2>👥 Topluluk</h2>
  <p class="sec-sub">Şehir kanalları, takas, buluşmalar.</p>
  <div class="grid">
    <article class="card"><h3>Etkinlikler</h3><p>Kodlama buluşmaları, koşu grupları…</p></article>
    <article class="card"><h3>Gruplar</h3><p>Şehir bazlı kanallar.</p></article>
    <article class="card"><h3>Paylaş</h3><p>Eşya/kitap takası.</p></article>
  </div>
</section>

<!-- GÜVENLİK -->
<section id="guven">
  <h2>🛡️ Güvenli Kullanım</h2>
  <p class="sec-sub">İlan verirken/alışverişte güvenli kal.</p>
  <div class="grid">
    <article class="card"><h3>İlan güvenliği</h3><p>Ödemeleri platform üzerinden yap.</p></article>
    <article class="card"><h3>Profil doğrulama</h3><p>Rozet sistemi.</p></article>
    <article class="card"><h3>Destek</h3><p>7/24 canlı yardım (yakında).</p></article>
  </div>
</section>

<footer>© <?php echo date('Y'); ?> craiglist — Ömer Ertuğrul tarafından 2025 yılında modernleştirildi</footer>

<!-- ===== YAN MENÜ (DRAWER) ===== -->
<div class="drawer" id="drawer" aria-hidden="true">
  <div class="drawer-backdrop" id="drawerBackdrop" tabindex="-1" aria-label="Yan menüyü kapat"></div>
  <aside class="drawer-panel" role="dialog" aria-modal="true" aria-label="Hesap menüsü">
    <div class="drawer-header">
      <strong>Hesabım</strong>
      <button class="btn" id="closeDrawerBtn" aria-label="Kapat">&gt;</button>
    </div>
    <nav class="menu" aria-label="Hesap menüsü">
      <a href="profilim.php" aria-label="Profilim">
        <span class="icon">👤</span>
        <span class="label">Profilim</span>
        <span class="sub">Bilgiler &amp; fotoğraf</span>
      </a>
      <a href="odeme-bilgilerim.php" aria-label="Ödeme bilgilerim">
        <span class="icon">💳</span>
        <span class="label">Ödeme Bilgilerim</span>
        <span class="sub">Kartlar &amp; cüzdan</span>
      </a>
      <a href="gecmis-alisverisler.php" aria-label="Geçmiş alışverişlerim">
        <span class="icon">💸</span>
        <span class="label">Alışverişlerim</span>
        <span class="sub">Geçmiş hareketler</span>
      </a>
      <a href="kuponlarim.php" aria-label="Kuponlarım">
        <span class="icon">🎟️</span>
        <span class="label">Kuponlarım</span>
        <span class="sub">% indirimler</span>
      </a>
      <a href="cv-bilgilerim.php" aria-label="CV Bilgilerim">
        <span class="icon">🧑‍💼</span>
        <span class="label">CV Bilgilerim</span>
        <span class="sub">Eğitim &amp; deneyim</span>
      </a>
      <a href="is-basvurularim.php" aria-label="İş Başvurularım" class="notify">
        <span class="icon">📩</span>
        <span class="label">İş Başvurularım</span>

      </a>
    </nav>
  </aside>
</div>

<script>
/* === Scroll'da aktif nav === */
const sections = [...document.querySelectorAll("section[id]")];
const navLinks = [...document.querySelectorAll("#mainNav a")];
const byId = id => navLinks.find(a => a.getAttribute("href") === `#${id}`);

const io = new IntersectionObserver((entries)=>{
  entries.forEach(entry=>{
    if(entry.isIntersecting){
      navLinks.forEach(a=>a.classList.remove("active"));
      const link = byId(entry.target.id);
      if(link) link.classList.add("active");
    }
  });
}, { rootMargin: "-40% 0px -50% 0px", threshold: 0 });

sections.forEach(sec=>io.observe(sec));

navLinks.forEach(a=>{
  a.addEventListener("click", e=>{
    const id = a.getAttribute("href");
    if(id.startsWith("#")){
      e.preventDefault();
      document.querySelector(id)?.scrollIntoView({behavior:"smooth", block:"start"});
      history.replaceState(null,"",id);
    }
  });
});

/* === Drawer aç/kapat === */
const drawer = document.getElementById("drawer");
const openBtn = document.getElementById("openDrawerBtn");
const closeBtn = document.getElementById("closeDrawerBtn");
const backdrop = document.getElementById("drawerBackdrop");
const arrow = document.getElementById("drawerArrow");

function openDrawer(){
  drawer.classList.add("open");
  drawer.setAttribute("aria-hidden","false");
  arrow.textContent = ">";
  openBtn.classList.add("active");      // <-- eklendi
}
function closeDrawer(){
  drawer.classList.remove("open");
  drawer.setAttribute("aria-hidden","true");
  arrow.textContent = "<";
  openBtn.classList.remove("active");   // <-- eklendi
}

openBtn.addEventListener("click", ()=>{
  const isOpen = drawer.classList.contains("open");
  isOpen ? closeDrawer() : openDrawer();
});
closeBtn.addEventListener("click", closeDrawer);
backdrop.addEventListener("click", closeDrawer);
window.addEventListener("keydown", (e)=>{ if(e.key==="Escape") closeDrawer(); });

/* === Dönen alt başlık === */
const texts = [
  "Üniversite okuyorum, ikinci el kitap arıyorum.",
  "Arabaya ihtiyacım var.",
  "İşe yakın bir eve çıkmak istiyorum.",
  "Yeni insanlarla tanışmak istiyorum.",
  "Eski eşyalarımı değerlendirmek istiyorum."
];
let idx = 0;
const subtitleEl = document.getElementById("changingText");
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function cycleSubtitle(){
  subtitleEl.style.opacity = 0;
  setTimeout(()=>{
    subtitleEl.textContent = texts[idx];
    subtitleEl.style.opacity = 1;
    idx = (idx + 1) % texts.length;
  }, 300);
}
subtitleEl.textContent = texts[0];
if(!reduceMotion){ setInterval(cycleSubtitle, 3000); }

/* === Akıllı Arama === */
const searchForm = document.getElementById('searchForm');
const qInput = document.getElementById('q');

function normalize(str){ return (str||"").toLowerCase().trim(); }

const routes = [
  { id:"isler",     keys:["iş","iş ilanı","ilan","developer","yazılım","staj"] },
  { id:"konut",     keys:["ev","kiralık","satılık","daire","konut","ev arıyorum"] },
  { id:"bilet",     keys:["bilet","otobüs","seyahat","otobüs bileti","yolculuk"] },
  { id:"borsa",     keys:["borsa","hisse","bist","döviz","kur","kripto"] },
  { id:"topluluk",  keys:["topluluk","grup","etkinlik","takas"] },
  { id:"guven",     keys:["güven","güvenlik","dolandırıcılık","yardım","destek"] }
];

function findTarget(q){
  const nq = normalize(q);
  if(/^#\w+/.test(nq)) return nq.slice(1);
  for(const r of routes){
    if(r.keys.some(k => nq.includes(k))) return r.id;
  }
  return "";
}

function highlightCards(sectionId){
  const sec = document.getElementById(sectionId);
  if(!sec) return;
  const cards = sec.querySelectorAll('.card');
  cards.forEach(c=>{
    c.style.boxShadow = "0 18px 36px rgba(124,58,237,.18)";
    c.style.transform = "translateY(-2px)";
    setTimeout(()=>{
      c.style.boxShadow = "";
      c.style.transform = "";
    }, 1200);
  });
}

function go(q){
  const target = findTarget(q);
  if(target){
    document.getElementById(target)?.scrollIntoView({behavior:"smooth", block:"start"});
    highlightCards(target);
    history.replaceState(null,"",`#${target}`);
  } else {
    const form = document.getElementById('searchForm');
    form.style.transform = 'translateX(0)';
    form.animate([{transform:'translateX(0)'},{transform:'translateX(-6px)'},{transform:'translateX(6px)'},{transform:'translateX(0)'}],{duration:250});
  }
}

searchForm.addEventListener('submit', (e)=>{
  e.preventDefault();
  const q = qInput.value;
  go(q);
  const url = new URL(location.href);
  if(q) url.searchParams.set('q', q); else url.searchParams.delete('q');
  history.replaceState(null,"",url);
});

/* Soft scroll reveal */
document.querySelectorAll('.card').forEach(el => el.classList.add('reveal'));
const revealIO = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('visible');
      revealIO.unobserve(e.target);
    }
  });
}, { threshold: 0.08, rootMargin: "0px 0px -10% 0px" });
document.querySelectorAll('.reveal').forEach(el => revealIO.observe(el));
</script>
</body>
</html>
