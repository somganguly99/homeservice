<?php
define('MYSITE', true);
include '../db/dbconnect.php';

$title = 'My Cart';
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
        --warning: #ffc107;
        --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
    }
    
    .cart-hero {
        background: var(--gradient);
        color: white;
        padding: 40px 0;
        margin-bottom: 30px;
        border-radius: 0 0 25px 25px;
        box-shadow: 0 10px 30px rgba(108, 99, 255, 0.2);
    }
    
    .cart-hero h1 {
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .cart-hero p {
        opacity: 0.9;
        margin-bottom: 0;
    }
    
    .empty-cart {
        padding: 80px 20px;
        text-align: center;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin: 40px 0;
    }
    
    .empty-cart-icon {
        font-size: 6rem;
        color: #dee2e6;
        margin-bottom: 30px;
    }
    
    .empty-cart h3 {
        color: var(--dark);
        margin-bottom: 15px;
        font-weight: 600;
    }
    
    .empty-cart p {
        color: #6c757d;
        margin-bottom: 30px;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .btn-primary-custom {
        background: var(--gradient);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(108, 99, 255, 0.3);
    }
    
    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(108, 99, 255, 0.4);
        color: white;
    }
    
    .cart-table {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
    }
    
    .cart-table thead {
        background: var(--gradient);
    }
    
    .cart-table th {
        border: none;
        color: white;
        font-weight: 600;
        padding: 20px 15px;
        text-align: center;
        font-size: 0.95rem;
    }
    
    .cart-table td {
        padding: 20px 15px;
        vertical-align: middle;
        text-align: center;
        border-color: #f8f9fa;
    }
    
    .cart-item {
        transition: all 0.3s ease;
    }
    
    .cart-item:hover {
        background-color: #f8f9ff;
    }
    
    .service-info {
        text-align: left;
        padding-left: 20px;
    }
    
    .service-title {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 5px;
        font-size: 1.05rem;
    }
    
    .service-provider {
        color: #6c757d;
        font-size: 0.9rem;
    }
    
    .price {
        font-weight: 700;
        color: var(--primary);
        font-size: 1.1rem;
    }
    
    .quantity-input {
        width: 80px;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 8px 12px;
        text-align: center;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .quantity-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.2rem rgba(108, 99, 255, 0.1);
    }
    
    .line-total {
        font-weight: 700;
        color: var(--dark);
        font-size: 1.1rem;
    }
    
    .btn-remove {
        background: rgba(220, 53, 69, 0.1);
        border: 2px solid rgba(220, 53, 69, 0.2);
        color: #dc3545;
        padding: 8px 15px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-remove:hover {
        background: #dc3545;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
    }
    
    .order-summary {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        position: sticky;
        top: 100px;
    }
    
    .summary-title {
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 25px;
        text-align: center;
        position: relative;
    }
    
    .summary-title:after {
        content: '';
        display: block;
        width: 60px;
        height: 3px;
        background: var(--gradient);
        margin: 10px auto;
        border-radius: 2px;
    }
    
    .grand-total {
        background: var(--gradient);
        color: white;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        margin: 25px 0;
    }
    
    .grand-total-label {
        font-size: 1rem;
        opacity: 0.9;
        margin-bottom: 5px;
    }
    
    .grand-total-amount {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0;
    }
    
    .form-group-custom {
        margin-bottom: 20px;
    }
    
    .form-label-custom {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 8px;
    }
    
    .form-control-custom {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }
    
    .form-control-custom:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.2rem rgba(108, 99, 255, 0.1);
    }
    
    .payment-option {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .payment-option:hover {
        border-color: var(--primary);
    }
    
    .payment-option.selected {
        border-color: var(--primary);
        background: rgba(108, 99, 255, 0.05);
    }
    
    .payment-icon {
        font-size: 1.5rem;
        margin-right: 10px;
        color: var(--primary);
    }
    
    .alert-custom {
        border-radius: 10px;
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        padding: 15px 20px;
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
    
    .datetime-help {
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 5px;
    }
    
    @media (max-width: 768px) {
        .cart-table {
            font-size: 0.9rem;
        }
        
        .cart-table th, 
        .cart-table td {
            padding: 12px 8px;
        }
        
        .service-info {
            padding-left: 10px;
        }
        
        .empty-cart {
            padding: 50px 20px;
        }
        
        .empty-cart-icon {
            font-size: 4rem;
        }
        
        .order-summary {
            position: relative;
            top: 0;
            margin-top: 30px;
        }
    }
</style>

<body>
    <!-- Hero Section -->
    <div class="cart-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1>My Cart</h1>
                    <p>Review your selected services and proceed to checkout</p>
                </div>
                <div class="col-md-4 text-right">
                    <?php
                    if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
                        $count = count($_SESSION['cart']);
                        echo '<span class="badge badge-light badge-pill py-2 px-3" style="font-size: 1.1rem;">' . $count . ' item(s)</span>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Alert Messages -->
        <div class="row">
            <div class="col-12">
                <?php
                //Alert OR Error Message:
                if (isset($_SESSION['removesuccess'])) {
                    echo '<div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle mr-2"></i><strong>Success! </strong> ' . $_SESSION['removesuccess'] . '
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                            </div>';
                    unset($_SESSION['removesuccess']);
                } elseif (isset($_SESSION['removeunsuccess'])) {
                    echo '<div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle mr-2"></i><strong>Oops! </strong> ' . $_SESSION['removeunsuccess'] . '
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                            </div>';
                    unset($_SESSION['removeunsuccess']);
                }
                ?>
            </div>
        </div>

        <?php
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        ?>
            <!-- Empty Cart -->
            <div class="empty-cart">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3>Your Cart is Empty</h3>
                <p>You will find a lot of interesting services on our service page. Start exploring to add items to your cart.</p>
                <a href="index.php" class="btn btn-primary-custom">
                    <i class="fas fa-arrow-left mr-2"></i>Continue Shopping
                </a>
            </div>
        <?php
        } else {
        ?>
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="cart-table">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Service Details</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($_SESSION['cart'] as $key => $value) {
                                    $sr = $key + 1;
                                ?>
                                    <tr class="cart-item">
                                        <th scope="row"><?php echo $sr; ?></th>
                                        <td class="service-info">
                                            <div class="service-title"><?php echo $value['service_title']; ?></div>
                                            <div class="service-provider">
                                                <i class="fas fa-user-tie mr-1"></i><?php echo $value['sp_name']; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="price">₹<?php echo $value['price']; ?></span>
                                            <input type="hidden" class="iprice" value="<?php echo $value['price']; ?>">
                                        </td>
                                        <!-- Quantity -->
                                        <td>
                                            <form action="manage_cart.php" method="post" class="d-inline">
                                                <input type="number" class="quantity-input iquantity" name="Mod_Quantity" 
                                                       onchange="this.form.submit();" value="<?php echo $value['quantity']; ?>" 
                                                       min="1" max="20" step="1" oninput="validity.valid||(value='');">
                                                <input type="hidden" name="service_title" value="<?php echo $value['service_title']; ?>">
                                            </form>
                                        </td>
                                        <!-- Line Total -->
                                        <td class="line-total itotal"></td>
                                        <!-- Remove Button -->
                                        <td>
                                            <form action="manage_cart.php" method="post" class="d-inline">
                                                <button class="btn btn-remove" name="remove_service">
                                                    <i class="fas fa-trash-alt mr-1"></i>Remove
                                                </button>
                                                <input type="hidden" name="service_title" value="<?php echo $value['service_title']; ?>">
                                            </form>
                                        </td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="order-summary">
                        <h3 class="summary-title">Order Summary</h3>
                        
                        <div class="grand-total">
                            <div class="grand-total-label">Grand Total</div>
                            <div class="grand-total-amount">₹<span id="gtotal">0</span></div>
                        </div>

                        <form action="order.php" method="post">
                            <div class="form-group-custom">
                                <label class="form-label-custom">Full Name</label>
                                <input type="text" class="form-control form-control-custom" name="fullname" required>
                            </div>
                            
                            <div class="form-group-custom">
                                <label class="form-label-custom">Phone Number</label>
                                <input type="tel" class="form-control form-control-custom" name="phone" 
                                       pattern="^[0-9-+\s()]{10}" required>
                            </div>
                            
                            <div class="form-group-custom">
                                <label class="form-label-custom">Address</label>
                                <textarea class="form-control form-control-custom" name="address" rows="3" required></textarea>
                            </div>
                            
                            <div class="form-group-custom">
                                <label class="form-label-custom">Pincode</label>
                                <input type="text" class="form-control form-control-custom" name="pincode" 
                                       pattern="\d{6}" required>
                            </div>
                            
                            <div class="form-group-custom">
                                <label class="form-label-custom">Service Date & Time</label>
                                <input type="datetime-local" class="form-control form-control-custom" name="due_date" id="due_date" required>
                                <div class="datetime-help">Select when you want the service to be performed</div>
                                <div class="invalid-feedback">
                                    <p id="error-message"></p>
                                </div>
                            </div>
                            
                            <div class="form-group-custom">
                                <label class="form-label-custom mb-3">Payment Method</label>
                                <div class="payment-option selected">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="pay_mode" id="cod" value="COD" checked>
                                        <label class="form-check-label" for="cod">
                                            <i class="fas fa-money-bill-wave payment-icon"></i>
                                            Cash On Delivery
                                        </label>
                                    </div>
                                </div>
                                <!-- Additional payment options can be added here -->
                            </div>
                            
                            <button class="btn btn-primary-custom btn-block py-3" name="order">
                                <i class="fas fa-shopping-bag mr-2"></i>Place Order
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>

    <script>
        // Calculate cart totals
        var gt = 0;
        var iprice = document.getElementsByClassName('iprice');
        var iquantity = document.getElementsByClassName('iquantity');
        var itotal = document.getElementsByClassName('itotal');
        var gtotal = document.getElementById('gtotal');

        function subTotal() {
            gt = 0;
            for (i = 0; i < iprice.length; i++) {
                itotal[i].innerText = '₹' + (iprice[i].value * iquantity[i].value);
                gt = gt + (iprice[i].value * iquantity[i].value);
                var myVariable = gt;
                localStorage.setItem("myVar", myVariable);
            }

            // Print grand total
            gtotal.innerText = gt;
        }

        // Initialize calculations
        subTotal();

        // Date time validation
        const datetimeInput = document.getElementById("due_date");
        const errorMessage = document.getElementById("error-message");

        if (datetimeInput) {
            datetimeInput.addEventListener("input", function() {
                const selectedDatetime = new Date(datetimeInput.value);
                const now = new Date();
                if (selectedDatetime < now) {
                    errorMessage.textContent = "Please select a future date and time.";
                    datetimeInput.setCustomValidity("Please select a future date and time.");
                } else {
                    errorMessage.textContent = "";
                    datetimeInput.setCustomValidity("");
                }
            });
        }

        // Payment option selection
        document.addEventListener('DOMContentLoaded', function() {
            const paymentOptions = document.querySelectorAll('.payment-option');
            paymentOptions.forEach(option => {
                option.addEventListener('click', function() {
                    // Remove selected class from all options
                    paymentOptions.forEach(opt => opt.classList.remove('selected'));
                    // Add selected class to clicked option
                    this.classList.add('selected');
                    // Check the radio button inside
                    const radio = this.querySelector('input[type="radio"]');
                    if (radio) {
                        radio.checked = true;
                    }
                });
            });
        });
    </script>

    <?php
    include 'includes/footer.php';
    ?>