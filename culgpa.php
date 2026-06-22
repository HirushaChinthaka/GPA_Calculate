<?php
// Database Connection
$serverName = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "university_gpa";

$conn = mysqli_connect($serverName, $dbUsername, $dbPassword, $dbName);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

session_start();
if (!isset($_SESSION['studentid'])) {
    header("Location:index.php");
}
// Retrieve student details
$studentid = $_SESSION['studentid'];

// Grade Points Mapping
$gradePoints = [
    "A+" => 4.0,
    "A" => 4.0,
    "A-" => 3.7,
    "B+" => 3.3,
    "B" => 3.0,
    "B-" => 2.7,
    "C+" => 2.3,
    "C" => 2.0,
    "C-" => 1.7,
    "D+" => 1.3,
    "D" => 1.0,
    "E" => 0.0
];

// Fetch Subject Details for the Student
$sql = "SELECT * FROM subject WHERE studentId = $studentid";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $totalCredits = 0;
    $totalGradePoints = 0;
    $totalSubject = 0;
    $totalCredite = 0;
    

    echo "<h1>GPA Calculation</h1>";
    // echo "<table border='1' cellpadding='8' cellspacing='0'>";
    // echo "<tr>
    //         <th>Subject Name</th>
    //         <th>Credits</th>
    //         <th>Grade</th>
    //         <th>Grade Points</th>
    //       </tr>";

    // Process Each Subject
    while ($row = $result->fetch_assoc()) {
        $subName = $row['subName'];
        $subCredit = $row['subCredit'];
        $subResult = $row['subResult'];
        $subOc = $row['subOc'];

        $totalSubject++;
        $totalCredite += $subCredit;

        if ($subOc !== "CNGPA" && $subResult !== "ONGPA") {
            $gradePoint = isset($gradePoints[$subResult]) ? $gradePoints[$subResult] : 0;
            $gpaValue = $subCredit * $gradePoint;

            $totalCredits += $subCredit;
            $totalGradePoints += $gpaValue;
        }

        // echo "<tr>
        //         <td>$subName</td>
        //         <td>$subCredit</td>
        //         <td>$subResult</td>
        //         <td>$gpaValue</td>
        //       </tr>";
    }

    // echo "</table>";

    // Calculate Current GPA
    $currentGPA = $totalCredits > 0 ? $totalGradePoints / $totalCredits : 0;

    // Determine Class Based on GPA
    $classification = "";
    if ($currentGPA >= 3.70) {
        $classification = "First Class";
    } elseif ($currentGPA >= 3.30) {
        $classification = "Second Class (Upper Division)";
    } elseif ($currentGPA >= 3.00) {
        $classification = "Second Class (Lower Division)";
    } else {
        $classification = "No Class";
    }

    // Display Results
    echo "<h2>Results</h2>";
    echo "<p><strong>Total Subjects Completed:</strong> $totalSubject</p>";
    echo "<p><strong>Total Credits:</strong> $totalCredits</p>";
    echo "<p><strong>Total Credits:</strong> $totalCredite</p>";
    echo "<p><strong>Current GPA:</strong> " . number_format($currentGPA, 2) . "</p>";
    echo "<p><strong>Classification:</strong> $classification</p>";
} else {
    echo "<p>No subjects found for the student.</p>";
}

// Close Connection
$conn->close();
?>
