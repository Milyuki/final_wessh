<?php
// Google OAuth Configuration
// Get these from Google Cloud Console: https://console.cloud.google.com/
define('GOOGLE_CLIENT_ID', 'your_google_client_id_here');
define('GOOGLE_CLIENT_SECRET', 'your_google_client_secret_here');
define('GOOGLE_REDIRECT_URI', 'http://localhost/wessh/google_callback.php');

// Facebook OAuth Configuration
// Create a Facebook App at: https://developers.facebook.com/apps/
// Add Facebook Login product and configure redirect URIs
define('FACEBOOK_APP_ID', 'your_facebook_app_id_here'); // Replace with actual App ID (numeric)
define('FACEBOOK_APP_SECRET', 'your_facebook_app_secret_here'); // Replace with actual App Secret
define('FACEBOOK_REDIRECT_URI', 'http://localhost/wessh/facebook_callback.php');
?>