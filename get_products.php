<?php
header('Content-Type: application/json');
include 'config.php';

$response = ['success' => false, 'products' => []];

$query = "SELECT * FROM products";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $productId = $row['product_id'];

        // Fetch images
        $imgQuery = $conn->prepare("SELECT image_path FROM product_images WHERE product_id = ?");
        $imgQuery->bind_param("s", $productId);
        $imgQuery->execute();
        $imgResult = $imgQuery->get_result();

        $images = [];
        while ($imgRow = $imgResult->fetch_assoc()) {
            $images[] = 'http://localhost/backends/market/' . $imgRow['image_path'];
        }
        $imgQuery->close();

        $response['products'][] = [
            'id' => $productId,
            'title' => $row['title'],
            'description' => $row['description'],
            'price' => $row['price'],
            'category' => $row['category'],
            'images' => $images
        ];
    }
    $response['success'] = true;
}

$conn->close();
echo json_encode($response);
