<?php
session_start();
header('Content-Type: application/json');
include 'config.php'; 

echo "Checked";

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method.');
    }

    $input = json_decode(file_get_contents("php://input"), true);
    $userId = $conn->real_escape_string($input['action']);

    // Check if user is admin
    $checkAdminSql = "SELECT * FROM users WHERE user_id = '$userId' AND role = 'admin'";
    $checkAdminResult = $conn->query($checkAdminSql);

    if ($checkAdminResult && $checkAdminResult->num_rows > 0) {
        // Fetch all users
        $usersSql = "SELECT id, name, email, role FROM users";
        $usersResult = $conn->query($usersSql);

        $users = [];
        
        if ($usersResult && $usersResult->num_rows > 0) {
            while ($row = $usersResult->fetch_assoc()) {
                $users[] = $row;
            }

            $response['success'] = true;
            $response['users'] = $users;
        } else {
            $response['message'] = 'No users found.';
            $response['success'] = false;
        }
    } else {
        $response['message'] = 'User is not admin.';
        $response['success'] = false;
    }
} catch (Exception $e) {
    $response['message'] = 'Error: ' . $e->getMessage();
    $response['success'] = false;
}

echo json_encode($response);
