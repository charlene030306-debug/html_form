<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect form data safely
    $name = htmlspecialchars($_POST['name']);
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $dob = $_POST['dob'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hash password (IMPORTANT)
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Simple validation
    if ($age <= 0) {
        die("Invalid age");
    }

    echo "<h2>Registration Successful</h2>";
    echo "<p><strong>Name:</strong> $name</p>";
    echo "<p><strong>Gender:</strong> $gender</p>";
    echo "<p><strong>Age:</strong> $age</p>";
    echo "<p><strong>DOB:</strong> $dob</p>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Username:</strong> $username</p>";
    echo "<p><strong>Password Hash:</strong> $hashedPassword</p>";
}
?>
