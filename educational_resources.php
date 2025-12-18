<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion - Recipes</title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#E63946',
                        secondary: '#1D3557',
                        olive: '#7A9E7E',
                        beige: '#F1FAEE',
                        golden: '#F4A261',
                        charcoal: '#1D3557',
                        softwhite: '#FFFFFF',
                        lightgray: '#E5E5E5'
                    },
                    borderRadius: {
                        'none': '0px',
                        'sm': '4px',
                        DEFAULT: '8px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '20px',
                        '2xl': '24px',
                        '3xl': '32px',
                        'full': '9999px',
                        'button': '8px'
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Open+Sans:wght@300;400;500;600&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>

<body class="bg-stone-50">
    <!-- Navigation -->
    <?php include("include/header.php"); ?>
    
    <!-- Header Section -->
    <section class="bg-white py-16 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Infographic Cards -->
                <div class="resource-card card-hover bg-white rounded-lg shadow-md overflow-hidden" data-category="infographics">
                    <div class="relative">
                        <img src="media/infographic 1.jpg" alt="Reducing Kitchen Waste Infographic" class="w-full h-48 object-cover object-top">
                    </div>
                    <div class="p-6">
                        <h3 class="font-heading text-lg font-semibold text-stone-800 mb-2">Reducing Kitchen Waste</h3>
                        <p class="text-stone-600 text-sm mb-4">Learn practical strategies to minimize food waste and maximize your kitchen efficiency with this comprehensive visual guide.</p>
                        <?php if ($isLoggedIn): ?>
                            <a href="media/infographic%201.jpg" download class="bg-primary text-white px-4 py-2 !rounded-button hover:bg-opacity-90 transition-colors whitespace-nowrap inline-block text-center">Download Now</a>
                        <?php else: ?>
                            <a class="bg-gray-400 text-white px-4 py-2 !rounded-button cursor-not-allowed opacity-60 inline-block text-center">Login to download</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="resource-card card-hover bg-white rounded-lg shadow-md overflow-hidden" data-category="infographics">
                    <div class="relative">
                        <img src="media/infographic 2.jpg" alt="Eco-Friendly Cooking Tips" class="w-full h-48 object-cover object-top">
                    </div>
                    <div class="p-6">
                        <h3 class="font-heading text-lg font-semibold text-stone-800 mb-2">Eco-Friendly Cooking Tips</h3>
                        <p class="text-stone-600 text-sm mb-4">Discover sustainable cooking methods that reduce energy consumption while creating delicious meals for your family.</p>
                        <?php if ($isLoggedIn): ?>
                            <a href="media/infographic%202.jpg" download class="bg-primary text-white px-4 py-2 !rounded-button hover:bg-opacity-90 transition-colors whitespace-nowrap inline-block text-center">Download Now</a>
                        <?php else: ?>
                            <a class="bg-gray-400 text-white px-4 py-2 !rounded-button cursor-not-allowed opacity-60 inline-block text-center">Login to download</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="resource-card card-hover bg-white rounded-lg shadow-md overflow-hidden" data-category="infographics">
                    <div class="relative">
                        <img src="media/infographic 3.jpg" alt="Understanding Food Miles" class="w-full h-48 object-cover object-top">
                    </div>
                    <div class="p-6">
                        <h3 class="font-heading text-lg font-semibold text-stone-800 mb-2">Understanding Food Miles</h3>
                        <p class="text-stone-600 text-sm mb-4">Explore the environmental impact of food transportation and learn how to make more sustainable food choices.</p>
                        <?php if ($isLoggedIn): ?>
                            <a href="media/infographic%203.jpg" download class="bg-primary text-white px-4 py-2 !rounded-button hover:bg-opacity-90 transition-colors whitespace-nowrap inline-block text-center">Download Now</a>
                        <?php else: ?>
                            <a class="bg-gray-400 text-white px-4 py-2 !rounded-button cursor-not-allowed opacity-60 inline-block text-center">Login to download</a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Video Cards -->
                <div class="resource-card card-hover bg-white rounded-lg shadow-md overflow-hidden" data-category="videos">
                    <div class="relative">
                        <video class="w-full h-48 object-cover object-top" controls>
                            <source src="media/Energy-Efficient%20Appliances.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="p-6">
                        <h3 class="font-heading text-lg font-semibold text-stone-800 mb-2">Energy-Efficient Appliances</h3>
                        <p class="text-stone-600 text-sm mb-4">Learn how to choose and use kitchen appliances that reduce energy consumption without compromising performance.</p>
                        <?php if ($isLoggedIn): ?>
                            <a href="media/Energy-Efficient%20Appliances.mp4" download class="bg-red-500 text-white px-4 py-2 inline-block text-center w-full !rounded-button hover:bg-red-600 transition-colors whitespace-nowrap">Download Now</a>
                        <?php else: ?>
                            <a class="bg-gray-400 text-white px-4 py-2 inline-block text-center w-full !rounded-button cursor-not-allowed opacity-60 whitespace-nowrap">Login to download</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="resource-card card-hover bg-white rounded-lg shadow-md overflow-hidden" data-category="videos">
                    <div class="relative">
                        <video class="w-full h-48 object-cover object-top" controls>
                            <source src="media/Zero%20waste%20cooking%20method.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="p-6">
                        <h3 class="font-heading text-lg font-semibold text-stone-800 mb-2">Zero-Waste Cooking Methods</h3>
                        <p class="text-stone-600 text-sm mb-4">Master the art of cooking without waste through creative ingredient usage and smart meal planning techniques.</p>
                        <?php if ($isLoggedIn): ?>
                            <a href="media/Zero%20waste%20cooking%20method.mp4" download class="bg-red-500 text-white px-4 py-2 inline-block text-center w-full !rounded-button hover:bg-red-600 transition-colors whitespace-nowrap">Download Now</a>
                        <?php else: ?>
                            <a class="bg-gray-400 text-white px-4 py-2 inline-block text-center w-full !rounded-button cursor-not-allowed opacity-60 whitespace-nowrap">Login to download</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="resource-card card-hover bg-white rounded-lg shadow-md overflow-hidden" data-category="videos">
                    <div class="relative">
                        <video class="w-full h-48 object-cover object-top" controls>
                            <source src="media/Composting%20at%20Home.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="p-6">
                        <h3 class="font-heading text-lg font-semibold text-stone-800 mb-2">Composting at Home</h3>
                        <p class="text-stone-600 text-sm mb-4">Transform your kitchen scraps into nutrient-rich compost with this step-by-step guide to home composting.</p>
                        <?php if ($isLoggedIn): ?>
                            <a href="media/Composting%20at%20Home.mp4" download class="bg-red-500 text-white px-4 py-2 inline-block text-center w-full !rounded-button hover:bg-red-600 transition-colors whitespace-nowrap">Download Now</a>
                        <?php else: ?>
                            <a class="bg-gray-400 text-white px-4 py-2 inline-block text-center w-full !rounded-button cursor-not-allowed opacity-60 whitespace-nowrap">Login to download</a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Guide Cards -->
                <div class="resource-card card-hover bg-white rounded-lg shadow-md overflow-hidden flex flex-col h-full" data-category="guides">
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 flex items-center justify-center bg-red-100 rounded-lg flex-shrink-0">
                                <i class="ri-file-pdf-line text-xl text-red-600"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-2">
                                    <h3 class="font-heading text-lg font-semibold text-stone-800">Sustainable Meal Planning</h3>
                                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">PDF</span>
                                </div>
                                <p class="text-stone-600 text-sm mb-6">Complete checklist for planning eco-friendly meals that reduce waste and support local agriculture.</p>
                            </div>
                        </div>
                        <div class="mt-auto">
                            <?php if ($isLoggedIn): ?>
                                <a href="media/meal_planning.pdf" download class="block w-full text-center bg-primary text-white py-2 mt-4 rounded-button font-medium hover:bg-opacity-90 transition-colors whitespace-nowrap">Download</a>
                            <?php else: ?>
                                <a class="block w-full text-center bg-gray-400 text-white py-2 mt-4 rounded-button font-medium opacity-60 cursor-not-allowed whitespace-nowrap">Login to download</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="resource-card card-hover bg-white rounded-lg shadow-md overflow-hidden flex flex-col h-full" data-category="guides">
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 flex items-center justify-center bg-red-100 rounded-lg flex-shrink-0">
                                <i class="ri-file-pdf-line text-xl text-red-600"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-2">
                                    <h3 class="font-heading text-lg font-semibold text-stone-800">Kitchen Energy Audit</h3>
                                    <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">PDF</span>
                                </div>
                                <p class="text-stone-600 text-sm mb-6">Comprehensive guide to assess and improve your kitchen's energy efficiency with practical tips.</p>
                            </div>
                        </div>
                        <div class="mt-auto">
                            <?php if ($isLoggedIn): ?>
                                <a href="media/energy_audit.pdf" download class="block w-full text-center bg-primary text-white py-2 mt-4 rounded-button font-medium hover:bg-opacity-90 transition-colors whitespace-nowrap">Download</a>
                            <?php else: ?>
                                <a class="block w-full text-center bg-gray-400 text-white py-2 mt-4 rounded-button font-medium opacity-60 cursor-not-allowed whitespace-nowrap">Login to download</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="resource-card card-hover bg-white rounded-lg shadow-md overflow-hidden flex flex-col h-full" data-category="guides">
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 flex items-center justify-center bg-red-100 rounded-lg flex-shrink-0">
                                <i class="ri-file-pdf-line text-xl text-red-600"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-2">
                                    <h3 class="font-heading text-lg font-semibold text-stone-800">Eco-Friendly Shopping Tips</h3>
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">PDF</span>
                                </div>
                                <p class="text-stone-600 text-sm mb-6">Smart shopping strategies to reduce packaging waste and support sustainable food systems.</p>
                            </div>
                        </div>
                        <div class="mt-auto">
                            <?php if ($isLoggedIn): ?>
                                <a href="media/eco_friendly_shopping.pdf" download class="block w-full text-center bg-primary text-white py-2 mt-4 rounded-button font-medium hover:bg-opacity-90 transition-colors whitespace-nowrap">Download</a>
                            <?php else: ?>
                                <a class="block w-full text-center bg-gray-400 text-white py-2 mt-4 rounded-button font-medium opacity-60 cursor-not-allowed whitespace-nowrap">Login to download</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include("include/footer.php"); ?>

    <script id="mobile-menu-script">
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                    const icon = mobileMenuButton.querySelector('i');
                    icon.className = mobileMenu.classList.contains('hidden') ? 'ri-menu-line ri-lg' : 'ri-close-line ri-lg';
                });
            }
        });
    </script>
</body>

</html>