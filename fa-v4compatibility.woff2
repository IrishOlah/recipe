<?php
// This code runs when the register form is submitted
// We check if the button named "register" was clicked
if (isset($_POST['register'])) {

    // Validation: make sure the required fields are not empty
    // If username, email, or password is missing,
    // we send the user back to the register page with an error
    if (
        empty($_POST['username']) ||
        empty($_POST['email']) ||
        empty($_POST['password'])
    ) {
        header('Location: register.php?action=empty');
        exit();
    }

    // Get the submitted form values and remove extra spaces
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Set a default profile image
    // We use this image if the user does not upload their own
    $profile_image = 'assets/images/default-profile.jpg';

    // Check if the username already exists in the database
    // We only need to know if one matching row exists
    $stmt = $dbh->prepare("SELECT id FROM users WHERE username = :username LIMIT 1");
    $stmt->execute([':username' => $username]);

    // If we find a result, that username is already taken
    if ($stmt->fetch()) {
        header('Location: register.php?action=usernameexists');
        exit();
    }

    // Check if the email already exists in the database
    $stmt = $dbh->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);

    // If we find a result, that email is already being used
    if ($stmt->fetch()) {
        header('Location: register.php?action=emailexists');
        exit();
    }

    // Handle the uploaded profile image
    // First we check if a file was uploaded and if there was no upload error
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {

        // List of allowed image types
        // We only accept common image formats
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        // Check if the uploaded file type is allowed
        if (in_array($_FILES['profile_image']['type'], $allowedTypes)) {

            // Get the file extension from the uploaded file
            $extension = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);

            // Create a unique file name so files do not overwrite each other
            $fileName = uniqid('profile_', true) . '.' . $extension;

            // Build the full server path where the image will be saved
            // __DIR__ points to the current folder, which is assets/functions
            $targetPath = __DIR__ . '/../images/' . $fileName;

            // Move the uploaded file from the temporary folder
            // to our real images folder
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetPath)) {

                // If the upload works, save the image path for the database
                $profile_image = 'assets/images/' . $fileName;
            }
        }
    }

    // Hash the password before saving it
    // We never store plain text passwords in the database
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Prepare the SQL query to insert the new user
    $stmt = $dbh->prepare("
        INSERT INTO users (username, email, password, profile_image)
        VALUES (:username, :email, :password, :profile_image)
    ");

    // Execute the query with the actual values
    $stmt->execute([
        ':username' => $username,
        ':email' => $email,
        ':password' => $hashedPassword,
        ':profile_image' => $profile_image
    ]);

    // After successful registration, send the user back to the register page
    // We add ?action=success so a message can be shown
    header('Location: register.php?action=success');
    exit();
}