<?php
// We start the session here so the page can access session data.
session_start();

// We load the files needed for error handling and database access.
// Please see index.php for the __DIR__ explanation.
require_once __DIR__ . '/partials/display_error.php';
require_once __DIR__ . '/assets/config/db.php';

// If the user is not logged in, send them back to the homepage.
// isset($_SESSION['user_id']) checks whether a logged-in user's id exists in the session.
// We wanted recipe editing to be available only to the person who uploaded the recipe.
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// Try to get the recipe ID either from the URL or from the form.
// $_GET['id'] is used when the user first opens the edit page from a link.
// $_POST['recipe_id'] is used when the form is submitted.
// ?? 0 means that if neither value exists, it safely falls back to 0.
$recipeId = (int) ($_GET['id'] ?? $_POST['recipe_id'] ?? 0);

// If the ID is not valid, return to the profile page.
// We use <= 0 because a valid recipe id should be a positive number.
if ($recipeId <= 0) {
    header('Location: profile.php');
    exit();
}

// Fetch the recipe from the database, but only if it belongs to the logged-in user.
// This creates a prepared SQL statement and stores it in $stmt.
// We added the user_id check as a safety step so users cannot edit someone else's recipe.
$stmt = $dbh->prepare("
    SELECT id, recipe_name, category, image, cooking_time, total_calories, ingredients, instructions
    FROM recipes
    WHERE id = :id
      AND user_id = :user_id
    LIMIT 1
");

// This runs the prepared query and safely sends in the recipe id and the logged-in user's id.
$stmt->execute([
    ':id' => $recipeId,
    ':user_id' => $_SESSION['user_id']
]);

// fetch() gets the matching recipe row from the database and stores it in $recipe.
// If no matching row is found, $recipe will be false.
$recipe = $stmt->fetch(PDO::FETCH_ASSOC);

// If no matching recipe was found, go back to the profile page.
// This can happen if the recipe does not exist or if it does not belong to the logged-in user.
if (!$recipe) {
    header('Location: profile.php');
    exit();
}

// Check if the user submitted the edit form.
// $_SERVER['REQUEST_METHOD'] === 'POST' checks that the form was sent with POST,
// and isset($_POST['update_recipe']) checks that the submit button for updating was clicked.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_recipe'])) {

    // Collect the updated values from the form and remove any extra spaces.
    // We also convert the number fields into integers before using them.
    $recipe_name = trim($_POST['recipe_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $cooking_time = (int) ($_POST['cooking_time'] ?? 0);
    $total_calories = (int) ($_POST['total_calories'] ?? 0);
    $ingredients = trim($_POST['ingredients'] ?? '');
    $instructions = trim($_POST['instructions'] ?? '');

    // Make sure the user filled in all the required fields properly.
    // If anything is missing or invalid, the user is sent back with an action message in the URL.
    if (
        $recipe_name === '' ||
        $category === '' ||
        $cooking_time <= 0 ||
        $total_calories <= 0 ||
        $ingredients === '' ||
        $instructions === ''
    ) {
        header('Location: edit-recipe.php?id=' . $recipeId . '&action=empty');
        exit();
    }

    // Keep the current image unless the user uploads a new one.
    // We start by using the existing image path from the recipe.
    $imagePath = $recipe['image'];

    // Save the old image path in case we need to remove it later.
    $oldImage = $recipe['image'];

    // Track whether a new image was uploaded successfully.
    // This starts as false and only changes to true if the upload works.
    $newImageUploaded = false;

    // Check if the user selected a new image.
    // isset($_FILES['image']) checks that the file field exists,
    // and error === 0 means the upload had no PHP upload error.
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

        // Only allow common image file types.
        // in_array() checks whether the uploaded file type is in our allowed list.
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        if (in_array($_FILES['image']['type'], $allowedTypes, true)) {

            // Create a unique file name so uploaded images do not overwrite each other.
            // pathinfo() gets the file extension, strtolower() makes it lowercase,
            // and uniqid() creates a unique name for the new image.
            $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $fileName = uniqid('recipe_', true) . '.' . $extension;
            $targetPath = __DIR__ . '/assets/images/' . $fileName;

            // Move the uploaded file into the images folder.
            // If the file is moved successfully, we update the image path and mark that a new image was uploaded.
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = 'assets/images/' . $fileName;
                $newImageUploaded = true;
            }
        }
    }

    // Update the recipe in the database with the new values.
    // This creates a prepared UPDATE query so the edited recipe can be saved safely.
    $stmtUpdate = $dbh->prepare("
        UPDATE recipes
        SET recipe_name = :recipe_name,
            category = :category,
            image = :image,
            cooking_time = :cooking_time,
            total_calories = :total_calories,
            ingredients = :ingredients,
            instructions = :instructions
        WHERE id = :id
          AND user_id = :user_id
    ");

    // This runs the update query and sends in all the edited values securely.
    $stmtUpdate->execute([
        ':recipe_name' => $recipe_name,
        ':category' => $category,
        ':image' => $imagePath,
        ':cooking_time' => $cooking_time,
        ':total_calories' => $total_calories,
        ':ingredients' => $ingredients,
        ':instructions' => $instructions,
        ':id' => $recipeId,
        ':user_id' => $_SESSION['user_id']
    ]);

// If a new image was uploaded, we remove the old one.
// We do not delete the default recipe image.
if ($newImageUploaded && !empty($oldImage) && $oldImage !== 'assets/images/default-recipe.jpg') {
    // Build the full path to the old image file.
    $oldImageFullPath = __DIR__ . '/' . $oldImage;

    // Delete the old image if it still exists as a real file.
    if (file_exists($oldImageFullPath) && is_file($oldImageFullPath)) {
        unlink($oldImageFullPath);
    }
}

    // After saving, send the user back to the profile page with a success message.
    header('Location: profile.php?action=recipeupdated');
    exit();
}

// Load the header before showing the page content.
require __DIR__ . '/partials/header.php';
?>

<main class="container py-5">
  <div class="row justify-content-center">
    <!-- We centered the form here so it stays nicely placed on the page -->

    <div class="col-12 col-md-10 col-lg-8">
      <!-- We used responsive column sizes so the form looks better on different screen sizes -->

      <div class="card shadow-sm border-0 rounded-4">
        <!-- We placed the form inside a card to make the whole section look cleaner -->

        <div class="card-body p-4 p-md-5">
          <!-- We added padding here so the content has more breathing room -->

          <h1 class="text-center mb-4">Edit Recipe</h1>

          <?php if (isset($_GET['action']) && $_GET['action'] === 'empty'): ?>
            <!-- We show this warning if the user tries to save without filling in everything -->
            <div class="alert alert-warning">Please fill in all required fields.</div>
          <?php endif; ?>

          <form action="edit-recipe.php" method="post" enctype="multipart/form-data">
            <!-- This form is used to update the recipe details and replace the image if needed.
            We use enctype="multipart/form-data" because the form also allows file upload. -->

            <input type="hidden" name="recipe_id" value="<?= $recipe['id']; ?>">
            <!-- We keep the recipe id hidden here so the correct recipe gets updated when the form is submitted -->

            <div class="mb-3">
              <label for="recipe_name" class="form-label">Recipe Name</label>
              <input type="text" name="recipe_name" id="recipe_name" class="form-control" value="<?= htmlspecialchars($recipe['recipe_name']); ?>">
            </div>

            <div class="mb-3">
              <label for="category" class="form-label">Category</label>
              <select name="category" id="category" class="form-select">
                <option value="appetizer" <?= $recipe['category'] === 'appetizer' ? 'selected' : ''; ?>>Appetizer</option>
                <option value="main" <?= $recipe['category'] === 'main' ? 'selected' : ''; ?>>Main</option>
                <option value="dessert" <?= $recipe['category'] === 'dessert' ? 'selected' : ''; ?>>Dessert</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="image" class="form-label">Replace Image</label>
              <input type="file" name="image" id="image" class="form-control" accept="image/*">
            </div>

            <div class="mb-3">
              <label for="cooking_time" class="form-label">Cooking Time</label>
              <input type="number" name="cooking_time" id="cooking_time" class="form-control" min="1" value="<?= htmlspecialchars($recipe['cooking_time']); ?>">
            </div>

            <div class="mb-3">
              <label for="total_calories" class="form-label">Total Calories</label>
              <input type="number" name="total_calories" id="total_calories" class="form-control" min="1" value="<?= htmlspecialchars($recipe['total_calories']); ?>">
            </div>

            <div class="mb-3">
              <label for="ingredients" class="form-label">Ingredients</label>
              <textarea name="ingredients" id="ingredients" class="form-control" rows="5"><?= htmlspecialchars($recipe['ingredients']); ?></textarea>
            </div>

            <div class="mb-4">
              <label for="instructions" class="form-label">Instructions</label>
              <textarea name="instructions" id="instructions" class="form-control" rows="6"><?= htmlspecialchars($recipe['instructions']); ?></textarea>
            </div>

            <div class="d-grid">
              <!-- We made the button full width so it feels more balanced and easier to click -->
              <button type="submit" name="update_recipe" class="btn btn-purple btn-lg">Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>


<?php
// Load the footer.
require_once __DIR__ . '/partials/footer.php';
?>