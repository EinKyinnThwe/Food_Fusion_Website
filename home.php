<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion - Home</title>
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

<body>
    <!-- Header -->
    <?php include("include/header.php"); ?>

    <!-- Hero Section -->
    <section class="hero-section w-full min-h-[650px] flex items-center bg-cover bg-center" style="background-image: url('https://readdy.ai/api/search-image?query=A%20minimalist%20modern%20kitchen%20interior%20with%20clean%20lines%20and%20natural%20materials%2C%20soft%20morning%20light%20streaming%20through%20large%20windows%2C%20creating%20a%20serene%20atmosphere.%20The%20scene%20features%20a%20marble%20countertop%20with%20carefully%20arranged%20culinary%20elements%2C%20fresh%20herbs%20in%20elegant%20pots%2C%20and%20high-end%20cooking%20equipment.%20The%20color%20palette%20is%20neutral%20with%20warm%20undertones%2C%20emphasizing%20a%20sophisticated%20and%20inviting%20ambiance&width=1920&height=1080&seq=12&orientation=landscape');">
        <div class="absolute inset-0 bg-gradient-to-r from-white via-white/75 to-transparent"></div>
        <div class="container mx-auto relative px-4 md:px-6">
            <div class="max-w-2xl justify-content ml-8">
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-charcoal mb-6 leading-tight">Bringing Culinary Creativity Into Every Home</h1>
                <p class="text-xl text-gray-700 mb-8">Discover recipes, learn techniques, and join a community of passionate food lovers.</p>
                <a href="register.php" class="bg-primary hover:bg-opacity-90 text-white font-medium py-3 px-8 !rounded-button whitespace-nowrap transition-all">Join Us</a>
            </div>
        </div>
    </section>

    <!-- Featured Recipe Feed -->
    <section class="pt-20 max-w-7xl mx-auto">
        <div class="container mx-auto px-4 md:px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Featured Recipes</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Explore our collection of trending recipes from around the world, curated for food enthusiasts like you.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                require_once 'include/config.php';
                try {
                    $stmt = $pdo->query("SELECT * FROM recipes WHERE is_featured = 1 LIMIT 6");
                    $recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($recipes as $recipe) {
                        $image_path = file_exists($recipe['image_url']) ? $recipe['image_url'] : 'Uploads/recipes/placeholder.jpg';
                        $badge = '';
                        if ($recipe['is_trending']) {
                            $badge = '<div class="absolute top-3 right-3 bg-primary text-white text-xs font-bold px-2 py-1 rounded">TRENDING</div>';
                        } elseif ($recipe['is_new']) {
                            $badge = '<div class="absolute top-3 right-3 bg-secondary text-white text-xs font-bold px-2 py-1 rounded">NEW</div>';
                        } elseif ($recipe['is_popular']) {
                            $badge = '<div class="absolute top-3 right-3 bg-golden text-white text-xs font-bold px-2 py-1 rounded">POPULAR</div>';
                        } elseif ($recipe['is_healthy']) {
                            $badge = '<div class="absolute top-3 right-3 bg-olive text-white text-xs font-bold px-2 py-1 rounded">HEALTHY</div>';
                        }
                        echo '
                        <div class="recipe-card bg-white rounded shadow-md overflow-hidden transition-all duration-300">
                            <div class="relative h-60">
                                <img src="' . htmlspecialchars($image_path) . '" alt="' . htmlspecialchars($recipe['title']) . '" class="w-full h-full object-cover object-center">
                                ' . $badge . '
                            </div>
                            <div class="p-5">
                                <h3 class="text-xl font-bold mb-2">' . htmlspecialchars($recipe['title']) . '</h3>
                                <p class="text-gray-600 mb-3 line-clamp-2">' . htmlspecialchars($recipe['description']) . '</p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center text-sm text-gray-500">
                                        <div class="w-5 h-5 flex items-center justify-center mr-1">
                                            <i class="ri-time-line"></i>
                                        </div>
                                        <span>' . htmlspecialchars($recipe['prep_time']) . '</span>
                                    </div>
                                    <div class="flex items-center text-sm text-gray-500">
                                        <div class="w-5 h-5 flex items-center justify-center mr-1">
                                            <i class="ri-bar-chart-line"></i>
                                        </div>
                                        <span>' . htmlspecialchars($recipe['difficulty']) . '</span>
                                    </div>
                                    <a href="view_recipe.php?recipe_id=' . $recipe['id'] . '" class="text-primary font-medium hover:underline whitespace-nowrap">View Recipe</a>
                                </div>
                            </div>
                        </div>';
                    }
                } catch (PDOException $e) {
                    echo '<p class="text-red-500 text-center">Error loading recipes: ' . htmlspecialchars($e->getMessage()) . '</p>';
                }
                ?>
            </div>
            <div class="text-center mt-12">
                <a href="recipes.php" class="bg-white border border-primary text-primary hover:bg-primary hover:text-white font-medium py-3 px-8 !rounded-button whitespace-nowrap transition-all">Load More Recipes</a>
            </div>
        </div>
    </section>

    <!-- Events Carousel Section -->
    <section class="py-16 bg-gray-50 max-w-7xl mx-auto">
        <div class="container mx-auto px-4 md:px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Upcoming Culinary Events</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Join our workshops, classes, and food festivals to enhance your cooking skills and connect with fellow food enthusiasts.</p>
            </div>
            <div class="relative">
                <div id="events-carousel" class="event-carousel flex overflow-x-auto scrollbar-hide snap-x snap-mandatory">
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date");
                        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($events as $index => $event) {
                            $image_path = file_exists($event['image_url']) ? $event['image_url'] : 'Uploads/events/placeholder.jpg';
                            echo '
                            <div class="event-slide min-w-full md:min-w-[50%] lg:min-w-[33.333%] p-3">
                                <div class="bg-white rounded shadow-md overflow-hidden h-full">
                                    <div class="h-48">
                                        <img src="' . htmlspecialchars($image_path) . '" alt="' . htmlspecialchars($event['title']) . '" class="w-full h-full object-cover object-center">
                                    </div>
                                    <div class="p-5">
                                        <div class="flex items-center text-sm text-primary font-medium mb-2">
                                            <div class="w-5 h-5 flex items-center justify-center mr-1">
                                                <i class="ri-calendar-line"></i>
                                            </div>
                                            <span>' . date('F j, Y', strtotime($event['event_date'])) . '</span>
                                        </div>
                                        <h3 class="text-xl font-bold mb-2">' . htmlspecialchars($event['title']) . '</h3>
                                        <p class="text-gray-600 mb-4">' . htmlspecialchars($event['description']) . '</p>
                                    </div>
                                </div>
                            </div>';
                        }
                    } catch (PDOException $e) {
                        echo '<p class="text-red-500 text-center">Error loading events: ' . htmlspecialchars($e->getMessage()) . '</p>';
                    }
                    ?>
                </div>
                <!-- Carousel Controls -->
                <button id="prev-slide" class="absolute top-1/2 left-2 transform -translate-y-1/2 bg-white p-2 rounded-full shadow-md z-10 hover:bg-gray-100">
                    <div class="w-6 h-6 flex items-center justify-center text-gray-700">
                        <i class="ri-arrow-left-s-line ri-lg"></i>
                    </div>
                </button>
                <button id="next-slide" class="absolute top-1/2 right-2 transform -translate-y-1/2 bg-white p-2 rounded-full shadow-md z-10 hover:bg-gray-100">
                    <div class="w-6 h-6 flex items-center justify-center text-gray-700">
                        <i class="ri-arrow-right-s-line ri-lg"></i>
                    </div>
                </button>
                <!-- Carousel Indicators -->
                <div class="flex justify-center mt-6 space-x-2">
                    <?php
                    foreach ($events as $index => $event) {
                        $activeClass = $index === 0 ? 'bg-primary' : 'bg-gray-300';
                        echo '<button class="w-3 h-3 rounded-full ' . $activeClass . '" data-slide="' . $index . '"></button>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Cookie Notification -->
    <div id="cookie-banner" class="fixed bottom-0 left-0 right-0 bg-white bg-opacity-95 shadow-md z-40 transform translate-y-full transition-transform duration-300">
        <div class="container mx-auto px-4 md:px-6 py-4">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="mb-4 md:mb-0 md:mr-8">
                    <p class="text-gray-700">We use cookies to enhance your experience on our website. By continuing to browse, you agree to our <a href="cookie.php" class="text-primary hover:underline">Cookie Policy</a>.</p>
                </div>
                <div class="flex space-x-3">
                    <button id="cookie-learn-more" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 font-medium py-2 px-4 !rounded-button whitespace-nowrap transition-all">Learn More</button>
                    <button id="cookie-accept" class="bg-primary hover:bg-opacity-90 text-white font-medium py-2 px-4 !rounded-button whitespace-nowrap transition-all">Accept All</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Script -->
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

    <!-- Events Carousel Script -->
    <script id="events-carousel-script">
        document.addEventListener('DOMContentLoaded', function() {
            const carousel = document.getElementById('events-carousel');
            const slides = carousel.querySelectorAll('.event-slide');
            const prevBtn = document.getElementById('prev-slide');
            const nextBtn = document.getElementById('next-slide');
            const indicators = document.querySelectorAll('[data-slide]');
            let currentSlide = 0;
            let slideWidth = slides[0] ? slides[0].clientWidth : 0;
            let autoplayInterval;

            if (slides.length > 0) {
                updateIndicators();
                startAutoplay();

                prevBtn.addEventListener('click', function() {
                    currentSlide = (currentSlide - 1 + slides.length) % slides.length;
                    scrollToSlide();
                    resetAutoplay();
                });

                nextBtn.addEventListener('click', function() {
                    currentSlide = (currentSlide + 1) % slides.length;
                    scrollToSlide();
                    resetAutoplay();
                });

                indicators.forEach(indicator => {
                    indicator.addEventListener('click', function() {
                        currentSlide = parseInt(this.dataset.slide);
                        scrollToSlide();
                        resetAutoplay();
                    });
                });

                carousel.addEventListener('mouseenter', function() {
                    clearInterval(autoplayInterval);
                });

                carousel.addEventListener('mouseleave', function() {
                    startAutoplay();
                });

                window.addEventListener('resize', function() {
                    slideWidth = slides[0].clientWidth;
                    scrollToSlide(false);
                });

                function scrollToSlide(smooth = true) {
                    const scrollOptions = {
                        left: currentSlide * slideWidth,
                        behavior: smooth ? 'smooth' : 'auto'
                    };
                    carousel.scrollTo(scrollOptions);
                    updateIndicators();
                }

                function updateIndicators() {
                    indicators.forEach((indicator, index) => {
                        if (index === currentSlide) {
                            indicator.classList.remove('bg-gray-300');
                            indicator.classList.add('bg-primary');
                        } else {
                            indicator.classList.remove('bg-primary');
                            indicator.classList.add('bg-gray-300');
                        }
                    });
                }

                function startAutoplay() {
                    autoplayInterval = setInterval(function() {
                        currentSlide = (currentSlide + 1) % slides.length;
                        scrollToSlide();
                    }, 5000);
                }

                function resetAutoplay() {
                    clearInterval(autoplayInterval);
                    startAutoplay();
                }
            }
        });
    </script>

    <!-- Cookie Banner Script -->
    <script id="cookie-banner-script">
        document.addEventListener('DOMContentLoaded', function() {
            const cookieBanner = document.getElementById('cookie-banner');
            const acceptButton = document.getElementById('cookie-accept');
            const learnMoreButton = document.getElementById('cookie-learn-more');

            function setCookie(name, value, days) {
                let expires = "";
                if (days) {
                    const date = new Date();
                    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                    expires = "; expires=" + date.toUTCString();
                }
                document.cookie = name + "=" + (value || "") + expires + "; path=/; SameSite=Lax";
            }

            function getCookie(name) {
                const nameEQ = name + "=";
                const ca = document.cookie.split(';');
                for (let i = 0; i < ca.length; i++) {
                    let c = ca[i];
                    while (c.charAt(0) === ' ') c = c.substring(1, c.length);
                    if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
                }
                return null;
            }

            if (!getCookie('cookiesAccepted')) {
                setTimeout(function() {
                    cookieBanner.style.transform = 'translateY(0)';
                }, 1000);
            } else {
                cookieBanner.style.display = 'none';
            }

            acceptButton.addEventListener('click', function() {
                setCookie('cookiesAccepted', 'true', 3);
                cookieBanner.style.transform = 'translateY(100%)';
                setTimeout(function() {
                    cookieBanner.style.display = 'none';
                }, 300);
            });

            learnMoreButton.addEventListener('click', function() {
                window.location.href = 'cookie.php';
            });
        });
    </script>

    <!-- Footer -->
    <?php include("include/footer.php"); ?>
</body>

</html>