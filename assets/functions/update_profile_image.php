<?php
// This code should only run when all of these are true:
// 1) the request method is POST
// 2) the button named "update_profile_image" was clicked
// 3) the user is logged in
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['update_profile_image']) &&
    isset($_SESSION['user_id'])
) {

    // Check if a file was uploaded successfully
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {

        // List of allowed image types
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        // Check if the uploaded file type is allowed
        if (in_array($_FILES['profile_image']['type'], $allowedTypes, true)) {

            // First, get the user's current profile image from the database
            $oldImageStmt = $dbh->prepare("
                SELECT profile_image
                FROM users
                WHERE id = :id
                LIMIT 1
            ");

            $oldImageStmt->execute([
                ':id' => $_SESSION['user_id']
            ]);

            $user = $oldImageStmt->fetch(PDO::FETCH_ASSOC);
            $oldImage = $user['profile_image'] ?? '';

            // Create a unique file name for the new image
            // This prevents files from overwriting each other
            $extension = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
            $fileName = uniqid('profile_', true) . '.' . $extension;

            // Create the full server path where the new image will be saved
            $targetPath = __DIR__ . '/../images/' . $fileName;

            // Move the uploaded file from the temporary folder
            // into our images folder
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetPath)) {

                // Save the image path that will be stored in the database
                $newImagePath = 'assets/images/' . $fileName;

                // Update the user's profile image in the database
                $updateStmt = $dbh->prepare("
                    UPDATE users
                    SET profile_image = :profile_image
                    WHERE id = :id
                ");

                $updateStmt->execute([
                    ':profile_image' => $newImagePath,
                    ':id' => $_SESSION['user_id']
                ]);

                // Delete the old profile image if it exists.
                // We do not delete the default placeholder image.
                if (
                    !empty($oldImage) &&
                    $oldImage !== 'assets/images/default-profile.png'
                ) {
                    // Build the full path to the old image file.
                    // Since this file is inside assets/functions/,
                    // we go up TWO folders to reach the project root.
                    $oldImagePath = __DIR__ . '/../../' . $oldImage;

                    // Only delete the file if it actually exists as a real file.
                    if (file_exists($oldImagePath) && is_file($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }

                // If everything worked, send the user back with a success message.
                header('Location: ../../profile.php?action=imagesuccess');
                exit();
            }
        }
    }

    // If something failed, send the user back with an error message
    header('Location: ../../profile.php?action=imageerror');
    exit();
}