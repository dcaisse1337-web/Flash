<?php
// ================= CONFIG =================
$TOKEN = "TON_TOKEN_BOT_ICI";
$ADMIN_ID = 123456789; // TON ID TELEGRAM
$SITE_URL = "https://tonsite.com/flash_livraison_69/catalogue.php";
// =========================================

$update = json_decode(file_get_contents("php://input"), true);
$chat_id = $update["message"]["chat"]["id"] ?? null;
$text = $update["message"]["text"] ?? null;

// FONCTION ENVOI MESSAGE
function sendMessage($chat_id, $text, $keyboard = null){
  global $TOKEN;
  $data = [
    "chat_id" => $chat_id,
    "text" => $text,
    "parse_mode" => "HTML"
  ];
  if($keyboard){
    $data["reply_markup"] = json_encode($keyboard);
  }
  file_get_contents("https://api.telegram.org/bot$TOKEN/sendMessage?".http_build_query($data));
}

// ================= COMMANDES =================
if($text === "/start"){
  sendMessage($chat_id,
    "🚀 <b>FLASH LIVRAISON 69</b>\n\nLivraison rapide • discrète • fiable\n💵 Paiement en espèces",
    [
      "inline_keyboard" => [
        [
          ["text"=>"📦 Ouvrir le catalogue","web_app"=>["url"=>$SITE_URL]]
        ],
        [
          ["text"=>"📩 Commander","callback_data"=>"order"]
        ]
      ]
    ]
  );
}

// ================= CALLBACK =================
if(isset($update["callback_query"])){
  $cb = $update["callback_query"];
  $user_id = $cb["from"]["id"];

  if($cb["data"] === "order"){
    sendMessage($user_id,"📩 Merci !\nEnvoie ton message de commande ici.");
  }
}

// ================= MESSAGE COMMANDE =================
if($chat_id && $text && $text !== "/start"){
  // Envoi à l'admin
  sendMessage(
    $ADMIN_ID,
    "📦 <b>Nouvelle commande</b>\n\n👤 ID: <code>$chat_id</code>\n📝 $text",
    [
      "inline_keyboard" => [
        [
          ["text"=>"✅ Valider","callback_data"=>"ok_$chat_id"],
          ["text"=>"❌ Refuser","callback_data"=>"no_$chat_id"]
        ]
      ]
    ]
  );

  sendMessage($chat_id,"⏳ Commande envoyée.\nUn admin va valider.");
}

// ================= VALIDATION ADMIN =================
if(isset($update["callback_query"])){
  $data = $update["callback_query"]["data"];

  if(strpos($data,"ok_") === 0){
    $uid = str_replace("ok_","",$data);
    sendMessage($uid,"✅ Commande validée !\nPrépare le paiement en espèces 💵");
  }

  if(strpos($data,"no_") === 0){
    $uid = str_replace("no_","",$data);
    sendMessage($uid,"❌ Commande refusée.\nContacte-nous si besoin.");
  }
}
