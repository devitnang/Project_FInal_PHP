<?php
/**
 * SETEC Library — Admin Configuration
 * Session bootstrap and application constants.
 */

session_start();

// ─── Application constants ───────────────────────────────────────────────────
define('ADMIN_TITLE', 'Admin — SETEC Library');
define('ADMIN_ROOT',  dirname(__DIR__) . '/');        // admin/ directory
define('ASSETS_PATH', 'assets/');                      // relative to admin/
define('LOGO_PATH',   '../assets/images/logo.png');    // project-level logo
define('API_BASE',    '../api');                        // API endpoint base
