<?php

session_start();

include 'config.php';


$data = json_decode(file_get_contents("php://input"), true);


$error = array(
    'name' => '',
    'email' => '',
    'password' => '',
    'confirmPassword' => '',
);


$fullname = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$password1 = $data['password'] ?? '';
$password2 = $data['confirmPassword'] ?? '';

if (empty($fullname)) {
    $error['fullname'] = "Full name is required";
} elseif (!preg_match('/^[a-zA-Z ]+$/', $fullname)) {
    $error['fullname'] = "Only letters and spaces allowed";
}

if (empty($email)) {
    $error['email'] = "Email is required";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error['email'] = "Invalid email format";
} else {

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $error['email'] = "Email already exists";
    }

    $stmt->close();
}

if (empty($password1)) {
    $error['password'] = "Password is required";
} elseif (strlen($password1) < 8) {
    $error['password'] = "Password must be at least 8 characters";
}

if (empty($password2)) {
    $error['confirm_password'] = "Please confirm your password";
} elseif ($password1 !== $password2) {
    $error['confirm_password'] = "Passwords do not match";
}

if (array_filter($error)) {
    echo json_encode(['status' => 'error', 'message' => $error]);
} else {

    $safe_fullname = mysqli_real_escape_string($conn, $fullname);
    $safe_email = mysqli_real_escape_string($conn, $email);
    $safe_password1 = mysqli_real_escape_string($conn, $password1);
    $userId = uniqid('user_');
    $role = 'user';

    $stmt = $conn->prepare("INSERT INTO users (user_id, fullname, email, password, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $userId, $safe_fullname, $safe_email, $password1, $role);

    if ($stmt->execute()) {
        
        $_SESSION['user_id'] = $userId;
        $_SESSION['fullname'] = $safe_fullname;
        $_SESSION['email'] = $safe_email;

        echo json_encode([
            'status' => 'success',
            'message' => 'Registration successful',
            'user' => [
                'id' => $userId,
                'fullname' => $safe_fullname,
                'email' => $safe_email
            ]
        ]);
    }else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Registration failed. Please try again.'
        ]);
    }

    $stmt->close();
    $conn->close();
}
