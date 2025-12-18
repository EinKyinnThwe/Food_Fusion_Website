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

        body {
            font-family: 'Inter', sans-serif;
            background-color: #FAF9F6;
        }

        .section-spacing {
            margin-bottom: 3rem;
        }

        .back-to-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 50;
        }

        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
        }

        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="min-h-screen">
    <?php
    include("include/header.php");
    ?>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 mt-16 lg:px-8 py-12">
        <div class="bg-white rounded-2xl shadow-sm p-8 sm:p-12">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-primary mb-6">Cookie Policy</h1>
                <p class="text-lg text-gray-700 leading-relaxed max-w-3xl mx-auto">
                    This page outlines how and why we use cookies to improve your experience on the FoodFusion website. We believe in transparency and want you to understand exactly how we collect and use information through cookies.
                </p>
                <div class="w-24 h-1 bg-primary mx-auto mt-8 rounded-full"></div>
            </div>

            <section class="section-spacing">
                <h2 class="text-2xl font-semibold text-primary mb-6 flex items-center">
                    <div class="w-6 h-6 flex items-center justify-center mr-3">
                        <i class="ri-information-line text-primary"></i>
                    </div>
                    What Are Cookies?
                </h2>
                <div class="prose prose-lg text-gray-700 leading-relaxed">
                    <p class="mb-4">
                        Cookies are small text files that are placed on your computer or mobile device when you visit a website. They are widely used to make websites work more efficiently and to provide information to website owners about how users interact with their site.
                    </p>
                    <p class="mb-4">
                        Cookies contain information that is transferred to your device's hard drive. They help us recognize your device and remember certain information about your preferences or past actions on our website.
                    </p>
                </div>
            </section>

            <section class="section-spacing">
                <h2 class="text-2xl font-semibold text-primary mb-6 flex items-center">
                    <div class="w-6 h-6 flex items-center justify-center mr-3">
                        <i class="ri-settings-3-line text-primary"></i>
                    </div>
                    How We Use Cookies
                </h2>
                <div class="prose prose-lg text-gray-700 leading-relaxed">
                    <p class="mb-4">
                        FoodFusion uses cookies to enhance your browsing experience and provide personalized services. We use cookies for the following purposes:
                    </p>
                    <ul class="list-disc pl-6 space-y-2 mb-4">
                        <li>To remember your preferences and settings</li>
                        <li>To analyze website traffic and user behavior</li>
                        <li>To provide personalized content and recommendations</li>
                        <li>To improve website functionality and performance</li>
                        <li>To enable social media features and advertising</li>
                    </ul>
                </div>
            </section>

            <section class="section-spacing">
                <h2 class="text-2xl font-semibold text-primary mb-6 flex items-center">
                    <div class="w-6 h-6 flex items-center justify-center mr-3">
                        <i class="ri-file-list-3-line text-primary"></i>
                    </div>
                    Types of Cookies We Use
                </h2>
                <div class="space-y-6">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3 flex items-center">
                            <div class="w-5 h-5 flex items-center justify-center mr-2">
                                <i class="ri-shield-check-line text-primary"></i>
                            </div>
                            Essential Cookies
                        </h3>
                        <p class="text-gray-700">
                            These cookies are necessary for the website to function properly. They enable basic functions like page navigation, access to secure areas, and form submissions. The website cannot function properly without these cookies.
                        </p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3 flex items-center">
                            <div class="w-5 h-5 flex items-center justify-center mr-2">
                                <i class="ri-speed-line text-primary"></i>
                            </div>
                            Performance Cookies
                        </h3>
                        <p class="text-gray-700">
                            These cookies collect information about how visitors use our website, such as which pages are visited most often and if users receive error messages. This helps us improve website performance and user experience.
                        </p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3 flex items-center">
                            <div class="w-5 h-5 flex items-center justify-center mr-2">
                                <i class="ri-bar-chart-line text-primary"></i>
                            </div>
                            Analytics Cookies
                        </h3>
                        <p class="text-gray-700">
                            We use analytics cookies to understand how visitors interact with our website. This includes information about pages visited, time spent on the site, and user journey patterns to help us optimize our content and services.
                        </p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3 flex items-center">
                            <div class="w-5 h-5 flex items-center justify-center mr-2">
                                <i class="ri-megaphone-line text-primary"></i>
                            </div>
                            Marketing Cookies
                        </h3>
                        <p class="text-gray-700">
                            These cookies track your online activity to help advertisers deliver more relevant advertising or limit how many times you see an ad. They may be used to build a profile of your interests and show you relevant ads on other sites.
                        </p>
                    </div>
                </div>
            </section>

            <section class="section-spacing">
                <h2 class="text-2xl font-semibold text-primary mb-6 flex items-center">
                    <div class="w-6 h-6 flex items-center justify-center mr-3">
                        <i class="ri-settings-4-line text-primary"></i>
                    </div>
                    Managing Your Cookie Preferences
                </h2>
                <div class="prose prose-lg text-gray-700 leading-relaxed">
                    <p class="mb-4">
                        You have several options for managing cookies on our website:
                    </p>
                    <div class="bg-blue-50 border-l-4 border-primary p-6 mb-6">
                        <h4 class="font-semibold text-gray-800 mb-2">Cookie Banner</h4>
                        <p class="text-gray-700">
                            When you first visit our website, you'll see a cookie banner that allows you to accept all cookies, reject non-essential cookies, or customize your preferences.
                        </p>
                    </div>
                    <div class="bg-blue-50 border-l-4 border-primary p-6 mb-6">
                        <h4 class="font-semibold text-gray-800 mb-2">Browser Settings</h4>
                        <p class="text-gray-700">
                            You can control cookies through your browser settings. Most browsers allow you to refuse cookies, delete existing cookies, or be notified when new cookies are being sent to your device.
                        </p>
                    </div>
                    <p class="mb-4">
                        Please note that disabling certain cookies may affect the functionality of our website and your user experience.
                    </p>
                </div>
            </section>

            <section class="section-spacing">
                <h2 class="text-2xl font-semibold text-primary mb-6 flex items-center">
                    <div class="w-6 h-6 flex items-center justify-center mr-3">
                        <i class="ri-links-line text-primary"></i>
                    </div>
                    Third-Party Cookies
                </h2>
                <div class="prose prose-lg text-gray-700 leading-relaxed">
                    <p class="mb-4">
                        Some cookies on our website are set by third-party services that appear on our pages. These may include:
                    </p>
                    <ul class="list-disc pl-6 space-y-2 mb-4">
                        <li><strong>Google Analytics:</strong> For website analytics and performance monitoring</li>
                        <li><strong>Social Media Platforms:</strong> For social sharing buttons and embedded content</li>
                        <li><strong>Advertising Networks:</strong> For targeted advertising and remarketing</li>
                        <li><strong>Payment Processors:</strong> For secure payment processing</li>
                    </ul>
                    <p class="mb-4">
                        These third parties have their own privacy policies and cookie policies, which we encourage you to review. We do not control these cookies and cannot access the information they collect.
                    </p>
                </div>
            </section>

            <section class="section-spacing">
                <h2 class="text-2xl font-semibold text-primary mb-6 flex items-center">
                    <div class="w-6 h-6 flex items-center justify-center mr-3">
                        <i class="ri-refresh-line text-primary"></i>
                    </div>
                    Updates to This Cookie Policy
                </h2>
                <div class="prose prose-lg text-gray-700 leading-relaxed">
                    <p class="mb-4">
                        We may update this Cookie Policy from time to time to reflect changes in our practices, technology, legal requirements, or other factors. When we make changes, we will update the "Last Updated" date at the bottom of this page.
                    </p>
                    <p class="mb-4">
                        We encourage you to review this Cookie Policy periodically to stay informed about how we use cookies. Continued use of our website after any changes indicates your acceptance of the updated policy.
                    </p>
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6">
                        <p class="text-gray-700">
                            <strong>Important:</strong> If you have questions about our use of cookies or this Cookie Policy, please contact us at privacy@foodfusion.com or through our contact page.
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <button class="back-to-top bg-primary text-white w-12 h-12 rounded-full shadow-lg hover:bg-primary/90 transition-all duration-300 flex items-center justify-center" id="backToTop">
        <i class="ri-arrow-up-line text-lg"></i>
    </button>

    <?php
    include("include/footer.php");
    ?>

    <script id="back-to-top-functionality">
        document.addEventListener('DOMContentLoaded', function() {
            const backToTopButton = document.getElementById('backToTop');

            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopButton.classList.add('visible');
                } else {
                    backToTopButton.classList.remove('visible');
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