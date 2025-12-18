<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion - Terms and Conditions</title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#E63946',
                        secondary: '#E5E5E5',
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
        .smooth-scroll {
            scroll-behavior: smooth;
        }

        .back-to-top {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s ease;
        }

        .back-to-top.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .nav-link {
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            color: #556B2F;
            text-decoration: underline;
        }

        .nav-link.active {
            color: #556B2F;
            font-weight: 600;
        }
    </style>
</head>

<body class="bg-secondary min-h-screen smooth-scroll">
    <?php
        include("include/header.php")
    ?>
    <div class="max-w-6xl mx-auto px-4 py-8 mt-24">
        <div class="flex flex-col lg:flex-row gap-8">
            <aside class="lg:w-64 lg:sticky lg:top-8 lg:self-start">
                <nav class="bg-white rounded-lg p-6 shadow-sm border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Table of Contents</h3>
                    <ul class="space-y-3">
                        <li><a href="#introduction" class="nav-link block text-gray-600 text-sm">1. Introduction</a></li>
                        <li><a href="#use-of-website" class="nav-link block text-gray-600 text-sm">2. Use of the Website</a></li>
                        <li><a href="#user-accounts" class="nav-link block text-gray-600 text-sm">3. User Accounts</a></li>
                        <li><a href="#intellectual-property" class="nav-link block text-gray-600 text-sm">4. Intellectual Property</a></li>
                        <li><a href="#limitation-liability" class="nav-link block text-gray-600 text-sm">5. Limitation of Liability</a></li>
                        <li><a href="#privacy-cookies" class="nav-link block text-gray-600 text-sm">6. Privacy and Cookies</a></li>
                        <li><a href="#modifications" class="nav-link block text-gray-600 text-sm">7. Modifications</a></li>
                        <li><a href="#contact" class="nav-link block text-gray-600 text-sm">8. Contact Information</a></li>
                    </ul>
                </nav>
            </aside>

            <main class="flex-1 max-w-4xl">
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-8 lg:p-12">
                    <header class="text-center mb-12">
                        <div class="mb-6">
                            <span class="font-['Pacifico'] text-2xl text-primary">FoodFusion</span>
                        </div>
                        <h1 class="text-4xl font-bold text-primary mb-4">Terms and Conditions</h1>
                        <p class="text-gray-600 text-lg">Please read these terms carefully before using our website.</p>
                        <div class="w-24 h-1 bg-primary mx-auto mt-6 rounded-full"></div>
                    </header>

                    <div class="prose prose-lg max-w-none">
                        <section id="introduction" class="mb-12">
                            <h2 class="text-2xl font-semibold text-primary mb-6">1. Introduction</h2>
                            <p class="text-gray-700 leading-relaxed mb-4">
                                Welcome to FoodFusion, a premier online platform dedicated to bringing together food enthusiasts, recipes, and culinary experiences. These Terms and Conditions govern your use of our website and services.
                            </p>
                            <p class="text-gray-700 leading-relaxed">
                                By accessing or using FoodFusion, you agree to be bound by these terms and conditions. If you do not agree with any part of these terms, please do not use our website.
                            </p>
                        </section>

                        <section id="use-of-website" class="mb-12">
                            <h2 class="text-2xl font-semibold text-primary mb-6">2. Use of the Website</h2>
                            <p class="text-gray-700 leading-relaxed mb-4">
                                You may use our website for lawful purposes only and in accordance with these Terms and Conditions. You agree not to use the website in any way that could damage, disable, or impair our services.
                            </p>
                            <p class="text-gray-700 leading-relaxed">
                                Prohibited activities include but are not limited to: posting offensive content, attempting to gain unauthorized access, or interfering with other users' experience on our platform.
                            </p>
                        </section>

                        <section id="user-accounts" class="mb-12">
                            <h2 class="text-2xl font-semibold text-primary mb-6">3. User Accounts</h2>
                            <p class="text-gray-700 leading-relaxed mb-4">
                                To access certain features of FoodFusion, you may need to create an account. You are responsible for maintaining the confidentiality of your account information and password.
                            </p>
                            <p class="text-gray-700 leading-relaxed">
                                You agree to provide accurate and complete information when creating your account and to update this information as necessary to keep it current and accurate.
                            </p>
                        </section>

                        <section id="intellectual-property" class="mb-12">
                            <h2 class="text-2xl font-semibold text-primary mb-6">4. Intellectual Property</h2>
                            <p class="text-gray-700 leading-relaxed mb-4">
                                All content on FoodFusion, including text, images, recipes, logos, and software, is protected by copyright and other intellectual property laws. This content is owned by FoodFusion or our licensors.
                            </p>
                            <p class="text-gray-700 leading-relaxed">
                                You may not reproduce, distribute, modify, or create derivative works from our content without explicit written permission from FoodFusion.
                            </p>
                        </section>

                        <section id="limitation-liability" class="mb-12">
                            <h2 class="text-2xl font-semibent text-primary mb-6">5. Limitation of Liability</h2>
                            <p class="text-gray-700 leading-relaxed mb-4">
                                FoodFusion provides its services on an "as is" and "as available" basis. We make no warranties or representations about the accuracy or completeness of the content on our website.
                            </p>
                            <p class="text-gray-700 leading-relaxed">
                                To the fullest extent permitted by law, FoodFusion shall not be liable for any indirect, incidental, special, or consequential damages arising from your use of our website or services.
                            </p>
                        </section>

                        <section id="privacy-cookies" class="mb-12">
                            <h2 class="text-2xl font-semibold text-primary mb-6">6. Privacy and Cookies</h2>
                            <p class="text-gray-700 leading-relaxed mb-4">
                                Your privacy is important to us. Our Privacy Policy explains how we collect, use, and protect your personal information when you use FoodFusion.
                            </p>
                            <p class="text-gray-700 leading-relaxed">
                                We use cookies and similar technologies to enhance your browsing experience, analyze website traffic, and personalize content. By using our website, you consent to our use of cookies.
                            </p>
                        </section>

                        <section id="modifications" class="mb-12">
                            <h2 class="text-2xl font-semibold text-primary mb-6">7. Modifications</h2>
                            <p class="text-gray-700 leading-relaxed mb-4">
                                FoodFusion reserves the right to modify these Terms and Conditions at any time. We will notify users of significant changes through our website or email.
                            </p>
                            <p class="text-gray-700 leading-relaxed">
                                Your continued use of our website after any modifications constitutes acceptance of the updated Terms and Conditions.
                            </p>
                        </section>

                        <section id="contact" class="mb-8">
                            <h2 class="text-2xl font-semibold text-primary mb-6">8. Contact Information</h2>
                            <p class="text-gray-700 leading-relaxed mb-4">
                                If you have any questions about these Terms and Conditions, please contact us through the following channels:
                            </p>
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <p class="text-gray-700 mb-2"><strong>Email:</strong> foodfusion@gmail.com</p>
                                <p class="text-gray-700 mb-2"><strong>Phone:</strong> +95 - 256 155 225</p>
                                <p class="text-gray-700"><strong>Address:</strong> No. 123, Inya Road, Shwe Taung Kyar Ward, Bahan Township, Yangon, Myanmar</p>
                            </div>
                        </section>

                        <div class="border-t border-gray-200 pt-8 mt-12">
                            <p class="text-sm text-gray-500 text-center">
                                Last updated: January 13, 2025
                            </p>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <?php
        include("include/footer.php")
    ?>

    <button id="backToTop" class="back-to-top fixed bottom-8 right-8 bg-primary text-white w-12 h-12 rounded-full shadow-lg hover:bg-primary/90 transition-colors duration-200 flex items-center justify-center z-50">
        <i class="ri-arrow-up-line text-lg"></i>
    </button>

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

    <script id="navigation-scroll">
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            const sections = document.querySelectorAll('section[id]');

            function updateActiveLink() {
                let current = '';
                sections.forEach(section => {
                    const sectionTop = section.offsetTop - 100;
                    if (window.scrollY >= sectionTop) {
                        current = section.getAttribute('id');
                    }
                });

                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === '#' + current) {
                        link.classList.add('active');
                    }
                });
            }

            window.addEventListener('scroll', updateActiveLink);
            updateActiveLink();
        });
    </script>

    <script id="back-to-top">
        document.addEventListener('DOMContentLoaded', function() {
            const backToTopButton = document.getElementById('backToTop');

            function toggleBackToTop() {
                if (window.scrollY > 300) {
                    backToTopButton.classList.add('visible');
                } else {
                    backToTopButton.classList.remove('visible');
                }
            }

            window.addEventListener('scroll', toggleBackToTop);

            backToTopButton.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>

</html>