<?php
header('Content-Type: application/json');
include 'config.php';

$response = ['success' => false];

if (!isset($_GET['id'])) {
    $response['message'] = 'Product ID is required.';
    echo json_encode($response);
    exit;
}

$productId = $conn->real_escape_string($_GET['id']);

$sql = "
  SELECT 
    p.product_id,
    p.title,
    p.description,
    p.price,
    p.category,
    GROUP_CONCAT(pi.image_path) AS images
  FROM products p
  LEFT JOIN product_images pi ON p.product_id = pi.product_id
  WHERE p.product_id = '$productId'
  GROUP BY p.product_id
  LIMIT 1
";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $product = $result->fetch_assoc();
    $product['images'] = $product['images'] ? explode(',', $product['images']) : [];

    $response['success'] = true;
    $response['product'] = $product;
} else {
    $response['message'] = 'Product not found.';
}

echo json_encode($response);
