<?php
    if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'include/config.php';

$errors = [];

if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
if (!isset($_SESSION['lockout_time'])) $_SESSION['lockout_time'] = null;

$lockout_duration = 50; 
$max_attempts = 3;

$is_locked = ($_SESSION['login_attempts'] >= $max_attempts) &&
    (time() - $_SESSION['lockout_time'] < $lockout_duration);

$lockout_remaining = $is_locked ? ($lockout_duration - (time() - $_SESSION['lockout_time'])) : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$is_locked) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Enter a valid email.";
        }
        if (empty($password)) {
            $errors[] = "Password is required.";
        }

        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare("SELECT id, first_name, password FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    // Successful login
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['first_name'] = $user['first_name'];
                    $_SESSION['login_attempts'] = 0;
                    print_r($_SESSION['login_attempts']);
                    $_SESSION['lockout_time'] = null;

                    header("Location: home.php?success=Login successful!");
                    exit;
                } else {
                    $_SESSION['login_attempts']++;
                    if ($_SESSION['login_attempts'] >= $max_attempts) {
                        $_SESSION['lockout_time'] = time();
                        $is_locked = true;
                        $lockout_remaining = $lockout_duration;
                    } else {
                        $attempts_left = $max_attempts - $_SESSION['login_attempts'];
                        $errors[] = "Invalid email or password. You have $attempts_left attempt(s) left.";
                    }
                }
            } catch (PDOException $e) {
                $errors[] = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion - Login</title>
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

<body class="bg-gray-100">

    <?php
        include("include/header.php");
    ?>

    <div class="flex justify-center items-center min-h-screen">
        <div class="bg-white p-8 rounded shadow w-full max-w-md">
            <h2 class="text-2xl font-bold mb-4 text-center">Login to FoodFusion</h2>

            <!-- Error or info messages -->
            <?php if (!empty($errors)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php elseif ($is_locked): ?>
                <div id="lockout-message" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    Too many failed attempts. Try again in <span id="countdown"><?= $lockout_remaining ?></span> seconds.
                </div>
            <?php endif; ?>

            <!-- Login form -->
            <form action="" method="POST" class="space-y-4">
                <div>
                    <label for="email" class="block mb-1">Email</label>
                    <input type="email" name="email" required
                        class="w-full border px-3 py-2 rounded"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        <?= $is_locked ? 'disabled' : '' ?>>
                </div>
                <div>
                    <label for="password" class="block mb-1">Password</label>
                    <input type="password" name="password" required
                        class="w-full border px-3 py-2 rounded"
                        <?= $is_locked ? 'disabled' : '' ?>>
                </div>

                <button type="submit"
                    class="w-full py-2 px-4 text-white font-semibold rounded <?= $is_locked ? 'bg-gray-400 cursor-not-allowed' : 'bg-primary' ?>"
                    <?= $is_locked ? 'disabled' : '' ?>>
                    <?= $is_locked ? 'Locked' : 'Login' ?>
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="text-sm text-gray-600">Don't have an account?
                    <a href="register.php" class="text-blue-600 hover:underline">Register</a>
                </p>
            </div>
        </div>
    </div>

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

    <!-- Auto-countdown without refreshing -->
    <?php if ($is_locked): ?>
        <script>
            let countdown = <?= $lockout_remaining ?>;
            const countdownEl = document.getElementById('countdown');
            const lockoutMessage = document.getElementById('lockout-message');

            const interval = setInterval(() => {
                countdown--;
                countdownEl.textContent = countdown;
                if (countdown <= 0) {
                    clearInterval(interval);
                    lockoutMessage.innerHTML = '<span class="text-green-600">You can now try logging in again.</span>';
                    document.querySelectorAll('input, button[type="submit"]').forEach(el => {
                        el.disabled = false;
                        el.classList.remove('bg-gray-400', 'cursor-not-allowed');
                        if (el.tagName === 'BUTTON') {
                            el.classList.add('bg-blue-600', 'hover:bg-blue-700');
                            el.textContent = 'Login';
                        }
                    });
                }
            }, 1000);
        </script>
    <?php endif; ?>

</body>

</html>