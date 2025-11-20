<?php
include('conx.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $created_at = date('Y-m-d H:i:s');

    // Use prepared statements to avoid SQL injection
    $stmt = $conn->prepare("INSERT INTO users (username, password, create_at) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $created_at);

    if ($stmt->execute()) {
        header("Location: ../views/vuctim.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>