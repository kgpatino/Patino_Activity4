<?php

$conn = mysqli_connect("localhost", "root", "", "takehome");

if (!$conn) {
    die("Connection Failed");
}

$mobile = $_POST['mobile'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE mobile= '$mobile' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "You have logged in";
    exit();
} else {
    echo "Login failed";
}

mysqli_close($conn);
?>