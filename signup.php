<?php
// Get form data
$name = $_POST['fullname'];
$email = $_POST['email'];
$pass = $_POST['password'];
$confirm = $_POST['confirm'];

// Check password match
if ($pass !== $confirm) {
    echo "<script>alert('Passwords do not match!'); window.location.href='signup.html';</script>";
    exit;
}

// Connect to database
$conn = new mysqli("localhost", "root", "", "plant_ekart");

// If error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert user
$sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$pass')";

if ($conn->query($sql) === TRUE) {
    // Redirect to index.html after successful sign up
    header("Location: index.html");
    exit();
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
