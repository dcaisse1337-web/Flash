<?php
// CONFIG FLASH LIVRAISON 69

// ⚠️ MODE DEV (désactiver en prod)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 🗄️ Connexion base de données (plus tard)
define('DB_HOST', 'localhost');
define('DB_NAME', 'test');
define('DB_USER', 'root');
define('DB_PASS', '');

// 🔐 Sécurité admin
define('ADMIN_PASSWORD', 'flash69');

// 🔐 IDs Telegram admins
$ADMINS = [
  123456789 // METS TON ID TELEGRAM ICI
];
