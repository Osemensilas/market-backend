<?php

session_start();

include 'config.php';

if (isset($_SESSION['user_id'])){
    session_unset();
    session_destroy();

    echo json_encode([
        'status' => 'success',
        'message' => 'logged out'
    ]);
}