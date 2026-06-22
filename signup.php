<!DOCTYPE html>
<html lang="en">

<head>
    <title>GPA Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            font-family: Poppins;
            color: #f0f0f0;
        }

        body {
            padding: 10px;
            min-height: 100vh;
            background: #0b0d15;
            color: #a2a5b3;
            background-image: url(back.png);
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: 100% 90%;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            width: 100%;
            max-width: 1000px;
            background: #1c1f2b;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            color: #a2a5b3;
            position: relative;
        }

        @property --angle {
            syntax: "<angle>";
            initial-value: 0deg;
            inherits: false;
        }

        .card::after,
        .card::before {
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

        .card::before {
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

        .card h2 {
            text-align: center;
            font-size: 35px;
            margin-bottom: 20px;
            color: hsl(35, 84.30%, 49.80%);
        }

        form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        form label {
            display: block;
            font-size: 18px;
            margin-bottom: 5px;
        }

        form input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #333;
            color: white;
            font-size: 15px;
        }

        form .full-width {
            grid-column: span 2;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: hsl(35, 84.30%, 49.80%);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 18px;
            grid-column: span 2;
        }

        button:hover {
            background-color: hsl(35, 85%, 52%);
        }

        p {
            text-align: center;
            margin-top: 15px;
            grid-column: span 2;
        }

        p a {
            color: hsl(35, 85%, 62%);
            font-size: 16px;
            text-decoration: none;
        }

        p a:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            text-align: center;
            font-size: 18px;
        }
    </style>
</head>

<body>

    <div class="card">

        <h2>Register</h2>
        <form action="includes/signup.inc.php" method="post" id="form-container">

            <div>
                <label for="fullname">Your Full Name</label>
                <input type="text" id="fullname" name="fname" required placeholder="Full Name">
            </div>

            <div>
                <label for="username">Username</label>
                <input type="text" id="username" name="uid" required placeholder="Username">
            </div>

            <div>
                <label for="nic">Your NIC</label>
                <input type="text" id="nic" name="nic" required placeholder="NIC">
            </div>

            <div>
                <label for="academicyear">Your Academic year</label>
                <input type="text" id="ayear" name="ayear" required placeholder="Year">
            </div>

            <div>
                <label for="university">Your University</label>
                <input type="text" id="uni" name="uni" required placeholder="ex:- (your University) University of Sri Lanka">
            </div>

            <div>
                <label for="faculty">Your Faculty</label>
                <input type="text" id="faculty" name="faculty" required placeholder="ex:-  Faculty of (your faculty)">
            </div>

            <div>
                <label for="department">Department</label>
                <input type="text" id="dpr" name="dpr" required  placeholder="ex:-  Department of (your department)">
            </div>

            <div>
                <label for="index">Your Index Number</label>
                <input type="text" id="index" name="index" required placeholder="Index Number">
            </div>

            <div>
                <label for="password">Password</label>
                <input type="password" id="pass" name="pwd" required placeholder="Password">
            </div>

            <div>
                <label for="email">Your Email</label>
                <input type="text" id="email" name="email" required placeholder="Email">
            </div>

            <div>
                <label for="password">Re-Password</label>
                <input type="password" id="passd" name="repwd" required placeholder="Re-Password">
            </div>

            <div class="full-width" style="text-align: left; ">
                <label style="display: flex; width: 250px;">
                    <input style="height: 16px; width: 16px;margin-right: 10px;" type="checkbox" onclick="pass_hidden()"> Show Password
                </label>
            </div>

            <button name="submit" type="submit"><h3>Register<h3></button><br>
        </form>


        <?php
        if (isset($_GET["error"])) {
            if ($_GET["error"] == "emptyinput") {
                echo '<div class ="error">Fill in the all fields</div>';
            } elseif ($_GET["error"] == "invalidUsername") {
                echo '<div class ="error">Invalid Username !<br>Try another one.<br> Do not use symbol</div>';
            } elseif ($_GET["error"] == "invalidEmail") {
                echo '<div class ="error">Invalid Email !, Try another one.</div>';
            } elseif ($_GET["error"] == "passworddontmatch") {
                echo '<div class ="error">Do not match password !<br> Re-enter the correct password.</div>';
            } elseif ($_GET["error"] == "usernametaken") {
                echo '<div class ="error">Username of Email allready used !<br>Try another one.</div>';
            }
        }
        ?>


        <p>If you already have an account <a href="./index.php"> Click Login</a></p>
    </div>

    <script>
        function pass_hidden() {
            var x = document.getElementById("pass");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
        function pass_hidden() {
            var x = document.getElementById("passd");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
       
    </script>


</body>

</html>