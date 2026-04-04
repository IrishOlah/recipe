<?php
// We start the session here so the page can access session data when needed.
session_start();

// We load the files needed for error handling, database access, and the shared page layout.
// Please see index.php for the __DIR__ explanation.
require_once __DIR__ . '/partials/display_error.php';
require_once __DIR__ . '/assets/config/db.php';
require_once __DIR__ . '/partials/header.php';
?>

<main>

  <!-- This is the featured banner section at the top of the page -->
  <section class="featured-banner">
    <div class="container-fluid px-0">
      <div class="container py-4">

        <?php
        // We allow these category values, including "all" for showing every recipe.
        $allowedCategories = ['all', 'appetizer', 'main', 'dessert'];

        // We get the category from the URL.
        // If no category is selected, it falls back to "all" by default.
        $category = $_GET['category'] ?? 'all';

        // We clean the value first by removing extra spaces and changing it to lowercase.
        // This helps keep the category format consistent before we validate it.
        $category = strtolower(trim($category));

        // If the category from the URL is not in the allowed list,
        // we fall back to "all" so the page still works safely.
        if (!in_array($category, $allowedCategories, true)) {
            $category = 'all';
        }

        // We change the page heading depending on which category is being viewed.
        if ($category === 'all') {
            echo '<h2 class="text-center mb-4">All Recipes</h2>';
        } elseif ($category === 'appetizer') {
            echo '<h2 class="text-center mb-4">Appetizers</h2>';
        } elseif ($category === 'main') {
            echo '<h2 class="text-center mb-4">Main Recipes</h2>';
        } elseif ($category === 'dessert') {
            echo '<h2 class="text-center mb-4">Desserts</h2>';
        }

        // We use this variable to store the recipes fetched from the database.
        // It starts as an empty array in case no recipes are returned.
        $recipes = [];

        try {
            // If the user chose "all", we fetch every recipe without filtering by category.
            if ($category === 'all') {
                // This creates a prepared SQL statement and stores it in $stmt.
                $stmt = $dbh->prepare("
                    SELECT *
                    FROM recipes
                    ORDER BY created_at DESC
                ");

                // This runs the prepared query.
                $stmt->execute();

            // Otherwise, we only fetch recipes from the selected category.
            } else {
                // This creates a prepared SQL statement that filters the recipes by category.
                // LOWER(category) is used so the comparison stays consistent even if the stored text uses different letter cases.
                $stmt = $dbh->prepare("
                    SELECT *
                    FROM recipes
                    WHERE LOWER(category) = :category
                    ORDER BY created_at DESC
                ");

                // This runs the prepared query and safely sends in the selected category.
                $stmt->execute([
                    ':category' => $category
                ]);
            }

            // fetchAll() gets all matching recipe rows from the database
            // and stores them in $recipes as an associative array.
            $recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            // If something goes wrong with the database query, we show an error message.
            echo "<p>Could not fetch recipes: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
        ?>

        <!-- This filter form lets the user choose which category to show without using JavaScript -->
        <form method="get" action="browse.php" class="row justify-content-center mb-4">
          <div class="col-md-4">
            <label for="category" class="form-label">Filter by category</label>
            <select name="category" id="category" class="form-select">
              <option value="all" <?= $category === 'all' ? 'selected' : ''; ?>>All Recipes</option>
              <option value="appetizer" <?= $category === 'appetizer' ? 'selected' : ''; ?>>Appetizer</option>
              <option value="main" <?= $category === 'main' ? 'selected' : ''; ?>>Main</option>
              <option value="dessert" <?= $category === 'dessert' ? 'selected' : ''; ?>>Dessert</option>
            </select>
          </div>

          <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-purple w-100">Filter</button>
          </div>
        </form>

      </div>
    </div>
  </section>

  <!-- This section displays the recipe cards -->
  <section class="container py-5">

    <!-- This checks if the $recipes array is not empty before trying to show any recipe cards.
    If there are recipes inside the array, PHP runs this section and prints them on the page. -->
    <?php if (!empty($recipes)): ?>
      <div class="row g-4">

        <!-- This loops through each recipe stored in the $recipes array one at a time.
        For each loop, PHP temporarily stores the current recipe in $recipe
        so we can display its details inside the card layout. -->
        <?php foreach ($recipes as $recipe): ?>
          <div class="col-md-4">
            <div class="card h-100">

              <!-- We made the image clickable so the user can go straight to the recipe page -->
              <a href="recipe.php?id=<?= $recipe['id']; ?>">
                <img
                  src="<?= htmlspecialchars($recipe['image']); ?>"
                  class="card-img-top"
                  alt="<?= htmlspecialchars($recipe['recipe_name']); ?>"
                >
              </a>

              <div class="card-body">
                <h3 class="card-title">
                  <!-- We also made the recipe title clickable for easier navigation -->
                  <a href="recipe.php?id=<?= $recipe['id']; ?>" class="text-decoration-none text-dark">
                    <?= htmlspecialchars($recipe['recipe_name']); ?>
                  </a>
                </h3>

                <?php if (!empty($recipe['description'])): ?>
                  <!-- We only show the description if one exists in the database -->
                  <p class="card-text">
                    <?= htmlspecialchars($recipe['description']); ?>
                  </p>
                <?php endif; ?>

                <?php if (!empty($recipe['total_calories'])): ?>
                  <!-- We only show the calories if the recipe has a calorie value -->
                  <p class="card-text mb-3">
                    <strong>Calories:</strong>
                    <?= htmlspecialchars($recipe['total_calories']); ?> kcal
                  </p>
                <?php endif; ?>

                <a href="recipe.php?id=<?= $recipe['id']; ?>" class="btn btn-sm btn-purple">View recipe</a>
              </div>

            </div>
          </div>
        <?php endforeach; ?>

      </div>
    <?php else: ?>
      <!-- If no recipes match the selected category, we show this fallback message -->
      <p class="text-center">No recipes found in this category.</p>
    <?php endif; ?>
  </section>


<?php
// This loads the footer.
require_once __DIR__ . '/partials/footer.php';
?>