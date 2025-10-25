<?php /* cv-bilgilerim.php — CV görüntüleme & güncelleme sayfası */ ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>CV Bilgilerim — craiglist modern</title>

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

  /* İçerik */
  .wrap{max-width:900px; margin:32px auto 64px; padding:0 16px; display:grid; gap:24px}
  .card{
    background:var(--panel); border:1px solid var(--line); border-radius:var(--radius); box-shadow:var(--shadow);
    padding:24px; display:grid; gap:18px;
  }
  .card h1{margin:0; font-size:26px; font-weight:800}
  .desc{color:var(--muted)}
  .cv-preview{
    display:flex; flex-direction:column; align-items:center; justify-content:center; gap:14px;
  }
  .cv-box{
    border:1px solid var(--line); border-radius:12px; overflow:hidden;
    width:min(100%,480px); background:var(--panel-2); box-shadow:var(--shadow);
  }
  .cv-box img{width:100%; display:block; object-fit:cover}
  .btn{
    border:1px solid var(--line); background:var(--panel); color:var(--text);
    padding:10px 16px; border-radius:12px; cursor:pointer; transition:.2s; font-weight:700;
  }
  .btn.primary{border:none; background:linear-gradient(135deg,var(--brand),var(--brand-2)); color:#fff}
  .btn:hover{transform:translateY(-1px); box-shadow:var(--shadow)}
  input[type=file]{display:none}
  .hint{color:var(--muted); font-size:14px}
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

<!-- İçerik -->
<div class="wrap">
  <div class="card">
    <h1>CV Bilgilerim</h1>
    <p class="desc">
      CV’niz iş başvurularınızda işverenlerle paylaşılır. <br>
      <b>CV attığınız işyerlerinde</b> bu CV ve iletişim bilgileriniz görüntülenecektir. <br>
      Dilerseniz yeni bir CV yükleyerek güncelleme yapabilirsiniz.
    </p>

    <div class="cv-preview">
      <div class="cv-box">
        <img src="https://i.imgur.com/bd7pOuR.png" alt="Yüklü CV önizlemesi">
      </div>
      <p class="hint">Yüklü CV: <b>cv_bilgilerim.pdf</b></p>
      <form id="cvForm">
        <label for="cvFile" class="btn primary"><span class="ms">upload_file</span> Yeni CV Yükle</label>
        <input type="file" id="cvFile" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg">
      </form>
    </div>
  </div>
</div>

<script>
/* sadece front simülasyonu: dosya seçilince buton metnini değiştir */
const fileInput = document.getElementById('cvFile');
fileInput.addEventListener('change', ()=>{
  if(fileInput.files.length){
    const btn = document.querySelector('label[for="cvFile"]');
    btn.innerHTML = '<span class="ms">check_circle</span> CV Yüklendi';
    btn.style.background = 'linear-gradient(135deg,#16a34a,#22c55e)';
  }
});
</script>
</body>
</html>
