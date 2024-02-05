<?php

// Non-prod post deployment
if ($_POST['environment'] != 'live') {
    passthru('wp plugin deactivate cloudflare');
    passthru('wp plugin deactivate lightspeed-cache');
}

