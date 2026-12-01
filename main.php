
<?php
// session start
session_start();
// Page configuration
$current_page = basename($_SERVER['PHP_SELF']);

// Get logged-in user information
$user_role = strtolower($_SESSION['role'] ?? 'guest');
$username = $_SESSION['username'] ?? '';

// Determine homepage based on role
$home_link = ($user_role === 'admin')
    ? 'dashboard.php'
    : 'index.php';

// Helper function for active navigation
function activePage($page, $current_page) {
    return ($page === $current_page) ? 'active' : '';
}

// Prevent invalid roles from receiving member/admin navigation
if (!in_array($user_role, ['guest', 'member', 'admin'], true)) {
    $user_role = 'guest';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($page_title); ?></title>

    <link rel="stylesheet" href="main_style.css">

    <!-- Swiper CSS -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <!-- LOGO -->
        <div class="logo">
            <a href="<?php echo $home_link; ?>">L&W</a>
        </div>

        <!-- NAVIGATION LINKS -->
        <ul class="nav-links">

            <?php if ($user_role === 'guest'): ?>

                <!-- GUEST NAVIGATION -->
                <li>
                    <a href="index.php"
                        class="<?php echo activePage('index.php', $current_page); ?>">
                        HOME
                    </a>
                </li>

                <li>
                    <a href="catalog.php"
                        class="<?php echo activePage('catalog.php', $current_page); ?>">
                        CATALOG
                    </a>
                </li>

            <?php elseif ($user_role === 'member'): ?>

                <!-- MEMBER NAVIGATION -->
                <li>
                    <a href="index.php"
                        class="<?php echo activePage('index.php', $current_page); ?>">
                        HOME
                    </a>
                </li>

                <li>
                    <a href="catalog.php"
                        class="<?php echo activePage('catalog.php', $current_page); ?>">
                        CATALOG
                    </a>
                </li>

                <li>
                    <a href="history.php"
                        class="<?php echo activePage('history.php', $current_page); ?>">
                        HISTORY
                    </a>
                </li>

            <?php elseif ($user_role === 'admin'): ?>

                <!-- ADMIN NAVIGATION -->
                <li>
                    <a href="dashboard.php"
                        class="<?php echo activePage('dashboard.php', $current_page); ?>">
                        DASHBOARD
                    </a>
                </li>

                <li>
                    <a href="manage_products.php"
                        class="<?php echo activePage('manage_products.php', $current_page); ?>">
                        PRODUCTS
                    </a>
                </li>

                <li>
                    <a href="manage_brands.php"
                        class="<?php echo activePage('manage_brands.php', $current_page); ?>">
                        BRANDS
                    </a>
                </li>

                <li>
                    <a href="transactions.php"
                        class="<?php echo activePage('transactions.php', $current_page); ?>">
                        TRANSACTIONS
                    </a>
                </li>

            <?php endif; ?>

        </ul>

        <!-- RIGHT SIDE ACTIONS -->
        <div class="nav-actions">

            <?php if ($user_role === 'guest'): ?>

                <a href="login.php"
                    class="<?php echo activePage('login.php', $current_page); ?>">
                    LOGIN
                </a>

                <a href="register.php"
                    class="register <?php echo activePage('register.php', $current_page); ?>">
                    REGISTER
                </a>

            <?php else: ?>

                <!-- DISPLAY USERNAME -->
                <span class="welcome-user">
                    <?php echo htmlspecialchars($username); ?>
                </span>

                <?php if ($user_role === 'member'): ?>

                    <a href="cart.php"
                        class="cart-link <?php echo activePage('cart.php', $current_page); ?>">
                        CART
                    </a>

                <?php endif; ?>

                <a href="logout.php" class="logout">
                    LOGOUT
                </a>

            <?php endif; ?>

        </div>

    </header>


    <!-- HERO CAROUSEL -->
    <section class="hero">

        <div class="swiper heroSwiper">

            <div class="swiper-wrapper">

                <!-- SLIDE 1 -->
                <div class="swiper-slide slide-1">

                    <div class="hero-content">
                        <h1>NICHE FRAGRANCES COLLECTION</h1>
                        <p>New Arrivals This Spring</p>
                        <a href="catalog.php" class="shop-btn">SHOP NOW</a>
                    </div>

                    <div class="hero-product">
                        <img src="perfumes/coco_perfume.jpeg"
                            alt="Luxury perfume">
                    </div>

                </div>

                <!-- SLIDE 2 -->
                <div class="swiper-slide slide-2">

                    <div class="hero-content">
                        <h1>DISCOVER YOUR SIGNATURE</h1>
                        <p>Luxury in Every Drop</p>
                        <a href="catalog.php" class="shop-btn">EXPLORE NOW</a>
                    </div>

                    <div class="hero-product">
                        <img src="perfumes/mademoiselle.jpeg"
                            alt="Premium fragrance">
                    </div>

                </div>

                <!-- SLIDE 3 -->
                <div class="swiper-slide slide-3">

                    <div class="hero-content">
                        <h1>THE ART OF PERFUMERY</h1>
                        <p>Elegance Meets Nature</p>
                        <a href="catalog.php" class="shop-btn">SHOP COLLECTION</a>
                    </div>

                    <div class="hero-product">
                        <img src="perfumes/chanel_perfume.jpeg"
                            alt="Elegant perfume">
                    </div>

                </div>

                <!-- SLIDE 4 -->
                <div class="swiper-slide slide-4">

                    <div class="hero-content">
                        <h1>DISCOVER LUXURY</h1>
                        <p>Experience Timeless Elegance</p>
                        <a href="catalog.php" class="shop-btn">SHOP COLLECTION</a>
                    </div>

                    <div class="hero-product">
                        <img src="perfumes/armani.jpeg"
                            alt="Armani perfume">
                    </div>

                </div>

                <!-- SLIDE 5 -->
                <div class="swiper-slide slide-5">

                    <div class="hero-content">
                        <h1>THE ESSENCE OF LUXURY</h1>
                        <p>Find Your Perfect Fragrance</p>
                        <a href="catalog.php" class="shop-btn">SHOP COLLECTION</a>
                    </div>

                    <div class="hero-product">
                        <img src="perfumes/tom_ford.jpeg"
                            alt="Tom Ford perfume">
                    </div>

                </div>

            </div>

            <!-- VERTICAL DOTS -->
            <div class="swiper-pagination"></div>

        </div>

    </section>


    <!-- SWIPER JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>

        const swiper = new Swiper(".heroSwiper", {

            direction: "vertical",

            loop: true,

            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            },

            pagination: {
                el: ".swiper-pagination",
                clickable: true
            },

            speed: 1000,

            mousewheel: {
                sensitivity: 1,
                releaseOnEdges: true
            },

            keyboard: {
                enabled: true
            }

        });

    </script>

</body>
</html>
