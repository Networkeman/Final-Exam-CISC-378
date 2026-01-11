<?php
include 'db_config.php';

// Check if ID is provided in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Validate that ID is an integer to prevent SQL injection
    if (!is_numeric($id)) {
        header("Location: index.php?error=invalid_id");
        exit();
    }
    
    // Delete the medicine from the database
    $sql = "DELETE FROM medicines WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        // Redirect to index with success message
        header("Location: index.php?success=deleted");
    } else {
        // Redirect to index with error message
        header("Location: index.php?error=delete_failed");
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    // If no ID is provided, redirect to index
    header("Location: index.php?error=no_id");
}

mysqli_close($conn);
?>
