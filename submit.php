<?php
$servername = "localhost";
$username = "root";   // default in XAMPP/WAMP
$password = "new_password";       // default is empty
$dbname = "weather_project";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Collect form data
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$age = $_POST['age'];
$feedback = $_POST['feedback'];
$visit_date = $_POST['visit_date'];

// Insert into table
$sql = "INSERT INTO user_data (fullname, email, age, feedback, visit_date)
        VALUES ('$fullname', '$email', '$age', '$feedback', '$visit_date')";

if ($conn->query($sql) === TRUE) {
  echo "Form submitted successfully!";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
