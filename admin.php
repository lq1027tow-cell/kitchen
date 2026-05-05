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
            Total Revenue: $ 1,350.00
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
                    <tr>
                        <td>7</td>
                        <td>Unknown (??)</td>
                        <td>30 units</td>
                        <td>$15.00</td>
                        <td><button class="btn-delete">Delete</button></td>
                    </tr>
                    <tr>
                        <td>8</td>
                        <td>Lemon Ice</td>
                        <td>30 units</td>
                        <td>$15.00</td>
                        <td><button class="btn-delete">Delete</button></td>
                    </tr>
                    <tr>
                        <td>9</td>
                        <td>Egg</td>
                        <td>30 units</td>
                        <td>$1.00</td>
                        <td><button class="btn-delete">Delete</button></td>
                    </tr>
                    <tr>
                        <td>10</td>
                        <td>Burger</td>
                        <td>100 units</td>
                        <td>$8.00</td>
                        <td><button class="btn-delete">Delete</button></td>
                    </tr>
                    <tr>
                        <td>11</td>
                        <td>Chicken (ch)</td>
                        <td class="out-of-stock">0 units</td>
                        <td>$0.00</td>
                        <td>--</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>