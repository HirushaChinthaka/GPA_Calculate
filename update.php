<?php
// Database connection
$serverName = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "university_gpa";

$conn = new mysqli($serverName, $dbUsername, $dbPassword, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Update student details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = $_POST['studentId'];
    $studentFname = $_POST['studentFname'];
    $studentNic = $_POST['studentNic'];
    $studentYear = $_POST['studentYear'];
    $studentUniversity = $_POST['studentUniversity'];
    $studentDepartment = $_POST['studentDepartment'];

    $sql = "UPDATE student SET studentFname = ?, studentNic = ?, studentYear = ?, studentUniversity = ?, studentDepartment = ? WHERE studentId = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }

    $stmt->bind_param("ssssss", $studentFname, $studentNic, $studentYear, $studentUniversity, $studentDepartment, $studentId);
    if ($stmt->execute()) {
        header("Location: ./studentprofile.php"); // Redirect back to profile page
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$conn->close();
?>
