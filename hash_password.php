<?php
if (isset($_GET['password'])) {
    $password = $_GET['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    echo "Password: " . $password . "<br>";
    echo "Hashed Password: " . $hashed_password;
} else {
    echo "Please provide a password in the URL. Example: /hash_password.php?password=your_password";
}
?>