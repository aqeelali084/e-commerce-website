<?php
session_start();
header('Content-Type: application/json');

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $_SESSION['cart'][] = $data;
    echo json_encode(['message' => 'Item added to cart', 'cart' => $_SESSION['cart']]);
}

// View cart
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode($_SESSION['cart']);
}

// Clear cart
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $_SESSION['cart'] = [];
    echo json_encode(['message' => 'Cart cleared']);
}
?>
