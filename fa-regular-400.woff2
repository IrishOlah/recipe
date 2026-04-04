<?php
// This code runs when the login form is submitted.
// We check if the button named "login" was clicked.
if (isset($_POST['login'])) {

    // Validation: make sure both email and password were entered.
    // If one of them is empty, we send the user back to index.php
    // with an "empty" action so a message can be shown.
    if (empty($_POST['email']) || empty($_POST['password'])) {
        header('Location: index.php?action=empty');
        exit();
    }

    // Get the submitted email and remove extra spaces.
    $email = trim($_POST['email']);

    // Get the submitted password and remove extra spaces.
    $password = trim($_POST['password']);

    // Prepare a query to find a user by email.
    // We only need one matching account.
    $stmt = $dbh->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");

    // Run the query with the submitted email.
    $stmt->execute([':email' => $email]);

    // Fetch the matching user from the database.
    // If no user is found, $user will be false.
    $user = $stmt->fetch();

    // If no account matches that email,
    // send the user back with a message.
    if (!$user) {
        header('Location: index.php?action=nouser');
        exit();
    }

    // If the email exists, check if the password is correct.
    // password_verify() compares the typed password with the hashed one in the database.
    if (!password_verify($password, $user['password'])) {
        header('Location: index.php?action=wrongpassword');
        exit();
    }

    // If both email and password are correct,
    // save the important user data into the session.
    // This is what keeps the user logged in.
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    // Send the user back to the homepage with a success message
    header('Location: index.php?action=success');
    exit();
    
}