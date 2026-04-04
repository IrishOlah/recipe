<?php
session_start(); // We start the session here so PHP can store and access session data.

// Load the files needed for this page.
// We used require_once together with __DIR__ so PHP can load the correct file using the current file's exact folder path,
// which makes the include more reliable and helps prevent path errors if the file is called from a different location.
// require_once also helps prevent the same file from being included more than once.
require_once __DIR__ . '/partials/display_error.php'; // Loads our custom error display settings.
require_once __DIR__ . '/assets/config/db.php'; // Connects the page to the database.
require_once __DIR__ . '/assets/functions/session.login.php'; // Handles the login form and creates a session if the login works.
require_once __DIR__ . '/assets/functions/select.php'; // Fetches recipe data and creates variables like $latestRecipes and $randomRecipes for the homepage sections.
require_once __DIR__ . '/partials/header.php'; // Loads the header section of the page.

// We use this variable to store login, logout, and login-error messages that can be shown on the page.
// It starts empty, and if an action occurs, a message is saved here and shown on the page.
$alertMessage = '';

// This checks if the URL contains a value called "action".
// The if statement runs only when that value exists.
// isset() makes sure the variable is actually there so the code does not cause an error.
// $_GET is used to read information sent through the URL.
// ['action'] refers to the specific parameter named action.
// We use this to know what just happened (for example login success or error) and show the correct message.
if (isset($_GET['action'])) {

    // The user submitted the form without filling in all required fields.
    if ($_GET['action'] === 'empty') {
        $alertMessage = 'Please enter email and password.';
    }

    // No account matched the email that was entered.
    if ($_GET['action'] === 'nouser') {
        $alertMessage = 'No account found with that email.';
    }

    // The entered password did not match the account.
    if ($_GET['action'] === 'wrongpassword') {
        $alertMessage = 'Wrong password.';
    }

    // Login worked successfully.
    if ($_GET['action'] === 'success') {
        $alertMessage = 'Welcome back! You’re now logged in — click Profile to view your account.';
    }

    // The user logged out successfully.
    if ($_GET['action'] === 'logout') {
        $alertMessage = 'Logged out successfully.';
    }
}
?>

<!-- Main page content -->
<main>

  <section class="featured-banner"> <!-- Featured banner section -->

    <div class="container-fluid px-0"> <!-- This full-width container lets the banner stretch across the page -->

      <div class="container py-4"> <!-- Inner container with vertical padding to give the heading some space -->
        <h1>Featured Recipes</h1> <!-- Main heading for the page -->
      </div>

    </div>
  </section>

  <?php if ($alertMessage !== ''): ?> <!-- Show the alert only when there is actually a message to display -->

    <div class="container py-3"> <!-- Container used to position the alert nicely on the page -->

      <div class="alert alert-purple text-center mb-0"> <!-- Styled alert box with centered text -->
        <?= htmlspecialchars($alertMessage); ?> <!-- htmlspecialchars converts special characters into safe HTML output, which helps prevent broken markup and makes the message safer to display in the browser. -->
      </div>

    </div>

  <?php endif; ?>

  <!-- Latest Recipes section -->
  <section class="container py-5">

    <h2 class="mb-4">Latest Recipes</h2> <!-- Section heading -->

    <div class="row g-4"> <!-- Bootstrap row with spacing between the recipe cards -->

      <!-- This checks if the $latestRecipes variable is not empty before trying to show the recipe cards.
      We used !empty() so the code only loops through the recipes when there is actually data inside the variable.
      If there are recipes available, PHP runs the code in this section and displays them on the page. -->
      <?php if (!empty($latestRecipes)): ?>

      <!-- This loops through all items in the $latestRecipes array one by one.
      For each recipe in the list, PHP temporarily stores it in the variable $recipe,
      so we can display its details, such as the image, name, and calories, inside the card layout. -->
      <?php foreach ($latestRecipes as $recipe): ?>
          <div class="col-md-4"> <!-- Each card takes up one-third of the row on medium screens and larger -->

            <div class="card h-100"> <!-- h-100 helps keep the cards the same height -->
              <a href="recipe.php?id=<?= $recipe['id']; ?>" class="text-decoration-none">
                <img
                  src="<?= htmlspecialchars($recipe['image']); ?>"
                  class="card-img-top"
                  alt="<?= htmlspecialchars($recipe['recipe_name']); ?>"
                >
              </a> <!-- Clickable recipe image -->

              <div class="card-body"> <!-- Main content area inside the card -->
                <h3 class="card-title">
                  <a href="recipe.php?id=<?= $recipe['id']; ?>" class="text-decoration-none text-dark">
                    <?= htmlspecialchars($recipe['recipe_name']); ?>
                  </a>
                </h3> <!-- Recipe title linked to the full recipe page -->

                <p class="card-text mb-1">
                  <strong>By:</strong>
                  <?= htmlspecialchars($recipe['username']); ?>
                </p> <!-- Shows who created the recipe -->

                <p class="card-text mb-1">
                  <strong>Calories:</strong>
                  <?= htmlspecialchars($recipe['total_calories']); ?> kcal
                </p> <!-- Shows the total calories for the recipe -->

                <p class="card-text mb-3">
                  <strong>Likes:</strong>
                  ❤️ <?= (int) $recipe['likes_count']; ?>
                </p> <!-- Shows how many likes the recipe has, and (int) makes sure the value is treated and displayed as a number. -->

                <a href="recipe.php?id=<?= $recipe['id']; ?>" class="btn btn-purple">
                  View recipe
                </a>

              </div>
            </div>
          </div>
        <?php endforeach; ?>

      <?php else: ?> <!-- Fallback message in case there are no recipes to show yet -->

        <div class="col-12">
          <div class="alert alert-info">No recipes available yet.</div>
        </div>

      <?php endif; ?>
    </div>
  </section>

  <!-- Discover More Recipes section -->
  <section class="container py-5">

    <h2 class="mb-4">Discover More Recipes</h2> <!-- Section heading -->

    <div class="row g-4"> <!-- Bootstrap row used for the suggested random recipes -->
                          <!-- This section uses $randomRecipes so it can show different recipes from the latest ones above -->

      <!-- This checks if the $randomRecipes variable is not empty before trying to display the suggested recipe cards.
      If there are recipes inside the variable, PHP runs this section and shows them on the page. -->
      <?php if (!empty($randomRecipes)): ?>

        <!-- This loops through each recipe stored in the $randomRecipes array one at a time.
        Each recipe is temporarily saved in $recipe so we can print its details inside the card layout. -->
        <?php foreach ($randomRecipes as $recipe): ?>
          <div class="col-md-4">
            <div class="card h-100">

              <a href="recipe.php?id=<?= $recipe['id']; ?>" class="text-decoration-none">
                <img
                  src="<?= htmlspecialchars($recipe['image']); ?>"
                  class="card-img-top"
                  alt="<?= htmlspecialchars($recipe['recipe_name']); ?>"
                >
              </a> <!-- Clickable recipe image -->

              <div class="card-body">

                <h3 class="card-title">
                  <a href="recipe.php?id=<?= $recipe['id']; ?>" class="text-decoration-none text-dark">
                    <?= htmlspecialchars($recipe['recipe_name']); ?>
                  </a>
                </h3> <!-- Recipe title linked to its own page -->

                <p class="card-text mb-1">
                  <strong>By:</strong>
                  <?= htmlspecialchars($recipe['username']); ?>
                </p> <!-- Shows the recipe author's username -->

                <p class="card-text mb-1">
                  <strong>Calories:</strong>
                  <?= htmlspecialchars($recipe['total_calories']); ?> kcal
                </p> <!-- Shows the calorie amount -->

                <p class="card-text mb-3">
                  <strong>Likes:</strong>
                  ❤️ <?= (int) $recipe['likes_count']; ?>
                </p> <!-- Shows the total number of likes, and (int) makes sure the value is treated and displayed as a number. -->

                <a href="recipe.php?id=<?= $recipe['id']; ?>" class="btn btn-purple">
                  View recipe
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>

      <?php else: ?> <!-- Fallback message if there are not enough recipes to suggest -->

        <div class="col-12">
          <div class="alert alert-info">More recipes coming soon.</div>
        </div>
      <?php endif; ?>
    </div>
  </section>

<?php
// Load the footer.
require_once __DIR__ . '/partials/footer.php';
?>