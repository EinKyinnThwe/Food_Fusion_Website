<?php
session_start();
require_once 'include/config.php';

// Get recipe ID from URL
$recipe_id = isset($_GET['recipe_id']) ? (int)$_GET['recipe_id'] : 0;

try {
    // Fetch recipe details from recipes table
    $stmt = $pdo->prepare("SELECT * FROM recipes WHERE id = ?");
    $stmt->execute([$recipe_id]);
    $recipe = $stmt->fetch(PDO::FETCH_ASSOC);

    // Fetch ingredients, instructions, and chef from recipe_details table
    $stmt = $pdo->prepare("SELECT chef, ingredients, instructions FROM recipe_details WHERE recipe_id = ?");
    $stmt->execute([$recipe_id]);
    $details = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$recipe || !$details) {
        throw new Exception("Recipe not found.");
    }

    $chef = $details['chef'];
    $ingredients = json_decode($details['ingredients'], true) ?: [];
    $instructions = json_decode($details['instructions'], true) ?: [];

    // Fetch related recipes (same cuisine, exclude current recipe)
    $stmt = $pdo->prepare("SELECT id, title, image_url, prep_time, difficulty, calories FROM recipes WHERE cuisine = ? AND id != ? LIMIT 3");
    $stmt->execute([$recipe['cuisine'], $recipe_id]);
    $related_recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch more recipes from the same chef, exclude current recipe
    $stmt = $pdo->prepare("SELECT r.id, r.title, r.image_url, r.prep_time, r.difficulty, r.calories 
                           FROM recipes r 
                           JOIN recipe_details rd ON r.id = rd.recipe_id 
                           WHERE rd.chef = ? AND r.id != ? LIMIT 4");
    $stmt->execute([$chef, $recipe_id]);
    $chef_recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion - View Recipe</title>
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
        .custom-checkbox {
            appearance: none;
            width: 18px;
            height: 18px;
            border: 2px solid #d1d5db;
            border-radius: 4px;
            position: relative;
            cursor: pointer;
            transition: all 0.2s;
        }

        .custom-checkbox:checked {
            background-color: #4F46E5;
            border-color: #4F46E5;
        }

        .custom-checkbox:checked::after {
            content: '';
            position: absolute;
            left: 5px;
            top: 2px;
            width: 6px;
            height: 10px;
            border: solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .custom-switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }

        .custom-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #e5e7eb;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: #4F46E5;
        }

        input:checked+.slider:before {
            transform: translateX(26px);
        }

        .serving-control {
            display: flex;
            align-items: center;
        }

        .serving-control button {
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f3f4f6;
            border-radius: 4px;
            border: none;
            cursor: pointer;
        }

        .serving-control span {
            margin: 0 10px;
            font-weight: 500;
        }
    </style>
</head>

<body class="bg-gray-50">
    <?php include("include/header.php"); ?>
    <main class="container mx-auto">
        <!-- Hero Section -->
        <section class="relative mb-8 mt-6 ">
            <div class="w-[600px] h-[400px] overflow-hidden relative mx-auto">
                <img src="<?php echo htmlspecialchars($recipe['image_url'] ?? 'https://readdy.ai/api/search-image?query=Delicious%20pasta%20carbonara%20with%20creamy%20sauce%2C%20crispy%20bacon%2C%20freshly%20ground%20black%20pepper%2C%20and%20parmesan%20cheese%20on%20a%20rustic%20wooden%20table%20with%20a%20fork%20twirling%20pasta%2C%20soft%20natural%20lighting%2C%20high-quality%20food%20photography%2C%20appetizing%20Italian%20cuisine%2C%20bright%20and%20clean%20background&width=1200&height=600&seq=1&orientation=landscape'); ?>" alt="<?php echo htmlspecialchars($recipe['title'] ?? 'Recipe Image'); ?>" class="w-full h-full object-cover object-center">
                <div class="absolute top-6 left-6 flex flex-col max-w-2xl">
                    <div class="flex items-center space-x-3 mb-3">
                        <span class="bg-primary text-white text-xs font-medium px-3 py-1.5 rounded-full flex items-center shadow-sm">
                            <i class="ri-time-line mr-1.5"></i>
                            <?php echo htmlspecialchars($recipe['prep_time'] ?? '30 min'); ?>
                        </span>
                        <span class="bg-white text-gray-800 text-xs font-medium px-3 py-1.5 rounded-full flex items-center shadow-sm">
                            <i class="ri-award-line mr-1.5"></i>
                            <?php echo htmlspecialchars($recipe['difficulty'] ?? 'Medium'); ?>
                        </span>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-4 -mt-12 relative mx-auto max-w-3xl flex justify-between items-center">
                <div class="text-center">
                    <p class="text-lg font-bold text-gray-900"><?php echo $recipe['title'] ? htmlspecialchars($recipe['title']) : 'N/A'; ?></p>
                    <p class="font-semibold"></p>
                </div>
                <div class="text-center">
                    <p class="text-xs text-gray-500">Calories</p>
                    <p class="font-semibold"><?php echo $recipe['calories'] ? htmlspecialchars($recipe['calories']) . ' kcal' : 'N/A'; ?></p>
                </div>
            </div>
        </section>
        <!-- Recipe Overview -->
        <section class="bg-white rounded-lg shadow-sm p-6 mb-8 max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6">
                <div class="md:w-2/3">
                    <p class="text-gray-700 mb-4 justify-text"><?php echo htmlspecialchars($recipe['description'] ?? 'No description available.'); ?></p>
                    <div class="flex items-center mb-4">
                        <div>
                            <p class="font-medium text-gray-900"><?php echo htmlspecialchars($chef); ?></p>
                            <p class="text-sm text-gray-500">Italian Cuisine Expert</p>
                        </div>
                    </div>
                </div>
                <div class="md:w-1/3 flex flex-col items-center">
                    <a href="recipes.php"><button class="px-4 py-2 bg-primary text-white rounded-button whitespace-nowrap">
                        <i class="ri-arrow-left-line mr-2"></i>
                        Back
                    </button></a>
                </div>
            </div>
        </section>
        <!-- Recipe Content Tabs -->
        <div class="bg-white rounded-lg shadow-sm mb-8 max-w-7xl mx-auto">
            <div class="border-b">
                <nav class="flex overflow-x-auto" id="recipe-tabs">
                    <button class="tab-btn px-6 py-4 font-medium text-primary border-b-2 border-primary whitespace-nowrap" data-tab="ingredients">Ingredients</button>
                    <button class="tab-btn px-6 py-4 font-medium text-gray-500 whitespace-nowrap" data-tab="instructions">Instructions</button>
                </nav>
            </div>
            <!-- Ingredients Tab Content -->
            <div id="ingredients" class="tab-content active p-6">
                <div class="mb-6">
                    <h3 class="font-medium text-gray-900 mb-3">Main Ingredients</h3>
                    <ul class="space-y-3">
                        <?php if (!empty($ingredients)): ?>
                            <?php foreach ($ingredients as $ingredient): ?>
                                <li class="flex items-start">
                                    <input type="checkbox" class="custom-checkbox mt-1 mr-3">
                                    <div>
                                        <span class="font-medium"><?php echo htmlspecialchars($ingredient['quantity'] ?? ''); ?></span>
                                        <span class="text-gray-700"><?php echo htmlspecialchars($ingredient['name'] ?? ''); ?></span>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="text-gray-500">No ingredients available.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            <!-- Instructions Tab Content -->
            <div id="instructions" class="tab-content p-6">
                <ol class="space-y-8">
                    <?php if (!empty($instructions)): ?>
                        <?php foreach ($instructions as $index => $step): ?>
                            <li class="flex">
                                <div class="mr-4 flex-shrink-0">
                                    <div class="w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center font-medium"><?php echo $index + 1; ?></div>
                                </div>
                                <div>
                                    <div class="flex items-start">
                                        <div class="flex-grow">
                                            <p class="text-gray-800 mb-3"><?php echo htmlspecialchars($step['description'] ?? ''); ?></p>
                                        </div>
                                    </div>
                                    <?php if (!empty($step['timer'])): ?>
                                        <button class="flex items-center text-primary text-sm font-medium">
                                            <i class="ri-time-line mr-1"></i>
                                            Set timer for <?php echo htmlspecialchars($step['timer']); ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="text-gray-500">No instructions available.</li>
                    <?php endif; ?>
                </ol>
            </div>
        </div>
        <!-- Related Recipes -->
        <section class="mb-8 max-w-7xl mx-auto">
            <h2 class="text-xl font-semibold mb-4">You Might Also Like</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php if (!empty($related_recipes)): ?>
                    <?php foreach ($related_recipes as $related): ?>
                        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                            <div class="h-48 overflow-hidden">
                                <img src="<?php echo htmlspecialchars($related['image_url'] ?? 'https://readdy.ai/api/search-image?query=generic%20food%20dish%20on%20rustic%20table%2C%20soft%20lighting%2C%20professional%20food%20photography&width=400&height=300&seq=16&orientation=landscape'); ?>" alt="<?php echo htmlspecialchars($related['title']); ?>" class="w-full h-full object-cover object-center">
                            </div>
                            <div class="p-4">
                                <h3 class="font-medium mb-1"><?php echo htmlspecialchars($related['title']); ?></h3>
                                <p class="text-sm text-gray-500 mb-2"><?php echo htmlspecialchars($related['prep_time'] ?? 'N/A'); ?> • <?php echo htmlspecialchars($related['difficulty'] ?? 'N/A'); ?></p>
                                <a href="view_recipe.php?recipe_id=<?php echo $related['id']; ?>" class="text-primary text-sm font-medium">View Recipe</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-gray-500">No related recipes found.</p>
                <?php endif; ?>
            </div>
        </section>
        <!-- More from Chef -->
        <section class="max-w-7xl mx-auto mb-12">
            <h2 class="text-xl font-semibold mb-4">More from <?php echo htmlspecialchars($chef); ?></h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <?php if (!empty($chef_recipes)): ?>
                    <?php foreach ($chef_recipes as $chef_recipe): ?>
                        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                            <div class="h-40 overflow-hidden">
                                <img src="<?php echo htmlspecialchars($chef_recipe['image_url'] ?? 'https://readdy.ai/api/search-image?query=generic%20food%20dish%20on%20rustic%20table%2C%20soft%20lighting%2C%20professional%20food%20photography&width=300&height=200&seq=17&orientation=landscape'); ?>" alt="<?php echo htmlspecialchars($chef_recipe['title']); ?>" class="w-full h-full object-cover object-top">
                            </div>
                            <div class="p-3">
                                <h3 class="font-medium text-sm mb-1"><?php echo htmlspecialchars($chef_recipe['title']); ?></h3>
                                <p class="text-xs text-gray-500"><?php echo htmlspecialchars($chef_recipe['prep_time'] ?? 'N/A'); ?> • <?php echo htmlspecialchars($chef_recipe['difficulty'] ?? 'N/A'); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-gray-500">No additional recipes from this chef.</p>
                <?php endif; ?>
            </div>
        </section>

        <?php include("include/footer.php"); ?>
    </main>
    <script id="tab-navigation">
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-btn');
            const tabContents = document.querySelectorAll('.tab-content');
            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const tabId = button.getAttribute('data-tab');
                    tabButtons.forEach(btn => {
                        btn.classList.remove('text-primary', 'border-b-2', 'border-primary');
                        btn.classList.add('text-gray-500');
                    });
                    tabContents.forEach(content => {
                        content.classList.remove('active');
                    });
                    button.classList.add('text-primary', 'border-b-2', 'border-primary');
                    button.classList.remove('text-gray-500');
                    document.getElementById(tabId).classList.add('active');
                });
            });
        });
    </script>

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