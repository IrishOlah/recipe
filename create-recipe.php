<?php
// We start the session here so the page can remember who the user is.
session_start();

// We load the files needed for error handling, database access, and recipe insertion.
// Please see index.php for the __DIR__ explanation.
require_once __DIR__ . '/partials/display_error.php';
require_once __DIR__ . '/assets/config/db.php';
require_once __DIR__ . '/assets/functions/insert_recipe.php';

// Protect this page so only logged-in users can access it.
// isset($_SESSION['user_id']) checks whether a user id exists in the session,
// and empty() makes sure it is not blank.
// If no valid user id is found, the user is sent back to the homepage.
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('Location: index.php');

    // Stop the script so the rest of the page does not load.
    exit();
}

// Load the header section of the page.
require __DIR__ . '/partials/header.php';
?>

<!-- Main content area with Bootstrap container and spacing -->
<main class="container py-5">

  <div class="row justify-content-center">
    <!-- We center the content so the form sits nicely in the middle -->

    <div class="col-12 col-md-10 col-lg-8">
      <!-- We used responsive width so the form stays full width on small screens
           and becomes narrower on larger screens for a cleaner layout -->

      <div class="card shadow-sm border-0 rounded-4">
        <!-- We placed the form inside a card to keep the section organized and easier to read -->

        <div class="card-body p-4 p-md-5">
          <!-- We added extra padding here so the form has more breathing room -->

          <h1 class="text-center mb-4">Add Recipe</h1>

          <?php
          // Check if there is an action value in the URL.
          // isset($_GET['action']) makes sure the action value exists before PHP tries to use it.
          if (isset($_GET['action'])) {

              // If the form was submitted with missing fields, show a warning message.
              if ($_GET['action'] === 'empty') {
                  echo '<div class="alert alert-warning">Please fill in all required fields.</div>';
              }
          }
          ?>

          <form action="create-recipe.php" method="post" enctype="multipart/form-data">
            <!-- This form sends the recipe data back to the same page when it is submitted.
            We also use enctype="multipart/form-data" because the form allows image upload,
            and this is needed when files are being sent through the form. -->

            <div class="mb-3">
              <label for="recipe_name" class="form-label">Recipe Name</label>
              <!-- The recipe name entered here will be sent through the form
              and can be read in PHP as $_POST['recipe_name'] -->
              <input type="text" name="recipe_name" id="recipe_name" class="form-control">
            </div>

            <div class="mb-3">
              <label for="category" class="form-label">Category</label>

              <!-- The selected category will be sent through the form
              and can be read in PHP as $_POST['category'] -->
              <select name="category" id="category" class="form-select">
                <option value="">Select category</option>
                <option value="appetizer">Appetizer</option>
                <option value="main">Main</option>
                <option value="dessert">Dessert</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="image" class="form-label">Recipe Image</label>

              <!-- This allows the user to upload an image file.
              Uploaded files are handled separately from normal form fields
              and can be accessed in PHP through $_FILES['image']. -->
              <input type="file" name="image" id="image" class="form-control" accept="image/*">
            </div>

            <div class="mb-3">
              <label for="cooking_time" class="form-label">Cooking Time (minutes)</label>

              <!-- We used a number field here so the user can only enter numeric values for cooking time -->
              <input type="number" name="cooking_time" id="cooking_time" class="form-control" min="1">
            </div>

            <div class="mb-3">
              <label for="total_calories" class="form-label">Total Calories</label>

              <!-- This is also a number field so the calories are entered as a numeric value -->
              <input type="number" name="total_calories" id="total_calories" class="form-control" min="1">
            </div>

            <div class="mb-3">
              <label for="ingredients" class="form-label">Ingredients</label>

              <!-- We used a textarea here because the ingredients list can be longer than a single line -->
              <textarea name="ingredients" id="ingredients" class="form-control" rows="5" placeholder="List ingredients here..."></textarea>
            </div>

            <div class="mb-4">
              <label for="instructions" class="form-label">Instructions</label>

              <!-- We used another textarea here because the cooking steps can also be long and need multiple lines -->
              <textarea name="instructions" id="instructions" class="form-control" rows="6" placeholder="Write the cooking steps here..."></textarea>
            </div>

            <div class="d-grid">
              <!-- We made the button full width so it looks more balanced and easier to click -->

              <button type="submit" name="create_recipe" class="btn btn-purple btn-lg">
                Save Recipe
              </button>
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