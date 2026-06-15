<?php
/**
 * SETEC Library — Users API  [Admin only]
 * GET    /api/users.php       → list all users
 * GET    /api/users.php?id=N  → single user
 * POST   /api/users.php       → create user
 * PUT    /api/users.php?id=N  → update user (role, status, password)
 * DELETE /api/users.php?id=N  → delete user
 */

require_once 'config.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch (method()) {
    case 'GET':    $id ? getOne($id) : getAll(); break;
    case 'POST':   create(); break;
    case 'PUT':    update($id); break;
    case 'DELETE': remove($id); break;
    default: respond(['error' => 'Method not allowed'], 405);
}

function getAll(): void {
    $stmt = db()->query("SELECT id,username,email,role,status,created_at FROM users ORDER BY created_at DESC");
    respond(['users' => $stmt->fetchAll()]);
}

function getOne(int $id): void {
    $stmt = db()->prepare("SELECT id,username,email,role,status,created_at FROM users WHERE id=?");
    $stmt->execute([$id]);
    $u = $stmt->fetch();
    if (!$u) respond(['error' => 'User not found'], 404);
    respond(['user' => $u]);
}

function create(): void {
    $data = bodyJson() ?: $_POST;
    $username = trim($data['username'] ?? '');
    $email    = trim($data['email'] ?? '');
    $pass     = $data['password'] ?? '';
    $role     = in_array($data['role'] ?? '', ['admin','user']) ? $data['role'] : 'user';

    if (!$username || !$email || !$pass) respond(['error' => 'username, email, password required'], 400);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) respond(['error' => 'Invalid email'], 400);

    $stmt = db()->prepare("SELECT id FROM users WHERE email=? OR username=?");
    $stmt->execute([$email, $username]);
    if ($stmt->fetch()) respond(['error' => 'Email or username already taken'], 409);

    $hash = password_hash($pass, PASSWORD_DEFAULT);
    db()->prepare("INSERT INTO users (username,email,password,role) VALUES (?,?,?,?)")
        ->execute([$username, $email, $hash, $role]);
    respond(['message' => 'User created', 'id' => db()->lastInsertId()], 201);
}

function update(?int $id): void {
    if (!$id) respond(['error' => 'ID required'], 400);
    $data = bodyJson() ?: $_POST;

    $sets   = [];
    $params = [];

    if (!empty($data['role']) && in_array($data['role'], ['admin','user'])) {
        $sets[] = "role=?"; $params[] = $data['role'];
    }
    if (!empty($data['status']) && in_array($data['status'], ['active','inactive'])) {
        $sets[] = "status=?"; $params[] = $data['status'];
    }
    if (!empty($data['password'])) {
        $sets[] = "password=?"; $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
    }
    if (!empty($data['username'])) {
        $sets[] = "username=?"; $params[] = trim($data['username']);
    }
    if (!empty($data['email'])) {
        $sets[] = "email=?"; $params[] = trim($data['email']);
    }

    if (!$sets) respond(['error' => 'Nothing to update'], 400);

    // Prevent self-demotion
    $me = currentUser();
    if ($me['id'] == $id && isset($data['role']) && $data['role'] !== 'admin') {
        respond(['error' => 'Cannot demote yourself'], 400);
    }

    $params[] = $id;
    db()->prepare("UPDATE users SET " . implode(',', $sets) . " WHERE id=?")->execute($params);
    respond(['message' => 'User updated']);
}

function remove(?int $id): void {
    if (!$id) respond(['error' => 'ID required'], 400);
    $me = currentUser();
    if ($me['id'] == $id) respond(['error' => 'Cannot delete yourself'], 400);
    db()->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
    respond(['message' => 'User deleted']);
}
