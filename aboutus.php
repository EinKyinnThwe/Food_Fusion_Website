<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion - About Us</title>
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

<body class="bg-white">

    <?php
    include("include/header.php")
    ?>

    <section class="pt-32 pb-20 px-6 md:px-12 bg-gray-50">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-16">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 leading-tight mb-6">About FoodFusion</h1>
                <p class="text-md text-gray-600 max-w-3xl mx-auto leading-relaxed">At Nourish, we believe that healthy eating should be simple, delicious, and personalized. Our mission is to help you achieve your wellness goals through expertly crafted meal plans and nutritional guidance tailored to your unique needs.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mt-20">
                <div class="space-y-8">
                    <h2 class="text-3xl font-bold text-gray-800">Our Vision</h2>
                    <p class="text-gray-600 text-md leading-relaxed">We envision a world where everyone has access to personalized nutrition that supports their health goals and lifestyle. Through our carefully curated meal plans, expert guidance, and supportive community, we're making healthy eating accessible, enjoyable, and sustainable for all.</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <img src="uploads/about2.jpg" alt="Meal preparation" class="w-full h-full object-cover !rounded-lg">
                    <img src="uploads/about1.jpg" alt="Healthy meal" class="w-full h-full object-cover !rounded-lg">
                </div>
            </div>
        </div>
    </section>

    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-primary mb-6">Our Story</h2>
                    <div class="space-y-6 text-gray-600 leading-relaxed">
                        <p>Founded in 2020, FoodFusion emerged from a simple yet powerful idea: that cooking is not just about nourishment, but about connection, creativity, and community. We believe that every kitchen tells a story, and every meal shared creates memories that last a lifetime.</p>
                        <p>Our platform brings together passionate home cooks, professional chefs, and food enthusiasts from around the globe. We're more than just recipes - we're a vibrant community where culinary traditions meet modern innovation, where beginners find inspiration, and experienced cooks discover new horizons.</p>
                        <p>At FoodFusion, we're committed to making cooking accessible, enjoyable, and sustainable. We celebrate diversity in cuisine, promote mindful eating, and encourage experimentation in the kitchen. Join us in our mission to transform everyday cooking into extraordinary experiences.</p>
                    </div>
                </div>
               <div>
                    <div class="relative">
                        <div class="absolute inset-0 border-2 border-primary !rounded-lg transform translate-x-4 translate-y-4"></div>
                        <img src="uploads/our story.png" alt="Nourish founders preparing meals" class="relative z-10 w-full h-[500px] object-cover !rounded-lg shadow-xl">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-primary text-center mb-12">Our Philosophy</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-16 h-16 flex items-center justify-center text-secondary mb-6 mx-auto">
                        <i class="ri-heart-line text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 text-center mb-4">Cook with Passion</h3>
                    <p class="text-gray-600 text-center">We believe that the best dishes are made with love and passion. Every ingredient, every technique, and every recipe has a story to tell.</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-16 h-16 flex items-center justify-center text-secondary mb-6 mx-auto">
                        <i class="ri-share-line text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 text-center mb-4">Share with Love</h3>
                    <p class="text-gray-600 text-center">Food brings people together. We encourage sharing not just recipes, but also the joy, memories, and traditions that come with them.</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-16 h-16 flex items-center justify-center text-secondary mb-6 mx-auto">
                        <i class="ri-seedling-line text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 text-center mb-4">Learn and Grow Together</h3>
                    <p class="text-gray-600 text-center">Our community is built on continuous learning. Whether you're a beginner or an expert, there's always something new to discover.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-primary text-center mb-12">Meet the Team</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                    <div class="relative w-40 h-40 mx-auto mb-6">
                        <img src="https://readdy.ai/api/search-image?query=Professional%20headshot%20of%20a%20confident%20female%20chef%20in%20her%20early%2030s%20with%20a%20warm%20smile%2C%20wearing%20a%20modern%20white%20chefs%20coat.%20Natural%20lighting%2C%20clean%20background%2C%20professional%20appearance.&width=300&height=300&seq=3&orientation=squarish" alt="Isabella Thompson" class="w-full h-full object-cover rounded-full">
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 text-center mb-2">Isabella Thompson</h3>
                    <p class="text-secondary text-center mb-4">Executive Chef & Founder</p>
                    <p class="text-gray-600 text-center mb-4">With 15 years of culinary experience, Isabella brings her passion for innovative cooking and sustainable food practices to FoodFusion.</p>
                    <div class="flex justify-center space-x-4">
                        <a href="#" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-primary">
                            <i class="ri-instagram-line"></i>
                        </a>
                        <a href="#" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-primary">
                            <i class="ri-twitter-line"></i>
                        </a>
                        <a href="#" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-primary">
                            <i class="ri-linkedin-line"></i>
                        </a>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                    <div class="relative w-40 h-40 mx-auto mb-6">
                        <img src="https://readdy.ai/api/search-image?query=Professional%20headshot%20of%20a%20male%20food%20photographer%20in%20his%20mid-30s%20with%20a%20friendly%20expression%2C%20wearing%20casual%20professional%20attire.%20Natural%20lighting%2C%20clean%20background%2C%20creative%20yet%20professional%20appearance.&width=300&height=300&seq=4&orientation=squarish" alt="Marcus Chen" class="w-full h-full object-cover rounded-full">
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 text-center mb-2">Marcus Chen</h3>
                    <p class="text-secondary text-center mb-4">Creative Director</p>
                    <p class="text-gray-600 text-center mb-4">Marcus leads our creative team, bringing food stories to life through stunning photography and compelling visual narratives.</p>
                    <div class="flex justify-center space-x-4">
                        <a href="#" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-primary">
                            <i class="ri-instagram-line"></i>
                        </a>
                        <a href="#" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-primary">
                            <i class="ri-twitter-line"></i>
                        </a>
                        <a href="#" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-primary">
                            <i class="ri-linkedin-line"></i>
                        </a>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                    <div class="relative w-40 h-40 mx-auto mb-6">
                        <img src="https://readdy.ai/api/search-image?query=Professional%20headshot%20of%20a%20female%20culinary%20expert%20in%20her%20late%2020s%20with%20a%20bright%20smile%2C%20wearing%20business%20casual%20attire.%20Natural%20lighting%2C%20clean%20background%2C%20approachable%20yet%20professional%20appearance.&width=300&height=300&seq=5&orientation=squarish" alt="Sophie Martinez" class="w-full h-full object-cover rounded-full">
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 text-center mb-2">Sophie Martinez</h3>
                    <p class="text-secondary text-center mb-4">Recipe Curator</p>
                    <p class="text-gray-600 text-center mb-4">Sophie's expertise in global cuisines and recipe development helps bring authentic flavors to our community.</p>
                    <div class="flex justify-center space-x-4">
                        <a href="#" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-primary">
                            <i class="ri-instagram-line"></i>
                        </a>
                        <a href="#" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-primary">
                            <i class="ri-twitter-line"></i>
                        </a>
                        <a href="#" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-primary">
                            <i class="ri-linkedin-line"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
        include("include/footer.php");
    ?>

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