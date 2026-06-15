<?php
/**
 * SETEC Library — Auth Helper
 * OOP wrapper for session-based admin authentication.
 */

class Auth
{
    /**
     * Check whether the current session belongs to an admin user.
     */
    public static function check(): bool
    {
        return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
    }

    /**
     * Get the full user array from the session, or null if not logged in.
     */
    public static function user(): ?array
    {
        return self::check() ? $_SESSION['user'] : null;
    }

    /**
     * Get the admin's username (HTML-escaped).
     */
    public static function username(): string
    {
        $user = self::user();
        return htmlspecialchars($user['username'] ?? '', ENT_QUOTES, 'UTF-8');
    }

    /**
     * Get the admin's email (HTML-escaped).
     */
    public static function email(): string
    {
        $user = self::user();
        return htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8');
    }
}
