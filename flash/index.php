<?php
// index.php – Vitrine simple et stable
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FLASH LIVRAISON 69</title>

<!-- Telegram WebApp -->
<script src="https://telegram.org/js/telegram-web-app.js"></script>

<style>
*{box-sizing:border-box;font-family:-apple-system,BlinkMacSystemFont,sans-serif}
body{
  margin:0;
  color:white;
  background: url('assets/flyer.jpg') no-repeat center center fixed;
  background-size: cover;
}
.overlay{
  min-height:100vh;
  background: rgba(0,0,0,0.65);
  backdrop-filter: blur(18px);
  display:flex;
  flex-direction:column;
  justify-content:center;
  align-items:center;
  padding:20px;
}
.logo{
  width:200px;
  height:200px;
  border-radius:50%;
  object-fit:cover;
  border:5px solid #2aa8ff;
  box-shadow:0 0 40px rgba(42,168,255,0.9);
  margin-bottom:20px;
}
.title{
  font-size:28px;
  font-weight:800;
  margin-bottom:8px;
}
.subtitle{
  opacity:.85;
  margin-bottom:25px;
  text-align:center;
}
.btn{
  width:100%;
  max-width:320px;
  padding:18px;
  border-radius:18px;
  background:linear-gradient(135deg,#2aa8ff,#38d1ff);
  text-align:center;
  font-size:18px;
  font-weight:800;
}
</style>
</head>
<body>
<div class="overlay">

<img src="assets/logo.png" class="logo" alt="FLASH LIVRAISON 69">

<div class="title">FLASH LIVRAISON 69</div>
<div class="subtitle">Livraison rapide • discrète • fiable<br>Paiement en espèces<br><b id="status">✅ Le Hazzi est Ouvert ! ...</b><br><span id="welcome" style="opacity:.9"></span></div>

<div id="catalogBtn" class="btn" onclick="goCatalogue()">📦 ACCÉDER AU CATALOGUE</div>
<div class="btn" style="margin-top:12px;background:#0b1220;border:1px solid rgba(255,255,255,.15)" onclick="contactTelegram()">💬 CONTACTER SUR TELEGRAM</div>

</div>

<script>
const tg = window.Telegram.WebApp;
tg.expand();

function goCatalogue(){
  window.location.href = 'catalogue.php';
}

function contactTelegram(){
  if(tg && tg.openTelegramLink){
    tg.openTelegramLink('https://t.me/TON_BOT');
  }
}

// 👋 Prénom Telegram
if(tg && tg.initDataUnsafe && tg.initDataUnsafe.user){
  const u = tg.initDataUnsafe.user;
  document.getElementById('welcome').innerText = '👋 Bonjour ' + (u.first_name || '');
}

</script>
</body>
</html>
