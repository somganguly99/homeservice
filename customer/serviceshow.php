<?php
define('MYSITE', true);
include '../db/dbconnect.php';

$title = 'Main';
$css_directory = 'css/main.min.css';
$css_directory2 = 'css/main.min.css.map';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<style>
    :root {
        --primary: #6C63FF;
        --primary-dark: #5A52D5;
        --secondary: #FF6584;
        --dark: #2A2D3E;
        --light: #F7F9FC;
        --success: #28a745;
        --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
    }
    
    body {
        background-color: var(--light);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .hero-section {
        background: var(--gradient);
        color: white;
        padding: 60px 0 40px;
        margin-bottom: 0;
        border-radius: 0 0 30px 30px;
        box-shadow: 0 10px 30px rgba(108, 99, 255, 0.2);
    }
    
    .hero-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
    }
    
    .service-filter-bar {
        background: white;
        padding: 20px 0;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        position: sticky;
        top: 0;
        z-index: 100;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .service-btn {
        background: transparent;
        border: 2px solid var(--primary);
        color: var(--primary);
        border-radius: 25px;
        padding: 8px 20px;
        margin: 5px 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .service-btn:hover, .service-btn.active {
        background: var(--primary);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(108, 99, 255, 0.3);
    }
    
    .service-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
        border: none;
        position: relative;
    }
    
    .service-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(108, 99, 255, 0.15);
    }
    
    .service-image {
        height: 120px;
        background: var(--gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2.5rem;
    }
    
    .service-content {
        padding: 20px;
    }
    
    .service-category {
        color: var(--primary);
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }
    
    .service-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 10px;
        line-height: 1.3;
    }
    
    .service-provider {
        display: flex;
        align-items: center;
        margin-bottom: 12px;
    }
    
    .provider-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: var(--primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        font-weight: bold;
        margin-right: 10px;
    }
    
    .provider-name {
        font-weight: 500;
        color: var(--dark);
    }
    
    .rating {
        background: var(--success);
        color: white;
        padding: 3px 8px;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        margin-bottom: 12px;
    }
    
    .rating i {
        font-size: 0.7rem;
        margin-left: 3px;
    }
    
    .price {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 15px;
    }
    
    .price small {
        font-size: 1rem;
        font-weight: 500;
    }
    
    .service-description {
        color: #6c757d;
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 15px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .add-to-cart-btn {
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .add-to-cart-btn:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(108, 99, 255, 0.3);
    }
    
    .add-to-cart-btn i {
        margin-right: 8px;
    }
    
    .cart-sidebar {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 100px;
        margin-bottom: 30px;
    }
    
    .cart-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 20px;
        text-align: center;
        position: relative;
    }
    
    .cart-title:after {
        content: '';
        display: block;
        width: 50px;
        height: 3px;
        background: var(--gradient);
        margin: 10px auto;
        border-radius: 2px;
    }
    
    .view-cart-btn {
        background: var(--gradient);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 15px 30px;
        font-weight: 600;
        font-size: 1.1rem;
        width: 100%;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 5px 15px rgba(108, 99, 255, 0.3);
    }
    
    .view-cart-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(108, 99, 255, 0.4);
    }
    
    .view-cart-btn i {
        margin-right: 10px;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    
    .empty-icon {
        font-size: 4rem;
        color: #dee2e6;
        margin-bottom: 20px;
    }
    
    .empty-title {
        font-size: 1.5rem;
        color: #6c757d;
        margin-bottom: 10px;
    }
    
    .empty-text {
        color: #6c757d;
        max-width: 400px;
        margin: 0 auto;
    }
    
    .alert-custom {
        border-radius: 10px;
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }
    
    .alert-success {
        background: rgba(40, 167, 69, 0.1);
        color: var(--success);
        border-left: 4px solid var(--success);
    }
    
    .alert-danger {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
        border-left: 4px solid #dc3545;
    }
    
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2rem;
        }
        
        .service-filter-bar {
            padding: 15px 0;
        }
        
        .service-btn {
            padding: 6px 15px;
            font-size: 0.9rem;
            margin: 3px 5px;
        }
        
        .cart-sidebar {
            position: relative;
            top: 0;
            margin-top: 30px;
        }
    }
</style>

<body>
    <?php
    //fetch category name from index.php
    if (isset($_GET['category_id'])) {
        $category_id = $_GET['category_id'];
        $sql = "SELECT * FROM `category` WHERE category_id = $category_id";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $category_id = $row['category_id'];
                $category_name = $row['category_name'];
            }
        }
    } else {
        // if anyone directly enter url then else part run
        echo "<script>
        window.location.href='index.php';
        </script>";
    }
    ?>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <h1 class="hero-title"><?php echo $category_name ?></h1>
            <p class="hero-subtitle">Find the best service providers for your needs</p>
        </div>
    </div>

    <!-- Service Filter Bar -->
    <div class="service-filter-bar">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-center">
                <?php
                //fetch service name
                $sql = "SELECT * FROM `service` WHERE category_id = $category_id";
                $result = mysqli_query($conn, $sql);
                $numexist = mysqli_num_rows($result);
                if ($numexist > 0) {
                    if ($result) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $service_id = $row['service_id'];
                            $service_name = $row['service_name'];
                            $isActive = (isset($_GET['serviceid']) && $_GET['serviceid'] == $service_id) ? 'active' : '';
                            echo '<a href="serviceshow.php?category_id='.$category_id.'&serviceid='.$service_id.'" class="service-btn '.$isActive.'">'.$service_name.'</a>';
                        }
                    }
                } else {
                    echo '
                    <div class="alert alert-danger alert-custom" role="alert">
                        <i class="fas fa-exclamation-circle mr-2"></i>No services available under ' . $category_name . '
                    </div>';
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mt-5">
        <div class="row">
            <!-- Services List -->
            <div class="col-lg-8">
                <?php
                // Message section
                if (isset($_SESSION['status'])) {
                    echo '<div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle mr-2"></i><strong>Success! </strong> ' . $_SESSION['status'] . '
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                            </div>';
                    unset($_SESSION['status']);
                } elseif (isset($_SESSION['statusfail'])) {
                    echo '<div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle mr-2"></i><strong>Oops! </strong> ' . $_SESSION['statusfail'] . '
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                            </div>';
                    unset($_SESSION['statusfail']);
                }
                
                //fetch service provider gigs
                $fetchspgig = "SELECT * FROM `sp_service` where `category_id` = $category_id";
                $gigresult = mysqli_query($conn, $fetchspgig);
                
                if(mysqli_num_rows($gigresult) > 0) {
                    while ($gigrow = mysqli_fetch_assoc($gigresult)) {
                        $service_title = $gigrow['service_title'];
                        $category_id = $gigrow['category_id'];
                        $sp_id = $gigrow['sp_id'];
                        $price = $gigrow['price'];
                        $description = $gigrow['description'];
                        
                        if ($gigrow['availability'] == 1) {
                            $availibility = "Yes";
                        } else {
                            $availibility = "No";
                        }

                        $spname = "SELECT * FROM `sp` WHERE sp_id = $sp_id";
                        $spname_result = mysqli_query($conn, $spname);
                        while ($sprow = mysqli_fetch_assoc($spname_result)) {
                            $sp_name = $sprow['sp_name'];
                            // Get first letter for avatar
                            $sp_initials = strtoupper(substr($sp_name, 0, 1));
                        }
                        
                        $service_id = $gigrow['service_id'];
                        $servicename = "SELECT * FROM `service` WHERE service_id = $service_id";
                        $servicename_result = mysqli_query($conn, $servicename);
                        while ($servicerow = mysqli_fetch_assoc($servicename_result)) {
                            $service_name = $servicerow['service_name'];
                        }
                ?>
                
                <form action="manage_cart.php" method="post">
                    <div class="service-card">
                        <div class="row no-gutters">
                            <div class="col-md-3">
                                <div class="service-image">
                                    <i class="<?php echo getServiceIcon($service_name); ?>"></i>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="service-content">
                                    <div class="service-category"><?php echo $service_name; ?></div>
                                    <h3 class="service-title"><?php echo $service_title; ?></h3>
                                    
                                    <div class="service-provider">
                                        <div class="provider-avatar"><?php echo $sp_initials; ?></div>
                                        <span class="provider-name"><?php echo $sp_name; ?></span>
                                    </div>
                                    
                                    <div class="rating">
                                        4.4 <i class="fas fa-star"></i>
                                    </div>
                                    
                                    <div class="price">
                                        <small>Starts at </small>₹<?php echo $price ?>
                                    </div>
                                    
                                    <p class="service-description"><?php echo $description; ?></p>
                                </div>
                            </div>
                            <div class="col-md-3 d-flex align-items-center justify-content-center p-3">
                                <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                                
                                <!-- Hidden fields -->
                                <input type="hidden" name="category_id" value="<?php echo $category_id ?>">
                                <input type="hidden" name="service_id" value="<?php echo $service_id ?>">
                                <input type="hidden" name="service_name" value="<?php echo $service_name ?>">
                                <input type="hidden" name="service_title" value="<?php echo $service_title ?>">
                                <input type="hidden" name="price" value="<?php echo $price ?>">
                                <input type="hidden" name="sp_name" value="<?php echo $sp_name; ?>">
                                <input type="hidden" name="sp_id" value="<?php echo $sp_id; ?>">
                            </div>
                        </div>
                    </div>
                </form>
                
                <?php
                    }
                } else {
                    echo '<div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <h3 class="empty-title">No Services Available</h3>
                            <p class="empty-text">There are currently no service providers for this category. Please check back later.</p>
                        </div>';
                }
                
                // Function to get appropriate icon for each service
                function getServiceIcon($service_name) {
                    $icons = [
                        'Cleaning' => 'fas fa-broom',
                        'Plumbing' => 'fas fa-faucet',
                        'Electrical' => 'fas fa-bolt',
                        'Painting' => 'fas fa-paint-roller',
                        'Carpentry' => 'fas fa-hammer',
                        'Gardening' => 'fas fa-leaf',
                        'Moving' => 'fas fa-truck-moving',
                        'Repair' => 'fas fa-tools',
                        'Beauty' => 'fas fa-spa',
                        'Fitness' => 'fas fa-dumbbell'
                    ];
                    
                    // Default icon
                    $default = 'fas fa-concierge-bell';
                    
                    // Check if service name exists in our icons array
                    foreach($icons as $key => $icon) {
                        if (stripos($service_name, $key) !== false) {
                            return $icon;
                        }
                    }
                    
                    return $default;
                }
                ?>
            </div>
            
            <!-- Cart Sidebar -->
            <div class="col-lg-4">
                <div class="cart-sidebar">
                    <h3 class="cart-title">Your Cart</h3>
                    
                    <div class="text-center mb-4">
                        <?php
                        $cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
                        if($cart_count > 0) {
                            echo '<p class="text-muted">You have <strong>'.$cart_count.'</strong> item(s) in your cart</p>';
                        } else {
                            echo '<p class="text-muted">Your cart is empty</p>';
                        }
                        ?>
                    </div>
                    
                    <a href="mycart.php" class="view-cart-btn">
                        <i class="fas fa-shopping-cart"></i> View Cart
                    </a>
                    
                    <div class="mt-4 text-center">
                        <small class="text-muted">Secure checkout • Trusted providers • Satisfaction guaranteed</small>
                    </div>
                </div>
                
                <!-- Additional Info Card -->
                <div class="service-card">
                    <div class="service-content">
                        <h4 class="service-title mb-3">Why Choose Us?</h4>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-shield-alt text-primary mr-3"></i>
                            <div>
                                <h6 class="mb-1">Verified Professionals</h6>
                                <small class="text-muted">All providers are background checked</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-money-bill-wave text-primary mr-3"></i>
                            <div>
                                <h6 class="mb-1">Best Price Guarantee</h6>
                                <small class="text-muted">Competitive and transparent pricing</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-clock text-primary mr-3"></i>
                            <div>
                                <h6 class="mb-1">Quick Service</h6>
                                <small class="text-muted">Book services in minutes</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    include 'includes/footer.php';
    ?>