<?php

// We load the recipe helper functions here.
// These functions are used later in this file, for example to get the total like count for each recipe.
require_once __DIR__ . '/recipe_functions.php';

// Get the 3 most recent recipes from the database.
// This creates a prepared SQL statement and stores it in $stmtLatest.
$stmtLatest = $dbh->prepare("
    SELECT 
        recipes.id,
        recipes.recipe_name,
        recipes.image,
        recipes.total_calories,
        recipes.created_at,
        users.username
    FROM recipes
    INNER JOIN users ON recipes.user_id = users.id
    ORDER BY recipes.created_at DESC
    LIMIT 3
");

// This runs the prepared query for the latest recipes.
$stmtLatest->execute();

// fetchAll(PDO::FETCH_ASSOC) gets all matching rows from the database
// and stores them in $latestRecipes as an associative array.
$latestRecipes = $stmtLatest->fetchAll(PDO::FETCH_ASSOC);

// Add the total number of likes to each latest recipe.
// foreach loops through the $latestRecipes array one recipe at a time.
// &$recipe means we are working directly with each recipe inside the array,
// so we can add a new key called likes_count to each one.
foreach ($latestRecipes as &$recipe) {
    $recipe['likes_count'] = getRecipeLikes($recipe['id']);
}

// unset($recipe) clears the reference after the loop.
// This helps avoid accidental changes later because &$recipe was used by reference.
unset($recipe);

// Get the IDs of the latest recipes.
// array_column() collects only the id values from the $latestRecipes array.
// We use these ids so we can avoid showing the same recipes again in the random section.
$latestIds = array_column($latestRecipes, 'id');

// Prepare an empty array for the random recipes.
// This gives $randomRecipes a safe default value in case no recipes are found at first.
$randomRecipes = [];

// Try to get random recipes that are not already in the latest recipes section.
if (!empty($latestIds)) {

    // Create the correct number of placeholders for the NOT IN query.
    // array_fill() creates an array of question marks, and implode() joins them into a comma-separated string.
    // This helps the query match however many latest recipe ids we have.
    $placeholders = implode(',', array_fill(0, count($latestIds), '?'));

    // This creates a prepared SQL statement to fetch random recipes,
    // excluding the ones already shown in the latest recipes section.
    $stmtRandom = $dbh->prepare("
        SELECT 
            recipes.id,
            recipes.recipe_name,
            recipes.image,
            recipes.total_calories,
            recipes.created_at,
            users.username
        FROM recipes
        INNER JOIN users ON recipes.user_id = users.id
        WHERE recipes.id NOT IN ($placeholders)
        ORDER BY RAND()
        LIMIT 6
    ");

    // This runs the random recipe query and sends in the latest recipe ids
    // so they can be excluded from the results.
    $stmtRandom->execute($latestIds);

    // fetchAll(PDO::FETCH_ASSOC) stores all matching random recipes in the $randomRecipes array.
    $randomRecipes = $stmtRandom->fetchAll(PDO::FETCH_ASSOC);
}

// Fallback: if there are no extra recipes outside the latest ones,
// we just show random recipes from the full recipes table instead.
if (empty($randomRecipes)) {

    // This creates a prepared SQL statement to fetch random recipes from the full table.
    $stmtRandom = $dbh->prepare("
        SELECT 
            recipes.id,
            recipes.recipe_name,
            recipes.image,
            recipes.total_calories,
            recipes.created_at,
            users.username
        FROM recipes
        INNER JOIN users ON recipes.user_id = users.id
        ORDER BY RAND()
        LIMIT 6
    ");

    // This runs the fallback random recipe query.
    $stmtRandom->execute();

    // Store the results as an associative array in $randomRecipes.
    $randomRecipes = $stmtRandom->fetchAll(PDO::FETCH_ASSOC);
}

// Add the total number of likes to each random recipe.
// This loops through the $randomRecipes array one recipe at a time
// and adds a likes_count value to each recipe.
foreach ($randomRecipes as &$recipe) {
    $recipe['likes_count'] = getRecipeLikes($recipe['id']);
}

// Clear the reference after the loop.
unset($recipe);
