<?php
header('Content-Type: application/json');
require_once 'config.php';

// Debug: log all raw input
$rawInput = file_get_contents('php://input');
file_put_contents("debug_log.txt", "RAW INPUT:\n" . $rawInput . "\n\n", FILE_APPEND);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode($rawInput, true);

    // Debug: log decoded data
    file_put_contents("debug_log.txt", "DECODED DATA:\n" . print_r($data, true) . "\n\n", FILE_APPEND);

    $name        = $data['name'] ?? '';
    $email       = $data['email'] ?? '';
    $phone       = $data['phone'] ?? '';
    $address     = $data['address'] ?? '';
    $country     = $data['country'] ?? '';
    $city        = $data['city'] ?? '';
    $postal_code = $data['postal_code'] ?? '';
    $items       = $data['items'] ?? [];

    // Calculate total price
    $total = 0;
    if (is_array($items)) {
        foreach ($items as $item) {
            $price = isset($item['price']) ? floatval($item['price']) : 0;
            $qty   = isset($item['quantity']) ? intval($item['quantity']) : 1;
            $total += $price * $qty;
        }
    }

    // Store items as JSON string in DB
    $items_json = json_encode($items);

    // Debug: log before inserting to DB
    file_put_contents("debug_log.txt", "TOTAL: $total\nITEMS_JSON: $items_json\n\n", FILE_APPEND);

    // Insert into DB
    $stmt = $conn->prepare("
        INSERT INTO shipping_inquiries 
        (name, email, phone, address, country, city, postal_code, items, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')
    ");
    $stmt->bind_param("ssssssss", $name, $email, $phone, $address, $country, $city, $postal_code, $items_json);

    if ($stmt->execute()) {
        echo json_encode([
            'message' => 'Your shipping inquiry has been received',
            'total_price' => $total,
            'currency' => 'PKR'
        ]);
    } else {
        echo json_encode(['error' => 'Error submitting inquiry: ' . $stmt->error]);
    }
}

$conn->close();
exit;
?>
