<?php

session_start();

include 'config.php';

if (!isset($_SESSION['user_id'])){
    echo json_encode([
        'status' => 'error',
        'message' => 'log in'
    ]);
    return;
}

$response = ["success" => false];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    $category = $_POST['category'] ?? '';
    $user_id = $_POST['user_id'] ?? 'anonymous'; // Optional field

    if (!$title || !$description || !$price || !$category || !isset($_FILES['images'])) {
        $response['message'] = "All fields and images are required.";
        echo json_encode($response);
        exit;
    }

    // Handle image upload
    $uploadDir = __DIR__ . '/uploads/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $imageUrls = [];

    foreach ($_FILES['images']['tmp_name'] as $index => $tmpName) {
        $originalName = basename($_FILES['images']['name'][$index]);
        $uniqueName = uniqid('img_') . '_' . $originalName;
        $targetPath = $uploadDir . $uniqueName;
        $relativePath = 'uploads/' . $uniqueName;

        if (move_uploaded_file($tmpName, $targetPath)) {
            $imageUrls[] = $relativePath;
        }
    }

    $product_id = uniqid('prod_');
    // Insert product data
    $stmt = $conn->prepare("INSERT INTO products (user_id, product_id, title, description, price, category) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $user_id, $product_id, $title, $description, $price, $category);

    if ($stmt->execute()) {

        // Insert images into `product_images` table (if you're using one)
        foreach ($imageUrls as $path) {
            $stmtImg = $conn->prepare("INSERT INTO product_images (product_id, image_path) VALUES (?, ?)");
            $stmtImg->bind_param("ss", $product_id, $path);
            $stmtImg->execute();
            $stmtImg->close();
        }

        $response['success'] = true;
        $response['message'] = "Product uploaded successfully.";
        $response['product_id'] = $product_id;
        $response['images'] = $imageUrls;
    } else {
        $response['message'] = "Failed to insert product into database.";
    }

    $stmt->close();
    $conn->close();
    echo json_encode($response);
    exit;
}

$response['message'] = "Invalid request.";
echo json_encode($response);
