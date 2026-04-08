<!doctype html>
<?php include 'config.php'; ?>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>The Watch World | Luxury Timepieces</title>

    <link rel="stylesheet" href="image.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Montserrat:wght@300&display=swap"
        rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<?php
$categories = [];
try {
    $stmt = $conn->prepare("SELECT id, category_name FROM categories ORDER BY id ASC");
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Handle error silently or log
}

// Tính tổng số lượng sản phẩm trong giỏ hàng
$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        if (isset($item['quantity'])) {
            $cart_count += (int)$item['quantity'];
        }
    }
}
?>

<body>

    <header class="navbar navbar-light bg-white fixed-top shadow-sm navbar-custom">
        <div class="container-fluid">

            <!-- Top Menu Row -->
            <div class="d-flex justify-content-end w-100 small-menu ">
                <a href="contact.php" class="text-decoration-none me-3">CONTACT</a>
                <a href="create-account.php" class="text-decoration-none me-3">REGISTER</a>
                <a href="login.php" class="text-decoration-none me-3">LOG IN</a>
                <a href="my-account.php" class="text-decoration-none me-3">MY ACCOUNT</a>
            </div>

            <!-- Main Navbar Row -->
            <div class="d-flex justify-content-between align-items-center w-100">

                <!-- Logo -->
                <div class="navbar-brand-wrapper">
                    <a class="navbar-brand" href="index.php">
                        <img src="./img/img13.jpg" alt="Logo" class="img-fluid mb-0" />
                    </a>
                    <div class="navbar-brand-custom">
                        <h2 class="fw-bold ">THE WATCH WORLD</h2>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="nav-menu-desktop d-flex justify-content-center gap-5 pb-2">
                    <div class="dropdown">
                        <a href="#" class="nav-link-custom link-dark " data-bs-toggle="dropdown">
                            WATCHES
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <h6 class="dropdown-header">Watch Brand</h6>
                            </li>
                            <?php foreach ($categories as $category): 
        $display_name = htmlspecialchars($category['category_name']);
        $href = 'categories.php?id=' . urlencode($category['id']);
      ?>
                            <li><a class="dropdown-item" href="<?php echo $href; ?>"><?php echo $display_name; ?></a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="dropdown">
                        <a href="accessories.php" class="nav-link-custom link-dark" data-bs-toggle="dropdown">
                            ACCESSORIES
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <h6 class="dropdown-header">Straps & Care</h6>
                            </li>
                            <li><a class="dropdown-item" href="info-watchStraps.php">Watch Straps</a></li>
                        </ul>
                    </div>
                    <div class="dropdown">
                        <a href="gifts.php" class="nav-link-custom link-dark" data-bs-toggle="dropdown">
                            GIFTS
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <h6 class="dropdown-header">For Every Occasion</h6>
                            </li>
                            <li><a class="dropdown-item" href="infor-giftcard.php">Gift Cards</a></li>
                        </ul>
                    </div>
                    <div class="dropdown">
                        <a href="discover.php" class="nav-link-custom link-dark" data-bs-toggle="dropdown">
                            DISCOVER
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <h6 class="dropdown-header">Explore The World Watch</h6>
                            </li>
                            <li><a class="dropdown-item" href="info-brandStory.php">Brand Story</a></li>
                        </ul>
                    </div>
                </nav>
                <style>
                .dropdown-menu {
                    border: none;
                    border-radius: 12px;
                    padding: 12px 0;
                    margin-top: 15px;
                    box-shadow: 0 12px 35px rgba(179, 139, 89, 0.2), 0 0 1px rgba(0, 0, 0, 0.1);
                    animation: dropdownFade 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
                    backdrop-filter: blur(10px);
                    border: 1px solid rgba(179, 139, 89, 0.1);
                    background: linear-gradient(135deg, #ffffff 0%, #fafafa 100%);
                }

                .dropdown-header {
                    padding: 12px 20px;
                    font-size: 0.75rem;
                    letter-spacing: 2px;
                    text-transform: uppercase;
                    color: #b38b59;
                    font-weight: 600;
                    border-bottom: 1px solid rgba(179, 139, 89, 0.15);
                }

                /* Dropdown item */
                .dropdown-item {
                    padding: 12px 20px;
                    font-size: 0.9rem;
                    letter-spacing: 0.5px;
                    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
                    color: #333;
                    position: relative;
                    font-weight: 500;
                }

                .dropdown-item::before {
                    content: "";
                    position: absolute;
                    left: 0;
                    top: 0;
                    height: 100%;
                    width: 3px;
                    background-color: #b38b59;
                    transform: scaleY(0);
                    transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
                }

                /* Hover item */
                .dropdown-item:hover,
                .dropdown-item:focus {
                    background-color: #f5f5f5;
                    color: #b38b59;
                    padding-left: 25px;
                    box-shadow: inset 0 0 10px rgba(179, 139, 89, 0.1);
                }

                .dropdown-item:hover::before,
                .dropdown-item:focus::before {
                    transform: scaleY(1);
                }

                .dropdown-item:focus {
                    outline: 2px solid #b38b59;
                    outline-offset: -2px;
                }

                /* Animation */
                @keyframes dropdownFade {
                    from {
                        opacity: 0;
                        transform: translateY(-10px);
                    }

                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
                </style>

                <!-- Icons -->
                <div class="navbar-icons d-flex align-items-center gap-3">

                    <!-- Search -->
                    <div class="search-wrapper">
                        <button class="search-toggle" id="searchToggle">
                            <i class="fas fa-search"></i>
                        </button>
                        <div class="search-box d-none" id="searchBox">
                            <input type="text" placeholder="Search watches..." class="search-input" />
                            <button class="search-submit">
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <a href="cart.php" class="cart-icon">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-badge"><?php echo $cart_count; ?></span>
                    </a>
                </div>
            </div>
        </div>
    </header>