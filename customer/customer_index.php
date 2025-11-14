<?php
define('MYSITE', true);
include '../db/dbconnect.php';

$title = 'Home';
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
        --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
    }
    
    body {
        background-color: var(--light);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .hero-section {
        background: var(--gradient);
        color: white;
        padding: 80px 0;
        text-align: center;
        margin-bottom: 60px;
        border-radius: 0 0 30px 30px;
        box-shadow: 0 10px 30px rgba(108, 99, 255, 0.2);
    }
    
    .hero-title {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 20px;
    }
    
    .hero-subtitle {
        font-size: 1.2rem;
        max-width: 600px;
        margin: 0 auto 30px;
        opacity: 0.9;
    }
    
    .search-box {
        max-width: 500px;
        margin: 0 auto;
        position: relative;
    }
    
    .search-box input {
        border-radius: 50px;
        padding: 15px 25px;
        border: none;
        width: 100%;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .search-box button {
        position: absolute;
        right: 5px;
        top: 5px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 50px;
        padding: 10px 20px;
        transition: all 0.3s ease;
    }
    
    .search-box button:hover {
        background: var(--primary-dark);
    }
    
    .section-title {
        text-align: center;
        margin-bottom: 40px;
        color: var(--dark);
        font-weight: 700;
        position: relative;
    }
    
    .section-title:after {
        content: '';
        display: block;
        width: 80px;
        height: 4px;
        background: var(--gradient);
        margin: 15px auto;
        border-radius: 2px;
    }
    
    .category-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
        height: 100%;
        border: none;
        position: relative;
    }
    
    .category-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(108, 99, 255, 0.2);
    }
    
    .category-icon {
        height: 120px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--gradient);
        color: white;
        font-size: 3rem;
    }
    
    .category-content {
        padding: 20px;
        text-align: center;
    }
    
    .category-title {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 10px;
    }
    
    .category-desc {
        color: #6c757d;
        font-size: 0.9rem;
    }
    
    .stats-section {
        background: var(--dark);
        color: white;
        padding: 60px 0;
        margin-top: 60px;
        border-radius: 30px 30px 0 0;
    }
    
    .stat-item {
        text-align: center;
        padding: 20px;
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 10px;
        color: var(--primary);
    }
    
    .stat-label {
        font-size: 1rem;
        opacity: 0.8;
    }
    
    .feature-section {
        padding: 60px 0;
    }
    
    .feature-item {
        text-align: center;
        padding: 30px 20px;
        border-radius: 15px;
        transition: all 0.3s ease;
    }
    
    .feature-item:hover {
        background: white;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        transform: translateY(-5px);
    }
    
    .feature-icon {
        font-size: 2.5rem;
        color: var(--primary);
        margin-bottom: 20px;
    }
    
    .feature-title {
        font-weight: 600;
        margin-bottom: 15px;
        color: var(--dark);
    }
    
    .feature-desc {
        color: #6c757d;
    }
    
    .how-it-works {
        padding: 60px 0;
        background: white;
        border-radius: 30px;
        margin-top: 40px;
    }
    
    .step-item {
        text-align: center;
        padding: 20px;
        position: relative;
    }
    
    .step-number {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: var(--gradient);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-weight: 700;
        font-size: 1.2rem;
    }
    
    .step-title {
        font-weight: 600;
        margin-bottom: 10px;
        color: var(--dark);
    }
    
    .step-desc {
        color: #6c757d;
        font-size: 0.9rem;
    }
    
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2rem;
        }
        
        .hero-section {
            padding: 50px 0;
        }
    }
</style>

<body>
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <h1 class="hero-title">Find the Perfect Service</h1>
            <p class="hero-subtitle">Discover top-rated professionals for all your needs. Book services instantly with our trusted platform.</p>
            <div class="search-box">
                <input type="text" class="form-control" placeholder="What service are you looking for?">
                <button class="btn">Search</button>
            </div>
        </div>
    </div>

    <!-- Services Section -->
    <div class="container">
        <h2 class="section-title">Our Services</h2>
        <div class="row">
            <?php 
            // category view code. Data get from category table
            $sql = "SELECT * FROM `category`";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                $sno = 0;
                while ($row = mysqli_fetch_assoc($result)) {
                    $sno = $sno + 1;
                    $category_id = $row['category_id'];
                    $category_name = $row['category_name'];
                    
                    // Generate icon based on category name
                    $icon = getCategoryIcon($category_name);
                    
                    echo '
                    <div class="col-lg-4 col-md-6">
                        <a href="serviceshow.php?category_id='. $category_id .'" class="text-reset text-decoration-none">
                            <div class="category-card">
                                <div class="category-icon">
                                    <i class="'.$icon.'"></i>
                                </div>
                                <div class="category-content">
                                    <h4 class="category-title">' . $category_name . '</h4>
                                    <p class="category-desc">Professional '.$category_name.' services with verified experts</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    ';
                }
            } else {
                echo '<div class="col-12 text-center"><p>No services available at the moment.</p></div>';
            }
            
            // Function to get appropriate icon for each category
            function getCategoryIcon($category_name) {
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
                
                // Check if category name exists in our icons array
                foreach($icons as $key => $icon) {
                    if (stripos($category_name, $key) !== false) {
                        return $icon;
                    }
                }
                
                return $default;
            }
            ?>
        </div>
    </div>

    <!-- Features Section -->
    <div class="feature-section">
        <div class="container">
            <h2 class="section-title">Why Choose Us</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4 class="feature-title">Verified Professionals</h4>
                        <p class="feature-desc">All our service providers are thoroughly vetted and background checked.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h4 class="feature-title">Transparent Pricing</h4>
                        <p class="feature-desc">No hidden costs. See upfront pricing before booking any service.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h4 class="feature-title">Quick Service</h4>
                        <p class="feature-desc">Book services in minutes and get matched with available professionals.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- How It Works Section -->
    <div class="how-it-works">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <h4 class="step-title">Choose a Service</h4>
                        <p class="step-desc">Browse our categories and select the service you need.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-item">
                        <div class="step-number">2</div>
                        <h4 class="step-title">Book Instantly</h4>
                        <p class="step-desc">Pick a time that works for you and confirm your booking.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-item">
                        <div class="step-number">3</div>
                        <h4 class="step-title">Enjoy Quality Service</h4>
                        <p class="step-desc">Relax while our professionals deliver excellent service.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Services Provided</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">Satisfied Customers</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">200+</div>
                        <div class="stat-label">Verified Professionals</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Customer Support</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    include 'includes/footer.php';
    ?>

    <!-- Font Awesome for icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>