<?php
// We only start the session if there is no active session yet.
// This prevents session warnings and still allows us to use session data.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    }

    // We load the recipe functions file used for like-related actions.
    require_once __DIR__ . "/recipe_functions.php";

    // We make sure both the recipe id and the logged-in user exist before continuing.
    if (!isset($_POST['recipe_id']) || !isset($_SESSION['user_id'])) {
        header("Location: ../../index.php");
            exit;
            }

            // We convert both ids into integers before using them.
            $recipe_id = (int) $_POST['recipe_id'];
            $user_id = (int) $_SESSION['user_id'];

            // We first check whether this user has already liked the recipe.
            if (hasUserLikedRecipe($recipe_id, $user_id)) {
                header("Location: ../../recipe.php?id=" . $recipe_id . "&action=alreadyliked");
                    exit;
                    }

                    // If the recipe has not been liked yet, we add the like.
                    addLike($recipe_id, $user_id);

                    // We redirect back with a success message.
                    header("Location: ../../recipe.php?id=" . $recipe_id . "&action=liked");
                    exit;