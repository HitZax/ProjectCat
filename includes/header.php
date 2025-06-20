<?php
// header.php - Remove any whitespace before the opening <?php tag
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cat Project 🐱</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .cat-container { border-radius: 15px; }
        .navbar-brand { 
            font-size: 1.5rem; 
            font-weight: 600;
            color: #ffffff;
        }
        .navbar {
            background: linear-gradient(135deg, #222831 0%, #393e46 100%) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .navbar-brand:hover {
            color: #ffb6c1;
        }
        .nav-link {
            color: #ffffff !important;
            font-weight: 500;
            transition: color 0.3s;
        }
        .nav-link:hover {
            color: #ffb6c1 !important;
        }
        .dropdown-toggle::after {
            margin-left: 0.5em;
        }
        .user-dropdown {
            background: linear-gradient(135deg, #393e46 0%, #222831 100%);
            border: none;
            border-radius: 20px;
            padding: 8px 15px;
            color: white;
            transition: transform 0.3s;
        }
        .user-dropdown:hover {
            transform: translateY(-1px);
            color: #ffb6c1;
        }
        .dropdown-menu {
            background-color: #2b2e36;
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .dropdown-item {
            color: #ffffff;
            padding: 10px 20px;
            transition: background-color 0.3s;
        }
        .dropdown-divider {
            border-top: 1px solid #393e46;
        }
        .dropdown-item:hover {
            background: linear-gradient(135deg, #393e46 0%, #222831 100%);
            color: #ffb6c1;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">🐱 Purr-Diary™</a>
            
            <?php if (isLoggedIn()): ?>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <div class="navbar-nav me-auto">
                        <a class="nav-link" href="index.php?page=dashboard">🏠 Dashboard</a>
                        <a class="nav-link" href="index.php?page=randomize">🎲 Random Cat</a>
                        <a class="nav-link" href="index.php?page=collection">📸 Collection</a>
                        <a class="nav-link" href="index.php?page=diary">📖 Diary</a>
                    </div>
                    
                    <div class="navbar-nav ms-auto">
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle user-dropdown" href="#" id="navbarDropdown" 
                               role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                 <?php echo htmlspecialchars($_SESSION['username']); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li>
                                    <a class="dropdown-item" href="index.php?page=profile">
                                        ✏️ Edit Profile
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="index.php?page=logout">
                                        🚪 Logout
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </nav>
    <div class="container mt-4">