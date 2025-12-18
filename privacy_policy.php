<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - FoodFusion</title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <link rel="stylesheet" href="styles.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#E63946',
                        secondary: '#FED7AA'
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
    <style>
        :where([class^="ri-"])::before {
            content: "\f3c2";
        }
        html {
            scroll-behavior: smooth;
        }
        body {
            background-color: #F9F7F4;
            color: #333333;
        }
    </style>
</head>
<body>
    <?php
        include("include/header.php");
    ?>
    <main class="min-h-screen mt-16">
        <div class="max-w-4xl mx-auto px-6 py-12">
            <div class="text-center mb-12">
                <h1 class="text-5xl font-bold text-gray-900 mb-4">Privacy Policy</h1>
                <p class="text-sm text-gray-600 mb-6">Last Updated: December 15, 2024</p>
                <p class="text-lg text-gray-700 max-w-2xl mx-auto leading-relaxed">
                    This policy explains how we collect, use, and protect your personal data when you use FoodFusion's services.
                </p>
            </div>

            <div class="bg-gray-50 rounded-lg p-6 mb-12 sticky top-20 z-40">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Navigation</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <a href="#information-collect" class="text-sm text-primary hover:underline">Information We Collect</a>
                    <a href="#how-we-use" class="text-sm text-primary hover:underline">How We Use Info</a>
                    <a href="#data-protection" class="text-sm text-primary hover:underline">Data Protection</a>
                    <a href="#third-party" class="text-sm text-primary hover:underline">Third-Party Sharing</a>
                    <a href="#cookies" class="text-sm text-primary hover:underline">Cookies & Tracking</a>
                    <a href="#your-rights" class="text-sm text-primary hover:underline">Your Rights</a>
                    <a href="#policy-changes" class="text-sm text-primary hover:underline">Policy Changes</a>
                    <a href="#contact" class="text-sm text-primary hover:underline">Contact Us</a>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-8 space-y-12">
                <section id="information-collect">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">What Information We Collect</h2>
                    <div class="prose prose-lg max-w-none">
                        <p class="text-gray-700 leading-relaxed mb-4">
                            We collect information you provide directly to us, such as when you create an account, place an order, or contact our customer service team. This includes your name, email address, phone number, delivery address, and payment information.
                        </p>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            We also automatically collect certain information about your device and how you interact with our services, including your IP address, browser type, operating system, and usage patterns.
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            Location data may be collected when you use our mobile app or website to provide accurate delivery services and restaurant recommendations in your area.
                        </p>
                    </div>
                </section>

                <div class="border-t border-gray-200"></div>
                <section id="how-we-use">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">How We Use Your Information</h2>
                    <div class="prose prose-lg max-w-none">
                        <p class="text-gray-700 leading-relaxed mb-4">
                            We use your personal information to provide, maintain, and improve our food delivery services, process your orders, and communicate with you about your account and orders.
                        </p>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            Your information helps us personalize your experience, recommend restaurants and dishes you might enjoy, and send you promotional offers and updates about our services.
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            We may also use your data for analytics purposes to understand user behavior, improve our platform performance, and develop new features and services.
                        </p>
                    </div>
                </section>

                <div class="border-t border-gray-200"></div>
                <section id="data-protection">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Data Protection and Security</h2>
                    <div class="prose prose-lg max-w-none">
                        <p class="text-gray-700 leading-relaxed mb-4">
                            We implement industry-standard security measures to protect your personal information, including encryption, secure servers, and regular security audits to prevent unauthorized access, disclosure, or misuse.
                        </p>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            Payment information is processed through secure, PCI-compliant payment processors, and we never store your complete credit card details on our servers.
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            Despite our security measures, no method of transmission over the internet is 100% secure, and we cannot guarantee absolute security of your information.
                        </p>
                    </div>
                </section>

                <div class="border-t border-gray-200"></div>
                <section id="third-party">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Third-Party Sharing</h2>
                    <div class="prose prose-lg max-w-none">
                        <p class="text-gray-700 leading-relaxed mb-4">
                            We share your information with restaurant partners and delivery drivers only to the extent necessary to fulfill your orders and provide our services effectively.
                        </p>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            We work with trusted third-party service providers for payment processing, analytics, customer support, and marketing, all of whom are bound by strict confidentiality agreements.
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            We do not sell, rent, or trade your personal information to third parties for their marketing purposes without your explicit consent.
                        </p>
                    </div>
                </section>

                <div class="border-t border-gray-200"></div>
                <section id="cookies">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Cookies and Tracking</h2>
                    <div class="prose prose-lg max-w-none">
                        <p class="text-gray-700 leading-relaxed mb-4">
                            We use cookies and similar tracking technologies to enhance your browsing experience, remember your preferences, and analyze how you use our website and mobile app.
                        </p>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            You can control cookie settings through your browser preferences, though disabling certain cookies may limit some functionality of our services.
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            We may use third-party analytics tools like Google Analytics to understand user behavior and improve our services, subject to their respective privacy policies.
                        </p>
                    </div>
                </section>

                <div class="border-t border-gray-200"></div>
                <section id="your-rights">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Your Rights and Choices</h2>
                    <div class="prose prose-lg max-w-none">
                        <p class="text-gray-700 leading-relaxed mb-4">
                            You have the right to access, update, or delete your personal information at any time through your account settings or by contacting our customer support team.
                        </p>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            You can opt out of promotional emails and notifications through your account preferences or by following the unsubscribe links in our communications.
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            If you're located in certain jurisdictions, you may have additional rights regarding your personal data, including the right to data portability and the right to object to certain processing activities.
                        </p>
                    </div>
                </section>

                <div class="border-t border-gray-200"></div>
                <section id="policy-changes">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Changes to This Policy</h2>
                    <div class="prose prose-lg max-w-none">
                        <p class="text-gray-700 leading-relaxed mb-4">
                            We may update this Privacy Policy from time to time to reflect changes in our practices, technology, legal requirements, or other factors.
                        </p>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            We will notify you of any material changes by posting the updated policy on our website and, where appropriate, sending you an email notification.
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            Your continued use of our services after any changes to this policy constitutes your acceptance of the updated terms.
                        </p>
                    </div>
                </section>

                <div class="border-t border-gray-200"></div>
                <section id="contact">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Contact Information</h2>
                    <div class="prose prose-lg max-w-none">
                        <p class="text-gray-700 leading-relaxed mb-6">
                            If you have any questions about this Privacy Policy or our data practices, please don't hesitate to contact us using the information below.
                        </p>
                        <div class="bg-gray-50 rounded-lg p-6 space-y-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-6 h-6 flex items-center justify-center">
                                    <i class="ri-mail-line text-primary"></i>
                                </div>
                                <span class="text-gray-700">privacy@foodfusion.com</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-6 h-6 flex items-center justify-center">
                                    <i class="ri-phone-line text-primary"></i>
                                </div>
                                <span class="text-gray-700">+1 (555) 123-4567</span>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="w-6 h-6 flex items-center justify-center mt-1">
                                    <i class="ri-map-pin-line text-primary"></i>
                                </div>
                                <span class="text-gray-700">FoodFusion Legal Department<br>123 Culinary Street, Suite 456<br>Food City, FC 12345</span>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <?php
        include("include/footer.php");
    ?>

    <button id="backToTop" class="fixed bottom-8 right-8 w-12 h-12 bg-primary text-white rounded-full shadow-lg opacity-0 transition-all duration-300 hover:bg-orange-600 z-50">
        <i class="ri-arrow-up-line"></i>
    </button>

    <script id="scroll-behavior">
        document.addEventListener('DOMContentLoaded', function() {
            const backToTopButton = document.getElementById('backToTop');
            
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopButton.style.opacity = '1';
                    backToTopButton.style.pointerEvents = 'auto';
                } else {
                    backToTopButton.style.opacity = '0';
                    backToTopButton.style.pointerEvents = 'none';
                }
            });
            
            backToTopButton.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });
    </script>
    <script id="navigation-links">
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('a[href^="#"]');
            
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    const targetElement = document.querySelector(targetId);
                    
                    if (targetElement) {
                        const headerHeight = 120;
                        const targetPosition = targetElement.offsetTop - headerHeight;
                        
                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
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