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

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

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
    }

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
}else{
    $error_message = "No subject records found for this student.";
}


require_once './includes/functions.inc.php';

// Check if the student is logged in
if (!isset($_SESSION['studentuid'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}


// Retrieve student details
$student_id = $_SESSION['studentid'];
$sql = "SELECT * FROM student WHERE studentId = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $student = $result->fetch_assoc();
} else {
    echo "No student data found.";
    $conn->close();
    exit();
}


// Retrieve subject data for the logged-in student
$sql = "SELECT subName, courseCode, subCredit, subOc, subResult, subSemester, subYear 
        FROM subject 
        WHERE studentId = ?
        ORDER BY subYear, subSemester";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("i", $studentid);
$stmt->execute();
$result = $stmt->get_result();

// Organize data by year and semester
$subjectsByYearSemester = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $year = $row['subYear'];
        $semester = $row['subSemester'];

        if (!isset($subjectsByYearSemester[$year])) {
            $subjectsByYearSemester[$year] = [];
        }
        if (!isset($subjectsByYearSemester[$year][$semester])) {
            $subjectsByYearSemester[$year][$semester] = [];
        }
        $subjectsByYearSemester[$year][$semester][] = $row;
    }
} else {
    $message = "No subject data found for this student.";
}

$conn->close();

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile</title>
    <style>
        html {
            font-family: Poppins;
        }

        body {
            background: #0b0d15;
            color: rgb(190, 190, 196);
            align-content: center;
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        /* nav bar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 100;
            backdrop-filter: blur(5px);
        }

        .right {
            padding-right: 50px;
        }

        .left,
        .right {
            display: flex;
            align-items: center;
        }

        ul.n {
            list-style: none;
            margin: 0;
            padding: 0;
            background-color: hsl(35, 90.60%, 54.30%);
            border-radius: 10px;
            text-align: center;
        }

        ul.n li {
            display: inline-block;
            position: relative;
        }

        ul li a {
            display: block;
            color: #0b0d15;
            font-family: Arial, Helvetica, sans-serif;
            font-weight: 600;
            font-size: 16px;
            text-align: center;
            padding: 10px 20px;
            text-decoration: none;
        }

        li a:hover {
            background-color: hsl(0, 0.00%, 0.00%);
            border-radius: 9px;
            color: #ddd;
        }

        .active {
            background-color: #3233;
        }

        /* student profile */
        .profile {
            border: 1px solid #ddd;
            padding: 20px;
            max-width: 600px;
            margin: auto;
            margin-top: 50px;
            background: #1c1f2b;
            border-radius: 8px;
            position: relative;
        }

        .profile h1,
        h2 {
            text-align: center;
            color: hsla(45, 98.40%, 49.60%, 0.89);
        }

        .profile-table th,
        .profile-table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }

        .profile-table th {
            background: #1c1f2b;
        }

        @property --angle {
            syntax: "<angle>";
            initial-value: 0deg;
            inherits: false;
        }

        .profile::after,
        .profile::before {
            content: '';
            position: absolute;
            height: 100%;
            width: 100%;
            background-image: conic-gradient(from var(--angle), #ff4545, #00ff99, #006aff, #ff0095, #ff4545);
            top: 50%;
            left: 50%;
            translate: -50% -50%;
            z-index: -1;
            padding: 3px;
            border-radius: 10px;
            animation: 3s spin linear infinite;
        }

        .profile::before {
            filter: blur(1.5rem);
            opacity: 0.5;
        }

        @keyframes spin {
            from {
                --angle: 0deg;
            }

            to {
                --angle: 360deg;
            }
        }

        .edit-button button {
            padding: 7px 20px;
            font-size: 14px;
            font-weight: bold;
            color: rgb(29, 28, 28);
            background: hsl(35, 84.30%, 49.80%);
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }


        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
            padding-top: 100px;
        }

        .modal-content {
            background-color: #1c1f2b;
            margin: auto;
            padding: 20px 20px;
            border: 1px solid #888;
            width: 40%;
            border-radius: 8px;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            background-color: #1c1f2b;
            color: rgb(210, 210, 218);

        }

        .form-group input {
            width: 98%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #1c1f2b;
            color: rgb(210, 210, 218);
        }

        .save-button {
            display: block;
            width: 90px;
            padding: 10px;
            background-color: hsl(35, 69.20%, 50.40%);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .save-button:hover {
            background-color: hsl(35, 84.30%, 49.80%);
        }

        .par {
            margin-top: 70px;
            text-align: justify;
            margin-left: 40px;
            margin-right: 40px;
            border: 1px solid #ddd;

        }

        .par p {
            margin-left: 20px;
            margin-right: 20px;
        }

        .sub h1 {
            text-align: center;
            margin-top: 80px;
            color: hsl(35, 84.30%, 49.80%);
        }

        .sub h2,
        h3 {
            text-align: left;
            color: hsl(35, 84.30%, 49.80%);
        }

        .year-section {
            margin-bottom: 40px;
        }

        .semester-section {
            margin-bottom: 20px;
        }

        table {
            width: 99%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        table th,
        table td {
            padding: 10px;
            border: 1px solid rgb(161, 161, 162);
            text-align: center;
        }

        table th {
            background-color: #1c1f2b;
            color: hsl(35, 84.30%, 49.80%);
        }

        .message {
            text-align: center;
            margin-top: 20px;
            font-size: 18px;
            color: #555;
        }

        button {
            padding: 8px 15px;
            font-size: 14px;
            background-color: hsla(45, 98.40%, 49.60%, 0.89);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background-color: hsla(45, 98.40%, 49.60%, 0.89);
        }

    </style>

</head>
<body>
    <div class="navbar">
        <div class="right">
            <ul class="n">
                <li style="float:right">
                    <?php
                    if (isset($_SESSION['studentid'])) {
                        echo '<a class="active" href="includes/logout.php">LogOut</a>';
                    }
                    ?>
                </li>
            </ul>
        </div>
    </div>

    <div class="profile">
        <h1>Hello <?php echo htmlspecialchars($student['studentFname']); ?></h1>
        <h2>Your Profile</h2>
        <table class="profile-table">
            <tr>
                <th>Name</th>
                <td><?php echo htmlspecialchars($student['studentFname']); ?></td>
            </tr>
            <tr>
                <th>NIC</th>
                <td><?php echo htmlspecialchars($student['studentNic']); ?></td>
            </tr>
            <tr>
                <th>Year</th>
                <td><?php echo htmlspecialchars($student['studentYear']); ?></td>
            </tr>
            <tr>
                <th>University</th>
                <td><?php echo htmlspecialchars($student['studentUniversity']); ?></td>
            </tr>
            <tr>
                <th>Faculty</th>
                <td><?php echo htmlspecialchars($student['studentFaculty']); ?></td>
            </tr>
            <tr>
                <th>Department</th>
                <td><?php echo htmlspecialchars($student['studentDepartment']); ?></td>
            </tr>


            <tr>
                <th>Completed Subject</th>
                <td><?php echo htmlspecialchars($totalSubject); ?></td>
            </tr>
            <tr>
                <th>Completed Credits</th>
                <td><?php echo htmlspecialchars($totalCredite); ?></td>
            </tr>
            <tr>
                <th>Your Currunt GPA</th>
                <td><?php echo htmlspecialchars(number_format($currentGPA, 2)); ?></td>
            </tr>
            <tr>
                <th>Your Currunt Class</th>
                <td><?php echo htmlspecialchars($classification); ?></td>
            </tr>


        </table>
        <div class="edit-button">
            <p>You can edit your details.</p><button onclick="openModal()">Edit</button>
        </div>
    </div>

    <!-- Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Edit Your Details</h2>
            <form action="update.php" method="post">
                <div class="form-group">
                    <label for="studentFname">Name:</label>
                    <input type="text" id="studentFname" name="studentFname" value="<?php echo htmlspecialchars($student['studentFname']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="studentNic">NIC:</label>
                    <input type="text" id="studentNic" name="studentNic" value="<?php echo htmlspecialchars($student['studentNic']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="studentYear">Year:</label>
                    <input type="text" id="studentYear" name="studentYear" value="<?php echo htmlspecialchars($student['studentYear']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="studentUniversity">University:</label>
                    <input type="text" id="studentUniversity" name="studentUniversity" value="<?php echo htmlspecialchars($student['studentUniversity']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="studentDepartment">Department:</label>
                    <input type="text" id="studentDepartment" name="studentDepartment" value="<?php echo htmlspecialchars($student['studentDepartment']); ?>" required>
                </div>
                <input type="hidden" name="studentId" value="<?php echo htmlspecialchars($student['studentId']); ?>">
                <button type="submit" class="save-button">Save</button>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById("editModal").style.display = "block";
        }

        function closeModal() {
            document.getElementById("editModal").style.display = "none";
        }
    </script>




    <div class="par">
        <P>පහත ඔබගේ සබ්ජෙක්ට් වල විස්තර ඇති අතර ඔබට එම සබ්ජෙක්ට් පහසු ලෙස වෙනස් කර ගැනීමේ හැකියාව ඇත.
            ඒ සදහා සබ්ජෙක්ට් වල වෙනස් කම් කිරීමට Edit යන බටනය සහ ඔබට සබ්ජෙක්ට් ඉවත් කිරීමට අවශ්‍යනම් Delete යනුවෙන් බටන් දෙකක් පහත ඇත.
            එම බටන් ක්ලික් කරීම මගින් ඔබට අවශ්‍ය අක්කරයට වෙනස්කම් සිදු කරගැනීමේ පහසුව ලබා දී ඇත.</p>
        <p>The details of your subjects are given below and you can easily change those subjects. For that, there are two buttons below, Edit to change the subjects and Delete to remove the subjects you have selected. By clicking on those buttons, you have the convenience of changing them as required.</p>
        <p>உங்கள் பாடங்களின் விவரங்கள் கீழே கொடுக்கப்பட்டுள்ளன, நீங்கள் அந்த பாடங்களை எளிதாக மாற்றலாம்.
            அதற்கு, கீழே இரண்டு பொத்தான்கள் உள்ளன, பாடங்களில் மாற்றங்களைச் செய்ய திருத்து மற்றும் நீங்கள் திருத்தும் பாடத்தை நீக்க நீக்கு.
            அந்த பொத்தானைக் கிளிக் செய்வதன் மூலம், விரும்பிய பரப்பளவில் மாற்றங்களைச் செய்யும் வசதி உங்களுக்கு வழங்கப்படுகிறது.</p>
    </div>
    <div class="sub">
        <h1>Your Subject Details</h1>
        <?php if (!empty($subjectsByYearSemester)): ?>
            <?php foreach ($subjectsByYearSemester as $year => $semesters): ?>
                <div class="year-section">
                    <h2>Year: <?php echo htmlspecialchars($year); ?></h2>
                    <?php foreach ($semesters as $semester => $subjects): ?>
                        <div class="semester-section">
                            <h3>Semester: <?php echo htmlspecialchars($semester); ?></h3>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Subject Name</th>
                                        <th>Couse Code</th>
                                        <th>Credits</th>
                                        <th>Type</th>
                                        <th>Grade</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($subjects as $subject): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($subject['subName']); ?></td>
                                            <td><?php echo htmlspecialchars($subject['courseCode']); ?></td>
                                            <td><?php echo htmlspecialchars($subject['subCredit']); ?></td>
                                            <td><?php echo htmlspecialchars($subject['subOc']); ?></td>
                                            <td><?php echo htmlspecialchars($subject['subResult']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="message"><?php echo $message; ?></p>
        <?php endif; ?>

        <p><a href="./subjectadd.php"><button>Subject Add</button></a>
        <a href="./update.sublist/subentry.php"><button>Edit</button></a>
        <a href="./update.sublist/subdel.php"><button>Delete</button></a>
        <a href="./pdf.php"><button>pdf</button></a></p>
    </div>
</body>
</html>
