<?php
// Allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    die("405 Method Not Allowed");
}

// Database connection
$servername = "localhost"; // Keep this if using XAMPP
$username = "root"; // Your MySQL username (default is "root" in XAMPP)
$password = ""; // Your MySQL password (default is empty in XAMPP)
$dbname = "basavatarakam"; // Your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$telephone = $_POST['telephone'];
$email = $_POST['email'];
$message = $_POST['message'];

// Debugging: Check if form data is received
if (empty($name) || empty($telephone) || empty($email) || empty($message)) {
    die("Error: All fields are required.");
}

// Prepare SQL statement
$stmt = $conn->prepare("INSERT INTO contacts (name, telephone, email, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $telephone, $email, $message);

// Execute the query
if ($stmt->execute()) {
    echo "<script>alert('Message sent successfully!'); window.location.href='contact.html';</script>";
} else {
    echo "<script>alert('Error: Unable to send message.'); window.history.back();</script>";
}

// Close connection
$stmt->close();
$conn->close();
?>
