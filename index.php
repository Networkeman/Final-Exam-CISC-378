<?php 
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
include 'db_config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftCare Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>SwiftCare Inventory</h1>
        
        <?php
        // Count expired and low stock medicines
        $today = date("Y-m-d");
        $expired_result = mysqli_query($conn, "SELECT COUNT(*) as expired_count FROM medicines WHERE DATE(expire_date) <= DATE('$today')");
        $expired_row = mysqli_fetch_assoc($expired_result);
        $expired_count = $expired_row['expired_count'];
        
        $low_stock_result = mysqli_query($conn, "SELECT COUNT(*) as low_count FROM medicines WHERE quantity <= 5");
        $low_stock_row = mysqli_fetch_assoc($low_stock_result);
        $low_stock_count = $low_stock_row['low_count'];
        
        // Display alert banner only if there are problems
        if ($expired_count > 0 || $low_stock_count > 0):
        ?>
            <div class="alert-banner">
                <span class="alert-icon">⚠️</span>
                <div class="alert-content">
                    <?php if ($expired_count > 0): ?>
                        <p><strong><?php echo $expired_count; ?> medicine(s) have expired!</strong> Please remove them from inventory.</p>
                    <?php endif; ?>
                    <?php if ($low_stock_count > 0): ?>
                        <p><strong><?php echo $low_stock_count; ?> medicine(s) are low on stock!</strong> Consider ordering more.</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <?php
        // Display success messages
        if (isset($_GET['success'])) {
            if ($_GET['success'] == 'added') {
                echo "<div class='success-message'>Medicine added successfully!</div>";
            } elseif ($_GET['success'] == 'updated') {
                echo "<div class='success-message'>Medicine updated successfully!</div>";
            } elseif ($_GET['success'] == 'deleted') {
                echo "<div class='success-message'>Medicine deleted successfully!</div>";
            }
        }
        ?>
        
        <div class="header-actions">
            <a href="add_medicine.php" class="btn-add">+ Add New Medicine</a>
            <div class="search-actions">
                <form method="GET" class="search-form-inline">
                    <input type="text" name="search" placeholder="Search medicines..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button type="submit" class="btn-search">Search</button>
                    <a href="index.php" class="btn-clear">Clear</a>
                </form>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Stock</th>
                    <th>Expiry Date</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                
                if ($search) {
                    $result = mysqli_query($conn, "SELECT * FROM medicines WHERE name LIKE '%$search%'");
                } else {
                    $result = mysqli_query($conn, "SELECT * FROM medicines");
                }
                
                while($row = mysqli_fetch_assoc($result)) {
                    // Logic to check if expired
                    $today = date("Y-m-d");
                    $expire_date = $row['expire_date'];
                    $rowClass = (strtotime($expire_date) <= strtotime($today)) ? 'expired' : '';
                    
                    echo "<tr class='$rowClass'>";
                    echo "<td>".$row['name']."</td>";
                    echo "<td>".$row['category']."</td>";
                    echo "<td>".$row['quantity']."</td>";
                    echo "<td>".$row['expire_date']."</td>";
                    echo "<td>$".$row['price']."</td>";
                    echo "<td><span class='badge ".$row['status']."'>".$row['status']."</span></td>";
                    echo "<td><a href='edit.php?id=".$row['id']."' class='btn-edit'>Edit</a> <a href='delete.php?id=".$row['id']."' class='btn-delete' onclick='return confirm(\"Are you sure you want to delete this medicine?\")'>Delete</a></td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>