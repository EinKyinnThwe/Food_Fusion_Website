<?php
session_start();
require_once 'include/config.php';

// Initialize variables
$search = trim($_GET['search'] ?? '');
$difficulty = $_GET['difficulty'] ?? '';
$prep_time = $_GET['prep_time'] ?? '';
$calories_min = $_GET['calories_min'] ?? '';
$calories_max = $_GET['calories_max'] ?? '';
$cuisine = $_GET['cuisine'] ?? '';
$dietary = isset($_GET['dietary']) ? (is_array($_GET['dietary']) ? $_GET['dietary'] : [$_GET['dietary']]) : [];
$is_featured = isset($_GET['is_featured']) && $_GET['is_featured'] === '1' ? 1 : 0;
$is_trending = isset($_GET['is_trending']) && $_GET['is_trending'] === '1' ? 1 : 0;
$is_new = isset($_GET['is_new']) && $_GET['is_new'] === '1' ? 1 : 0;
$is_popular = isset($_GET['is_popular']) && $_GET['is_popular'] === '1' ? 1 : 0;
$is_healthy = isset($_GET['is_healthy']) && $_GET['is_healthy'] === '1' ? 1 : 0;
$sort_by = $_GET['sort_by'] ?? 'created_at';

// Function to parse prep_time to minutes
function parsePrepTime($time) {
    if (strpos($time, 'hrs') !== false) {
        $hours = (int)str_replace(' hrs', '', $time);
        return $hours * 60;
    } elseif (strpos($time, 'mins') !== false) {
        return (int)str_replace(' mins', '', $time);
    }
    return 0; // Default if format is unrecognized
}

// Build SQL query
$sql = "SELECT * FROM recipes WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND (title LIKE ? OR description LIKE ?)";
    $search_param = "%$search%";
    $params = [$search_param, $search_param];
}

if ($difficulty) {
    $sql .= " AND difficulty = ?";
    $params[] = $difficulty;
}

if ($prep_time) {
    $prep_time_minutes = [
        '15' => 15,
        '30' => 30,
        '60' => 60,
        '120' => 60 // 120 represents "Over 1 hour", using 60 as the threshold
    ];
    $threshold = $prep_time_minutes[$prep_time] ?? 0;
    if ($prep_time === '15' || $prep_time === '30' || $prep_time === '60') {
        $sql .= " AND CAST(REPLACE(REPLACE(prep_time, ' mins', ''), ' hrs', '') AS UNSIGNED) <= ?";
        $params[] = $threshold;
    } elseif ($prep_time === '120') {
        $sql .= " AND CAST(REPLACE(REPLACE(prep_time, ' mins', ''), ' hrs', '') AS UNSIGNED) > ?";
        $params[] = $threshold; // > 60 minutes for "Over 1 hour"
    }
}

if ($calories_min || $calories_max) {
    $sql .= " AND (calories BETWEEN ? AND ? OR calories IS NULL)";
    $params[] = $calories_min ?: 0;
    $params[] = $calories_max ?: 9999;
}

if ($cuisine) {
    $sql .= " AND cuisine = ?";
    $params[] = $cuisine;
}

if (!empty($dietary)) {
    $dietary_conditions = [];
    foreach ($dietary as $diet) {
        $dietary_conditions[] = "dietary LIKE ?";
        $params[] = "%$diet%";
    }
    $sql .= " AND (" . implode(' OR ', $dietary_conditions) . ")";
}

if ($is_featured) {
    $sql .= " AND is_featured = ?";
    $params[] = 1;
}
if ($is_trending) {
    $sql .= " AND is_trending = ?";
    $params[] = 1;
}
if ($is_new) {
    $sql .= " AND is_new = ?";
    $params[] = 1;
}
if ($is_popular) {
    $sql .= " AND is_popular = ?";
    $params[] = 1;
}
if ($is_healthy) {
    $sql .= " AND is_healthy = ?";
    $params[] = 1;
}

// Sorting
$sort_columns = [
    'created_at' => 'created_at DESC',
    'popularity' => 'is_popular DESC',
    'prep_time' => 'CAST(REPLACE(REPLACE(prep_time, " mins", ""), " hrs", "") AS UNSIGNED) ASC',
    'calories' => 'calories ASC'
];
$sort = $sort_columns[$sort_by] ?? 'created_at DESC';
$sql .= " ORDER BY $sort";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $recipes = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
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
    <style>
        :where([class^="ri-"])::before {
            content: "\f3c2";
        }

        .logo {
            font-family: 'Pacifico', serif;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            color: #333333;
            background-color: #FAFAFA;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
        }

        .recipe-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .recipe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        input[type="search"]::-webkit-search-decoration,
        input[type="search"]::-webkit-search-cancel-button,
        input[type="search"]::-webkit-search-results-button,
        input[type="search"]::-webkit-search-results-decoration {
            display: none;
        }

        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .custom-checkbox {
            position: relative;
            cursor: pointer;
        }

        .custom-checkbox input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
        }

        .checkmark {
            position: relative;
            height: 20px;
            width: 20px;
            background-color: #fff;
            border: 2px solid #e2e8f0;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .custom-checkbox input:checked~.checkmark {
            background-color: #8A9A5B;
            border-color: #8A9A5B;
        }

        .checkmark:after {
            content: "";
            position: absolute;
            display: none;
            left: 6px;
            top: 2px;
            width: 5px;
            height: 10px;
            border: solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        .custom-checkbox input:checked~.checkmark:after {
            display: block;
        }

        .difficulty-badge {
            font-size: 12px;
            padding: 2px 8px;
            border-radius: 12px;
        }

        .difficulty-easy {
            background-color: #E6F4EA;
            color: #34A853;
        }

        .difficulty-medium {
            background-color: #FEF7E0;
            color: #FBBC04;
        }

        .difficulty-hard {
            background-color: #FCE8E6;
            color: #EA4335;
        }

        .custom-switch {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
        }

        .custom-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .switch-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #e2e8f0;
            transition: .4s;
            border-radius: 24px;
        }

        .switch-slider:before {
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

        input:checked+.switch-slider {
            background-color: #8A9A5B;
        }

        input:checked+.switch-slider:before {
            transform: translateX(20px);
        }

        .custom-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23666666'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 1em;
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php include 'include/header.php'; ?>

    <header class="py-24 mt-12 pb-6">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-primary mb-4">Explore Recipes from Around the World</h1>
            <p class="text-gray-600 max-w-2xl mx-auto mb-8">Discover delicious meals tailored to your taste preferences.</p>
        </div>
    </header>

    <main class="container mx-auto px-4 py-6">
        <div class="max-w-3xl mx-auto mb-6">
            <form action="recipes.php" method="GET" class="relative">
                <input type="search" name="search" placeholder="Search by name or description..." value="<?php echo htmlspecialchars($search); ?>" class="w-full pl-12 pr-4 py-4 bg-white border-none rounded shadow-md focus:outline-none focus:ring-2 focus:ring-primary/30 text-gray-700">
                <div class="absolute left-4 top-1/2 transform -translate-y-1/2 w-6 h-6 flex items-center justify-center text-gray-400">
                    <i class="ri-search-line ri-lg"></i>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 mb-12 max-w-7xl mx-auto">
            <form id="filter-form" action="recipes.php" method="GET">
                <div class="flex flex-col md:flex-row md:items-center justify-between mb-6">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-4 md:mb-0">Filter Recipes</h2>
                    <a href="recipes.php" class="text-primary hover:text-primary/80 font-medium flex items-center rounded-button whitespace-nowrap">
                        <i class="ri-refresh-line mr-2"></i> Clear All Filters
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Difficulty</label>
                        <select name="difficulty" class="custom-select w-full p-3 bg-gray-50 border border-gray-200 rounded focus:outline-none focus:ring-2 focus:ring-primary/30 text-gray-700 pr-8">
                            <option value="">Any Difficulty</option>
                            <option value="Easy" <?php echo $difficulty === 'Easy' ? 'selected' : ''; ?>>Easy</option>
                            <option value="Medium" <?php echo $difficulty === 'Medium' ? 'selected' : ''; ?>>Medium</option>
                            <option value="Advanced" <?php echo $difficulty === 'Advanced' ? 'selected' : ''; ?>>Advanced</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Prep Time</label>
                        <select name="prep_time" class="custom-select w-full p-3 bg-gray-50 border border-gray-200 rounded focus:outline-none focus:ring-2 focus:ring-primary/30 text-gray-700 pr-8">
                            <option value="">Any Time</option>
                            <option value="15" <?php echo $prep_time === '15' ? 'selected' : ''; ?>>Under 15 minutes</option>
                            <option value="30" <?php echo $prep_time === '30' ? 'selected' : ''; ?>>Under 30 minutes</option>
                            <option value="60" <?php echo $prep_time === '60' ? 'selected' : ''; ?>>Under 1 hour</option>
                            <option value="120" <?php echo $prep_time === '120' ? 'selected' : ''; ?>>Over 1 hour</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Cuisine</label>
                        <select name="cuisine" class="custom-select w-full p-3 bg-gray-50 border border-gray-200 rounded focus:outline-none focus:ring-2 focus:ring-primary/30 text-gray-700 pr-8">
                            <option value="">All Cuisines</option>
                            <option value="Italian" <?php echo $cuisine === 'Italian' ? 'selected' : ''; ?>>Italian</option>
                            <option value="Thai" <?php echo $cuisine === 'Thai' ? 'selected' : ''; ?>>Thai</option>
                            <option value="French" <?php echo $cuisine === 'French' ? 'selected' : ''; ?>>French</option>
                            <option value="Mediterranean" <?php echo $cuisine === 'Mediterranean' ? 'selected' : ''; ?>>Mediterranean</option>
                            <option value="Asian" <?php echo $cuisine === 'Asian' ? 'selected' : ''; ?>>Asian</option>
                            <option value="Korean" <?php echo $cuisine === 'Korean' ? 'selected' : ''; ?>>Korean</option>
                            <option value="Indian" <?php echo $cuisine === 'Indian' ? 'selected' : ''; ?>>Indian</option>
                            <option value="European" <?php echo $cuisine === 'European' ? 'selected' : ''; ?>>European</option>
                        </select>
                    </div>
                </div>
                <div class="mt-6 pt-6 border-t border-gray-100">
                    <h3 class="text-gray-700 font-medium mb-4">Calories</h3>
                    <div class="flex gap-4">
                        <input type="number" name="calories_min" placeholder="Min" value="<?php echo htmlspecialchars($calories_min); ?>" class="w-1/2 p-3 bg-gray-50 border border-gray-200 rounded focus:outline-none focus:ring-2 focus:ring-primary/30 text-gray-700">
                        <input type="number" name="calories_max" placeholder="Max" value="<?php echo htmlspecialchars($calories_max); ?>" class="w-1/2 p-3 bg-gray-50 border border-gray-200 rounded focus:outline-none focus:ring-2 focus:ring-primary/30 text-gray-700">
                    </div>
                </div>
                <div class="mt-6 pt-6 border-t border-gray-100">
                    <h3 class="text-gray-700 font-medium mb-4">Dietary Preferences</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <?php
                        $dietary_options = ['Vegetarian', 'Vegan', 'Gluten-Free', 'Dairy-Free', 'Nut-Free'];
                        foreach ($dietary_options as $option) {
                            $checked = in_array($option, $dietary) ? 'checked' : '';
                            echo "
                            <label class=\"custom-checkbox flex items-center\">
                                <input type=\"checkbox\" name=\"dietary[]\" value=\"$option\" $checked class=\"sr-only\">
                                <span class=\"checkmark mr-3\"></span>
                                <span>$option</span>
                            </label>";
                        }
                        ?>
                    </div>
                </div>
                <div class="mt-6 pt-6 border-t border-gray-100 flex justify-end">
                    <button type="submit" class="bg-primary hover:bg-primary/90 text-white px-6 py-2.5 rounded-button transition-colors whitespace-nowrap">Apply Filters</button>
                </div>
                <input type="hidden" name="sort_by" value="<?php echo htmlspecialchars($sort_by); ?>">
            </form>
        </div>

        <div class="flex flex-wrap gap-2 mb-8 max-w-7xl mx-auto">
            <?php
            $active_filters = [];
            if ($difficulty) $active_filters[] = ['type' => 'Difficulty', 'value' => $difficulty];
            if ($prep_time) $active_filters[] = ['type' => 'Time', 'value' => $prep_time === '15' ? 'Under 15 minutes' : ($prep_time === '30' ? 'Under 30 minutes' : ($prep_time === '60' ? 'Under 1 hour' : 'Over 1 hour'))];
            if ($calories_min || $calories_max) $active_filters[] = ['type' => 'Calories', 'value' => ($calories_min ? "≥$calories_min" : '') . ($calories_max ? "≤$calories_max" : '')];
            if ($cuisine) $active_filters[] = ['type' => 'Cuisine', 'value' => $cuisine];
            if (!empty($dietary)) foreach ($dietary as $diet) $active_filters[] = ['type' => 'Dietary', 'value' => $diet];
            if ($is_featured) $active_filters[] = ['type' => 'Tag', 'value' => 'Featured'];
            if ($is_trending) $active_filters[] = ['type' => 'Tag', 'value' => 'Trending'];
            if ($is_new) $active_filters[] = ['type' => 'Tag', 'value' => 'New'];
            if ($is_popular) $active_filters[] = ['type' => 'Tag', 'value' => 'Popular'];
            if ($is_healthy) $active_filters[] = ['type' => 'Tag', 'value' => 'Healthy'];

            foreach ($active_filters as $filter) {
                $query = $_GET;
                if ($filter['type'] === 'Difficulty') unset($query['difficulty']);
                elseif ($filter['type'] === 'Time') unset($query['prep_time']);
                elseif ($filter['type'] === 'Calories') {
                    unset($query['calories_min']);
                    unset($query['calories_max']);
                } elseif ($filter['type'] === 'Cuisine') unset($query['cuisine']);
                elseif ($filter['type'] === 'Dietary') {
                    $key = array_search($filter['value'], $query['dietary'] ?? []);
                    if ($key !== false) unset($query['dietary'][$key]);
                    if (empty($query['dietary'])) unset($query['dietary']);
                } else {
                    $key = str_replace(' ', '_', strtolower($filter['value']));
                    unset($query[$key]);
                }
                echo "<div class=\"bg-primary/10 text-primary px-4 py-2 rounded-full flex items-center\">
                    <span>{$filter['value']}</span>
                    <a href=\"recipes.php?" . http_build_query($query) . "\" class=\"ml-2 w-5 h-5 flex items-center justify-center\">
                        <i class=\"ri-close-line\"></i>
                    </a>
                </div>";
            }
            ?>
        </div>

        <div class="flex justify-between items-center mb-8 max-w-7xl mx-auto">
            <h2 id="results-count" class="text-2xl font-semibold text-gray-800"><?php echo count($recipes) . ' Recipes Found'; ?></h2>
            <div class="flex items-center">
                <span class="text-gray-600 mr-2">Sort by:</span>
                <select name="sort_by" form="filter-form" class="custom-select bg-white border border-gray-200 rounded p-2 focus:outline-none focus:ring-2 focus:ring-primary/30 text-gray-700 pr-8" onchange="this.form.submit()">
                    <option value="created_at" <?php echo $sort_by === 'created_at' ? 'selected' : ''; ?>>Newest</option>
                    <option value="popularity" <?php echo $sort_by === 'popularity' ? 'selected' : ''; ?>>Popularity</option>
                    <option value="prep_time" <?php echo $sort_by === 'prep_time' ? 'selected' : ''; ?>>Prep Time</option>
                    <option value="calories" <?php echo $sort_by === 'calories' ? 'selected' : ''; ?>>Calories</option>
                </select>
            </div>
        </div>

        <div id="recipe-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 mb-8 gap-8 max-w-7xl mx-auto">
            <?php if (isset($error)): ?>
                <div class="col-span-full py-16 text-center">
                    <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center rounded-full bg-primary/10">
                        <i class="ri-error-warning-line ri-xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Error</h3>
                    <p class="text-gray-600"><?php echo htmlspecialchars($error); ?></p>
                </div>
            <?php elseif (empty($recipes)): ?>
                <div class="col-span-full py-16 text-center">
                    <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center rounded-full bg-primary/10">
                        <i class="ri-search-line ri-xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">No recipes found</h3>
                    <p class="text-gray-600 mb-6">Try adjusting your filters or search.</p>
                    <ul class="text-gray-600 space-y-2">
                        <li>• Remove some filters</li>
                        <li>• Broaden your prep time or calorie range</li>
                    </ul>
                </div>
            <?php else: ?>
                <?php foreach ($recipes as $recipe): ?>
                    <div class="recipe-card bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="relative h-56">
                            <img src="<?php echo htmlspecialchars($recipe['image_url']); ?>" alt="<?php echo htmlspecialchars($recipe['title']); ?>" class="w-full h-full object-cover object-top">
                            <div class="absolute top-4 right-4">
                                <span class="difficulty-badge difficulty-<?php echo strtolower(str_replace('Advanced', 'hard', $recipe['difficulty'])); ?>">
                                    <?php echo htmlspecialchars($recipe['difficulty']); ?>
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center text-gray-500 text-sm mb-2">
                                <div class="flex items-center mr-4">
                                    <i class="ri-time-line mr-1"></i>
                                    <span><?php echo htmlspecialchars($recipe['prep_time']); ?></span>
                                </div>
                                <div class="flex items-center">
                                    <i class="ri-fire-line mr-1"></i>
                                    <span><?php echo $recipe['calories'] ? htmlspecialchars($recipe['calories']) . ' cal' : 'N/A'; ?></span>
                                </div>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-800 mb-2"><?php echo htmlspecialchars($recipe['title']); ?></h3>
                            <p class="text-gray-600 mb-4 line-clamp-2"><?php echo htmlspecialchars($recipe['description']); ?></p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <span class="bg-primary/10 text-primary text-xs px-2 py-1 rounded-full mr-2"><?php echo htmlspecialchars($recipe['cuisine'] ?: 'Uncategorized'); ?></span>
                                    <?php
                                    $diet_tags = array_filter(explode(',', $recipe['dietary']));
                                    foreach ($diet_tags as $index => $tag) {
                                        echo "<span class=\"bg-primary/10 text-primary text-xs px-2 py-1 rounded-full mr-2\">" . htmlspecialchars($tag) . "</span>";
                                        if ($index >= 1) break; // Limit to 1 tag for now
                                    }
                                    ?>
                                </div>
                                <a href="view_recipe.php?recipe_id=<?php echo $recipe['id']; ?>" class="text-primary hover:text-primary/80 font-medium rounded-button whitespace-nowrap">View Recipe</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'include/footer.php'; ?>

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