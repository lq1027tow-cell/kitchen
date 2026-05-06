<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Menu Item</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 20px;
        }
        form {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            max-width: 500px;
            margin: 0 auto;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        div {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input, textarea, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 3px;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <h2>Add New Menu Item</h2>
    <form action="process_item.php" method="POST" enctype="multipart/form-data">
        <div>
            <label>Item Name:</label>
            <input type="text" name="item_name" placeholder="Enter item name" required>
        </div>
        
        <div>
            <label>Description:</label>
            <textarea name="description" placeholder="Enter item description"></textarea>
        </div>
        
        <div>
            <label>Price:</label>
            <input type="number" name="price" step="0.01" placeholder="Enter item price" required>
        </div>
        
        <div>
            <label>Category:</label>
            <select name="category" required>
                <option value="">Select Category</option>
                <option value="Food">Food</option>
                <option value="Drinks">Drinks</option>
                <option value="Dessert">Dessert</option>
            </select>
        </div>
        
        <div>
            <label>Initial Stock:</label>
            <input type="number" name="stock" placeholder="Enter stock quantity" required>
        </div>
        
        <div>
            <label>Upload Image:</label>
            <input type="file" name="item_image">
        </div>
        
        <button type="submit" name="submit">Add Item</button>
    </form>
</body>
</html>