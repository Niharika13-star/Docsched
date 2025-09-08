<?php
// Establish connection to the database
$servername = "localhost"; // Change this to your database server name (often localhost)
$username = "root"; // Enter your database username
$password = "vaihav@1111"; // Enter your database password
$dbname = "niharika"; // Enter your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['Name'];
    $age = $_POST['Age'];
    $gender = $_POST['Gender'];
    $phone = $_POST['Phone'];
    $email = $_POST['email'];
    $doctor = $_POST['doctor'];
    $mode = $_POST['mode'];
    $location = $_POST['location'];
    $date = $_POST['date'];
    $comments = $_POST['comments'];
    $time = $_POST['time'];

    // SQL to insert data into the appointments table
    $sql = "INSERT INTO appointments (Name, Age, Gender, Phone, email, Doctor, Mode, Location, Date, Comments, Time) 
            VALUES ('$name', '$age', '$gender', '$phone', '$email', '$doctor', '$mode', '$location', '$date', '$comments', '$time')";

    if ($conn->query($sql) === TRUE) {
        echo "Appointment booked successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
