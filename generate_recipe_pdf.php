<?php
session_start();
require_once 'include/config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

// Validate and sanitize recipe ID
$recipeId = $_POST['recipe_id'] ?? null;
error_log("Received recipe_id: " . $recipeId);

if (!$recipeId || !is_numeric($recipeId)) {
    http_response_code(400);
    echo "Valid Recipe ID is required";
    exit;
}

try {
    // Fetch recipe
    $stmt = $pdo->prepare("
        SELECT 
            r.title, r.cuisine, r.prep_time, r.calories, 
            r.dietary, r.difficulty, r.image_url,
            rd.chef, rd.ingredients, rd.instructions 
        FROM recipes r 
        LEFT JOIN recipe_details rd ON r.id = rd.recipe_id 
        WHERE r.id = ?
    ");
    $stmt->execute([$recipeId]);
    $recipe = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$recipe) {
        http_response_code(404);
        echo "Recipe not found for ID: " . htmlspecialchars($recipeId);
        exit;
    }

    error_log("Fetched recipe title: " . $recipe['title']);

    require_once 'tcpdf/tcpdf.php';
    $pdf = new TCPDF();

    // Prevent caching
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Expires: 0");

    $pdf->AddPage();

    // Optional image (from local path)
    if (!empty($recipe['image_url']) && file_exists($recipe['image_url'])) {
        $pdf->Image($recipe['image_url'], '', '', 60, 40, '', '', 'T', false, 300);
        $pdf->Ln(45);
    }

    $pdf->SetFont('helvetica', '', 12);

    // Build styled HTML
    $html = '
    <h1 style="color:#c62828;">' . htmlspecialchars($recipe['title']) . '</h1>
    <p><strong>Cuisine:</strong> ' . htmlspecialchars($recipe['cuisine']) . '</p>
    <p><strong>Prep Time:</strong> ' . htmlspecialchars($recipe['prep_time']) . '</p>
    <p><strong>Calories:</strong> ' . htmlspecialchars($recipe['calories']) . '</p>
    <p><strong>Dietary:</strong> ' . htmlspecialchars($recipe['dietary']) . '</p>
    <p><strong>Difficulty:</strong> ' . htmlspecialchars($recipe['difficulty']) . '</p>
    <p><strong>Chef:</strong> ' . htmlspecialchars($recipe['chef']) . '</p>
    <br>
    <h2 style="color:#388e3c;">Ingredients</h2>
    <p>' . nl2br(htmlspecialchars($recipe['ingredients'])) . '</p>
    <br>
    <h2 style="color:#1976d2;">Instructions</h2>
    <p>' . nl2br(htmlspecialchars($recipe['instructions'])) . '</p>
    ';

    $pdf->writeHTML($html, true, false, true, false, '');

    // Clean filename
    $filename = preg_replace('/[^A-Za-z0-9_\-]/', '_', $recipe['title']) . '_' . $recipeId . '.pdf';

    // Output as download
    $pdf->Output($filename, 'D');

} catch (PDOException $e) {
    http_response_code(500);
    echo "Database error.";
    error_log("Database error: " . $e->getMessage());
}
