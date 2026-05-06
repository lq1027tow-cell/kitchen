<?php
include 'db.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Get the image filename first
    $sql = "SELECT image_path FROM menu_items WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // Delete image file if exists
        if (!empty($row['image_path']) && file_exists('uploads/' . $row['image_path'])) {
            unlink('uploads/' . $row['image_path']);
        }
        
        // Delete from database
        $delete_sql = "DELETE FROM menu_items WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $id);
        
        if ($delete_stmt->execute()) {
            header("Location: admin.php");
            exit();
        }
        $delete_stmt->close();
    }
    $stmt->close();
}

$conn->close();
header("Location: admin.php");
?>
