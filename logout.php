<?php
session_start();
session_unset();
session_destroy();
header('Location: home.php?success=Logged out successfully!');
exit;
?>