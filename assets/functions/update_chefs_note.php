<?php
// This code should only run when all of these are true:
// 1) the request method is POST
// 2) the button named "update_bio" was clicked
// 3) the user is logged in and has a user_id in the session
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['update_bio']) &&
    isset($_SESSION['user_id'])
) {

    // Get the submitted bio text from the form
    // If no value was sent, we use an empty string instead
    // trim() removes extra spaces at the beginning and end
    $bio = trim($_POST['bio'] ?? '');

    // Validation: make sure the Chef's Note is not empty
    // If it is empty, we send the user back with an error message
    if ($bio === '') {
        header('Location: profile.php?action=emptychefsnote');
        exit();
    }

    // Prepare a query to update the current user's Chef's Note
    $stmt = $dbh->prepare("
        UPDATE users
        SET chefs_note = :bio
        WHERE id = :id
    ");

    // Run the query with the new note and the logged-in user's id
    $stmt->execute([
        ':bio' => $bio,
        ':id' => $_SESSION['user_id']
    ]);

    // After the update works, send the user back to the profile page
    // We add ?action=biosuccess so a success message can be shown
    header('Location: profile.php?action=biosuccess');
    exit();
}