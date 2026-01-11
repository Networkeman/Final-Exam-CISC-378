<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftCare | Add Medicine</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Add New Medicine</h2>
        
        <?php if (isset($_GET['error']) && $_GET['error'] == 'invalid_date'): ?>
            <div class="error-message">Please select a valid expiry date.</div>
        <?php endif; ?>
        
        <form action="process.php" method="POST">
            <input type="text" name="name" placeholder="Medicine Name" required>
            <select name="category">
                <option value="Tablet">Tablet</option>
                <option value="Syrup">Syrup</option>
                <option value="Capsule">Capsule</option>
            </select>
            <input type="number" name="quantity" placeholder="Quantity" required>
            <input type="date" name="expire_date" value="<?php echo date('Y-m-d'); ?>" required>
            <input type="number" step="0.01" name="price" placeholder="Price ($)" required>
            <button type="submit" name="submit">Save to Inventory</button>
        </form>
    </div>
</body>
</html>