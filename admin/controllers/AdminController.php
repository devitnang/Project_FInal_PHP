<?php
/**
 * SETEC Library — Admin Controller
 * Handles the main admin routing: login page vs. authenticated dashboard.
 */

class AdminController
{
    /**
     * Main entry point — show login or the admin layout.
     */
    public static function index(): void
    {
        if (!Auth::check()) {
            View::render('login');
            return;
        }

        View::render('layout', [
            'username' => Auth::username(),
            'email'    => Auth::email(),
        ]);
    }
}
