<?php
session_start();
require_once 'include/config.php';

$errors = [];
$show_alert = false;
$alert_message = '';
$is_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $terms = isset($_POST['terms']);

    if (empty($first_name)) {
        $errors[] = 'First name is required.';
    }
    if (empty($last_name)) {
        $errors[] = 'Last name is required.';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required.';
    }
    if (empty($password) || strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if (!$terms) {
        $errors[] = 'You must agree to the Terms of Service and Privacy Policy.';
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetchColumn() > 0) {
                $errors[] = 'Email already registered.';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
                $stmt->execute([$first_name, $last_name, $email, $hashed_password]);
                $user_id = $pdo->lastInsertId();
                $_SESSION['user_id'] = $user_id;
                $_SESSION['first_name'] = $first_name;
                $show_alert = true;
                $alert_message = 'Registration successful!';
                $is_success = true;
            }
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }

    if (!empty($errors)) {
        $show_alert = true;
        $alert_message = implode(' ', $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion - Register</title>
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

<body class="bg-beige">
    <!-- Header -->
    <?php include("include/header.php"); ?>

    <!-- Register Section -->
    <section class="py-16 max-w-7xl mx-auto">
        <div class="container mx-auto px-4 md:px-6">
            <div class="max-w-md mx-auto bg-white rounded-lg shadow-xl overflow-hidden">
                <div class="p-6 border-b">
                    <h3 class="text-2xl font-bold text-center">Join FoodFusion</h3>
                </div>
                <div class="p-6">
                    <!-- Form Alert -->
                    <div id="form-alert" class="mb-4 transition-all duration-300 <?php echo $show_alert ? '' : 'hidden'; ?>">
                        <div class="bg-red-100 border-l-4 border-red-500 p-4 rounded <?php echo $is_success ? 'bg-green-100 border-green-500' : ''; ?>">
                            <p id="form-alert-message" class="text-red-700 <?php echo $is_success ? 'text-green-700' : ''; ?>">
                                <?php echo htmlspecialchars($alert_message); ?>
                            </p>
                        </div>
                    </div>
                    <form id="join-form" action="register.php" method="POST" class="space-y-4">
                        <div>
                            <label for="first-name" class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                            <input type="text" id="first-name" name="first_name" value="<?php echo isset($first_name) ? htmlspecialchars($first_name) : ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                            <p class="error-message text-red-500 text-sm mt-1 hidden">Please enter your first name</p>
                        </div>
                        <div>
                            <label for="last-name" class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                            <input type="text" id="last-name" name="last_name" value="<?php echo isset($last_name) ? htmlspecialchars($last_name) : ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                            <p class="error-message text-red-500 text-sm mt-1 hidden">Please enter your last name</p>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <input type="email" id="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                            <p class="error-message text-red-500 text-sm mt-1 hidden">Please enter a valid email address</p>
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                            <div class="relative">
                                <input type="password" id="password" name="password" value="<?php echo isset($password) ? htmlspecialchars($password) : ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                                <button type="button" id="toggle-password" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500">
                                    <div class="w-5 h-5 flex items-center justify-center">
                                        <i class="ri-eye-line"></i>
                                    </div>
                                </button>
                            </div>
                            <div class="mt-2">
                                <div id="password-strength" class="h-1 w-full bg-gray-200 rounded-full overflow-hidden">
                                    <div id="strength-bar" class="h-full w-0 bg-red-500 transition-all duration-300"></div>
                                </div>
                                <p id="strength-text" class="text-xs text-gray-500 mt-1">Password strength: Too weak</p>
                            </div>
                            <p class="error-message text-red-500 text-sm mt-1 hidden">Password must be at least 8 characters</p>
                        </div>
                        <div class="flex items-start">
                            <label class="custom-checkbox">
                                <input type="checkbox" id="terms" name="terms" <?php echo isset($terms) && $terms ? 'checked' : ''; ?>>
                                <span class="checkmark"></span>
                            </label>
                            <span class="ml-2 text-sm text-gray-600">I agree to the <a href="terms.php" class="text-primary hover:underline">Terms of Service</a> and <a href="privacy_policy.php" class="text-primary hover:underline">Privacy Policy</a></span>
                        </div>
                        <button type="submit" class="w-full bg-primary hover:bg-opacity-90 text-white font-medium py-3 px-4 !rounded-button whitespace-nowrap transition-all">Create Account</button>
                    </form>
                    <div class="mt-4 text-center">
                        <p class="text-sm text-gray-600">Already have an account? <a href="login.php" class="text-primary hover:underline">Sign in</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Form Alert Script -->
    <script id="form-alert-script">
        document.addEventListener('DOMContentLoaded', function() {
            const formAlert = document.getElementById('form-alert');
            const alertMessage = document.getElementById('form-alert-message');
            const isSuccess = <?php echo json_encode($is_success); ?>;
            
            window.showCustomAlert = function(message) {
                alertMessage.textContent = message;
                alertMessage.className = isSuccess ? 'text-green-700' : 'text-red-700';
                formAlert.classList.remove('hidden');
                formAlert.querySelector('div').className = isSuccess 
                    ? 'bg-green-100 border-l-4 border-green-500 p-4 rounded'
                    : 'bg-red-100 border-l-4 border-red-500 p-4 rounded';
                
                // Auto-dismiss after 10 seconds for errors, redirect for success
                if (!isSuccess) {
                    setTimeout(() => {
                        formAlert.classList.add('hidden');
                    }, 10000);
                } else {
                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 2000);
                }
            };

            // Show alert if there’s an alert on page load
            <?php if ($show_alert): ?>
                window.showCustomAlert(<?php echo json_encode($alert_message); ?>);
            <?php endif; ?>
        });
    </script>

    <!-- Register Form Script -->
    <script id="register-form-script">
        document.addEventListener('DOMContentLoaded', function() {
            const joinForm = document.getElementById('join-form');
            const togglePassword = document.getElementById('toggle-password');
            const passwordInput = document.getElementById('password');
            const strengthBar = document.getElementById('strength-bar');
            const strengthText = document.getElementById('strength-text');

            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                const icon = togglePassword.querySelector('i');
                icon.className = type === 'password' ? 'ri-eye-line' : 'ri-eye-off-line';
            });

            passwordInput.addEventListener('input', function() {
                const password = passwordInput.value;
                let strength = 0;
                if (password.length >= 8) strength += 25;
                if (password.match(/[A-Z]/)) strength += 25;
                if (password.match(/[0-9]/)) strength += 25;
                if (password.match(/[^A-Za-z0-9]/)) strength += 25;
                strengthBar.style.width = strength + '%';
                if (strength <= 25) {
                    strengthBar.className = 'h-full bg-red-500 transition-all duration-300';
                    strengthText.textContent = 'Password strength: Too weak';
                } else if (strength <= 50) {
                    strengthBar.className = 'h-full bg-orange-500 transition-all duration-300';
                    strengthText.textContent = 'Password strength: Weak';
                } else if (strength <= 75) {
                    strengthBar.className = 'h-full bg-yellow-500 transition-all duration-300';
                    strengthText.textContent = 'Password strength: Good';
                } else {
                    strengthBar.className = 'h-full bg-green-500 transition-all duration-300';
                    strengthText.textContent = 'Password strength: Strong';
                }
            });

            joinForm.addEventListener('submit', function(e) {
                let isValid = true;
                const inputs = joinForm.querySelectorAll('input[required]');
                inputs.forEach(input => {
                    const errorMessage = input.nextElementSibling;
                    if (input.type === 'email') {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(input.value)) {
                            errorMessage.classList.remove('hidden');
                            isValid = false;
                        } else {
                            errorMessage.classList.add('hidden');
                        }
                    } else if (input.id === 'password') {
                        if (input.value.length < 8) {
                            errorMessage.classList.remove('hidden');
                            isValid = false;
                        } else {
                            errorMessage.classList.add('hidden');
                        }
                    } else if (input.type === 'checkbox') {
                        if (!input.checked) {
                            isValid = false;
                            showCustomAlert('You must agree to the Terms of Service and Privacy Policy.');
                        }
                    } else {
                        if (input.value.trim() === '') {
                            errorMessage.classList.remove('hidden');
                            isValid = false;
                        } else {
                            errorMessage.classList.add('hidden');
                        }
                    }
                });
                if (!isValid) {
                    silly.preventDefault();
                }
            });
        });
    </script>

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