<?php 
if (session_status() === PHP_SESSION_NONE) 
    {
    session_start();
    }
?>
<header class="fixed top-0 left-0 right-0 bg-white shadow-md z-50">
    <div class="container mx-auto px-4 md:px-6 flex items-center justify-between h-[70px]">
        <!-- Logo (Left) -->
        <a href="home.php" class="logo text-primary text-2xl font-bold">FoodFusion</a>

        <!-- Desktop Navigation (Center) -->
        <nav class="hidden md:flex flex-1 justify-center items-center space-x-8">
            <a href="home.php" class="nav-link text-gray-800 font-medium hover:text-primary transition-colors">Home</a>
            <a href="aboutus.php" class="nav-link text-gray-800 font-medium hover:text-primary transition-colors">About Us</a>
            <a href="recipes.php" class="nav-link text-gray-800 font-medium hover:text-primary transition-colors">Recipes</a>
            <a href="community.php" class="nav-link text-gray-800 font-medium hover:text-primary transition-colors">Community Cookbook</a>
            <a href="culinary_resources.php" class="nav-link text-gray-800 font-medium hover:text-primary transition-colors">Culinary Resources</a>
            <a href="educational_resources.php" class="nav-link text-gray-800 font-medium hover:text-primary transition-colors">Educational Resources</a>
            <a href="contactus.php" class="nav-link text-gray-800 font-medium hover:text-primary transition-colors">Contact Us</a>
        </nav>

        <!-- Desktop Login/Profile (Right) -->
        <div class="hidden md:flex items-center">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="relative">
                    <button id="desktop-profile-toggle" class="flex items-center space-x-2 focus:outline-none">
                        <i class="ri-user-line ri-lg text-gray-800"></i>
                        <span class="text-gray-800 font-medium"><?php echo htmlspecialchars($_SESSION['first_name']); ?></span>
                    </button>
                    <div id="desktop-profile-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-50">
                        <a href="logout.php" class="block px-4 py-2 text-gray-800 hover:bg-primary hover:text-white transition-colors">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="bg-white border border-primary text-primary hover:bg-primary hover:text-white font-medium py-2 px-4 rounded-button transition-all mr-2">Login</a>
                <a href="register.php" class="bg-primary text-white hover:bg-opacity-90 font-medium py-2 px-4 rounded-button transition-all">Register</a>
            <?php endif; ?>
        </div>

        <!-- Mobile Menu Button (Right, visible on mobile) -->
        <button id="mobile-menu-button" class="md:hidden w-10 h-10 flex items-center justify-center text-gray-700">
            <i class="ri-menu-line ri-lg"></i>
        </button>
    </div>

    <!-- Mobile Navigation -->
    <div id="mobile-menu" class="hidden md:hidden bg-white shadow-lg absolute w-full top-[70px]">
        <div class="container mx-auto px-4 py-3 flex flex-col space-y-3">
            <a href="home.php" class="nav-link text-gray-800 font-medium py-2 hover:text-primary transition-colors">Home</a>
            <a href="aboutus.php" class="nav-link text-gray-800 font-medium py-2 hover:text-primary transition-colors">About Us</a>
            <a href="recipes.php" class="nav-link text-gray-800 font-medium py-2 hover:text-primary transition-colors">Recipes</a>
            <a href="community.php" class="nav-link text-gray-800 font-medium py-2 hover:text-primary transition-colors">Community Cookbook</a>
            <a href="culinary_resources.php" class="nav-link text-gray-800 font-medium py-2 hover:text-primary transition-colors">Culinary Resources</a>
            <a href="educational_resources.php" class="nav-link text-gray-800 font-medium py-2 hover:text-primary transition-colors">Educational Resources</a>
            <a href="contactus.php" class="nav-link text-gray-800 font-medium py-2 hover:text-primary transition-colors">Contact Us</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php" class="nav-link text-gray-800 font-medium py-2 hover:text-primary transition-colors">Logout</a>
            <?php else: ?>
                <a href="login.php" class="text-gray-800 font-medium py-2 hover:text-primary transition-colors">Login</a>
                <a href="register.php" class="text-gray-800 font-medium py-2 hover:text-primary transition-colors">Register</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileMenuButton && mobileMenu) {
            console.log('Mobile menu elements found');
            mobileMenuButton.addEventListener('click', function(event) {
                event.preventDefault();
                console.log('Mobile menu button clicked, current hidden state:', mobileMenu.classList.contains('hidden'));
                mobileMenu.classList.toggle('block');
                const icon = mobileMenuButton.querySelector('i');
                if (icon) {
                    icon.className = mobileMenu.classList.contains('hidden') ? 'ri-menu-line ri-lg' : 'ri-close-line ri-lg';
                    console.log('Icon updated to:', icon.className);
                } else {
                    console.error('Icon element not found in mobile menu button');
                }
            });
        } else {
            console.error('Mobile menu button or menu not found:', {
                button: !!mobileMenuButton,
                menu: !!mobileMenu
            });
        }

        // Desktop profile dropdown toggle
        const desktopProfileToggle = document.getElementById('desktop-profile-toggle');
        const desktopProfileDropdown = document.getElementById('desktop-profile-dropdown');
        if (desktopProfileToggle && desktopProfileDropdown) {
            console.log('Desktop profile elements found');
            desktopProfileToggle.addEventListener('click', function(event) {
                event.preventDefault();
                console.log('Desktop profile toggle clicked, current hidden state:', desktopProfileDropdown.classList.contains('hidden'));
                desktopProfileDropdown.classList.toggle('hidden');
            });
            // Close dropdown when clicking outside
            document.addEventListener('click', function(event) {
                if (!desktopProfileToggle.contains(event.target) && !desktopProfileDropdown.contains(event.target)) {
                    desktopProfileDropdown.classList.add('hidden');
                }
            });
        } else {
            console.log('Desktop profile toggle or dropdown not found:', {
                toggle: !!desktopProfileToggle,
                dropdown: !!desktopProfileDropdown
            });
        }

        // Mobile profile dropdown toggle
        const mobileProfileToggle = document.getElementById('mobile-profile-toggle');
        const mobileProfileDropdown = document.getElementById('mobile-profile-dropdown');
        if (mobileProfileToggle && mobileProfileDropdown) {
            console.log('Mobile profile elements found');
            mobileProfileToggle.addEventListener('click', function(event) {
                event.preventDefault();
                console.log('Mobile profile toggle clicked, current hidden state:', mobileProfileDropdown.classList.contains('hidden'));
                mobileProfileDropdown.classList.toggle('hidden');
            });
        } else {
            console.log('Mobile profile toggle or dropdown not found:', {
                toggle: !!mobileProfileToggle,
                dropdown: !!mobileProfileDropdown
            });
        }
    });
</script>