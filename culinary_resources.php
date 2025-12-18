<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
require_once 'include/config.php';

try {
    $stmt = $pdo->query("
        SELECT r.id, r.title, r.cuisine, r.prep_time, r.calories, r.dietary, r.difficulty, r.image_url, rd.chef, rd.ingredients, rd.instructions
        FROM recipes r
        LEFT JOIN recipe_details rd ON r.id = rd.recipe_id
        ORDER BY r.created_at DESC
    ");
    $recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion - Culinary Resources</title>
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
</head>

<body class="bg-yellow-50 min-h-screen">
    <?php include("include/header.php"); ?>

    <header class="bg-gradient-to-r from-yellow-50 mt-12 to-orange-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl md:text-4xl font-bold text-green-800 mb-8">Culinary Resources</h1>
            <p class="text-md text-gray-700 max-w-2xl mx-auto">Boost your kitchen skills with our recipe cards, video tutorials, and cooking hacks</p>
        </div>
    </header>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <div class="flex justify-center mb-12">
            <div class="bg-white rounded-lg p-2 shadow-sm">
                <div class="flex space-x-1">
                    <button id="recipe-tab" class="px-6 py-3 rounded-md font-medium transition-all whitespace-nowrap !rounded-button bg-primary text-white">
                        Recipe Cards
                    </button>
                    <button id="video-tab" class="px-6 py-3 rounded-md font-medium transition-all whitespace-nowrap !rounded-button text-gray-600 hover:text-gray-800">
                        Video Tutorials
                    </button>
                    <button id="hacks-tab" class="px-6 py-3 rounded-md font-medium transition-all whitespace-nowrap !rounded-button text-gray-600 hover:text-gray-800">
                        Kitchen Hacks
                    </button>
                </div>
            </div>
        </div>
        <div id="recipe-section" class="resource-section">
            <?php if (isset($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php elseif (!empty($recipes)): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php foreach ($recipes as $recipe): ?>
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                            <img src="<?php echo htmlspecialchars($recipe['image_url']); ?>" alt="<?php echo htmlspecialchars($recipe['title']); ?>" class="w-full h-48 object-cover object-top">
                            <div class="p-6">
                                <h3 class="text-xl font-semibold text-gray-800 mb-2"><?php echo htmlspecialchars($recipe['title']); ?></h3>
                                <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($recipe['cuisine']); ?> • <?php echo htmlspecialchars($recipe['prep_time']); ?></p>

                                <form action="generate_recipe_pdf.php" method="post">
                                    <input type="hidden" name="recipe_id" value="<?php echo htmlspecialchars($recipe['id']); ?>">

                                    <button
                                        type="submit"
                                        class="pdf-download-btn w-full <?php echo isset($_SESSION['user_id']) ? 'bg-secondary hover:bg-yellow-500 cursor-pointer' : 'bg-gray-400 cursor-not-allowed'; ?> text-white py-2 px-4 rounded-button font-medium transition-colors whitespace-nowrap"
                                        <?php echo !isset($_SESSION['user_id']) ? 'disabled' : ''; ?>>
                                        <div class="w-5 h-5 inline-flex items-center justify-center mr-2">
                                            <i class="ri-download-line"></i>
                                        </div>
                                        <?php echo isset($_SESSION['user_id']) ? 'Download PDF' : 'Login to download'; ?>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-center text-gray-500">No recipes available.</p>
            <?php endif; ?>

        </div>

        <div id="video-section" class="resource-section hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                <!-- Knife Skills Video Card -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow cursor-pointer video-card">
                    <div class="relative w-full" style="padding-top: 56.25%;">
                        <video class="absolute top-0 left-0 w-full h-full rounded-t-lg" controls>
                            <source src="media/9%20Essential%20Knife%20Skills%20To%20Master%20_%20Epicurious.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Knife Skills 101</h3>
                        <p class="text-gray-600 mb-4">Master the fundamentals of knife techniques for efficient cooking</p>

                        <?php if ($isLoggedIn): ?>
                            <a href="media/9%20Essential%20Knife%20Skills%20To%20Master%20_%20Epicurious.mp4" download
                                class="block w-full text-center bg-primary text-white py-2 px-4 rounded-button font-medium hover:bg-red-700 transition-colors whitespace-nowrap">
                                Download Now
                            </a>
                        <?php else: ?>
                            <span class="block w-full text-center bg-gray-400 text-white py-2 px-4 rounded-button font-medium cursor-not-allowed opacity-50 whitespace-nowrap">
                                Login to Download
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Pasta Video Card -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow cursor-pointer video-card">
                    <div class="relative w-full" style="padding-top: 56.25%;">
                        <video class="absolute top-0 left-0 w-full h-full rounded-t-lg" controls>
                            <source src="media/How%20to%20make%20perfect%20pasta.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">How to Make Perfect Pasta</h3>
                        <p class="text-gray-600 mb-4">From dough to plate - create restaurant-quality pasta at home</p>

                        <?php if ($isLoggedIn): ?>
                            <a href="media/How%20to%20make%20perfect%20pasta.mp4" download
                                class="block w-full text-center bg-primary text-white py-2 px-4 rounded-button font-medium hover:bg-red-700 transition-colors whitespace-nowrap">
                                Download Now
                            </a>
                        <?php else: ?>
                            <span class="block w-full text-center bg-gray-400 text-white py-2 px-4 rounded-button font-medium cursor-not-allowed opacity-50 whitespace-nowrap">
                                Login to Download
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Bread Making Video Card -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow cursor-pointer video-card">
                    <div class="relative w-full" style="padding-top: 56.25%;">
                        <video class="absolute top-0 left-0 w-full h-full rounded-t-lg" controls>
                            <source src="media/bread%20making%20basics.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Bread Making Basics</h3>
                        <p class="text-gray-600 mb-4">Learn the science and art of creating perfect homemade bread</p>

                        <?php if ($isLoggedIn): ?>
                            <a href="media/bread%20making%20basics.mp4" download
                                class="block w-full text-center bg-primary text-white py-2 px-4 rounded-button font-medium hover:bg-red-700 transition-colors whitespace-nowrap">
                                Download Now
                            </a>
                        <?php else: ?>
                            <span class="block w-full text-center bg-gray-400 text-white py-2 px-4 rounded-button font-medium cursor-not-allowed opacity-50 whitespace-nowrap">
                                Login to Download
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>

        <div id="hacks-section" class="resource-section hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <div class="w-6 h-6 flex items-center justify-center">
                                <i class="ri-plant-line ri-lg text-green-600"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-green-800 mb-2">How to Store Fresh Herbs</h3>
                            <p class="text-gray-600 mb-4">Keep your herbs fresh for weeks with these simple storage techniques. Learn the difference between hardy and tender herbs.</p>
                            <div class="hack-content hidden">
                                <ul class="text-sm text-gray-700 space-y-2 mb-4">
                                    <li>• Hardy herbs (rosemary, thyme): Store in refrigerator wrapped in damp paper towel</li>
                                    <li>• Tender herbs (basil, cilantro): Store like flowers in water at room temperature</li>
                                    <li>• Freeze herbs in olive oil using ice cube trays for cooking</li>
                                    <li>• Dry herbs by hanging in bundles in a well-ventilated area</li>
                                </ul>
                            </div>
                            <button class="text-primary hover:text-red-700 font-medium expand-btn">
                                Read More
                                <div class="w-4 h-4 inline-flex items-center justify-center ml-1">
                                    <i class="ri-arrow-down-s-line"></i>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="bg-orange-50 rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <div class="w-6 h-6 flex items-center justify-center">
                                <i class="ri-scales-3-line ri-lg text-orange-600"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-green-800 mb-2">Measuring Without a Scale</h3>
                            <p class="text-gray-600 mb-4">Perfect your baking with these handy measurement conversions and techniques when you don't have a kitchen scale.</p>
                            <div class="hack-content hidden">
                                <ul class="text-sm text-gray-700 space-y-2 mb-4">
                                    <li>• 1 cup flour = 120g (spoon and level method)</li>
                                    <li>• 1 cup sugar = 200g</li>
                                    <li>• 1 cup butter = 226g (2 sticks)</li>
                                    <li>• Use the "scoop and sweep" method for dry ingredients</li>
                                    <li>• Pack brown sugar firmly into measuring cup</li>
                                </ul>
                            </div>
                            <button class="text-primary hover:text-red-700 font-medium expand-btn">
                                Read More
                                <div class="w-4 h-4 inline-flex items-center justify-center ml-1">
                                    <i class="ri-arrow-down-s-line"></i>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="bg-blue-50 rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <div class="w-6 h-6 flex items-center justify-center">
                                <i class="ri-fire-line ri-lg text-blue-600"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-green-800 mb-2">Perfect Pan Temperature</h3>
                            <p class="text-gray-600 mb-4">Master the art of temperature control for perfect searing, sautéing, and frying every time.</p>
                            <div class="hack-content hidden">
                                <ul class="text-sm text-gray-700 space-y-2 mb-4">
                                    <li>• Water drop test: Droplet should sizzle and evaporate in 1-2 seconds</li>
                                    <li>• Hand test: Hold hand 5 inches above pan for 2-3 seconds comfortably</li>
                                    <li>• Oil shimmer: Oil should shimmer but not smoke</li>
                                    <li>• Butter test: Butter should foam but not brown immediately</li>
                                </ul>
                            </div>
                            <button class="text-primary hover:text-red-700 font-medium expand-btn">
                                Read More
                                <div class="w-4 h-4 inline-flex items-center justify-center ml-1">
                                    <i class="ri-arrow-down-s-line"></i>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <div class="w-6 h-6 flex items-center justify-center">
                                <i class="ri-knife-line ri-lg text-purple-600"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-green-800 mb-2">Knife Sharpening Basics</h3>
                            <p class="text-gray-600 mb-4">Keep your knives razor-sharp with these simple maintenance techniques that every home cook should know.</p>
                            <div class="hack-content hidden">
                                <ul class="text-sm text-gray-700 space-y-2 mb-4">
                                    <li>• Use honing steel before each cooking session</li>
                                    <li>• Sharpen knives every 2-3 months with whetstones</li>
                                    <li>• 20-degree angle for most Western knives</li>
                                    <li>• Test sharpness by slicing paper cleanly</li>
                                </ul>
                            </div>
                            <button class="text-primary hover:text-red-700 font-medium expand-btn">
                                Read More
                                <div class="w-4 h-4 inline-flex items-center justify-center ml-1">
                                    <i class="ri-arrow-down-s-line"></i>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="bg-yellow-50 rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <div class="w-6 h-6 flex items-center justify-center">
                                <i class="ri-restaurant-line ri-lg text-yellow-600"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-green-800 mb-2">Flavor Pairing Secrets</h3>
                            <p class="text-gray-600 mb-4">Discover which flavors work together to create memorable dishes that will impress your family and guests.</p>
                            <div class="hack-content hidden">
                                <ul class="text-sm text-gray-700 space-y-2 mb-4">
                                    <li>• Sweet + Salty: Chocolate and sea salt, caramel and flaky salt</li>
                                    <li>• Acid + Fat: Lemon and olive oil, vinegar and butter</li>
                                    <li>• Spicy + Sweet: Chili and honey, jalapeño and pineapple</li>
                                    <li>• Herbs + Citrus: Basil and lemon, rosemary and orange</li>
                                </ul>
                            </div>
                            <button class="text-primary hover:text-red-700 font-medium expand-btn">
                                Read More
                                <div class="w-4 h-4 inline-flex items-center justify-center ml-1">
                                    <i class="ri-arrow-down-s-line"></i>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="bg-green-50 rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <div class="w-6 h-6 flex items-center justify-center">
                                <i class="ri-time-line ri-lg text-green-600"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-green-800 mb-2">Meal Prep Like a Pro</h3>
                            <p class="text-gray-600 mb-4">Save time and eat better with these professional meal preparation strategies and storage solutions.</p>
                            <div class="hack-content hidden">
                                <ul class="text-sm text-gray-700 space-y-2 mb-4">
                                    <li>• Prep ingredients on Sunday for the week ahead</li>
                                    <li>• Cook grains and proteins in batches</li>
                                    <li>• Use glass containers for better food storage</li>
                                    <li>• Label everything with dates for food safety</li>
                                    <li>• Freeze individual portions for quick meals</li>
                                </ul>
                            </div>
                            <button class="text-primary hover:text-red-700 font-medium expand-btn">
                                Read More
                                <div class="w-4 h-4 inline-flex items-center justify-center ml-1">
                                    <i class="ri-arrow-down-s-line"></i>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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

    <?php include("include/footer.php"); ?>
    <script id="tab-navigation">
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = {
                'recipe-tab': 'recipe-section',
                'video-tab': 'video-section',
                'hacks-tab': 'hacks-section'
            };
            Object.keys(tabs).forEach(tabId => {
                document.getElementById(tabId).addEventListener('click', function() {
                    Object.keys(tabs).forEach(id => {
                        const tab = document.getElementById(id);
                        const section = document.getElementById(tabs[id]);
                        if (id === tabId) {
                            tab.classList.add('bg-primary', 'text-white');
                            tab.classList.remove('text-gray-600', 'hover:text-gray-800');
                            section.classList.remove('hidden');
                        } else {
                            tab.classList.remove('bg-primary', 'text-white');
                            tab.classList.add('text-gray-600', 'hover:text-gray-800');
                            section.classList.add('hidden');
                        }
                    });
                });
            });
        });
    </script>
    <script id="video-modal-handler">
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('video-modal');
            const modalTitle = document.getElementById('modal-title');
            const closeModal = document.getElementById('close-modal');
            const videoCards = document.querySelectorAll('.video-card');
            videoCards.forEach(card => {
                card.addEventListener('click', function() {
                    const title = card.querySelector('h3').textContent;
                    modalTitle.textContent = title;
                    modal.classList.remove('hidden');
                });
            });
            closeModal.addEventListener('click', function() {
                modal.classList.add('hidden');
            });
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.classList.add('hidden');
                }
            });
        });
    </script>
    <script id="kitchen-hacks-expander">
        document.addEventListener('DOMContentLoaded', function() {
            const expandButtons = document.querySelectorAll('.expand-btn');
            expandButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const hackContent = button.parentElement.querySelector('.hack-content');
                    const icon = button.querySelector('i');
                    if (hackContent.classList.contains('hidden')) {
                        hackContent.classList.remove('hidden');
                        button.innerHTML = 'Read Less <div class="w-4 h-4 inline-flex items-center justify-center ml-1"><i class="ri-arrow-up-s-line"></i></div>';
                    } else {
                        hackContent.classList.add('hidden');
                        button.innerHTML = 'Read More <div class="w-4 h-4 inline-flex items-center justify-center ml-1"><i class="ri-arrow-down-s-line"></i></div>';
                    }
                });
            });
        });
    </script>
</body>

</html>