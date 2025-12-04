<?php
include 'connect.php';
session_start();
$connection = mysqli_connect("localhost", "root", "");
$db = mysqli_select_db($connection, "shoppulse");

// Handle search input
$search = '';
if (isset($_GET['search'])) {
  $search = mysqli_real_escape_string($connection, $_GET['search']);
  $query = "SELECT * FROM items WHERE LOWER(item_name) LIKE LOWER('%$search%')";
} else {
  $query = "SELECT * FROM items";
}

$query_run = mysqli_query($connection, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Pulse</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../customer/style.css">
    <link rel="stylesheet" href="table.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex flex-col items-center">
        <!-- Top Bar (Updated based on new screenshot) -->
        <header class="w-full header-top py-3 px-4 md:px-8">
            <div class="max-w-7xl mx-auto flex justify-between items-center">
                <!-- Logo -->
                <a href="#" class="text-2xl font-bold text-gray-800">🛍️ ShopPulse</a>

                <!-- Search Bar -->
                <form method="GET" action="" class="flex-grow mx-4 flex items-center search-group max-w-lg">
                    <input type="text" name="search" placeholder="Enter your product here..." class="flex-grow py-2 px-4 text-sm" value="<?php echo htmlspecialchars($search); ?>" />
                    <button class="btn-search text-white py-2 px-4 rounded-r-full">
                        <i class="fas fa-search"></i>
                    </button> 
                </form>

                <!-- Icons -->
                <div class="flex items-center space-x-6">
                    <a href="#" class="icon-btn">
                        <i class="fas fa-heart text-xl"></i>
                    </a>
                    <a href="#" class="icon-btn">
                        <i class="fas fa-user-circle text-xl"></i>
                    </a>
                    <a href="../customer/logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Log out</a>
                </div>
            </div>
        </header>

        <!-- Navigation Bar -->
        <nav class="w-full navbar py-3">
            <div class="max-w-7xl mx-auto flex flex-wrap justify-center md:justify-center items-center px-4 md:px-8 space-x-4 md:space-x-8">
                <a href="admin_dashboard.php" class="navbar-item">HOME</a>
                <a href="item.php" class="navbar-item">PRODUCTS</a>
                <a href="order.php" class="navbar-item">ORDERS</a>
                <a href="customer.php" class="navbar-item">CUSTOMER</a>
            </div>
        </nav>

        <!-- Main Content Area (e.g., Products Section, Orders) -->
        <!-- Your main content code goes here -->

    </div>

    <!-- Footer Section -->
    <footer class="w-full bg-gray-800 text-white py-6 mt-12">
        <div class="max-w-7xl mx-auto text-center">
            <div class="text-lg font-semibold mb-4">ShopPulse</div>
            <p class="mb-4">Upgrade your lifestyle with tech that fits your world.</p>
            
            <!-- Payment Methods Section -->
            <div class="mb-4">
                <p class="font-semibold">We Accept Online Payments via:</p>
                <img src="../image/khalti.png" alt="Khalti" class="inline-block w-24 mt-2">
            </div>

            <!-- Contact Info Section -->
            <div class="space-x-6 mb-4">
                <a href="mailto:support@shoppulse.com" class="text-gray-400 hover:text-white">Email: support@shoppulse.com</a>
                <a href="tel:+977123456789" class="text-gray-400 hover:text-white">Phone: +977-9865992479 </a>
            </div>

            <!-- Social Media Links Section -->
            <div class="space-x-6 mb-4">
                <a href="https://www.facebook.com/profile.php?id=61573619773650" target="_blank" class="text-gray-400 hover:text-white">
                    <i class="fab fa-facebook-f"></i> Facebook
                </a>
                <a href="https://www.tiktok.com/@ghising.shop" target="_blank" class="text-gray-400 hover:text-white">
                    <i class="fab fa-tiktok"></i> TikTok
                </a>
                <a href="https://www.instagram.com/ghising.shop/?hl=en" target="_blank" class="text-gray-400 hover:text-white">
                    <i class="fab fa-instagram"></i> Instagram
                </a>
            </div>

            <!-- Footer Copyright -->
            <div class="text-sm">
                <p>&copy; 2025 ShopPulse. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
