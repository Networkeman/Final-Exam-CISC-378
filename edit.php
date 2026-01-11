<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftCare | Edit Medicine</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Medicine</h2>
        <a href="index.php" class="btn-back">← Back to Inventory</a>

        <?php
        include 'db_config.php';

        if (isset($_GET['id'])) {
            $id = $_GET['id'];

            // Validate ID
            if (!is_numeric($id)) {
                header("Location: index.php?error=invalid_id");
                exit();
            }

            // Fetch medicine data
            $result = mysqli_query($conn, "SELECT * FROM medicines WHERE id = $id");

            if (mysqli_num_rows($result) > 0) {
                $medicine = mysqli_fetch_assoc($result);
            } else {
                header("Location: index.php?error=medicine_not_found");
                exit();
            }
        } else {
            header("Location: index.php?error=no_id");
            exit();
        }
        ?>

        <form action="process.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $medicine['id']; ?>">
            <input type="text" name="name" placeholder="Medicine Name" value="<?php echo htmlspecialchars($medicine['name']); ?>" required>
            <select name="category">
                <option value="Tablet" <?php echo ($medicine['category'] == 'Tablet') ? 'selected' : ''; ?>>Tablet</option>
                <option value="Syrup" <?php echo ($medicine['category'] == 'Syrup') ? 'selected' : ''; ?>>Syrup</option>
                <option value="Capsule" <?php echo ($medicine['category'] == 'Capsule') ? 'selected' : ''; ?>>Capsule</option>
            </select>
            <input type="number" name="quantity" placeholder="Quantity" value="<?php echo $medicine['quantity']; ?>" required>
            <input type="date" name="expiry_date" value="<?php echo $medicine['expire_date']; ?>" required>
            <input type="number" step="0.01" name="price" placeholder="Price ($)" value="<?php echo $medicine['price']; ?>" required>
            <button type="submit" name="update">Update Medicine</button>
        </form>
    </div>
</body>
</html>