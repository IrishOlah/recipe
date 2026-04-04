<?php
// We start the session here so the page can access session data when needed.
session_start();

// We load the files needed for recipe functions, error handling, and the page header.
// Please see index.php for the __DIR__ explanation.
require_once __DIR__ . '/assets/functions/recipe_functions.php';
require_once __DIR__ . '/partials/display_error.php';
require_once __DIR__ . '/partials/header.php';

// First, we check if a recipe id exists in the URL and make sure it is numeric.
// isset($_GET['id']) checks whether the URL contains an id value,
// and is_numeric() makes sure that value is a number before we use it.
// If either check fails, the page stops and shows a simple message instead.
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  echo "Recipe not found";
  exit;
}

// We convert the id from the URL into an integer before using it.
// (int) makes sure the value is treated as a number.
$id = (int) $_GET['id'];

// We fetch the recipe from the database based on that id.
// getRecipeById() is a custom function that finds the matching recipe and returns its information.
$recipe = getRecipeById($id);

// If no recipe was found, we stop the page and show a simple message.
// !$recipe means the function did not return a valid recipe.
if (!$recipe) {
  echo "Recipe not found";
  exit;
}

// We also get the total number of likes for this recipe.
// getRecipeLikes() is a custom function that counts how many likes belong to this recipe.
$likes = getRecipeLikes($recipe['id']);

// We check whether the user is logged in so we can control which buttons should be active.
// isset($_SESSION['user_id']) becomes true only if a logged-in user's id exists in the session.
$isLoggedIn = isset($_SESSION['user_id']);

// Check if there is a feedback message in the URL after liking.
// ?? '' means that if no action value exists, $action will safely become an empty string instead.
$action = $_GET['action'] ?? '';
?>

<main class="container py-5">

  <div class="row justify-content-center">
    <div class="col-lg-10">

      <div class="card border-0 shadow-lg overflow-hidden">

        <!-- We placed the recipe image in its own section to make it stand out more and look more organized-->
        <div class="text-center bg-light py-4">
          <img
            src="<?= htmlspecialchars($recipe['image']); ?>"
            class="img-fluid rounded shadow-sm"
            style="max-height: 350px; width: auto; max-width: 100%; object-fit: contain;"
            alt="<?= htmlspecialchars($recipe['recipe_name']); ?>">
        </div>

        <div class="card-body p-4 p-md-5">

          <h1 class="mb-3"><?= htmlspecialchars($recipe['recipe_name']); ?></h1>

          <!-- This checks if the action value in the URL is "liked".
          If it is, PHP shows a success message to confirm that the recipe was liked. -->
          <?php if ($action === 'liked'): ?>
            <div class="alert alert-success">
              You liked this recipe.
            </div>
          <?php endif; ?>

          <!-- This checks if the action value in the URL is "alreadyliked".
          If it is, PHP shows a warning message to explain that the recipe was already liked before. -->
          <?php if ($action === 'alreadyliked'): ?>
            <div class="alert alert-warning">
              You have already liked this recipe.
            </div>
          <?php endif; ?>

          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <div class="p-3 bg-light rounded">
                <strong>By:</strong><br>
                <?= htmlspecialchars($recipe['username']); ?>
              </div>
            </div>

            <div class="col-md-4">
              <div class="p-3 bg-light rounded">
                <strong>Cooking time:</strong><br>
                <?= htmlspecialchars($recipe['cooking_time']); ?> minutes
              </div>
            </div>

            <div class="col-md-4">
              <div class="p-3 bg-light rounded">
                <strong>Calories:</strong><br>
                <?= htmlspecialchars($recipe['total_calories']); ?> kcal
              </div>
            </div>
          </div>

          <div class="d-flex flex-wrap gap-3 mb-3">

            <?php if ($isLoggedIn): ?>
              <!-- If the user is logged in, we let them like the recipe.
              $isLoggedIn is true only when a user_id exists in the session,
              which means the user has logged in successfully. -->
              <form method="POST" action="assets/functions/like_recipe.php" class="m-0">
                <!-- This hidden input stores the current recipe id without showing it on the page.
                It is sent with the form so like_recipe.php knows which recipe should receive the like. -->
                <input type="hidden" name="recipe_id" value="<?= $recipe['id']; ?>">
                <button type="submit" class="btn btn-danger">❤️ Like</button>
              </form>

              <!-- We also allow sharing when the user is logged in.
              This link sends the current recipe page URL to Facebook's share dialog. We use facebook as an example-->
              <a
                href="https://www.facebook.com/sharer/sharer.php?u=http://localhost/recipe.php?id=<?= $recipe['id']; ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-primary">
                Share
              </a>
            <?php else: ?>
              <!-- If the user is not logged in, these buttons stay disabled.
              This is controlled by the else part, which runs only when $isLoggedIn is false. -->
              <button type="button" class="btn btn-danger" disabled>❤️ Like</button>
              <button type="button" class="btn btn-primary" disabled>Share</button>
            <?php endif; ?>

            <!-- This shows the current number of likes for the recipe.
            We use the $likes variable, which was fetched earlier from the database. -->
            <span class="btn btn-outline-danger disabled">❤️ <?= $likes ?> likes</span>

            <!-- This button takes the user to the All Recipes page -->
            <a href="browse.php?category=all" class="btn btn-purple">
              Explore more recipes
            </a>
          </div>

          <?php if (!$isLoggedIn): ?>
            <!-- We show this message only when the user is not logged in.
            !$isLoggedIn means the session does not contain a logged-in user id. -->
            <div class="alert alert-warning">
              You need to log in to like or share recipes.
            </div>
          <?php endif; ?>

          <section class="mb-5">
            <h2 class="h3 mb-3 border-bottom pb-2">Ingredients</h2>
            <div class="bg-light p-4 rounded">
              <!-- We use nl2br() together with htmlspecialchars() so the ingredient list keeps its line breaks
              while the text remains safer to display in the browser. -->
              <p class="mb-0"><?= nl2br(htmlspecialchars($recipe['ingredients'])); ?></p>
            </div>
          </section>

          <section>
            <h2 class="h3 mb-3 border-bottom pb-2">Instructions</h2>
            <div class="bg-light p-4 rounded">
              <!-- We also keep the line breaks here so the cooking steps stay easier to read.
              nl2br() changes line breaks into HTML <br> tags when the text is shown. -->
              <p class="mb-0"><?= nl2br(htmlspecialchars($recipe['instructions'])); ?></p>
            </div>
          </section>

          <!-- Comment section. This part is not functional and is included for design purposes only. -->
          <section class="mt-5">
            <h2 class="h3 mb-3 border-bottom pb-2">Comments</h2>

            <!-- This comment form is not connected to the database -->
            <div class="card border-0 shadow-sm mb-4">
              <div class="card-body">
                <form>
                  <div class="mb-3">
                    <label for="comment_name" class="form-label">Name</label>
                    <input
                      type="text"
                      id="comment_name"
                      class="form-control"
                      placeholder="Enter your name">
                  </div>

                  <div class="mb-3">
                    <label for="comment_text" class="form-label">Your Comment</label>
                    <textarea
                      id="comment_text"
                      class="form-control"
                      rows="4"
                      placeholder="Write your comment here..."></textarea>
                  </div>

                  <button type="button" class="btn btn-purple">Post Comment</button>
                </form>
              </div>
            </div>

            <!-- Sample comments only and added to show the layout design. NOTE: You will see the same comments on all recipes -->
            <div class="card border-0 shadow-sm mb-3">
              <div class="card-body">
                <h5 class="mb-1">Maria</h5>
                <small class="text-muted">2 hours ago</small>
                <p class="mt-2 mb-0">
                  This recipe looks so delicious and easy to follow. I want to try making it this weekend.
                </p>
              </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
              <div class="card-body">
                <h5 class="mb-1">Daniel</h5>
                <small class="text-muted">1 day ago</small>
                <p class="mt-2 mb-0">
                  I really like how clear the instructions are. The photo also makes the dish look very inviting.
                </p>
              </div>
            </div>
          </section>
          <!-- END OF COMMENT SECTION -->

        </div>
      </div>

    </div>
  </div>


<?php
// This loads the footer.
require_once __DIR__ . '/partials/footer.php';
?>