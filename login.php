<?php

session_start();

include 'config.php';

$data = json_decode(file_get_contents("php://input"), true);


$error = array(
    'email' => '',
    'password' => ''
);


$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';


if (empty($email)) {
    $error['email'] = "Email is required";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error['email'] = "Invalid email format";
}


if (empty($password)) {
    $error['password'] = "Password is required";
}


if (!empty(array_filter($error))) {
    echo json_encode(['status' => 'error', 'errors' => $error]);
    exit;
}


if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'Database connection failed']));
}


$safe_email = mysqli_real_escape_string($conn, $email);

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $safe_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    $userId = $user['user_id'];

    if ($password != $user['password']) {
        $error['password'] = "Incorrect password";
        echo json_encode(['status' => 'error', 'errors' => $error]);
        return;
    } 
    
    $_SESSION['user_id'] = $userId;
    $_SESSION['fullname'] = $user['fullname'];
    $_SESSION['email'] = $user['email'];

    echo json_encode([
        'status' => 'success',
        'message' => 'Login successful',
        'user' => [
            'id' => $user['id'],
            'fullname' => $user['fullname'],
            'email' => $user['email']
        ]
    ]);
} else {
    $error['email'] = "Email not found";
    echo json_encode(['status' => 'error', 'errors' => $error]);
}

$stmt->close();
$conn->close();
