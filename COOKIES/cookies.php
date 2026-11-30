setcookie("theme", "sombre", [
  "expires" => time() + 3600 * 24 * 30, // 30 jours
  "path" => "/",
  "secure" => true, // uniquement en HTTPS
  "httponly" => true, // inaccessible en JavaScript
  "samesite" => "Lax"
]);
echo $_COOKIE["theme"] ?? "clair"; 