<?php /* odeme-bilgilerim.php — cüzdan + kartlar (açık mor tema) */ ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Ödeme Bilgilerim — craiglist modern</title>

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,500,0,0" rel="stylesheet">

<style>
  :root{
    --bg:#f6f5ff; --panel:#ffffff; --panel-2:#faf9ff; --text:#1a1433; --muted:#585a6a;
    --brand:#7c3aed; --brand-2:#8b5cf6; --line:#e9e6ff; --radius:16px; --shadow:0 10px 30px rgba(30,22,84,.12);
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

  .wrap{max-width:1100px; margin:24px auto 48px; padding:0 16px; display:grid; gap:16px}
  .card{background:var(--panel); border:1px solid var(--line); border-radius:var(--radius); box-shadow:var(--shadow); padding:18px}

  /* Cüzdan */
  .wallet{display:grid; grid-template-columns:64px 1fr auto; gap:16px; align-items:center}
  .wallet .icon{width:64px; height:64px; border-radius:18px; background:linear-gradient(135deg,var(--brand),var(--brand-2)); color:#fff; display:grid; place-items:center; box-shadow:var(--shadow)}
  .wallet .amount{font-size:28px; font-weight:800}
  .btn{border:1px solid var(--line); background:var(--panel); color:var(--text); padding:10px 14px; border-radius:12px; cursor:pointer; transition:.2s; font-weight:700}
  .btn.primary{border:none; background:linear-gradient(135deg,var(--brand),var(--brand-2)); color:#fff}
  .btn.ghost{background:var(--panel-2)}
  .row{display:flex; gap:10px; flex-wrap:wrap}

  /* Kart listesi */
  .cards{display:grid; gap:12px}
  .paycard{display:grid; grid-template-columns:100px 1fr auto; gap:14px; align-items:center; padding:12px; border:1px solid var(--line); border-radius:14px; background:linear-gradient(180deg,#fff,#fbfaff)}
  .paycard img{max-width:100%; max-height:46px; object-fit:contain}
  .paycard .meta{color:var(--muted); font-size:14px}
  .paycard .actions{display:flex; gap:8px}

  /* Yeni kart formu */
  .grid{display:grid; gap:12px}
  @media(min-width:860px){ .grid{grid-template-columns:1fr 1fr} }
  label{font-weight:700; color:#2f2460}
  input, select{border:1px solid var(--line); background:var(--panel-2); color:var(--text); border-radius:12px; padding:10px 12px; outline:none; transition:.2s}
  input:focus, select:focus{box-shadow:0 0 0 3px rgba(139,92,246,.18); border-color:#dcd6fe}

  .hint{color:var(--muted); font-size:13px}

  /* Dialog (bakiye yükle) */
  .dialog{position:fixed; inset:0; display:none; place-items:center; background:rgba(24,16,64,.28); z-index:50}
  .dialog.open{display:grid}
  .dialog .box{width:min(480px,92vw); background:var(--panel); border:1px solid var(--line); border-radius:18px; box-shadow:var(--shadow); padding:18px}
  .dialog .box h3{margin:0 0 10px}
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
  <div class="title">Ödeme Bilgilerim</div>
  <p class="sub">Cüzdan bakiyeni yönet, kart ekle/çıkar.</p>
</div>

<div class="wrap">

  <!-- CÜZDAN -->
  <section class="card">
    <div class="wallet">
      <div class="icon"><span class="ms" style="font-size:34px">account_balance_wallet</span></div>
      <div>
        <div class="amount" id="balanceText">₺0,00</div>
        <div class="hint">Toplam hesap bakiyesi</div>
      </div>
      <div class="row">
        <button class="btn primary" id="addFundsBtn"><span class="ms">add</span> Bakiye Yükle</button>
      </div>
    </div>
  </section>

  <!-- KAYITLI KARTLAR -->
  <section class="card">
    <h2 style="margin:0 0 12px">Kayıtlı Kartlar</h2>
    <div class="cards" id="cardsList"><!-- JS doldurur --></div>
  </section>

  <!-- YENİ KART EKLE -->
  <section class="card">
    <h2 style="margin:0 0 12px">Yeni Kart Ekle</h2>
    <form id="cardForm" class="grid" autocomplete="off">
   
      <div>
        <label for="holder">Kart Sahibi</label>
        <input id="holder" type="text" placeholder="Ad SOYAD" required>
      </div>
      <div>
        <label for="number">Kart Numarası</label>
        <input id="number" type="text" inputmode="numeric" placeholder="XXXX XXXX XXXX XXXX" maxlength="19" required>
        <div class="hint">Numara yalnızca bu tarayıcıda saklanır (demo).</div>
      </div>
      <div>
        <label for="exp">Son Kullanma</label>
        <input id="exp" type="text" placeholder="AA/YY" maxlength="5" required>
      </div>
      <div>
        <label for="cvc">CVC</label>
        <input id="cvc" type="text" inputmode="numeric" placeholder="***" maxlength="4" required>
      </div>
      <div class="row">
        <button class="btn primary" type="submit"><span class="ms">save</span> Kaydet</button>
        <button class="btn ghost" type="reset"><span class="ms">close</span> Temizle</button>
      </div>
    </form>
  </section>

</div>

<!-- BAKİYE YÜKLE DİYALOĞU -->
<div class="dialog" id="depositDlg" aria-hidden="true">
  <div class="box" role="dialog" aria-modal="true" aria-label="Bakiye Yükle">
    <h3>Bakiye Yükle</h3>
    <p class="hint">Tutar TL olarak eklenir.</p>
    <div class="row" style="margin:10px 0 14px">
      <input id="amount" type="number" min="1" step="1" placeholder="100" style="flex:1">
      <button class="btn" data-quick="50">+50</button>
      <button class="btn" data-quick="100">+100</button>
      <button class="btn" data-quick="250">+250</button>
    </div>
    <div class="row">
      <button class="btn primary" id="confirmDeposit"><span class="ms">check</span> Ekle</button>
      <button class="btn ghost" id="cancelDeposit"><span class="ms">close</span> Vazgeç</button>
    </div>
  </div>
</div>

<script>
/* ------ Veri (demo): localStorage ------ */
const KEY = "cg_pay_v1";
const logos = {
  visa: "https://upload.wikimedia.org/wikipedia/commons/4/41/Visa_2021.svg",
  mastercard: "https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg",
  troy: "https://upload.wikimedia.org/wikipedia/commons/6/6a/TROY_logo.svg"
};

let state = load();
function load(){
  try{
    const raw = localStorage.getItem(KEY);
    return raw ? JSON.parse(raw) : {
      balance: 250, // TL
      cards: [
        {brand:"visa", holder:"Örnek Kullanıcı", number:"4111 1111 1111 1111", exp:"12/29", cvc:"***"},
        {brand:"mastercard", holder:"Örnek Kullanıcı", number:"5555 4444 3333 1111", exp:"08/28", cvc:"***"},
        {brand:"troy", holder:"Örnek Kullanıcı", number:"9792 1234 5678 9012", exp:"05/27", cvc:"***"}
      ]
    };
  }catch(e){ return {balance:0, cards:[]}; }
}
function save(){ localStorage.setItem(KEY, JSON.stringify(state)); }

/* ------ Cüzdan ------ */
const balanceText = document.getElementById("balanceText");
function fmtTRY(v){ return new Intl.NumberFormat('tr-TR',{style:'currency',currency:'TRY',maximumFractionDigits:2}).format(v); }
function refreshBalance(){ balanceText.textContent = fmtTRY(state.balance); }
refreshBalance();

/* ------ Bakiye Yükleme Dialog ------ */
const dlg = document.getElementById('depositDlg');
document.getElementById('addFundsBtn').addEventListener('click', ()=>{ dlg.classList.add('open'); dlg.setAttribute('aria-hidden','false'); });
document.getElementById('cancelDeposit').addEventListener('click', ()=>{ dlg.classList.remove('open'); dlg.setAttribute('aria-hidden','true'); });
dlg.addEventListener('click', (e)=>{ if(e.target === dlg){ dlg.classList.remove('open'); dlg.setAttribute('aria-hidden','true'); } });

document.querySelectorAll('[data-quick]').forEach(b=>{
  b.addEventListener('click', ()=> {
    const a = document.getElementById('amount');
    a.value = (parseInt(a.value||0,10) + parseInt(b.dataset.quick,10)) || b.dataset.quick;
  });
});
document.getElementById('confirmDeposit').addEventListener('click', ()=>{
  const val = parseInt(document.getElementById('amount').value,10);
  if(!val || val<=0) return;
  state.balance += val;
  save(); refreshBalance();
  dlg.classList.remove('open'); dlg.setAttribute('aria-hidden','true');
});

/* ------ Kartlar ------ */
const list = document.getElementById('cardsList');
function mask(num){ return num.replace(/\d(?=\d{4})/g,"•"); }
function cardRow(c, i){
  return `
  <div class="paycard" data-i="${i}">
    <div><img src="${logos[c.brand]||''}" alt="${c.brand}"></div>
    <div>
      <div><strong>${c.holder}</strong></div>
      <div class="meta">${c.brand.toUpperCase()} · ${mask(c.number)} · SKT ${c.exp}</div>
    </div>
    <div class="actions">
      <button class="btn ghost" data-act="del"><span class="ms">delete</span> Sil</button>
    </div>
  </div>`;
}
function renderCards(){ list.innerHTML = state.cards.map(cardRow).join(""); }
renderCards();

list.addEventListener('click', (e)=>{
  const btn = e.target.closest('button[data-act="del"]');
  if(!btn) return;
  const i = parseInt(btn.closest('.paycard').dataset.i,10);
  state.cards.splice(i,1);
  save(); renderCards();
});

/* ------ Kart ekleme formu ------ */
const f = document.getElementById('cardForm');
const number = document.getElementById('number');
const exp = document.getElementById('exp');
const cvc = document.getElementById('cvc');

number.addEventListener('input', ()=>{
  let v = number.value.replace(/\D/g,'').slice(0,16);
  v = v.replace(/(\d{4})(?=\d)/g,'$1 ');
  number.value = v;
});
exp.addEventListener('input', ()=>{
  let v = exp.value.replace(/\D/g,'').slice(0,4);
  if(v.length>=3) v = v.slice(0,2) + '/' + v.slice(2);
  exp.value = v;
});
cvc.addEventListener('input', ()=>{ cvc.value = cvc.value.replace(/\D/g,'').slice(0,4); });

f.addEventListener('submit', (e)=>{
  e.preventDefault();
  const brand = document.getElementById('brand').value;
  const holder = document.getElementById('holder').value.trim();
  if(!holder) return;
  state.cards.push({brand, holder, number:number.value.trim(), exp:exp.value.trim(), cvc:"***"});
  save(); renderCards(); f.reset();
});

/* ufak UX: enter basılınca scroll */
document.addEventListener('keydown', (e)=>{ if(e.key==='Escape') dlg.classList.remove('open'); });
</script>
</body>
</html>
