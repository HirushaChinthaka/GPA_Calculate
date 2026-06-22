<?php
session_start();

if (!isset($_SESSION['studentid'])) {
    header("Location: index.php");
    exit();
}


header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");



?>

<!DOCTYPE html>
<html>
<head>
    <title>Subject Entry Form</title>
    <style>
        /* CSS Styles */
        html {
            font-family: Poppins, Arial, sans-serif;
            color: #f0f0f0;
        }

        body {
            min-height: 100vh;
            background: #0b0d15;
            color: #a2a5b3;
            background-image: url('backq.png');
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
        }

        
        .container {
            width: 88%;
            margin: 0 auto;
            padding: 20px;
            margin: 0 auto;
            background: #1c1f2b;
            border-radius: 10px;
            position: relative;
        }

        @property --angle {
            syntax: "<angle>";
            initial-value: 0deg;
            inherits: false;
        }

        .container::after,
        .container::before {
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

        .container::before {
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

        h1, h2 {
            text-align: center;
            color: #f1f1f1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #444;
        }

        th {
            background: #333;
            color: #fff;
            font-weight: bold;
        }

        input[type="text"], select {
            width: 90%;
            padding: 8px;
            border: none;
            border-radius: 5px;
            background: #282828;
            color: #f1f1f1;
            outline: none;
        }

        input[type="text"]::placeholder {
            color: #aaa;
        }

        button, input[type="submit"] {
            padding: 10px 20px;
            margin-top: 14px;
            font-size: 16px;
            font-weight: bold;
            color: #121212;
            background: #f1f1f1;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
       }

        button:hover, input[type="submit"]:hover {
            background: #d1d1d1;
        }

        .add-more {
            background:hsl(35, 84.30%, 49.80%);
            color: #f1f1f1;
            font-size: 8px;
        }

        .add-more:hover {
            background: hsl(35, 84.30%, 49.80%);
        }

        input[type="submit"] {
            background: hsl(35, 84.30%, 49.80%);
            color: #f1f1f1;
        }

        input[type="submit"]:hover {
            background: hsla(45, 98.40%, 49.60%, 0.89);
        }

        @media (max-width: 768px) {
            table, th, td {
                font-size: 14px;
            }
        }
    </style>
    <script>
        function addRow() {
            const table = document.getElementById("subjectTable");
            const row = table.insertRow();

            // Subject Name
            const nameCell = row.insertCell(0);
            const nameInput = document.createElement("input");
            nameInput.type = "text";
            nameInput.name = "subject_name[]";
            nameInput.placeholder = "Subject Name";
            nameCell.appendChild(nameInput);

            // Course Code
            const codeCell = row.insertCell(1);
            const codeInput = document.createElement("input");
            codeInput.type = "text";
            codeInput.name = "course_code[]";
            codeInput.placeholder = "Course Code";
            codeCell.appendChild(codeInput);

            // Credits
            const creditsCell = row.insertCell(2);
            const creditsSelect = document.createElement("select");
            creditsSelect.name = "credits[]";
            for (let i = 1; i <= 4; i++) {
                const option = document.createElement("option");
                option.value = i;
                option.textContent = i;
                creditsSelect.appendChild(option);
            }
            creditsCell.appendChild(creditsSelect);

            // Type
            const typeCell = row.insertCell(3);
            const typeSelect = document.createElement("select");
            typeSelect.name = "type[]";
            ["Compulsory", "Optional", "O-Non GPA", "C-Non GPA"].forEach(type => {
                const option = document.createElement("option");
                option.value = type;
                option.textContent = type;
                typeSelect.appendChild(option);
            });
            typeCell.appendChild(typeSelect);

            // Grade
            const gradeCell = row.insertCell(4);
            const gradeSelect = document.createElement("select");
            gradeSelect.name = "grade[]";
            ["A+", "A", "A-", "B+", "B", "B-", "C+", "C", "C-", "D+", "D", "F"].forEach(grade => {
                const option = document.createElement("option");
                option.value = grade;
                option.textContent = grade;
                gradeSelect.appendChild(option);
            });
            gradeCell.appendChild(gradeSelect);

            // Semester
            const semesterCell = row.insertCell(5);
            const semesterSelect = document.createElement("select");
            semesterSelect.name = "semester[]";
            for (let i = 1; i <= 4; i++) {
                const option = document.createElement("option");
                option.value = i;
                option.textContent = `Semester ${i}`;
                semesterSelect.appendChild(option);
            }
            semesterCell.appendChild(semesterSelect);

            // Year
            const yearCell = row.insertCell(6);
            const yearSelect = document.createElement("select");
            yearSelect.name = "year[]";
            for (let i = 1; i <= 4; i++) {
                const option = document.createElement("option");
                option.value = i;
                option.textContent = `Year ${i}`;
                yearSelect.appendChild(option);
            }
            yearCell.appendChild(yearSelect);
        }

        function validateForm(event) {
            const subjectNames = document.getElementsByName("subject_name[]");
            let isFilled = false;

            for (let i = 0; i < subjectNames.length; i++) {
                if (subjectNames[i].value.trim() !== "") {
                    isFilled = true;
                    break;
                }
            }

            if (!isFilled) {
                event.preventDefault();
                alert("Please enter at least one subject name before submitting.");
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>Hello 
            <?php
                if (isset($_SESSION['studentuid'])) {
                    echo $_SESSION['studentfname'];
                }
            ?>
        </h1>
        <h2>Subject Entry Form</h2>
        <form action="./includes/process_subject.php" method="post" onsubmit="validateForm(event)">
            <table id="subjectTable">
                <tr>
                    <th>Subject Name</th>
                    <th>Course Code</th>   
                    <th>Credits</th>
                    <th>Type</th>
                    <th>Grade</th>
                    <th>Semester</th>
                    <th>Year</th>
                </tr>
                <?php for ($i = 0; $i < 8; $i++): ?>
                    <tr>
                        <td><input type="text" name="subject_name[]" placeholder="Subject Name"></td>
                        <td><input type="text" name="course_code[]" placeholder="Course Code"></td>
                        <td>
                            <select name="credits[]">
                                <?php for ($j = 1; $j <= 4; $j++): ?>
                                    <option value="<?php echo $j; ?>"><?php echo $j; ?></option>
                                <?php endfor; ?>
                            </select>
                        </td>
                        <td>
                            <select name="type[]">
                                <option value="Compulsory">Compulsory</option>
                                <option value="Optional">Optional</option>
                                <option value="CNGPA">C-Non GPA</option>
                                <option value="ONGPA">O-Non GPA</option>
                            </select>
                        </td>
                        <td>
                            <select name="grade[]">
                                <?php foreach (["A+", "A", "A-", "B+", "B", "B-", "C+", "C", "C-", "D+", "D", "F"] as $grade): ?>
                                    <option value="<?php echo $grade; ?>"><?php echo $grade; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <select name="semester[]">
                                <?php for ($j = 1; $j <= 4; $j++): ?>
                                    <option value="<?php echo $j; ?>">Semester <?php echo $j; ?></option>
                                <?php endfor; ?>
                            </select>
                        </td>
                        <td>
                            <select name="year[]">
                                <?php for ($j = 1; $j <= 4; $j++): ?>
                                    <option value="<?php echo $j; ?>">Year <?php echo $j; ?></option>
                                <?php endfor; ?>
                            </select>
                        </td>
                    </tr>
                <?php endfor; ?>
            </table>
            <button type="button" class="add-more" onclick="addRow()">Add More</button>
            <br><br>
            <input type="submit" value="Submit">
        </form>
    </div>
</body>
</html>
