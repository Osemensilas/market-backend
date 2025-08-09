<?php
header('Content-Type: application/json');
include 'config.php';

$response = ['success' => false];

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
  GROUP BY p.product_id
  ORDER BY p.id DESC
";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $products = [];

    while ($row = $result->fetch_assoc()) {
        $products[] = [
            'product_id' => $row['product_id'],
            'title' => $row['title'],
            'description' => $row['description'],
            'price' => $row['price'],
            'category' => $row['category'],
            'images' => $row['images'] ? explode(',', $row['images']) : [],
        ];
    }

    $response['success'] = true;
    $response['products'] = $products;
} else {
    $response['message'] = "No products found.";
}

echo json_encode($response);
