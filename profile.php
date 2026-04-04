<?php
// We start the session here so the page can access session data when needed.
session_start();

// We load the files needed for error handling, database access, and profile updates.
// Please see index.php for the __DIR__ explanation.
require_once __DIR__ . '/partials/display_error.php';
require_once __DIR__ . '/assets/config/db.php';
require_once __DIR__ . '/assets/functions/update_profile_image.php';
require_once __DIR__ . '/assets/functions/update_chefs_note.php';

// If a username is included in the URL, we try to show that user's profile.
// We use isset() to check that the user value exists in the URL,
// and !empty(trim(...)) to make sure it is not just blank spaces.
if (isset($_GET['user']) && !empty(trim($_GET['user']))) {
    $selectedUsername = trim($_GET['user']);

    // Prepare a query to find one user by username.
    // LIMIT 1 is enough because we only need one matching account.
    $stmtUser = $dbh->prepare("
        SELECT id, username, profile_image, chefs_note, created_at
        FROM users
        WHERE username = :username
        LIMIT 1
    ");

    // Run the prepared query and safely send in the selected username.
    // We use execute() with an array to send the username safely into the prepared statement.
    $stmtUser->execute([':username' => $selectedUsername]);

    // Fetch the matching user from the database.
    // If no user matches, this will return false.
    $user = $stmtUser->fetch();

    // If no matching user was found, we load the normal page layout
    // and show a simple warning message instead of the profile content.
    if (!$user) {
        require __DIR__ . '/partials/header.php';
        echo '<main class="container py-5"><div class="alert alert-warning">User not found.</div></main>';
        require __DIR__ . '/partials/footer.php';
        exit();
    }

    // We check if the opened profile belongs to the currently logged-in user.
    // This creates a true or false value in $isOwnProfile.
    // It becomes true only if a session user_id exists and it matches the id of the profile being viewed.
    $isOwnProfile = isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user['id'];

} else {
    // If no username is passed in the URL, we only allow logged-in users to view their own profile this way.
    // If no valid session user_id exists, we send the user back to the homepage.
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        header('Location: index.php');
        exit();
    }

    // Prepare a query to fetch the currently logged-in user's profile using the id stored in the session.
    $stmtUser = $dbh->prepare("
        SELECT id, username, profile_image, chefs_note, created_at
        FROM users
        WHERE id = :id
        LIMIT 1
    ");

    // Run the query and safely send the session user id to the database.
    $stmtUser->execute([':id' => $_SESSION['user_id']]);

    // Fetch the logged-in user's information.
    $user = $stmtUser->fetch();

    // If the logged-in user no longer exists in the database, we destroy the session
    // and return the visitor to the homepage.
    if (!$user) {
        session_destroy();
        header('Location: index.php');
        exit();
    }

    // Since this loads the profile from the logged-in user's session id,
    // we already know this is the user's own profile.
    $isOwnProfile = true;
}

// We fetch all recipes uploaded by the selected user so they can be shown on the profile page.
// This line creates a prepared SQL statement and stores it in the variable $stmtRecipes.
// We use prepare() so the query can be set up first and then safely run with the selected user's id.
$stmtRecipes = $dbh->prepare("
    SELECT id, recipe_name, image, cooking_time, total_calories, ingredients, instructions, created_at
    FROM recipes
    WHERE user_id = :user_id
    ORDER BY created_at DESC
");
$stmtRecipes->execute([':user_id' => $user['id']]);
$userRecipes = $stmtRecipes->fetchAll();

// We load the page header before showing the profile content.
require __DIR__ . '/partials/header.php';
?>

<main class="container py-5">

    <!-- We only show these feedback messages if this is the user's own profile and the URL contains an action value that tells us what just happened.
    $isOwnProfile is a true or false variable that checks whether the profile belongs to the currently logged-in user.
    && means both conditions must be true at the same time.
    isset($_GET['action']) checks whether the URL contains a value called action.
    If both parts are true, PHP shows the feedback messages in this section. -->
<?php if ($isOwnProfile && isset($_GET['action'])): ?>

        <?php if ($_GET['action'] === 'imagesuccess'): ?>
            <div class="alert alert-purple">Profile picture updated successfully.</div>
        <?php endif; ?>

        <?php if ($_GET['action'] === 'imageerror'): ?>
            <div class="alert alert-danger">Could not update profile picture. Please upload a valid image file.</div>
        <?php endif; ?>

        <?php if ($_GET['action'] === 'recipesuccess'): ?>
            <div class="alert alert-purple">Recipe added successfully.</div>
        <?php endif; ?>

        <?php if ($_GET['action'] === 'recipeupdated'): ?>
            <div class="alert alert-purple">Recipe updated successfully.</div>
        <?php endif; ?>

        <?php if ($_GET['action'] === 'recipedeleted'): ?>
            <div class="alert alert-purple">Recipe deleted successfully.</div>
        <?php endif; ?>

        <?php if ($_GET['action'] === 'biosuccess'): ?>
            <div class="alert alert-purple">Chef’s Note updated successfully.</div>
        <?php endif; ?>

        <?php if ($_GET['action'] === 'emptychefsnote'): ?>
            <div class="alert alert-warning">Please write something before saving your Chef’s Note.</div>
        <?php endif; ?>

    <?php endif; ?>

    <!-- This is the main profile section where we show the user's picture and profile details -->
    <section class="row align-items-start g-4 mb-5">
        <div class="col-md-3 text-center">
            <img
                src="<?= htmlspecialchars($user['profile_image'] ?: 'assets/images/default-profile.png'); ?>"
                alt="<?= htmlspecialchars($user['username']); ?>"
                class="img-fluid rounded-circle shadow"
                style="width: 180px; height: 180px; object-fit: cover;"
            >

            <?php if ($isOwnProfile): ?>
                <!-- We only show this form on the user's own profile so they can update their picture -->
                <form action="profile.php" method="post" enctype="multipart/form-data" class="mt-3">
                    <div class="mb-2 text-start">
                        <label for="profile_image" class="form-label">Change Profile Picture</label>
                        <input type="file" name="profile_image" id="profile_image" class="form-control" accept="image/*">
                    </div>

                    <button type="submit" name="update_profile_image" class="btn btn-purple btn-sm w-100">
                        Upload New Picture
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <div class="col-md-9">
            <h1 class="mb-2"><?= htmlspecialchars($user['username']); ?></h1>

            <p class="mb-3">
                <strong>Recipes uploaded:</strong> <?= count($userRecipes); ?>
            </p>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <h5 class="mb-3">Chef’s Note</h5>

                    <?php if (!empty($user['chefs_note'])): ?>
                        <!-- If the user has written a Chef's Note, we display it here.
                        We use nl2br() together with htmlspecialchars() so line breaks can still appear nicely
                        while the text remains safer to show in the browser. -->
                        <p class="text-muted"><?= nl2br(htmlspecialchars($user['chefs_note'])); ?></p>
                    <?php else: ?>
                        <!-- If no note has been added yet, we show a fallback message -->
                        <p class="text-muted">No note yet. Share something from your kitchen today.</p>
                    <?php endif; ?>

                    <?php if ($isOwnProfile): ?>
                        <!-- We only show this form on the user's own profile so they can update their Chef's Note -->
                        <form action="profile.php" method="post" class="mt-3">
                            <div class="mb-3">
                                <label for="bio" class="form-label">Update your Chef’s Note</label>
                                <textarea name="bio" id="bio" class="form-control" rows="4" placeholder="Share a thought, a cooking tip, or what inspires you today..."></textarea>
                            </div>

                            <button type="submit" name="update_bio" class="btn btn-outline-dark btn-sm">
                                Save Note
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- In this section we show all recipes uploaded by the selected user -->
    <section>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">
                <?= $isOwnProfile ? 'My Recipes' : htmlspecialchars($user['username']) . '\'s Recipes'; ?>
            </h2>

            <?php if ($isOwnProfile): ?>
                <!-- We only show the add recipe button on the user's own profile -->
                <a href="create-recipe.php" class="btn btn-purple">Add Recipe</a>
            <?php endif; ?>
        </div>

        <!-- This checks if the $userRecipes array contains recipe data before trying to display any cards. -->
        <?php if (!empty($userRecipes)): ?>
            <div class="row g-4">

                <!-- This loops through each recipe in the $userRecipes array one by one.
                For each loop, PHP temporarily stores the current recipe in $recipe
                so we can print its details inside the card layout. -->
                <?php foreach ($userRecipes as $recipe): ?>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <!-- We made the image clickable so the user can open the full recipe directly -->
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

                                <p class="card-text mb-1">
                                    <strong>Cooking time:</strong>
                                    <?= htmlspecialchars($recipe['cooking_time']); ?> mins
                                </p>

                                <p class="card-text mb-1">
                                    <strong>Calories:</strong>
                                    <?= htmlspecialchars($recipe['total_calories']); ?> kcal
                                </p>

                                <p class="card-text">
                                    <strong>Ingredients:</strong>
                                    <?= htmlspecialchars(mb_strimwidth($recipe['ingredients'], 0, 80, '...')); ?>
                                </p> <!-- mb_strimwidth() shortens long ingredient text so the card stays neat and does not become too tall. -->

                                <div class="d-flex gap-2 mt-3">
                                    <a href="recipe.php?id=<?= $recipe['id']; ?>" class="btn btn-sm btn-outline-dark">
                                        View
                                    </a>

                                    <?php if ($isOwnProfile): ?>
                                        <!-- These edit and delete options are only shown on the user's own profile -->
                                        <a href="edit-recipe.php?id=<?= $recipe['id']; ?>" class="btn btn-sm btn-purple">
                                            Edit
                                        </a>

                                        <form action="assets/functions/delete_recipe.php" method="post">
                                            <input type="hidden" name="recipe_id" value="<?= $recipe['id']; ?>">
                                            <button type="submit" name="delete_recipe" class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <!-- If the user has not uploaded any recipes yet, we show this fallback message -->
            <div class="alert alert-info">
                <?= $isOwnProfile ? 'You have not uploaded any recipes yet.' : 'This user has not uploaded any recipes yet.'; ?>
            </div>
        <?php endif; ?>
    </section>


<?php
// Load the footer.
require_once __DIR__ . '/partials/footer.php';
?>