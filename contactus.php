<?php
session_start();
require_once 'include/config.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['fullName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validate inputs
    if (empty($fullName) || empty($email) || empty($subject) || empty($message)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO contactus (full_name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$fullName, $email, $subject, $message]);
            $success = true;
        } catch (PDOException $e) {
            $error = "Failed to send message: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion - Contact Us</title>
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
        input:focus, textarea:focus {
            outline: none;
            border-color: #556B2F;
            transition: border-color 0.3s ease;
        }
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .map-container {
            background-image: url('https://public.readdy.ai/gen_page/map_placeholder_1280x720.png');
            background-position: center;
            background-size: cover;
        }
        .success-message {
            transform: translateY(-20px);
            opacity: 0;
            transition: all 0.5s ease;
        }
        .success-message.show {
            transform: translateY(0);
            opacity: 1;
        }
        .error-message {
            color: #E63946;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: none;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include("include/header.php"); ?>

    <!-- Header Section -->
    <header class="container mx-auto px-4 md:px-6 pt-12 mt-12 pb-8 text-center">
        <h1 class="text-4xl md:text-5xl font-semibold text-primary mb-8">Get in Touch</h1>
        <p class="text-gray-700 max-w-2xl mx-auto text-md">We'd love to hear from you — whether you have a question, suggestion, or just want to say hello. Your feedback helps us create better culinary experiences for everyone.</p>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 md:px-6 py-8">
        <div class="flex flex-col lg:flex-row gap-10 max-w-6xl mx-auto">
            <!-- Contact Form -->
            <div class="lg:w-3/5 bg-white p-6 md:p-8 rounded-lg shadow-sm">
                <form id="contactForm" method="POST" action="" class="space-y-6">
                    <div>
                        <label for="fullName" class="block text-primary font-medium mb-2">Full Name</label>
                        <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" required
                            value="<?php echo htmlspecialchars($_POST['fullName'] ?? ''); ?>"
                            class="w-full px-4 py-3 border border-gray-200 rounded text-gray-800 text-base focus:border-primary">
                        <div class="error-message" id="fullNameError"><?php echo $error && empty($_POST['fullName']) ? "This field is required" : ''; ?></div>
                    </div>
                    
                    <div>
                        <label for="email" class="block text-primary font-medium mb-2">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email address" required
                            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                            class="w-full px-4 py-3 border border-gray-200 rounded text-gray-800 text-base focus:border-primary">
                        <div class="error-message" id="emailError"><?php echo $error && !filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL) ? "Please enter a valid email address" : ''; ?></div>
                    </div>
                    
                    <div>
                        <label for="subject" class="block text-primary font-medium mb-2">Subject</label>
                        <input type="text" id="subject" name="subject" placeholder="What is this regarding?" required
                            value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>"
                            class="w-full px-4 py-3 border border-gray-200 rounded text-gray-800 text-base focus:border-primary">
                        <div class="error-message" id="subjectError"><?php echo $error && empty($_POST['subject']) ? "This field is required" : ''; ?></div>
                    </div>
                    
                    <div>
                        <label for="message" class="block text-primary font-medium mb-2">Message</label>
                        <textarea id="message" name="message" rows="5" placeholder="Tell us what's on your mind..." required
                            class="w-full px-4 py-3 border border-gray-200 rounded text-gray-800 text-base focus:border-primary resize-y"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        <div class="error-message" id="messageError"><?php echo $error && empty($_POST['message']) ? "This field is required" : ''; ?></div>
                    </div>
                    
                    <button type="submit" class="bg-secondary hover:bg-opacity-90 text-white px-6 py-3 !rounded-button whitespace-nowrap font-medium transition-all transform hover:scale-[1.02] w-full md:w-auto">
                        Submit Message
                    </button>
                </form>
                
                <!-- Success Message -->
                <div id="successMessage" class="success-message fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50 <?php echo $success ? 'show' : 'hidden'; ?>">
                    <div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full text-center">
                        <div class="w-16 h-16 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-4">
                            <i class="ri-check-line text-green-500 ri-2x"></i>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-800 mb-2">Thank You!</h3>
                        <p class="text-gray-600 mb-6">Your message has been sent successfully. We'll get back to you as soon as possible.</p>
                        <button id="closeSuccessMessage" class="bg-primary text-white px-6 py-2 !rounded-button whitespace-nowrap hover:bg-opacity-90 transition-all">
                            Close
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="lg:w-2/5 space-y-6">
                <div class="bg-white p-6 md:p-8 rounded-lg shadow-sm">
                    <h2 class="text-2xl font-semibold text-primary mb-6">Contact Information</h2>
                    
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="w-10 h-10 flex items-center justify-center text-secondary">
                                <i class="ri-mail-line ri-lg"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-medium text-gray-800">Email Us</h3>
                                <a href="mailto:hello@foodfusion.com" class="text-primary hover:underline">foodfusion@gmail.com</a>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-10 h-10 flex items-center justify-center text-secondary">
                                <i class="ri-phone-line ri-lg"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-medium text-gray-800">Call Us</h3>
                                <a href="#" class="text-gray-600 hover:text-primary">+95 - 256 155 225</a>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-10 h-10 flex items-center justify-center text-secondary">
                                <i class="ri-time-line ri-lg"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-medium text-gray-800">Office Hours</h3>
                                <p class="text-gray-600">Monday - Friday: 9AM - 5PM </p>
                                <p class="text-gray-600">Saturday: 10AM - 2PM </p>
                                <p class="text-gray-600">Sunday: Closed</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Map -->
                <div class="bg-white p-6 md:p-8 rounded-lg shadow-sm">
                    <h2 class="text-2xl font-semibold text-primary mb-4">Our Location</h2>
                    <p class="text-gray-600 mb-4">No. 123, Inya Road, Shwe Taung Kyar Ward, Bahan Township, Yangon, Myanmar</p>
                    <a href="https://maps.app.goo.gl/zh9zmBrdUYerJeDH8"><div class="map-container h-64 rounded overflow-hidden"></div></a>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php include("include/footer.php"); ?>

    <script id="form-validation">
        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.getElementById('contactForm');
            const successMessage = document.getElementById('successMessage');
            const closeSuccessMessage = document.getElementById('closeSuccessMessage');
            
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Reset previous error messages
                document.querySelectorAll('.error-message').forEach(el => {
                    el.style.display = 'none';
                    el.textContent = '';
                });
                
                // Simple client-side validation
                let isValid = true;
                
                const fullName = document.getElementById('fullName').value.trim();
                const email = document.getElementById('email').value.trim();
                const subject = document.getElementById('subject').value.trim();
                const message = document.getElementById('message').value.trim();
                
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!fullName) {
                    document.getElementById('fullNameError').textContent = 'This field is required';
                    document.getElementById('fullNameError').style.display = 'block';
                    isValid = false;
                }
                if (!emailRegex.test(email)) {
                    document.getElementById('emailError').textContent = 'Please enter a valid email address';
                    document.getElementById('emailError').style.display = 'block';
                    isValid = false;
                }
                if (!subject) {
                    document.getElementById('subjectError').textContent = 'This field is required';
                    document.getElementById('subjectError').style.display = 'block';
                    isValid = false;
                }
                if (!message) {
                    document.getElementById('messageError').textContent = 'This field is required';
                    document.getElementById('messageError').style.display = 'block';
                    isValid = false;
                }
                
                if (isValid) {
                    // Submit the form to the server
                    contactForm.submit();
                }
            });
            
            closeSuccessMessage.addEventListener('click', function() {
                successMessage.classList.remove('show');
                setTimeout(() => {
                    successMessage.classList.add('hidden');
                }, 500);
            });

            // Show success message if server-side success
            <?php if ($success): ?>
                successMessage.classList.remove('hidden');
                successMessage.classList.add('show');
                setTimeout(() => {
                    successMessage.classList.remove('show');
                    setTimeout(() => {
                        successMessage.classList.add('hidden');
                    }, 500);
                }, 3000);
            <?php endif; ?>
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