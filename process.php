<?php
include 'db_config.php';

if (isset($_POST['submit'])) {
    // Handle INSERT (Add new medicine)
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $quantity = (int)$_POST['quantity'];
    $expire_date = $_POST['expire_date'];
    $price = (float)$_POST['price'];

    // Validate date
    if (empty($expire_date) || $expire_date == '0000-00-00') {
        header("Location: add_medicine.php?error=invalid_date");
        exit();
    }

    // Basic logic to set status based on quantity
    $status = 'Available';
    if ($quantity <= 5) {
        $status = 'Low Stock';
    }

    $sql = "INSERT INTO medicines (name, category, quantity, expire_date, price, status)
            VALUES ('$name', '$category', '$quantity', '$expire_date', '$price', '$status')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?success=added");
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
} elseif (isset($_POST['update'])) {
    // Handle UPDATE (Edit existing medicine)
    $id = $_POST['id'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $expire_date = $_POST['expire_date'];
    $price = $_POST['price'];

    // Basic logic to set status based on quantity
    $status = 'Available';
    if ($quantity <= 5) {
        $status = 'Low Stock';
    }

    $sql = "UPDATE medicines SET
            name = '$name',
            category = '$category',
            quantity = '$quantity',
            expire_date = '$expire_date',
            price = '$price',
            status = '$status'
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?success=updated");
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>