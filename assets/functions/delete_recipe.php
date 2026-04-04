<?php
// Start the session so we can access session data
session_start();

// This file is inside assets/functions/
// so we need to go up TWO folders to reach the partials folder
// where our custom error settings are stored
require_once __DIR__ . '/../../partials/display_error.php';

// Load the database connection
// From this folder, we only need to go up ONE level
require_once __DIR__ . '/../config/db.php';

// Safety check to prevent unauthorized access
// We only want this file to run when:
// - the request is POST
// - the delete button was clicked
// - a user is logged in
// Otherwise, we send the user back to the homepage
if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !isset($_POST['delete_recipe']) ||
    !isset($_SESSION['user_id'])
) {
    header('Location: ../../index.php');
    exit();
}

// Get the recipe ID from the hidden form field
// We convert it to an integer to make it safer
$recipeId = (int) ($_POST['recipe_id'] ?? 0);

// If the recipe ID is missing or invalid, we return to the profile page
if ($recipeId <= 0) {
    header('Location: ../../profile.php');
    exit();
}

// Find the recipe first
// We only fetch recipes that belong to the logged-in user
// This helps us make sure users cannot delete someone else's recipe
$selectStmt = $dbh->prepare("
    SELECT image
    FROM recipes
    WHERE id = :id
      AND user_id = :user_id
    LIMIT 1
");

$selectStmt->execute([
    ':id' => $recipeId,
    ':user_id' => $_SESSION['user_id']
]);

$recipe = $selectStmt->fetch(PDO::FETCH_ASSOC);

// If we do not find the recipe, we redirect back with a message
if (!$recipe) {
    header('Location: ../../profile.php?action=notfound');
    exit();
}

// Delete the image file from the server if there is one.
// We do not delete the default recipe image.
if (!empty($recipe['image']) && $recipe['image'] !== 'assets/images/default-recipe.jpg') {

    // Build the full file path to the image.
    // The database stores something like: assets/images/example.jpg
    $imagePath = __DIR__ . '/../../' . $recipe['image'];

    // We only delete the file if it actually exists.
    if (file_exists($imagePath) && is_file($imagePath)) {
        unlink($imagePath); // This permanently removes the file
    }
}

// Delete the recipe from the database
// We also check user_id again to make sure only the owner can delete it
$deleteStmt = $dbh->prepare("
    DELETE FROM recipes
    WHERE id = :id
      AND user_id = :user_id
    LIMIT 1
");

$deleteStmt->execute([
    ':id' => $recipeId,
    ':user_id' => $_SESSION['user_id']
]);

// After deleting the recipe, we send the user back to the profile page
// We also add a success message in the URL
header('Location: ../../profile.php?action=recipedeleted');
exit();