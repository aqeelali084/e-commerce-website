<?php
header('Content-Type: application/json');
require_once 'config.php';

// Get all products
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);
    
    $products = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    echo json_encode($products);
}

// Add a new product (admin only - should be protected)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $name = $data['name'];
    $description = $data['description'];
    $price = $data['price'];
    $original_price = $data['original_price'];
    $category = $data['category'];
    $carat = $data['carat'];
    $color = $data['color'];
    $hardness = $data['hardness'];
    
    $stmt = $conn->prepare("INSERT INTO products (name, description, price, original_price, category, carat, color, hardness) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssddssss", $name, $description, $price, $original_price, $category, $carat, $color, $hardness);
    
    if ($stmt->execute()) {
        echo json_encode(['message' => 'Product added successfully']);
    } else {
        echo json_encode(['error' => 'Error adding product']);
    }
}



// Update a product
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);

    $id = $data['id'];
    $name = $data['name'];
    $description = $data['description'];
    $price = $data['price'];

    $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=? WHERE id=?");
    $stmt->bind_param("ssdi", $name, $description, $price, $id);

    if ($stmt->execute()) {
        echo json_encode(['message' => 'Product updated successfully']);
    } else {
        echo json_encode(['error' => 'Error updating product']);
    }
}

// Delete a product
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'];

    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(['message' => 'Product deleted successfully']);
    } else {
        echo json_encode(['error' => 'Error deleting product']);
    }
}
$conn->close();
?>