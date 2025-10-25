<?php /* profilim.php — Profil sayfası (açık mor tema, düzenlenebilir) */ ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Profilim — craiglist modern</title>

<!-- İkon/emoji fontu -->
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">

<style>
  :root{
    --bg:#f6f5ff;
    --panel:#ffffff;
    --panel-2:#faf9ff;
    --text:#1a1433;
    --muted:#585a6a;
    --brand:#7c3aed;
    --brand-2:#8b5cf6;
    --line:#e9e6ff;
    --radius:16px;
    --shadow:0 10px 30px rgba(30,22,84,.12);
  }
  *{box-sizing:border-box}
  html,body{margin:0; padding:0; background:var(--bg); color:var(--text);
    font:16px/1.6 Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;}
  a{text-decoration:none; color:inherit}

  /* üst şerit */
  .topbar{
    position:sticky; top:0; z-index:40;
    background:rgba(255,255,255,.85);
    backdrop-filter:blur(8px);
    border-bottom:1px solid var(--line);
  }
  .topbar-inner{
    max-width:1100px; margin:0 auto; padding:12px 16px; display:flex; align-items:center; gap:12px;
  }
  .back{
    display:inline-flex; align-items:center; gap:8px;
    border:1px solid var(--line); background:var(--panel);
    padding:8px 12px; border-radius:999px; box-shadow:var(--shadow);
    transition:.2s; color:#2f2460;
  }
  .back:hover{transform:translateX(-2px)}
  .ms{font-family:"Material Symbols Rounded"; font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24; vertical-align:-6px}

  /* sayfa başlığı */
  .header{
    max-width:1100px; margin:18px auto 0; padding:0 16px 8px;
  }
  .title{font-size:28px; margin:8px 0 2px; font-weight:800}
  .sub{color:var(--muted); margin:0}

  /* kartlar */
  .wrap{max-width:1100px; margin:24px auto; padding:0 16px 40px; display:grid; gap:16px}
  .card{
    background:var(--panel); border:1px solid var(--line); border-radius:var(--radius);
    box-shadow:var(--shadow); padding:18px;
  }
  .card h2{margin:0 0 12px; font-size:20px}
  .row{display:grid; gap:12px}
  @media(min-width:860px){ .row{grid-template-columns:1fr 1fr} }

  .field{
    display:grid; gap:6px;
  }
  .label{
    font-weight:700; color:#2f2460; display:flex; align-items:center; gap:8px;
  }
  .label .emoji{font-size:18px}
  input[type="text"], input[type="email"], input[type="tel"], input[type="date"], textarea{
    border:1px solid var(--line); background:var(--panel-2); color:var(--text);
    border-radius:12px; padding:10px 12px; outline:none; transition:.2s;
  }
  textarea{min-height:88px; resize:vertical}
  input:disabled, textarea:disabled{opacity:.75; background:#f4f2ff}
  input:focus, textarea:focus{box-shadow:0 0 0 3px rgba(139,92,246,.18); border-color:#dcd6fe}

  .actions{display:flex; gap:10px; margin-top:10px; flex-wrap:wrap}
  .btn{
    border:1px solid var(--line); background:var(--panel); color:var(--text);
    padding:10px 14px; border-radius:12px; cursor:pointer; transition:.2s; font-weight:700;
  }
  .btn.primary{border:none; background:linear-gradient(135deg,var(--brand),var(--brand-2)); color:#fff}
  .btn.ghost{background:var(--panel-2)}
  .btn:disabled{opacity:.6; cursor:not-allowed}

  /* adres listesi */
  .addresses{display:grid; gap:12px}
  .address{
    border:1px solid var(--line); border-radius:14px; background:linear-gradient(180deg,#fff,#fbfaff);
    padding:12px; display:grid; gap:8px;
  }
  .address .name{font-weight:700}
  .address .meta{color:var(--muted); font-size:14px}
  .address .addr-actions{display:flex; gap:8px}
</style>
</head>
<body>

<!-- üst geri butonu -->
<div class="topbar">
  <div class="topbar-inner">
    <a class="back" href="index.php" onclick="event.preventDefault(); if(history.length>1){history.back();} else {window.location.href='index.php';}">
      <span class="ms">chevron_left</span> Geri dön
    </a>
  </div>
</div>

<!-- başlık -->
<div class="header">
  <div class="title">Profilim</div>
  <p class="sub">Bilgilerini güncel tut; ilan ve teslimat süreçleri daha pürüzsüz ilerlesin.</p>
</div>

<!-- içerik -->
<div class="wrap">

  <!-- Kişisel Bilgiler -->
  <section class="card" id="card-personal">
    <h2>👤 Kişisel Bilgiler</h2>
    <div class="row">
      <div class="field">
        <label class="label"><span class="emoji">🪪</span> İsim Soyisim</label>
        <input id="fullName" type="text" placeholder="Adınız Soyadınız" disabled>
      </div>
      <div class="field">
        <label class="label"><span class="emoji">🎂</span> Doğum Tarihi</label>
        <input id="birthDate" type="date" disabled>
      </div>
      <div class="field">
        <label class="label"><span class="emoji">✉️</span> E-posta</label>
        <input id="email" type="email" placeholder="ornek@site.com" disabled>
      </div>
      <div class="field">
        <label class="label"><span class="emoji">📞</span> Telefon</label>
        <input id="phone" type="tel" placeholder="+90 5xx xxx xx xx" disabled>
      </div>
    </div>
    <div class="actions">
      <button class="btn" id="editPersonal"><span class="ms">edit</span> Düzenle</button>
      <button class="btn primary" id="savePersonal" disabled><span class="ms">save</span> Kaydet</button>
      <button class="btn ghost" id="cancelPersonal" disabled><span class="ms">close</span> Vazgeç</button>
    </div>
  </section>

  <!-- Teslimat Adresleri -->
  <section class="card" id="card-address">
    <h2>📦 Teslimat Adresleri</h2>

    <div class="addresses" id="addressesList"><!-- JS dolduracak --></div>

    <div class="actions">
      <button class="btn" id="addAddress"><span class="ms">add</span> Yeni Adres</button>
      <button class="btn primary" id="saveAddresses" disabled><span class="ms">save</span> Kaydet</button>
      <button class="btn ghost" id="cancelAddresses" disabled><span class="ms">close</span> Vazgeç</button>
    </div>
  </section>

</div>

<script>
/* Basit veri modeli (demo) — localStorage */
const KEY = "cg_profile_v1";
const defaultData = {
  fullName: "Örnek Kullanıcı",
  birthDate: "1999-01-01",
  email: "ornek@eposta.com",
  phone: "+90 5xx xxx xx xx",
  addresses: [
    { name: "Ev", line1: "Atatürk Cd. No:10 Daire:5", city: "Sakarya", zip: "54000", note: "Kargo 18:00 sonrası" },
    { name: "İş", line1: "Teknokent, Ar-Ge Binası", city: "Kocaeli", zip: "41000", note: "Güvenlik teslim alabilir" }
  ]
};
let data = load();

function load(){
  try{
    const raw = localStorage.getItem(KEY);
    return raw ? JSON.parse(raw) : {...defaultData};
  }catch(e){ return {...defaultData}; }
}
function save(){
  localStorage.setItem(KEY, JSON.stringify(data));
}

/* --- Kişisel bilgiler --- */
const fullName = document.getElementById("fullName");
const birthDate = document.getElementById("birthDate");
const email = document.getElementById("email");
const phone = document.getElementById("phone");

function fillPersonal(){
  fullName.value = data.fullName || "";
  birthDate.value = data.birthDate || "";
  email.value = data.email || "";
  phone.value = data.phone || "";
}
fillPersonal();

const editPersonal = document.getElementById("editPersonal");
const savePersonal = document.getElementById("savePersonal");
const cancelPersonal = document.getElementById("cancelPersonal");

function setPersonalEditing(editing){
  [fullName,birthDate,email,phone].forEach(i=>i.disabled=!editing);
  savePersonal.disabled = !editing;
  cancelPersonal.disabled = !editing;
}
editPersonal.addEventListener("click", ()=> setPersonalEditing(true));
cancelPersonal.addEventListener("click", ()=> { fillPersonal(); setPersonalEditing(false); });
savePersonal.addEventListener("click", ()=>{
  data.fullName = fullName.value.trim();
  data.birthDate = birthDate.value;
  data.email = email.value.trim();
  data.phone = phone.value.trim();
  save();
  setPersonalEditing(false);
  flash("#card-personal");
});

/* --- Adresler --- */
const list = document.getElementById("addressesList");
const addBtn = document.getElementById("addAddress");
const saveAddrBtn = document.getElementById("saveAddresses");
const cancelAddrBtn = document.getElementById("cancelAddresses");

function addressItemTemplate(addr, idx, disabled=true){
  return `
  <div class="address" data-idx="${idx}">
    <div class="name">🏷️ <input ${disabled?'disabled':''} type="text" value="${escapeHtml(addr.name)}" placeholder="Adres adı (Ev, İş)"></div>
    <div><span class="ms">place</span> <input ${disabled?'disabled':''} type="text" value="${escapeHtml(addr.line1)}" placeholder="Adres satırı"></div>
    <div class="meta">
      <input ${disabled?'disabled':''} type="text" value="${escapeHtml(addr.city)}" placeholder="Şehir">
      &nbsp;•&nbsp;
      <input ${disabled?'disabled':''} type="text" value="${escapeHtml(addr.zip)}" placeholder="Posta kodu">
    </div>
    <div>📝 <textarea ${disabled?'disabled':''} placeholder="Not">${escapeHtml(addr.note||"")}</textarea></div>
    <div class="addr-actions">
      <button class="btn" data-action="edit"><span class="ms">edit</span> Düzenle</button>
      <button class="btn ghost" data-action="remove"><span class="ms">delete</span> Sil</button>
    </div>
  </div>`;
}
function renderAddresses(disabled=true){
  list.innerHTML = data.addresses.map((a,i)=>addressItemTemplate(a,i,disabled)).join("");
}
renderAddresses(true);

function setAddressesEditing(editing){
  list.querySelectorAll("input,textarea").forEach(el=> el.disabled = !editing);
  saveAddrBtn.disabled = !editing;
  cancelAddrBtn.disabled = !editing;
}
addBtn.addEventListener("click", ()=>{
  data.addresses.push({name:"Yeni Adres", line1:"", city:"", zip:"", note:""});
  renderAddresses(false);
  setAddressesEditing(true);
});
list.addEventListener("click", (e)=>{
  const b = e.target.closest("button");
  if(!b) return;
  const card = e.target.closest(".address");
  const idx = parseInt(card.dataset.idx,10);
  const act = b.dataset.action;

  if(act==="edit"){
    setAddressesEditing(true);
  }else if(act==="remove"){
    data.addresses.splice(idx,1);
    renderAddresses(false);
    setAddressesEditing(true);
  }
});

cancelAddrBtn.addEventListener("click", ()=>{
  data = load(); // geri al
  renderAddresses(true);
  setAddressesEditing(false);
});
saveAddrBtn.addEventListener("click", ()=>{
  // DOM'daki değerleri data'ya aktar
  const items = [...list.querySelectorAll(".address")];
  data.addresses = items.map(it=>{
    const inputs = it.querySelectorAll("input,textarea");
    return {
      name: inputs[0].value.trim(),
      line1: inputs[1].value.trim(),
      city: inputs[2].value.trim(),
      zip: inputs[3].value.trim(),
      note: inputs[4].value.trim()
    };
  });
  save();
  renderAddresses(true);
  setAddressesEditing(false);
  flash("#card-address");
});

/* yardımcılar */
function escapeHtml(s){ return (s??"").replace(/[&<>"']/g,m=>({ "&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#39;" }[m])); }
function flash(sel){
  const el = document.querySelector(sel);
  el.animate([{boxShadow: '0 0 0 0 rgba(124,58,237,0)'},{boxShadow:'0 0 0 6px rgba(124,58,237,.25)'},{boxShadow:'0 0 0 0 rgba(124,58,237,0)'}],{duration:900});
}
</script>
</body>
</html>
