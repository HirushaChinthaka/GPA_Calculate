<?php
require('./fpdf/fpdf.php');
session_start();

// Database connection
$serverName = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "university_gpa";

$conn = mysqli_connect($serverName, $dbUsername, $dbPassword, $dbName);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch student data
$studentid = $_SESSION['studentid'];
$sql = "SELECT studentFname, studentNic, studentYear, studentUniversity, 
        studentFaculty, studentDepartment FROM student WHERE studentId = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("i", $studentid);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

// Grade Points Mapping
$gradePoints = [
    "A+" => 4.0, "A" => 4.0, "A-" => 3.7,
    "B+" => 3.3, "B" => 3.0, "B-" => 2.7,
    "C+" => 2.3, "C" => 2.0, "C-" => 1.7,
    "D+" => 1.3, "D" => 1.0, "E" => 0.0
];

// Fetch subject details
$sql = "SELECT * FROM subject WHERE studentId = $studentid";
$result = $conn->query($sql);

$totalCredits = 0;
$totalGradePoints = 0;
$totalSubjects = 0;
$totalCredite = 0;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $subCredit = $row['subCredit'];
        $subResult = $row['subResult'];
        $subOc = $row['subOc'];

        $totalSubjects++;
        $totalCredite += $subCredit;

        if ($subOc !== "CNGPA" && $subResult !== "ONGPA") {
            $gradePoint = $gradePoints[$subResult] ?? 0;
            $totalCredits += $subCredit;
            $totalGradePoints += $subCredit * $gradePoint;
        }
    }
}

// Calculate GPA
$currentGPA = $totalCredits > 0 ? $totalGradePoints / $totalCredits : 0;
$currentGPAFormatted = number_format($currentGPA, 2);

// Determine Classification
$classification = "";
if ($currentGPA >= 3.70) {
    $classification = "First Class";
} elseif ($currentGPA >= 3.30) {
    $classification = "Second Class (Upper Division)";
} elseif ($currentGPA >= 3.00) {
    $classification = "Second Class (Lower Division)";
} else {
    $classification = "General";
}

// Close connection
$conn->close();

// Create PDF
class PDF extends FPDF
{
    function Header()
    {
        // $this->Image('./photo/logo.png', 80, 10, 50); // Center the logo
        // $this->Ln(25); // Space after logo
        // $this->Ln(22);
    }

    function Footer()
    {
        // $this->SetY(-30);
        // $this->SetFont('Times', 'I', 10);
        // $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
        
        $this->SetY(-30);
        $this->SetFont('Times', 'I', 10);
        $currentDate = date('Y-m-d'); // Format: YYYY-MM-DD
        $this->Cell(0, 10, 'Generated on: ' . $currentDate, 0, 0, 'R');
    }
}

$pdf = new PDF();
$pdf->AddPage();
// Student Details Section
$pdf->SetFont('Times', 'B', 16);
$pdf->Cell(0, 10, $student['studentUniversity'], 0, 1, 'C');
$pdf->Ln(-2);
$pdf->SetFont('Times', 'B', 15);
$pdf->Cell(0, 10,'Faculty of '. $student['studentFaculty'], 0, 1, 'C');
$pdf->Ln(-2);
$pdf->Cell(0, 10, 'Department of '.$student['studentDepartment'], 0, 1, 'C');
$pdf->Ln(-2);
$pdf->Cell(0, 10, '' . $student['studentYear'], 0, 1, 'C');
$pdf->Ln(7);

// Student Details Table
$pdf->SetFont('Times', 'B', 14);
$pdf->Cell(0, 10, "Your Details", 0, 1, 'L');
$pdf->Ln(5);

$pdf->SetFont('Times', '', 12);
$pdf->Cell(70, 8, "Full Name", 1, 0, 'L');
$pdf->Cell(120, 8, $student['studentFname'], 1, 1, 'L');
$pdf->Cell(70, 8, "NIC", 1, 0, 'L');
$pdf->Cell(120, 8, $student['studentNic'], 1, 1, 'L');
$pdf->Cell(70, 8, "Academic Year", 1, 0, 'L');
$pdf->Cell(120, 8, $student['studentYear'], 1, 1, 'L');
$pdf->Cell(70, 8, "University", 1, 0, 'L');
$pdf->Cell(120, 8, $student['studentUniversity'], 1, 1, 'L');
$pdf->Cell(70, 8, "Faculty", 1, 0, 'L');
$pdf->Cell(120, 8, $student['studentFaculty'], 1, 1, 'L');
$pdf->Cell(70, 8, "Department", 1, 0, 'L');
$pdf->Cell(120, 8, $student['studentDepartment'], 1, 1, 'L');
$pdf->Ln(10);

// Academic Details Table
$pdf->SetFont('Times', 'B', 14);
$pdf->Cell(0, 10, "Academic Details", 0, 1, 'L');
$pdf->Ln(5);

$pdf->SetFont('Times', '', 12);
$pdf->Cell(70, 8, "Completed Subjects", 1, 0, 'L');
$pdf->Cell(120, 8, $totalSubjects, 1, 1, 'L');
$pdf->Cell(70, 8, "Completed Credits", 1, 0, 'L');
$pdf->Cell(120, 8, $totalCredite, 1, 1, 'L');
$pdf->Cell(70, 8, "Current GPA", 1, 0, 'L');
$pdf->Cell(120, 8, $currentGPAFormatted, 1, 1, 'L');
$pdf->Cell(70, 8, "Classification", 1, 0, 'L');
$pdf->Cell(120, 8, $classification, 1, 1, 'L');

// Output PDF
$pdf->Output('D', 'Student_Profile_Details.pdf');
?>
