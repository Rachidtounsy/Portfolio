<?php
// Include authentication check
require_once 'includes/auth.php';

// If authenticated, the script above continues, so we redirect to dashboard
header("Location: dashboard.php");
exit;
