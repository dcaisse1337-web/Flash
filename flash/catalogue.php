<?php
// catalogue.php – Catalogue fonctionnel avec panier + commandes
session_start();
$telegram_id = $_GET['tg_id'] ?? 'local_test';
$telegram_name = $_GET['tg_name'] ?? 'Client Local';


$productsFile = 'products.json';
$ordersFile   = 'orders.json';

if(!file_exists($productsFile)) file_put_contents($productsFile, json_encode([]));
if(!file_exists($ordersFile))   file_put_contents($ordersFile, json_encode([]));

$products = json_decode(file_get_contents($productsFile), true) ?? [];

// Ajouter au panier
if(isset($_POST['add'])){
  $_SESSION['cart'][] = [
    'name' => $_POST['name'],
    'price' => (float)$_POST['price']
  ];
}

// Valider commande
if(isset($_POST['checkout'])){
  $orders = json_decode(file_get_contents($ordersFile), true) ?? [];
  $total = array_sum(array_column($_SESSION['cart'], 'price'));

  $orders[] = [
    'client_id'   => $telegram_id,
    'client_name' => $telegram_name,
    'items'       => $_SESSION['cart'],
    'total'       => $total,
    'status'      => 'En attente',
    'date'        => date('Y-m-d H:i')
  ];

  file_put_contents($ordersFile, json_encode($orders));
  $_SESSION['cart'] = [];
  $success = true;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Catalogue – FLASH LIVRAISON 69</title>
<style>
body{margin:0;background:#0b1220;color:white;font-family:sans-serif}
.header{padding:16px;text-align:center;font-size:22px;font-weight:900}
.product{background:#111827;margin:12px;border-radius:16px;padding:16px}
.btn{margin-top:10px;padding:12px;border-radius:12px;background:#2ecc71;text-align:center;font-weight:700;border:none;width:100%}
.cart{background:#020617;padding:16px;position:fixed;bottom:0;width:100%}
</style>
</head>
<body>
<div class="header">📦 Catalogue – FLASH LIVRAISON 69</div>

<?php foreach($products as $p): ?>
<div class="product">
<b><?= htmlspecialchars($p['name']) ?></b><br>
Prix : <?= $p['price'] ?> €
<form method="post">
<input type="hidden" name="name" value="<?= htmlspecialchars($p['name']) ?>">
<input type="hidden" name="price" value="<?= $p['price'] ?>">
<button class="btn" name="add">Ajouter au panier</button>
</form>
</div>
<?php endforeach; ?>

<div class="cart">
<b>🛒 Panier (<?= count($cart) ?>)</b><br>
<?php foreach($cart as $c) echo $c['name'].' - '.$c['price'].' €<br>'; ?>
<b>Total :</b> <?= array_sum(array_column($cart,'price')) ?> €
<form method="post">
<button class="btn" name="checkout">Commander (paiement espèce)</button>
</form>
<?php if(isset($success)) echo '<p style="color:#2ecc71">✅ Commande envoyée</p>'; ?>
</div>
</body>
</html>
