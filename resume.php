<?php
// ==========================
// Personal Information
// ==========================
$name = "Lorenz Kendrick H. Roque";
$title = "Student";
$phone = "0920-405-0463";
$email = "lorenzkendrickroque729@gmail.com";
$address = "16 Reuben, Metrogate Complex, Meycauayan, Bulacan";

// ==========================
// Profile
// ==========================
$profile = "Hardworking and motivated student with a strong passion for learning and self-improvement. 
Technologically adept with experience using various social media platforms, office productivity tools, 
and advanced computer applications. Known for having a positive attitude, being adaptable, and demonstrating 
a consistent eagerness to expand knowledge and master new technologies.";

// ==========================
// Education
// ==========================
$education_ndgm = [
    "2017–2018: Graduated Elementary with Honors",
    "2021–2022: Graduated High School",
    "2023–2024: Graduated Senior High School – STEM Strand"
];

$education_feu = "2024–Present: BSITCST";

// ==========================
// Achievements
// ==========================
$achievements = [
    "Best in Research – Field of Medicine and Science",
    "Best in Mathematics – 8th Grade"
];

// ==========================
// Skills, Traits, Languages
// ==========================
$skills = ["Research Writing", "Presentation & Reporting", "Critical Thinking"];
$traits = ["Hardworking", "Attentive", "Passionate"];
$languages = ["Filipino", "English"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?php echo $name; ?> - Resume</title>

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #ffe4e6;
    }
    .resume {
      display: flex;
      max-width: 1000px;
      margin: 40px auto;
      background-color: #fff0f5;
      box-shadow: 0 4px 15px rgba(255, 105, 180, 0.3);
      border-radius: 8px;
      overflow: hidden;
    }
    .left-panel {
      background-color: #ff69b4;
      color: #fff;
      width: 35%;
      padding: 40px 30px;
    }
    .right-panel {
      background-color: #fff;
      width: 65%;
      padding: 40px 30px;
    }
    h3 {
      color: #ff69b4;
      border-bottom: 1px solid #fbcfe8;
      padding-bottom: 5px;
      margin-bottom: 15px;
      text-transform: uppercase;
    }
    ul {
      padding-left: 20px;
    }
    .return-btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #ff69b4;
      color: white;
      text-decoration: none;
      font-weight: bold;
      border-radius: 8px;
    }
  </style>
</head>

<body>
<div class="resume">

  <!-- LEFT PANEL -->
  <div class="left-panel">
    <img src="mypic.png" width="120" style="border-radius:50%; border:3px solid white; margin-bottom:20px;">

    <h1><?php echo $name; ?></h1>
    <h2><?php echo $title; ?></h2>

    <h3>Profile</h3>
    <p><?php echo $profile; ?></p>

    <h3>Contact</h3>
    <p><?php echo $phone; ?></p>
    <p><a href="mailto:<?php echo $email; ?>" style="color:white"><?php echo $email; ?></a></p>
    <p><?php echo $address; ?></p>
  </div>

  <!-- RIGHT PANEL -->
  <div class="right-panel">

    <h3>Education</h3>
    <strong>Notre Dame of Greater Manila</strong>
    <ul>
      <?php foreach ($education_ndgm as $edu) { echo "<li>$edu</li>"; } ?>
    </ul>

    <strong>FEU Institute of Technology</strong>
    <ul>
      <li><?php echo $education_feu; ?></li>
    </ul>

    <h3>Achievements</h3>
    <ul>
      <?php foreach ($achievements as $ach) { echo "<li>$ach</li>"; } ?>
    </ul>

    <h3>Languages</h3>
    <?php foreach ($languages as $lang) { echo "<p>$lang</p>"; } ?>

    <h3>Skills</h3>
    <ul>
      <?php foreach ($skills as $skill) { echo "<li>$skill</li>"; } ?>
    </ul>

    <h3>Traits</h3>
    <ul>
      <?php foreach ($traits as $trait) { echo "<li>$trait</li>"; } ?>
    </ul>

    <a href="index.php" class="return-btn">RETURN</a>

  </div>
</div>
</body>
</html>