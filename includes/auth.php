<?php
// Start output buffering to prevent header issues
ob_start();

function register($username, $email, $password) {
    global $firebase;
    
    // Check if email already exists
    $users = $firebase->get('users');
    if ($users) {
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                return false; // Email already exists
            }
        }
    }
    
    $userData = [
        'username' => $username,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    return $firebase->insert('users', $userData);
}

function login($email, $password) {
    global $firebase;
    
    $users = $firebase->get('users');
    if ($users) {
        foreach ($users as $key => $user) {
            if ($user['email'] === $email && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $key;
                $_SESSION['username'] = $user['username'];
                return true;
            }
        }
    }
    return false;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php?page=login');
        exit();
    }
}

function logout() {
    session_destroy();
    header('Location: index.php?page=login');
    exit();
}
?>