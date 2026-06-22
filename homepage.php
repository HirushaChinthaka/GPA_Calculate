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
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Cache-Control" content="no-store" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans&family=Noto+Sans+Sinhala&family=Noto+Sans+Tamil&display=swap" rel="stylesheet">
    <title>GPA Homepage</title>
    <style>
        html {
            font-family: Arial, Helvetica, sans-serif;
            color: #f0f0f0;
        }

        body {
            background: #0b0d15 url(./photo/back.png) no-repeat fixed;
            background-size: 100% 100%;
            color: #a2a5b3;
            text-align: center;
        }

        .navbar {
            display: flex;
            justify-content: start;
            padding: 10px 20px;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 100;
        }

        ul.n {
            list-style: none;
            margin: 0;
            padding: 0;
            background-color: hsl(35, 90.60%, 54.30%);
            border-radius: 10px;
        }

        ul.n li {
            display: inline-block;
        }

        ul li a {
            display: block;
            color: #0b0d15;
            font-weight: 600;
            font-size: 16px;
            padding: 10px 20px;
            text-decoration: none;
        }

        li a:hover {
            background-color: black;
            border-radius: 9px;
            color: #ddd;
        }

        h1 {
            margin-top: 80px;
            color: white;
        }

        .card {
            margin: 20px auto;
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

        button {
            background-color: hsl(35, 84.30%, 49.80%);
            color: white;
            border: none;
            cursor: pointer;
            width: 130px;
            height: 50px;
            font-size: 20px;
            border-radius: 8px;
            font-weight: bold;
        }

        button:hover {
            background-color: hsl(35, 85%, 52%);
        }

        .par {
            margin: 70px 40px 40px 40px;
            text-align: justify;
            border: 1px solid #ddd;
            padding: 20px;
            font-size: 17px;
            background: rgba(0, 0, 0, 0.4);
            border-radius: 10px;
        }
    </style>
</head>

<body>
    <div class="navbar">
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

    <h1>Hello <br>
        <?php
        echo isset($_SESSION['studentfname']) ? $_SESSION['studentfname'] . "<br>" : 'User';
        ?>
    </h1>

    <div class="card">
        <a href="subjectadd.php"><button>Add Subject</button></a>
    </div>
    <div class="card">
        <a href="studentprofile.php"><button>Your Profile</button></a>
    </div>

    <div class="par">
        <p>මෙහි ඇති Add Subject යන බටනය මගින් පිවිසුණු විට ඔබට අවශ්‍ය ලෙස ඔබගේ සමාසිකයට හෝ වසරට අදාලව අවශ්‍ය ආකාරයට ඔබගේ විෂයන් සහ ඒවාට අදාල සමාර්ථ පහසු ලෙස ඇතුලත් කර ඔබට අවශ්‍ය ලෙස ඇතුලත් කිරීම් කල පසු එම තොරතුරු ඔබගේ පැතිකඩ තුල බලා ගත හැකිය. අනික් බටනය මගින් කෙලින්ම ඔබට ඔබගේ පැතිකඩ බලා ගත හැකිය.</p>
        <p>When you log in using the Add Subject button here, you can easily enter your subjects and their corresponding synonyms as required for your semester or year, and after making the necessary entries, you can view that information in your profile. You can view your profile directly using the other button.</p>
        <p>நீங்கள் இங்கே பாடத்தைச் சேர் பொத்தானை அணுகும்போது, ​​உங்கள் செமஸ்டர் அல்லது வருடத்திற்குத் தேவையான பாடங்களையும் அவற்றுடன் தொடர்புடைய ஒத்த சொற்களையும் எளிதாக உள்ளிடலாம், மேலும் தேவையான உள்ளீடுகளைச் செய்த பிறகு, அந்தத் தகவலை உங்கள் சுயவிவரத்தில் பார்க்கலாம். மற்ற பொத்தான் மூலம் உங்கள் சுயவிவரத்தை நேரடியாகப் பார்க்கலாம்.</p>
    </div>

    <script>
        // Prevent back navigation to cached page after logout
        window.addEventListener('pageshow', function(event) {
            if (event.persisted || (window.performance && performance.navigation.type === 2)) {
                window.location.reload();
            }
        });
    </script>
</body>

</html>
