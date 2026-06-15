<?php
/**
 * SETEC Library — Admin Panel Entry Point (Front Controller)
 *
 * This file bootstraps the admin application using MVC architecture:
 *   - Config:      config/app.php         (session, constants)
 *   - Core:        core/Auth.php          (authentication helper class)
 *                  core/View.php          (template renderer class)
 *   - Controller:  controllers/AdminController.php
 *   - Views:       views/                 (login, layout, partials, components)
 *   - Assets:      assets/css/, assets/js/
 */

// ─── Bootstrap ───────────────────────────────────────────────────────────────
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/View.php';
require_once __DIR__ . '/controllers/AdminController.php';

// ─── Configure View Engine ───────────────────────────────────────────────────
View::setViewsDir(__DIR__ . '/views');

// ─── Route to Controller ─────────────────────────────────────────────────────
AdminController::index();
