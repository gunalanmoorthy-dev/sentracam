<?php
// Matric Number: A218538 | Name: Gunalan A/L Moorthy
// Copy this file to config.php and fill in your own keys. config.php is not committed.

// Cloudflare Turnstile (CAPTCHA) keys from dash.cloudflare.com > Turnstile.
// These two are Cloudflare's official TEST keys (always pass).
define('TURNSTILE_SITE_KEY', '1x00000000000000000000AA');
define('TURNSTILE_SECRET_KEY', '1x0000000000000000000000000000000AA');

// Google Gemini API (dashboard analysis). Create a key at https://aistudio.google.com/apikey
define('GEMINI_API_KEY', 'PASTE_YOUR_GEMINI_API_KEY_HERE');
define('GEMINI_MODEL', 'gemini-3.5-flash-lite');

?>
