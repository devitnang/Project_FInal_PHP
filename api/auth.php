<?php
/**
 * SETEC Library — Auth API
 * GET  ?action=me       → current session user
 * GET  ?action=logout   → destroy session
 * POST ?action=login    → { email, password }
 * POST ?action=register → { username, email, password }
 */

require_once 'config.php';

$action = $_GET['action'] ?? '';

switch (method()) {
    case 'GET':
        if ($action === 'me') {
            $u = currentUser();
            respond(['user' => $u ? array_diff_key($u, ['password' => '']) : null]);
        }
        if ($action === 'logout') {
            session_destroy();
            respond(['message' => 'Logged out']);
        }
        respond(['error' => 'Unknown action'], 400);
        break;

    case 'POST':
        $data = bodyJson() ?: $_POST;
        if ($action === 'login')    doLogin($data);
        if ($action === 'register') doRegister($data);
        respond(['error' => 'Unknown action'], 400);
        break;

    default:
        respond(['error' => 'Method not allowed'], 405);
}

// ─── Login ────────────────────────────────────────────────────────────────────
function doLogin(array $d): void {
    $ident = trim($d['email'] ?? '');
    $pass  = $d['password'] ?? '';

    if (!$ident || !$pass) respond(['error' => 'Email/username and password required'], 400);

    $stmt = db()->prepare("SELECT * FROM users WHERE (email=? OR username=?) AND status='active'");
    $stmt->execute([$ident, $ident]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($pass, $user['password'])) {
        respond(['error' => 'Invalid credentials'], 401);
    }

    unset($user['password']);
    $_SESSION['user'] = $user;
    respond(['message' => 'Login successful', 'user' => $user]);
}

// ─── Register ─────────────────────────────────────────────────────────────────
function doRegister(array $d): void {
    $username = trim($d['username'] ?? '');
    $email    = trim($d['email'] ?? '');
    $pass     = $d['password'] ?? '';

    if (!$username || !$email || !$pass) respond(['error' => 'All fields required'], 400);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) respond(['error' => 'Invalid email'], 400);
    if (strlen($pass) < 6) respond(['error' => 'Password must be at least 6 characters'], 400);

    $stmt = db()->prepare("SELECT id FROM users WHERE email=? OR username=?");
    $stmt->execute([$email, $username]);
    if ($stmt->fetch()) respond(['error' => 'Email or username already taken'], 409);

    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = db()->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
    $stmt->execute([$username, $email, $hash]);

    respond(['message' => 'Registration successful. Please sign in.'], 201);
}
