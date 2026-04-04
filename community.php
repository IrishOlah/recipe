<?php
// We start the session here so the page can access session data when needed.
session_start();

// We load the database connection and the shared header.
// Please see index.php for the __DIR__ explanation.
require_once __DIR__ . '/assets/config/db.php';
require_once __DIR__ . '/partials/header.php';
?>

<main class="container mt-5 mb-5">

  <!-- This is the introduction section at the top of the community page -->
  <div class="community-banner p-4 rounded mb-5">

    <!-- Main page heading -->
    <h2>Welcome to the Delicieux Community</h2>

    <!-- Short description of what the community page is for -->
    <p>
      Meet food lovers from around the world. Discover new members,
      see the most active chefs, and follow the latest cooking activity.
    </p>

  </div>

  <!-- NEW MEMBERS SECTION -->
  <h3 class="mb-4">👋 New Members</h3>

  <div class="row">

    <?php
    // Fetch the latest registered users from the database.
    // This query selects the username and profile image,
    // orders the users by id in descending order so the newest users appear first,
    // and limits the result to 4 users.
    $stmt = $dbh->query("
      SELECT username, profile_image
      FROM users
      ORDER BY id DESC
      LIMIT 4
    ");

    // fetchAll(PDO::FETCH_ASSOC) gets all matching rows from the database
    // and stores them in $newUsers as an associative array.
    $newUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // This loops through the $newUsers array one user at a time.
    // For each loop, PHP temporarily stores the current user in $user
    // so we can display that user's information inside the card.
    foreach ($newUsers as $user) {
    ?>

      <div class="col-md-3 mb-4">
        <div class="card text-center p-4 h-100">

          <!-- This shows the user's profile image.
          If the user does not have a profile image, we show the default profile image instead. -->
          <img
            src="<?php echo htmlspecialchars($user['profile_image'] ?: 'assets/images/default-profile.jpg'); ?>"
            class="rounded-circle mb-3"
            style="width: 80px; height: 80px; object-fit: cover;"
            alt="<?php echo htmlspecialchars($user['username']); ?>"
          >

          <!-- We show the username as a link to that user's profile page.
          urlencode() helps make the username safe to place inside the URL,
          and htmlspecialchars() makes the displayed username safer in the browser. -->
          <h5>
            <a href="profile.php?user=<?php echo urlencode($user['username']); ?>">
              <?php echo htmlspecialchars($user['username']); ?>
            </a>
          </h5>

          <p class="text-muted">New community member</p>

          <!-- This follow button is only decorative for now.
          We only show it if a user is logged in, which we check by seeing if user_id exists in the session. -->
          <?php if (isset($_SESSION['user_id'])) { ?>
            <span class="fake-follow-btn btn btn-outline-primary btn-sm mt-2">
              Follow
            </span>
          <?php } ?>

        </div>
      </div>

    <?php } ?>

  </div>

  <!-- MOST ACTIVE CHEFS SECTION -->
  <h3 class="mt-5 mb-4">👨‍🍳 Most Active Chefs</h3>

  <div class="row">

    <?php
    // Fetch the users who have shared the most recipes.
    // LEFT JOIN connects the users and recipes tables,
    // COUNT(recipes.id) counts how many recipes each user has,
    // GROUP BY groups the results per user,
    // and ORDER BY recipe_count DESC shows the most active users first.
    $stmt = $dbh->query("
      SELECT users.username, users.profile_image, COUNT(recipes.id) AS recipe_count
      FROM users
      LEFT JOIN recipes ON recipes.user_id = users.id
      GROUP BY users.id, users.username, users.profile_image
      ORDER BY recipe_count DESC
      LIMIT 4
    ");

    // fetchAll(PDO::FETCH_ASSOC) stores all matching rows in $activeUsers as an associative array.
    $activeUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // This loops through the active users one by one
    // so we can display each one inside a card.
    foreach ($activeUsers as $user) {
    ?>

      <div class="col-md-3 mb-4">
        <div class="card text-center p-4 h-100">

          <!-- This shows the user's profile image, or the default profile image if none exists -->
          <img
            src="<?php echo htmlspecialchars($user['profile_image'] ?: 'assets/images/default-profile.jpg'); ?>"
            class="rounded-circle mb-3"
            style="width: 80px; height: 80px; object-fit: cover;"
            alt="<?php echo htmlspecialchars($user['username']); ?>"
          >

          <!-- We show the username as a link to that user's profile page -->
          <h5>
            <a href="profile.php?user=<?php echo urlencode($user['username']); ?>">
              <?php echo htmlspecialchars($user['username']); ?>
            </a>
          </h5>

          <!-- This shows how many recipes the user has shared.
          (int) makes sure recipe_count is treated and displayed as a number. -->
          <p class="text-muted">
            <?php echo (int) $user['recipe_count']; ?> recipes shared
          </p>

          <!-- This follow button is also decorative and is only shown when someone is logged in -->
          <?php if (isset($_SESSION['user_id'])) { ?>
            <span class="fake-follow-btn btn btn-outline-primary btn-sm mt-2">
              Follow
            </span>
          <?php } ?>

        </div>
      </div>

    <?php } ?>

  </div>

  <!-- COMMUNITY ACTIVITY SECTION -->
  <h3 class="mt-5 mb-4">🔥 Community Activity</h3>

  <?php
  // Fetch the latest recipe activity together with the user information.
  // This query joins the recipes and users tables so we can show who shared each recipe.
  // The newest recipes are shown first, and the result is limited to 6 items.
  $stmt = $dbh->query("
    SELECT recipes.id, recipes.recipe_name, recipes.created_at,
           users.username, users.profile_image
    FROM recipes
    JOIN users ON recipes.user_id = users.id
    ORDER BY recipes.created_at DESC
    LIMIT 6
  ");

  // Store the activity results in $activity as an associative array.
  $activity = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // This helper function changes a full datetime into a simpler "time ago" format.
  // It compares the given datetime with the current time
  // and returns text like seconds ago, minutes ago, hours ago, or days ago.
  // If the activity is older, it returns the date instead.
  function timeAgo($datetime)
  {
      $time = time() - strtotime($datetime);

      if ($time < 60) {
          return $time . " seconds ago";
      }

      if ($time < 3600) {
          return floor($time / 60) . " minutes ago";
      }

      if ($time < 86400) {
          return floor($time / 3600) . " hours ago";
      }

      if ($time < 2592000) {
          return floor($time / 86400) . " days ago";
      }

      return date("M d, Y", strtotime($datetime));
  }
  ?>

  <ul class="list-group">

    <?php foreach ($activity as $item) { ?>
      <!-- This loops through each activity item one at a time
      so we can display them as a list of recent community actions. -->

      <li class="list-group-item d-flex align-items-center">

        <!-- This shows the user's profile image -->
        <img
          src="<?php echo htmlspecialchars($item['profile_image'] ?: 'assets/images/default-profile.jpg'); ?>"
          style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 15px;"
          alt="<?php echo htmlspecialchars($item['username']); ?>"
        >

        <div>
          <!-- We show the username as a link to that user's profile -->
          <a href="profile.php?user=<?php echo urlencode($item['username']); ?>">
            <strong><?php echo htmlspecialchars($item['username']); ?></strong>
          </a>

          <!-- This is the activity text shown beside the username -->
          shared a new recipe:

          <!-- This links to the recipe page for the activity item -->
          <a href="recipe.php?id=<?php echo (int) $item['id']; ?>">
            <strong><?php echo htmlspecialchars($item['recipe_name']); ?></strong>
          </a>

          <br>

          <!-- This shows the activity time using the timeAgo() helper function -->
          <small class="text-muted">
            <?php echo timeAgo($item['created_at']); ?>
          </small>
        </div>

      </li>

    <?php } ?>

  </ul>

<?php
// Loads the footer
require_once __DIR__ . '/partials/footer.php';
?>