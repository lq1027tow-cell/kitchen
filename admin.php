<?php 
include 'db.php';

// Calculate total revenue
$revenue_sql = "SELECT SUM(price * stock_quantity) as total_revenue FROM menu_items";
$revenue_result = $conn->query($revenue_sql);
$total_revenue = 0;
if ($revenue_result && $row = $revenue_result->fetch_assoc()) {
    $total_revenue = $row['total_revenue'] ?? 0;
}

// Fetch all menu items
$sql = "SELECT * FROM menu_items ORDER BY id DESC";
$result = $conn->query($sql);
$items = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Counter Staff Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            margin: 40px;
            color: #333;
        }

        .dashboard-container {
            width: 100%;
            max-width: 650px;
            border: 1px solid #ddd;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .dashboard-header {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .revenue-section {
            padding: 20px;
            background-color: #fff;
            border-bottom: 10px solid #f4f4f4;
            font-size: 1.1rem;
            font-weight: bold;
        }

        .stock-section {
            padding: 20px;
        }

        .stock-title {
            font-size: 1.1rem;
            font-weight: bold;
            margin-bottom: 15px;
            display: block;
        }

        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            text-align: left;
            padding: 12px 8px;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #f8f8f8;
            color: #666;
        }

        
        .btn-delete {
            background-color: #d9534f;
            color: white;
            border: 1px solid #ac2925;
            padding: 4px 10px;
            font-size: 12px;
            cursor: pointer;
            border-radius: 3px;
        }

        .btn-delete:hover {
            background-color: #c9302c;
        }

        .out-of-stock {
            color: #d9534f;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        
        <div class="dashboard-header">Counter Dashboard</div>
        
        
        <div class="revenue-section">
            Total Revenue: $ <?php echo number_format($total_revenue, 2); ?>
        </div>

        
        <div class="stock-section">
            <span class="stock-title">Stock Inventory:</span>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (!empty($items)) {
                        foreach ($items as $item) {
                            $stock_class = $item['stock_quantity'] <= 0 ? 'out-of-stock' : '';
                            echo "<tr>";
                            echo "<td>" . $item['id'] . "</td>";
                            echo "<td>" . htmlspecialchars($item['item_name']) . "</td>";
                            echo "<td class='" . $stock_class . "'>" . $item['stock_quantity'] . " units</td>";
                            echo "<td>$" . number_format($item['price'], 2) . "</td>";
                            echo "<td><button class='btn-delete' onclick='deleteItem(" . $item['id'] . ")'>Delete</button></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align: center;'>No items found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function deleteItem(id) {
            if (confirm('Are you sure you want to delete this item?')) {
                window.location.href = 'delete_item.php?id=' + id;
            }
        }
    </script>

<?php 
$conn->close();
?>

</body>
</html>