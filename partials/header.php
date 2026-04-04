<!-- We made the comments as detailed as possible so everybody in the group get a better understanding on the structures and coding --> 

<!DOCTYPE html> <!--This defines this document as HTML5 -->
<html lang="en"> <!-- This sets the page language to English -->

<head>
  <meta charset="utf-8"> <!-- This allows special characters to display correctly -->
  <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- This makes the page responsive on different screen sizes -->

  <title>Delicieux</title> <!-- This sets the title shown in the browser tab -->

  <!-- We load the Poppins font from Google Fonts so it can be used across the website.
       The preconnect links help the browser connect faster to Google's font servers,
       which can improve font loading performance. The selected font weights
       (400, 500, 600) are used for normal text, medium emphasis, and semi-bold text. -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="assets/css/bootstrap.min.css"> <!-- This loads Bootstrap CSS -->
  <link rel="stylesheet" href="assets/css/album.css"> <!-- This loads the custom stylesheet -->
  <link rel="stylesheet" href="assets/css/all.min.css"> <!-- This loads Font Awesome icons -->
</head>

<body>

  <!-- This is the header section with the logo on the left and a search form on the right. The search form is included as part of the design, but the search functionality is not implemented yet. -->
  <header class="border-bottom bg-white">
    <div class="container-fluid px-3 px-md-4 py-3">
      <!-- Full-width container with padding -->

      <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
        <!-- Flex layout so this looks clean on all screen sizes — stacked on phones, horizontal on bigger screens, logo on the left and search on the right -->

        <!-- Logo link. If the user clicked the logo it will be directed to the main page -->
        <a class="brand-logo text-decoration-none" href="index.php">
          <img src="assets/images/recipelogo.png" alt="Delicieux" class="site-logo">
        </a>

        <!-- Search form — it doesn’t actually work yet, but we included it mainly as part of the design -->
        <form class="d-flex ms-md-auto" role="search" action="index.php" method="get">
          <!-- This keeps the input and button on one row and pushes the form to the right on medium screens and larger -->

          <input class="form-control me-2" type="search" name="q" placeholder="Search recipe..." aria-label="Search">
          <!-- Search input field with Bootstrap styling and accessibility label -->

          <button class="btn btn-search" type="submit">Search</button> <!-- Search button -->
        </form>
      </div>
    </div>

    <!-- Navigation bar part -->
    <div class="main-nav">
      <!-- main-nav is our custom class for the purple navigation strip -->

      <div class="container-fluid px-3 px-md-4">
        <!-- Full-width container with horizontal padding -->

        <nav class="d-flex justify-content-end align-items-center flex-wrap gap-3 py-2">
          <!-- We aligned the navigation to the right, kept it vertically centered, and made sure it can wrap on smaller screens with enough space between the links -->

          <!-- Main navigation links -->
          <a class="nav-link-custom" href="index.php">Home</a>
          <a class="nav-link-custom" href="browse.php?category=all">Recipes</a>
          <a class="nav-link-custom" href="community.php">Community</a>

          <!-- We wanted the navigation area to show different links depending on the user’s login status. 
          When a user logs in successfully, their id is stored in the session as $_SESSION['user_id']. 
          This line uses isset() to check whether that session value exists. 
          If it exists, PHP knows the user is logged in, so it displays links meant for logged-in users only. 
          If it does not exist, PHP treats the user as logged out and shows the login option instead through the else part. -->
          <?php if (isset($_SESSION['user_id'])): ?> <!-- Links shown only to logged-in users -->
            
            <a class="nav-link-custom" href="profile.php">Profile</a> <!-- Link to the user's profile -->
            <a class="nav-link-custom" href="assets/functions/logout.php">Logout</a> <!-- Link to logout.php, which ends the session and logs the user out -->

          <?php else: ?> <!-- Login dropdown shown only to logged-out users -->

            <div class="dropdown">  <!-- Bootstrap dropdown container -->

              <button class="btn btn-purple dropdown-toggle" data-bs-toggle="dropdown" type="button"> <!-- Button that opens the login dropdown -->
                Login
              </button>

              <div class="dropdown-menu dropdown-menu-end p-3" style="width: 300px;"> <!-- We aligned this dropdown to the right and added padding inside 
                                                                                      with a fixed width so it looks cleaner and more balanced -->               
                <form action="index.php" method="post"> <!-- Login form that sends data to index.php -->        

                  <div class="mb-3">
                    <label for="email" class="form-label">Email</label> <!-- Label for email input -->
                    <input type="email" class="form-control" id="email" name="email"> <!-- Email input field. The browser validates the format, and the 
                                                                                      value is sent so PHP can read it as $_POST['email'] -->
                  </div>

                  <div class="mb-3">
                    <label for="password" class="form-label">Password</label> <!-- Label for password input -->
                    <input type="password" class="form-control" id="password" name="password"> <!-- Password input field. It hides the characters as you type, 
                                                                                                and the value is sent so PHP can read it as $_POST['password'] -->
                  </div>

                  <button type="submit" class="btn btn-purple w-100" name="login">Login</button>  <!-- Submit button — sends the form when clicked, stretches to 
                                                                                                  the full width of the dropdown, and PHP can detect it using $_POST['login'] -->
                </form>

                <div class="dropdown-divider"></div> <!-- Divider between login form and register link -->

                <a class="dropdown-item" href="register.php">New here? Register!</a> <!-- Link to registration page -->
              </div>
            </div>
          <?php endif; ?>
          <!-- This ends the login check -->

        </nav>
      </div>
    </div>

  </header> <!-- End of header -->