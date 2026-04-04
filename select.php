<?php
// This file should only run when all of these conditions are true:
// 1) the page receives a POST request
// 2) the "create_recipe" button was clicked
// 3) the user is logged in and has a user_id stored in the session
// $_SERVER['REQUEST_METHOD'] === 'POST' checks how the form was submitted,
// isset($_POST['create_recipe']) checks that the correct submit button was used,
// and isset($_SESSION['user_id']) confirms that a logged-in user exists.
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['create_recipe']) &&
    isset($_SESSION['user_id'])
) {

    // Validation: check if any required fields are empty.
    // empty() checks whether a value is missing or blank.
    // If any required field is missing, we send the user back with an error message.
    if (
        empty($_POST['recipe_name']) ||
        empty($_POST['category']) ||
        empty($_POST['cooking_time']) ||
        empty($_POST['total_calories']) ||
        empty($_POST['ingredients']) ||
        empty($_POST['instructions'])
    ) {
        // Redirect back to the create recipe page.
        // We add ?action=empty so the page can read the URL and show a warning message.
        header('Location: create-recipe.php?action=empty');
        exit();
    }

    // Clean and store the submitted form values.

    // trim() removes extra spaces from the beginning and end of the recipe name.
    $recipe_name = trim($_POST['recipe_name']);

    // trim() also removes extra spaces from the category value.
    $category = trim($_POST['category']);

    // (int) converts the cooking time into an integer so it is treated as a number.
    $cooking_time = (int) $_POST['cooking_time'];

    // (int) also converts total calories into an integer.
    $total_calories = (int) $_POST['total_calories'];

    // Remove extra spaces from the ingredients field.
    $ingredients = trim($_POST['ingredients']);

    // Remove extra spaces from the instructions field.
    $instructions = trim($_POST['instructions']);

    // Set a default image path.
    // We use this image if the user does not upload their own recipe photo.
    $image = 'assets/images/default-recipe.jpg';

    // Check if the user uploaded an image.
    // isset($_FILES['image']) checks that the file field exists,
    // and error === 0 means the upload did not cause a PHP upload error.
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

        // List of allowed image types.
        // We only accept these formats for safety and consistency.
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        // Check if the uploaded file is one of the allowed image types.
        // in_array() checks whether the uploaded file type is in our allowed list.
        if (in_array($_FILES['image']['type'], $allowedTypes, true)) {

            // Get the file extension from the original file name.
            // pathinfo(..., PATHINFO_EXTENSION) takes the last part of the filename, such as jpg or png.
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

            // Create a unique file name so uploaded images do not overwrite each other.
            // uniqid() creates a unique name, and then we add the original extension at the end.
            $fileName = uniqid('recipe_', true) . '.' . $extension;

            // Create the full server path where the image will be saved.
            // __DIR__ points to the current folder, which is assets/functions,
            // so '/../images/' moves up one level and into the images folder.
            $targetPath = __DIR__ . '/../images/' . $fileName;

            // Move the uploaded image from the temporary upload folder
            // into the real images folder inside the project.
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {

                // If the upload works, we update the image path.
                // This is the path that gets stored in the database and later used on the page.
                $image = 'assets/images/' . $fileName;
            }
        }
    }

    // Prepare the SQL query to insert a new recipe.
    // This creates a prepared SQL statement and stores it in $stmt.
    // We use prepare() so the query can be set up first and then safely executed with the real values.
    $stmt = $dbh->prepare("
        INSERT INTO recipes (
            user_id,
            recipe_name,
            category,
            image,
            cooking_time,
            total_calories,
            ingredients,
            instructions
        ) VALUES (
            :user_id,
            :recipe_name,
            :category,
            :image,
            :cooking_time,
            :total_calories,
            :ingredients,
            :instructions
        )
    ");

    // Execute the query and send in the actual values.
    // Each named placeholder is matched with the correct data from the form or session.
    $stmt->execute([
        // Save which logged-in user created the recipe.
        ':user_id' => $_SESSION['user_id'],

        // Save the recipe name.
        ':recipe_name' => $recipe_name,

        // Save the chosen category.
        ':category' => $category,

        // Save the image path.
        ':image' => $image,

        // Save the cooking time.
        ':cooking_time' => $cooking_time,

        // Save the total calories.
        ':total_calories' => $total_calories,

        // Save the ingredients.
        ':ingredients' => $ingredients,

        // Save the instructions.
        ':instructions' => $instructions
    ]);

    // After saving the recipe, send the user back to the profile page.
    // We add ?action=recipesuccess so the profile page can show a success message.
    header('Location: profile.php?action=recipesuccess');
    exit();
}