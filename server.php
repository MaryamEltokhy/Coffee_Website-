<?php
// Set header to return JSON response
header('Content-Type: application/json');

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$dbname = "coffee_shop";

// Create database connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode([
        "status" => "error", 
        "message" => "Connection failed: " . $conn->connect_error
    ]));
}

// Get the raw POST data (JSON)
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if ($data) {
    // Sanitize input data to prevent SQL Injection
    $name = $conn->real_escape_string($data['name']);
    $email = $conn->real_escape_string($data['email']);
    $message = $conn->real_escape_string($data['message']);

    // SQL query to insert data
    $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        // Success response
        echo json_encode([
            "status" => "success", 
            "message" => "Message saved successfully!"
        ]);
    } else {
        // SQL error response
        echo json_encode([
            "status" => "error", 
            "message" => "SQL Error: " . $conn->error
        ]);
    }
} else {
    // Response if no data was received
    echo json_encode([
        "status" => "error", 
        "message" => "No data received."
    ]);
}

// Close the connection
$conn->close();
?>