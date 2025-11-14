<?php
session_start();
if (!defined('MYSITE')) {
    header('location: ../index.php');
    die();
}
?>

<style>
    /* Navbar Styles */
    .navbar {
        background: linear-gradient(135deg, #6C63FF 0%, #5A52D5 100%) !important;
        padding: 12px 0;
        box-shadow: 0 4px 20px rgba(108, 99, 255, 0.2);
        transition: all 0.3s ease;
    }
    
    .navbar.scrolled {
        padding: 8px 0;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    
    .navbar-brand img {
        transition: all 0.3s ease;
        filter: brightness(0) invert(1);
        height: 40px;
        width: auto;
    }
    
    .navbar-brand:hover img {
        transform: scale(1.05);
    }
    
    .nav-item {
        margin: 0 5px;
        position: relative;
    }
    
    .nav-link {
        color: rgba(255, 255, 255, 0.9) !important;
        font-weight: 500;
        padding: 10px 16px !important;
        border-radius: 8px;
        transition: all 0.3s ease;
        position: relative;
        font-size: 0.95rem;
    }
    
    .nav-link:hover {
        color: white !important;
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-2px);
    }
    
    .nav-link.active {
        color: white !important;
        background: rgba(255, 255, 255, 0.2);
    }
    
    .nav-link.active:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 30px;
        height: 3px;
        background: #FF6584;
        border-radius: 2px;
    }
    
    .dropdown-menu {
        background: white;
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        padding: 8px 0;
        margin-top: 8px !important;
        animation: fadeIn 0.3s ease;
        min-width: 220px;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .dropdown-item {
        padding: 10px 20px;
        color: #2A2D3E;
        font-weight: 500;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
        font-size: 0.9rem;
    }
    
    .dropdown-item:hover {
        background: rgba(108, 99, 255, 0.1);
        color: #6C63FF;
        border-left-color: #6C63FF;
        transform: translateX(5px);
    }
    
    .dropdown-divider {
        margin: 6px 0;
        border-color: rgba(0, 0, 0, 0.1);
    }
    
    .btn-outline-light {
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: white;
        font-weight: 500;
        padding: 8px 16px;
        border-radius: 8px;
        transition: all 0.3s ease;
        margin: 0 4px;
        font-size: 0.9rem;
    }
    
    .btn-outline-light:hover {
        background: white;
        color: #6C63FF;
        border-color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 255, 255, 0.2);
    }
    
    .cart-container {
        position: relative;
        margin-left: 10px;
    }
    
    .cart {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 10px;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    
    .cart:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: translateY(-2px);
    }
    
    .cart-icon {
        width: 22px;
        height: 22px;
        filter: brightness(0) invert(1);
        transition: all 0.3s ease;
    }
    
    .cart:hover .cart-icon {
        transform: scale(1.1);
    }
    
    .count {
        position: absolute;
        top: -6px;
        right: -6px;
        z-index: 2;
        font-size: 10px;
        border-radius: 50%;
        background: linear-gradient(135deg, #FF6584 0%, #FF4D72 100%);
        width: 18px;
        height: 18px;
        line-height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        box-shadow: 0 2px 6px rgba(255, 101, 132, 0.4);
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    .user-menu {
        display: flex;
        align-items: center;
        margin-left: 8px;
    }
    
    .user-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        margin-left: 8px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .user-avatar:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.05);
    }
    
    .search-container {
        position: relative;
        margin-right: 12px;
    }
    
    .search-box {
        background: rgba(255, 255, 255, 0.15);
        border: none;
        border-radius: 20px;
        padding: 8px 40px 8px 16px;
        color: white;
        width: 200px;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }
    
    .search-box::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }
    
    .search-box:focus {
        background: rgba(255, 255, 255, 0.25);
        outline: none;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.3);
        width: 240px;
    }
    
    .search-icon {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
    }
    
    .navbar-toggler {
        border: 2px solid rgba(255, 255, 255, 0.3);
        padding: 5px 8px;
    }
    
    .navbar-toggler:focus {
        outline: none;
        box-shadow: none;
    }
    
    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 255, 255, 0.8)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        width: 20px;
        height: 20px;
    }
    
    /* Login state management */
    .logged-in .auth-buttons {
        display: none !important;
    }
    
    .logged-out .user-menu {
        display: none !important;
    }
    
    /* Responsive Styles */
    @media (max-width: 991px) {
        .nav-item {
            margin: 2px 0;
        }
        
        .nav-link {
            padding: 12px 20px !important;
        }
        
        .search-container {
            margin: 10px 0;
            width: 100%;
        }
        
        .search-box {
            width: 100%;
            margin: 0;
        }
        
        .search-box:focus {
            width: 100%;
        }
        
        .btn-outline-light {
            margin: 4px 0;
            width: 100%;
            text-align: center;
        }
        
        .auth-buttons {
            width: 100%;
        }
        
        .cart-container {
            margin: 10px 0;
            display: inline-block;
        }
        
        .user-menu {
            margin: 10px 0;
            width: 100%;
            justify-content: center;
        }
        
        .navbar-collapse {
            padding: 10px 0;
        }
    }
    
    @media (max-width: 768px) {
        .navbar-brand img {
            height: 35px;
        }
        
        .search-box {
            font-size: 0.85rem;
        }
    }
</style>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="img/mainlogo.png" alt="HomeServices Logo">
        </a>
        
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" 
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                    <a class="nav-link" href="index.php">
                        <i class="fas fa-home mr-1"></i>Home
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-th-large mr-1"></i>Categories
                    </a>
                    <div class="dropdown-menu">
                        <?php 
                        // category view code. Data get from category table
                        $sql = "SELECT * FROM `category` LIMIT 8";
                        $result = mysqli_query($conn, $sql);
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $category_id = $row['category_id'];
                                $category_name = $row['category_name'];
                                echo '<a class="dropdown-item" href="serviceshow.php?category_id=' . $category_id . '">
                                        <i class="fas fa-chevron-right mr-2 fa-xs"></i>' . $category_name . '
                                      </a>';
                            }
                        } else {
                            echo '<a class="dropdown-item text-muted" href="#">
                                    <i class="fas fa-exclamation-circle mr-2"></i>No categories available
                                  </a>';
                        }
                        ?>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-primary font-weight-bold" href="categories.php">
                            <i class="fas fa-eye mr-2"></i>View All Categories
                        </a>
                    </div>
                </li>
            </ul>

            <div class="d-flex align-items-center my-2 my-lg-0 flex-wrap">
                <!-- Search Box -->
                <div class="search-container d-none d-lg-block">
                    <input class="search-box" type="search" placeholder="Search services..." aria-label="Search">
                    <i class="fas fa-search search-icon"></i>
                </div>

                <!-- Auth Buttons (Visible when not logged in) -->
                <div class="auth-buttons d-flex align-items-center">
                    <a href="sp_signup.php" class="text-decoration-none">
                        <button type="button" class="btn btn-outline-light btn-sm">
                            <i class="fas fa-user-tie mr-1"></i>Become a Provider
                        </button>
                    </a>
                    <a href="login.php" class="text-decoration-none">
                        <button type="button" class="btn btn-outline-light btn-sm">
                            <i class="fas fa-sign-in-alt mr-1"></i>Login
                        </button>
                    </a>
                    <a href="signup.php" class="text-decoration-none">
                        <button type="button" class="btn btn-outline-light btn-sm">
                            <i class="fas fa-user-plus mr-1"></i>Sign Up
                        </button>
                    </a>
                </div>

                <!-- User Menu (Visible when logged in) -->
                <div class="user-menu">
                    <div class="dropdown">
                        <div class="user-avatar dropdown-toggle" id="userDropdown" data-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="profile.php">
                                <i class="fas fa-user-circle mr-2"></i>My Profile
                            </a>
                            <a class="dropdown-item" href="orders.php">
                                <i class="fas fa-clipboard-list mr-2"></i>My Orders
                            </a>
                            <a class="dropdown-item" href="settings.php">
                                <i class="fas fa-cog mr-2"></i>Settings
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="logout.php">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Cart -->
                <div class="cart-container">
                    <a href="mycart.php" class="cart">
                        <svg class="cart-icon" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1.003 1.003 0 0020 4H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/>
                        </svg>
                        <?php
                        if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
                            $count = count($_SESSION['cart']);
                            echo '<span class="count">'.$count.'</span>';
                        } else {
                            echo '<span class="count" style="display:none;">0</span>';
                        }
                        ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('mainNavbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Search functionality
    document.addEventListener('DOMContentLoaded', function() {
        const searchBox = document.querySelector('.search-box');
        if (searchBox) {
            searchBox.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    const searchTerm = this.value.trim();
                    if (searchTerm) {
                        window.location.href = `search.php?q=${encodeURIComponent(searchTerm)}`;
                    }
                }
            });
        }
    });

    // Update cart count dynamically
    function updateCartCount(count) {
        const cartCount = document.querySelector('.count');
        if (cartCount) {
            if (count > 0) {
                cartCount.textContent = count;
                cartCount.style.display = 'flex';
            } else {
                cartCount.style.display = 'none';
            }
        }
    }

    // Check login status and update UI
    function checkLoginStatus() {
        // This would typically check with your backend
        // For now, we'll use session to determine login status
        <?php if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true): ?>
            document.body.classList.add('logged-in');
            document.body.classList.remove('logged-out');
        <?php else: ?>
            document.body.classList.add('logged-out');
            document.body.classList.remove('logged-in');
        <?php endif; ?>
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        checkLoginStatus();
        
        // Add active class based on current page
        const currentPage = window.location.pathname.split('/').pop();
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            if (link.getAttribute('href') === currentPage) {
                link.classList.add('active');
            }
        });
    });
</script>