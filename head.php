<?php
// Date setup
$Today = date('Y-m-d');
$new = date('l, F d, Y', strtotime($Today));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Online Library Management System</title>

    <style>

        body{
            background:#f2f2f2;
            font-family: Arial, sans-serif;
            margin:0;
        }

        .container{
            width:85%;
            margin:auto;
        }

        /* ⭐ Banner Wrapper */
        .banner{
            width:100%;
            height:280px;
            background:#fff;
            display:flex;
            justify-content:center;
            align-items:center;
            border-radius:12px;
            margin-top:20px;
            overflow:hidden;
        }

        /* ⭐ Image perfectly fitted */
        .banner img{
            max-width:100%;
            max-height:100%;
            object-fit:contain;   /* shows FULL image */
        }

        /* Welcome + Date wrapper */
        .welcome-wrapper{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-top:20px;
        }

        /* Yellow text background */
        .yellow-text{
            background:#e8d234;
            color:#333;
            padding:10px 16px;
            border-radius:5px;
            font-size:18px;
            font-weight:500;
        }

        /* Date box */
        .blue-text{
            background:#d9edf7;
            color:#31708f;
            padding:10px 16px;
            border-radius:5px;
            font-size:16px;
        }

        /* Description */
        .library-desc{
            margin-top:15px;
            font-size:15px;
            color:#444;
            line-height:1.7;
        }

    </style>
</head>

<body>

<div class="container">

    <!-- ⭐ Image Banner -->
    <div class="banner">
        <img src="LMS/123.avif" alt="Library Banner">
    </div>

    <!-- Welcome + Date -->
    <div class="welcome-wrapper">

        <div class="yellow-text">
            Welcome to Online Library Management System
        </div>

        <div class="blue-text">
            📅 <?php echo $new; ?>
        </div>

    </div>

    <!-- ⭐ SINGLE Description (Duplicate removed) -->
    <p class="library-desc">
        The Central library spreads over to ground plus six floors with an area of 7770 sq.m.
        It is centrally air-conditioned, well-protected with fire alarm and CCTV surveillance.
        It has specialized collections of Books, Journals & other resources in Sciences,
        Engineering and Technology, Biotechnology, Humanities, Social Sciences and Management
        ranging from printed books, e-books, back volumes, CDs\ DVDs, video cassettes to audio cassettes.
    </p>

</div>

</body>
</html>