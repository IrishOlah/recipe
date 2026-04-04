<?php 
// Load the database connection so we can work with the database
require_once __DIR__ . "/../config/db.php";

// Function that gets one recipe from the database based on its id
function getRecipeById($id)
{
    // Use the global database connection
    global $dbh;

    // Prepare a query that gets the recipe data
    // We also join the users table so we can show who created the recipe
    $stmt = $dbh->prepare("
        SELECT recipes.*, users.username
        FROM recipes
        JOIN users ON recipes.user_id = users.id
        WHERE recipes.id = ?
    ");

    // Convert the id to an integer before using it in the query
    $stmt->execute([(int) $id]);

    // Return the recipe as an associative array
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Function that adds a like to a recipe
function addLike($recipe_id, $user_id)
{
    // Use the global database connection
    global $dbh;

    // Use INSERT IGNORE so the same user cannot like the same recipe more than once
    $stmt = $dbh->prepare("
        INSERT IGNORE INTO recipe_likes (recipe_id, user_id)
        VALUES (?, ?)
    ");

    // Convert both values to integers before sending them to the query
    $stmt->execute([(int) $recipe_id, (int) $user_id]);
}

// Function that checks if the logged-in user has already liked the recipe
function hasUserLikedRecipe($recipe_id, $user_id)
{
    // Use the global database connection
    global $dbh;

    // Prepare a query that checks if a like already exists
    $stmt = $dbh->prepare("
        SELECT id
        FROM recipe_likes
        WHERE recipe_id = ? AND user_id = ?
        LIMIT 1
    ");

    // Convert both values to integers before using them
    $stmt->execute([(int) $recipe_id, (int) $user_id]);

    // Return true if we find a match, otherwise false
    return $stmt->fetch() ? true : false;
}

// Function that gets the total number of likes for a recipe
function getRecipeLikes($recipe_id)
{
    // Use the global database connection
    global $dbh;

    // Prepare a query that counts how many likes the recipe has
    $stmt = $dbh->prepare("
        SELECT COUNT(*)
        FROM recipe_likes
        WHERE recipe_id = ?
    ");

    // Convert the recipe id to an integer before running the query
    $stmt->execute([(int) $recipe_id]);

    // Return the total number of likes
    return $stmt->fetchColumn();
}