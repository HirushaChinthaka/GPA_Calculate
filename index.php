<?php
session_start();
if (isset($_SESSION['studentid'])) {
    header("Location:homepage.php");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans&family=Noto+Sans+Sinhala&family=Noto+Sans+Tamil&display=swap" rel="stylesheet">
    <title>GPA Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        html {
            font-family: Poppins;
            color: #f0f0f0;
        }

        body {
            min-height: 100vh;
            background: #0b0d15;
            color: #a2a5b3;
            background: #0b0d15;
            background-image: url(./photo/back.png);
            background-attachment: fixed;
            background-size: 100% 100%;
            background-size: 100% 90%;
            background-size: cover;
            display: flex;
        }

        .main {
            width: 50%;
            height: auto;
            /* margin: auto; */
            color: #a2a5b3;
            position: relative;
            display: grid;
        }

        .main .par {
            padding-left: 20px;
            padding-bottom: 15px;
            font-family: Arial, Helvetica, sans-serif;
            letter-spacing: 1.2px;
            line-height: 30px;
            text-align: justify;
        }

        .main h1 {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 50px;
            padding-left: 20px;
            margin-top: 4%;
            letter-spacing: 2px;
        }

        .main button {
            width: 160px;
            height: 40px;
            background-color: hsl(35, 84.30%, 49.80%);
            border: none;
            /* margin-bottom: 10px; */
            margin-left: 20px;
            font-size: 18px;
            border-radius: 10px;
            cursor: pointer;
        }

        .btn {
            margin: 0 auto;
            /* padding: em; */
            width: 130px;
            background: #1c1f2b;
            text-align: center;
            border-radius: 10px;
            position: relative;
        }

        @property --angle {
            syntax: "<angle>";
            initial-value: 0deg;
            inherits: false;
        }

        .btn::after,
        .btn::before {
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

        .btn::before {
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


        .card {
            max-height: 500px;
            top: 100px;
            left: 20px;
            margin: 0 auto;
            padding: 25px;
            width: 450px;
            background: #1c1f2b;
            /* text-align: center; */
            border-radius: 10px;
            position: relative;
            /* margin-right: 90px; */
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


        h2 {
            text-align: center;
            font-size: 35px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 5px;
            font-size: 20px;
        }

        input,
        select,
        button {
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #333;
            color: white;
            font-size: 15px;
        }

        button {
            background-color: hsl(35, 84.30%, 49.80%);
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: hsl(35, 85%, 52%);
        }

        #booking-container {
            display: none;
        }

        p {
            text-align: center;
        }

        p a {
            color: hsl(35, 85%, 62%);
            font-size: 19px;
        }
        .error{
         text-align: center;
         color: #ff4545;
         margin-bottom: 10px;
        }
        .show{
            font-size: 10px;
        }
    </style>
</head>

<body>
    <div class="main">
        <h1>Hello University student</h1>
        <p class="par">Through this website, you can manage all the courses you are studying at the university and the results obtained for those courses and other details.
            You can check your current GPA and class according to your results. You can maintain your own account.
            If you already have an account, log in using the form here.
            Otherwise, create your account by clicking the button below and avail the facilities provided.</p>

        <p class="par">මෙම වෙබ් අඩවිය හරහා, ඔබ විශ්වවිද්‍යාලයේ ඉගෙනුම ලබන සියලුම පාඨමාලා සහ එම පාඨමාලා සඳහා ලබාගත් ප්‍රතිඵල සහ අනෙකුත් විස්තර කළමනාකරණය කළ හැකිය.
            ඔබේ ප්‍රතිඵල අනුව ඔබේ වත්මන් GPA සහ පන්තිය පරීක්ෂා කළ හැකිය. ඔබට ඔබේම ගිණුමක් පවත්වා ගත හැකිය. ඔබට දැනටමත් ගිණුමක් තිබේ නම්, මෙහි ඇති පෝරමය භාවිතා කර ලොග් වන්න.
            එසේ නොමැතිනම්, පහත බොත්තම ක්ලික් කිරීමෙන් ඔබේ ගිණුම නිර්මාණය කර සපයා ඇති පහසුකම් ලබා ගන්න.</p>

        <p class="par">இந்த வலைத்தளத்தின் மூலம், நீங்கள் பல்கலைக்கழகத்தில் படிக்கும் அனைத்து படிப்புகளையும், அந்தப் படிப்புகளுக்கான பெறப்பட்ட முடிவுகளையும் பிற விவரங்களையும் நிர்வகிக்கலாம். உங்கள் முடிவுகளின்படி உங்கள் தற்போதைய GPA மற்றும் வகுப்பைச் சரிபார்க்கலாம்.
            நீங்கள் உங்கள் சொந்தக் கணக்கைப் பராமரிக்கலாம். உங்களிடம் ஏற்கனவே கணக்கு இருந்தால், இங்கே உள்ள படிவத்தைப் பயன்படுத்தி உள்நுழையவும்.
            இல்லையெனில், கீழே உள்ள பொத்தானைக் கிளிக் செய்வதன் மூலம் உங்கள் கணக்கை உருவாக்கி, வழங்கப்படும் வசதிகளைப் பெறுங்கள்.</p>

        <a href="signup.php"><button class="btn">Click Register</button></a>
    </div>
    <div class="card">
            <h2>Login</h2>
            <form action="includes/login.inc.php" method="post" id="form-container">
                <label for="username">Username</label>
                <input type="text" id="username" name="uid" placeholder="Username or Email" required>
                <label for="password">Password</label>
                <input type="password" id="pass" name="pwd" placeholder=password required>
                <div class="show">
                    <label style="display:inline; font-size: 15px;"><input style="margin-right:5px;" type="checkbox" onclick="pass_hiddne()">Show Password</label>
                </div>
                <button name="submit" type="submit">
                    <h3>Login</h3>
                </button><br>
            </form>

            <?php
            if (isset($_GET["error"])) {
                if ($_GET["error"] == "wrongloginname") {
                    echo '<div class ="error">Invalid Username or Email<br>If you don\'t have an account<br>Please create one.</div>';
                } elseif ($_GET["error"] == "wrongloginpassword") {
                    echo '<div class ="error">Invalid Password !<br>Try correct one.<br>If you don\'t have an account<br>Please create one.</div>';
                }
            }
            ?>
            <div class="sf">
                <p>If you forget your password <br><a href="./Forget_password/forget_reset/forgot-password.php">Forogt Password</a></p><br>
                <p>If you don't already have an account <a href="signup.php"><br>Click Register</a></p>
            </div>
    </div>

</body>

<script>
// =================Show Password================
        function pass_hiddne() {
            var x = document.getElementById("pass");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }

    window.addEventListener('pageshow', function(event) {
        if (event.persisted || window.performance && window.performance.navigation.type === 2) {
            document.getElementById('form-container').reset();
        }
    });
</script>

</html>