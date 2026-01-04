<?php
// admin.php – PANEL ADMIN COMPLET FLASH LIVRAISON 69
session_start();

$ADMIN_PASSWORD = 'flash69';
$productsFile = 'products.json';
$ordersFile   = 'orders.json';
$settingsFile = 'settings.json';

// Init fichiers
if(!file_exists($productsFile)) file_put_contents($productsFile, json_encode([]));
if(!file_exists($ordersFile))   file_put_contents($ordersFile, json_encode([]));
if(!file_exists($settingsFile)) file_put_contents($settingsFile, json_encode(['open'=>true]));

$products = json_decode(file_get_contents($productsFile), true) ?? [];
$orders   = json_decode(file_get_contents($ordersFile), true) ?? [];
$settings = json_decode(file_get_contents($settingsFile), true) ?? ['open'=>true];

// Connexion
if(isset($_POST['password'])){
  if($_POST['password'] === $ADMIN_PASSWORD){ $_SESSION['admin']=true; }
  else $error='Mot de passe incorrect';
}

// Déconnexion
if(isset($_GET['logout'])){ session_destroy(); header('Location: admin.php'); exit; }

if(!isset($_SESSION['admin'])){
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Admin Login</title>
<style>body{background:#0b1220;color:white;font-family:sans-serif}
.box{max-width:360px;margin:100px auto;background:#111827;padding:20px;border-radius:16px}
input,button{width:100%;padding:14px;border-radius:10px;border:none;margin-top:10px}
button{background:#2ecc71;font-weight:700}</style></head><body>
<div class="box"><h2>🔐 Admin</h2>
<?php if(isset($error)) echo '<p style="color:red">'.$error.'</p>'; ?>
<form method="post"><input type="password" name="password" placeholder="Mot de passe"><button>Connexion</button></form>
</div></body></html>
<?php exit; }

// ACTIONS
// Ajouter produit
if(isset($_POST['add_product'])){
  $products[] = ['name'=>$_POST['name'],'price'=>$_POST['price']];
  file_put_contents($productsFile, json_encode($products));
}
// Supprimer produit
if(isset($_GET['del_product'])){
  unset($products[$_GET['del_product']]);
  file_put_contents($productsFile, json_encode(array_values($products)));
}
// Valider / Refuser commande
if(isset($_GET['order']) && isset($_GET['status'])){
  $i=(int)$_GET['order'];
  if(isset($orders[$i])){
    $orders[$i]['status']=$_GET['status'];
    file_put_contents($ordersFile, json_encode($orders));
  }
}
// Boutique ouverte 24/24
if(isset($_GET['toggle'])){
  $settings['open']=true;
  file_put_contents($settingsFile, json_encode($settings));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel Admin – FLASH LIVRAISON 69</title>
<style>
body{margin:0;background:#0b1220;color:white;font-family:sans-serif}
header{padding:16px;font-size:20px;font-weight:800;text-align:center}
nav{display:flex;gap:10px;justify-content:center;margin-bottom:20px}
nav a{background:#111827;padding:10px 14px;border-radius:10px;color:white;text-decoration:none}
section{max-width:900px;margin:auto;padding:16px}
.card{background:#111827;border-radius:16px;padding:16px;margin-bottom:16px}
input,button{padding:10px;border-radius:10px;border:none}
button{background:#2ecc71;font-weight:700;cursor:pointer}
.danger{background:#e74c3c}
</style>
</head>
<body>
<header>🧠 Panel Admin – FLASH LIVRAISON 69</header>
<nav>
<a href="#products">📦 Produits</a>
<a href="#orders">🛒 Commandes</a>
<a href="#settings">⚙️ Boutique</a>
<a href="?logout=1" class="danger">🚪 Déconnexion</a>
</nav>

<section id="products">
<div class="card">
<h3>📦 Produits</h3>
<form method="post">
<input name="name" placeholder="Nom produit" required>
<input name="price" placeholder="Prix €" required>
<button name="add_product">Ajouter</button>
</form><br>
<?php foreach($products as $i=>$p): ?>
<?= $p['name'] ?> – <?= $p['price'] ?> €
<a href="?del_product=<?= $i ?>" class="danger">❌</a><br>
<?php endforeach; ?>
</div>
</section>

<section id="orders">
<div class="card">
<h3>🛒 Commandes</h3>
<?php if(empty($orders)) echo 'Aucune commande'; ?>
<?php foreach($orders as $i=>$o): ?>
<hr>
Commande #<?= $i+1 ?><br>
Total : <?= $o['total'] ?? 0 ?> €<br>
Statut : <?= $o['status'] ?? 'En attente' ?><br>
<a href="?order=<?= $i ?>&status=Validée">✅ Valider</a>
<a href="?order=<?= $i ?>&status=Refusée">❌ Refuser</a>
<?php endforeach; ?>
</div>
</section>

<section id="settings">
<div class="card">
<h3>⚙️ Boutique</h3>
<p>🟢 Toujours ouverte 24/24</p>
<p><b>Le hazzi ferme jamais !</b></p>
</div>
</section>

</body>
</html>