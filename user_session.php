<?php

session_start();

include 'config.php';

if (isset($_SESSION['user_id'])){
    
    $user = "SELECT * FROM users WHERE user_id = '{$_SESSION['user_id']}'";
    $userResult = mysqli_query($conn, $user);

    if (mysqli_num_rows($userResult) > 0){

        $rows = mysqli_fetch_assoc($userResult);

        if ($rows['role'] === 'admin'){
            echo json_encode([
                'session' => $_SESSION['user_id'],
                'role' => 'admin'
            ]);
        }else{
            echo json_encode([
                'session' => $_SESSION['user_id'],
                'role' => 'user'
            ]);
        }
    }
}