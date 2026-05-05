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
        <select name="category">
            <option value="Food">Food</option>
            <option value="Drink">Drink</option>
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