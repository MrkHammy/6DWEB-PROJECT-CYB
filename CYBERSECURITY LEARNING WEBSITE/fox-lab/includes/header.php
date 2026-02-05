<?php
/**
 * Fox Lab - Global Header
 * Navigation bar with session logic
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$currentUser = $isLoggedIn ? ($_SESSION['username'] ?? 'User') : null;

// Get current page for active nav highlighting
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Fox Lab - Cybersecurity Education Platform. Train your team to identify and prevent phishing attacks with our comprehensive simulation platform.">
    <meta name="keywords" content="cybersecurity, phishing, security training, password tester, online coding">
    <title><?php echo $pageTitle ?? 'Fox Lab - Cybersecurity Education Platform'; ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="/fox-lab/assets/css/style.css">
    
    <!-- Page-specific styles -->
    <?php if (isset($pageStyles)): ?>
        <?php foreach ($pageStyles as $style): ?>
            <link rel="stylesheet" href="<?php echo htmlspecialchars($style); ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <!-- Navigation Header -->
    <header class="navbar">
        <div class="navbar-container">
            <!-- Logo -->
            <a href="/fox-lab/pages/home.php" class="navbar-logo">
                <img src="/fox-lab/assets/img/logonav.png" alt="Fox Lab Logo">
            </a>
            
            <!-- Search Bar -->
            <div class="navbar-search">
                <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.3-4.3"></path>
                </svg>
                <input type="text" class="search-input" placeholder="Search Cybersecurity Terms..." id="globalSearch">
            </div>
            
            <!-- Mobile Menu Toggle -->
            <button class="navbar-toggle" id="navToggle" aria-label="Toggle navigation">
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </button>
            
            <!-- Navigation Links -->
            <nav class="navbar-nav" id="navMenu">
                <a href="/fox-lab/pages/phishing-sim.php" class="nav-link <?php echo $currentPage === 'phishing-sim' ? 'active' : ''; ?>">
                    Phishing Simulations
                </a>
                <a href="/fox-lab/pages/password-tester.php" class="nav-link <?php echo $currentPage === 'password-tester' ? 'active' : ''; ?>">
                    Password Tester
                </a>
                <a href="/fox-lab/pages/compiler.php" class="nav-link <?php echo $currentPage === 'compiler' ? 'active' : ''; ?>">
                    Code Online
                </a>                <a href="/fox-lab/pages/organizations.php" class="nav-link <?php echo $currentPage === 'organizations' ? 'active' : ''; ?>">
                    Organizations
                </a>
                <a href="/fox-lab/pages/terminologies.php" class="nav-link <?php echo $currentPage === 'terminologies' ? 'active' : ''; ?>">
                    Terminologies
                </a>
                <a href="/fox-lab/pages/blog.php" class="nav-link <?php echo $currentPage === 'blog' ? 'active' : ''; ?>">
                    Blogs
                </a>
                
                <?php if ($isLoggedIn): ?>
                    <div class="nav-user-menu">
                        <button class="nav-user-btn" id="userMenuBtn">
                            <span class="user-avatar"><?php echo strtoupper(substr($currentUser, 0, 1)); ?></span>
                            <span class="user-name"><?php echo htmlspecialchars($currentUser); ?></span>
                        </button>
                        <div class="user-dropdown" id="userDropdown">
                            <a href="/fox-lab/pages/profile.php">My Profile</a>
                            <a href="/fox-lab/pages/my-projects.php">My Projects</a>
                            <hr>
                            <a href="/fox-lab/logout.php">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="/fox-lab/pages/login.php" class="btn btn-primary nav-login-btn">Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    
    <!-- Main Content Wrapper -->
    <main class="main-content">
