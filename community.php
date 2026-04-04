<?php
// We start the session here so the page can access session data when needed.
session_start();

// We load the files needed for error handling, database access, registration processing, and the shared page header.
// Please see index.php for the __DIR__ explanation.
require_once __DIR__ . '/partials/display_error.php';
require_once __DIR__ . '/assets/config/db.php';
require_once __DIR__ . '/assets/functions/register_user.php';
require_once __DIR__ . '/partials/header.php';
?>

<!-- We use a Bootstrap container here  -->
<main class="container py-5">

  <div class="row justify-content-center">

    <div class="col-12 col-md-8 col-lg-6">

      <div class="card shadow-sm border-0 rounded-4">

        <div class="card-body p-4 p-md-5">

          <h1 class="text-center mb-4">Register</h1>

          <?php
          // We check if there is an action value in the URL so we can show feedback messages after redirects.
          // isset($_GET['action']) makes sure the action value exists before PHP tries to use it.
          if (isset($_GET['action'])) {

            // We show this if the user submitted the form without filling in all required fields.
            if ($_GET['action'] === 'empty') {
              echo '<div class="alert alert-warning">Please fill in all required fields.</div>';
            }

            // We show this if the email is already registered in the database.
            if ($_GET['action'] === 'emailexists') {
              echo '<div class="alert alert-danger">That email is already registered.</div>';
            }

            // We show this if the username is already taken.
            if ($_GET['action'] === 'usernameexists') {
              echo '<div class="alert alert-danger">That username is already taken.</div>';
            }

            // We show this when the account has been created successfully.
            if ($_GET['action'] === 'success') {
              echo '<div class="alert alert-success">Account created successfully. You can now log in.</div>';
            }
          }
          ?>

          <form action="register.php" method="post" enctype="multipart/form-data">
            <!-- This form sends the registration data back to the same page.
            We also use enctype="multipart/form-data" because the form allows image upload,
            and this is needed when files are being sent through the form. -->

            <div class="mb-3">
              <label for="username" class="form-label">Username</label>
              <!-- The username entered here will be sent through the form and can be read in PHP as $_POST['username'] -->
              <input type="text" name="username" id="username" class="form-control">
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <!-- We used type="email" so the browser can help check the format before submission -->
              <input type="email" name="email" id="email" class="form-control">
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <!-- This field hides the typed characters, and PHP reads it as $_POST['password'] -->
              <input type="password" name="password" id="password" class="form-control">
            </div>

            <div class="mb-4">
              <label for="profile_image" class="form-label">Profile Image</label>
              <!-- This field is optional and lets the user upload a profile image through $_FILES['profile_image'] -->
              <input type="file" name="profile_image" id="profile_image" class="form-control" accept="image/*">
            </div>

            <div class="d-grid">
              <!-- We made the button full width so it looks more balanced and easier to click -->
              <button type="submit" name="register" class="btn btn-purple btn-lg">
                Create Account
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>


<?php
// This loads the footer.
require_once __DIR__ . '/partials/footer.php';
?>