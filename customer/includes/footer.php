<?php
if(!defined('MYSITE')){
  header('location: ../index.php');
  die();
}
?>

<style>
    /* Footer Styles */
    .site-footer {
        background: linear-gradient(135deg, #2A2D3E 0%, #1a1c28 100%);
        color: #fff;
        padding: 60px 0 0;
        margin-top: 60px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .footer-main {
        padding-bottom: 40px;
    }
    
    .footer-widget h4 {
        color: #6C63FF;
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 25px;
        position: relative;
        padding-bottom: 10px;
    }
    
    .footer-widget h4:after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 40px;
        height: 2px;
        background: #FF6584;
    }
    
    .footer-widget p {
        color: #b0b3c1;
        line-height: 1.7;
        margin-bottom: 20px;
    }
    
    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-links li {
        margin-bottom: 12px;
    }
    
    .footer-links a {
        color: #b0b3c1;
        text-decoration: none;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
    }
    
    .footer-links a:hover {
        color: #6C63FF;
        transform: translateX(5px);
    }
    
    .footer-links a i {
        margin-right: 10px;
        font-size: 0.9rem;
        width: 20px;
        text-align: center;
    }
    
    .contact-info {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .contact-info li {
        margin-bottom: 15px;
        display: flex;
        align-items: flex-start;
        color: #b0b3c1;
    }
    
    .contact-info li i {
        color: #6C63FF;
        margin-right: 15px;
        font-size: 1.1rem;
        margin-top: 3px;
        width: 20px;
        text-align: center;
    }
    
    .social-links {
        display: flex;
        margin-top: 20px;
    }
    
    .social-links a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        margin-right: 10px;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    
    .social-links a:hover {
        background: #6C63FF;
        transform: translateY(-3px);
    }
    
    .footer-bottom {
        background: rgba(0, 0, 0, 0.2);
        padding: 20px 0;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .footer-bottom p {
        margin: 0;
        color: #b0b3c1;
        font-size: 0.9rem;
    }
    
    .payment-methods {
        display: flex;
        justify-content: flex-end;
        align-items: center;
    }
    
    .payment-methods i {
        font-size: 1.5rem;
        margin-left: 10px;
        color: #b0b3c1;
    }
    
    .newsletter-form {
        display: flex;
        margin-top: 15px;
    }
    
    .newsletter-form input {
        flex: 1;
        padding: 10px 15px;
        border: none;
        border-radius: 4px 0 0 4px;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
    }
    
    .newsletter-form input::placeholder {
        color: #b0b3c1;
    }
    
    .newsletter-form button {
        background: #6C63FF;
        color: white;
        border: none;
        padding: 0 15px;
        border-radius: 0 4px 4px 0;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .newsletter-form button:hover {
        background: #5A52D5;
    }
    
    .app-badges {
        display: flex;
        margin-top: 20px;
    }
    
    .app-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.1);
        padding: 8px 15px;
        border-radius: 5px;
        margin-right: 10px;
        color: #fff;
        text-decoration: none;
        font-size: 0.8rem;
        transition: all 0.3s ease;
    }
    
    .app-badge:hover {
        background: #6C63FF;
        color: white;
    }
    
    .app-badge i {
        margin-right: 5px;
    }
    
    /* Responsive Styles */
    @media (max-width: 768px) {
        .footer-widget {
            margin-bottom: 30px;
        }
        
        .payment-methods {
            justify-content: flex-start;
            margin-top: 15px;
        }
        
        .footer-bottom .row {
            text-align: center;
        }
    }
</style>

<footer class="site-footer">
    <div class="container">
        <div class="row footer-main">
            <div class="col-lg-4 col-md-6 footer-widget">
                <h4>About Us</h4>
                <p>We connect you with trusted professionals for all your service needs. Our platform ensures quality, reliability, and customer satisfaction.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-6 footer-widget">
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                    <li><a href="services.php"><i class="fas fa-chevron-right"></i> Services</a></li>
                    <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                    <li><a href="contact.php"><i class="fas fa-chevron-right"></i> Contact</a></li>
                    <li><a href="faq.php"><i class="fas fa-chevron-right"></i> FAQ</a></li>
                </ul>
            </div>
            
            <div class="col-lg-3 col-md-6 footer-widget">
                <h4>Our Services</h4>
                <ul class="footer-links">
                    <?php
                    // Display top 5 services in footer
                    $sql = "SELECT * FROM `category` LIMIT 5";
                    $result = mysqli_query($conn, $sql);
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<li><a href="serviceshow.php?category_id='.$row['category_id'].'"><i class="fas fa-chevron-right"></i> '.$row['category_name'].'</a></li>';
                        }
                    } else {
                        echo '<li><a href="#"><i class="fas fa-chevron-right"></i> Cleaning</a></li>';
                        echo '<li><a href="#"><i class="fas fa-chevron-right"></i> Plumbing</a></li>';
                        echo '<li><a href="#"><i class="fas fa-chevron-right"></i> Electrical</a></li>';
                        echo '<li><a href="#"><i class="fas fa-chevron-right"></i> Painting</a></li>';
                        echo '<li><a href="#"><i class="fas fa-chevron-right"></i> Carpentry</a></li>';
                    }
                    ?>
                </ul>
            </div>
            
            <div class="col-lg-3 col-md-6 footer-widget">
                <h4>Contact Info</h4>
                <ul class="contact-info">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>123 Service Street, City, Country 12345</span>
                    </li>
                    <li>
                        <i class="fas fa-phone-alt"></i>
                        <span>+1 (555) 123-4567</span>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span>info@yourservice.com</span>
                    </li>
                    <li>
                        <i class="fas fa-clock"></i>
                        <span>Mon - Sun: 8:00 AM - 10:00 PM</span>
                    </li>
                </ul>
                
                <h5 class="mt-4">Newsletter</h5>
                <p class="mb-2">Subscribe for updates and offers</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Your email address" required>
                    <button type="submit"><i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; <?php echo date('Y'); ?> YourServiceName. All rights reserved.</p>
                </div>
                <div class="col-md-6">
                    <div class="payment-methods">
                        <span class="mr-2">We accept:</span>
                        <i class="fab fa-cc-visa"></i>
                        <i class="fab fa-cc-mastercard"></i>
                        <i class="fab fa-cc-paypal"></i>
                        <i class="fab fa-cc-apple-pay"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Optional JavaScript; choose one of the two! -->

<!-- Option 1: jQuery and Bootstrap Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
    integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
    crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct"
    crossorigin="anonymous"></script>

<!-- FontAwesome for icons -->
<script src="https://kit.fontawesome.com/ab8cb4ecd9.js" crossorigin="anonymous"></script>

<!-- Custom Footer Scripts -->
<script>
    // Newsletter form submission
    document.querySelector('.newsletter-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const email = this.querySelector('input').value;
        
        // Simple validation
        if(email && email.includes('@')) {
            // In a real application, you would send this to your server
            alert('Thank you for subscribing with: ' + email);
            this.querySelector('input').value = '';
        } else {
            alert('Please enter a valid email address');
        }
    });
    
    // Smooth scrolling for anchor links in footer
    document.querySelectorAll('.footer-links a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if(target) {
                window.scrollTo({
                    top: target.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });
</script>

</body>
</html>