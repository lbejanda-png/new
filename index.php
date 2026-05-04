<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        $firstname = "Ledson John";
        $lastname = "Ejanda";
        $name = "Ledson John B. Ejanda";
        $phoneNum = '+63-912-345-6789';
        $email = "lbejanda@fit.edu.ph";
        $location = "Manila, Philippines";
        $education = "Far Eastern University - Bachelor of Science in Information Technology";
    ?>
    <?php
        $leadersubject = "Leadership";
        $teamworksubject = "Teamwork";
        $consultationSubject = "Consultation";
        $skillsPHP = "PHP";
        $skillsJS = "JavaScript";
        $skilsJava = "JAVA";
        $skillsCPP = "C++";
        $skillsHTML = "HTML/CSS";
        $skillsKotlin = "Kotlin";
        $JScert = "Javascript Certified";
        $javaCert = "Java Certified";
        $pythonCert = "Python Certified";
        $DBCert = "Database Management Certified";  
        $sideGraphicDesign = "Graphic Design";
        $sideVideoEditing = "Video Editing";
        $sideLogoDesign = "Logo Design";
        $languageEnglish = "English - Fluent";
        $languageFilipino = "Filipino - Native";
        $languageJapanese = "Japanese - Basic";
    ?>
    <div class="container">
        <div class="header">    
            <div class="aboutme">
                <h1>About me.</h1>
                <img src="1000024435.jpg" alt="Profile Image" class="profile-img">
            </div>
            <h2><?php echo $firstname . ' ' . $lastname; ?></h2>
            <div class="contact">
            <div><?php echo $email; ?></div>
            <div><?php echo $phoneNum; ?></div>
            <div><?php echo $location; ?></div>
            </div>
            <p class="desc">My name is <?php echo $name; ?>. I am a student at Far Eastern University. I am currently taking up Bachelor of Science in Information Technology. I am from <?php echo $location; ?>. You can contact me through my phone number <?php echo $phoneNum; ?> or email <?php echo $email; ?>.</p>
        </div>
        <div class="CarrerObjective">
            <h2>Career Objective</h2>
            <p>To obtain a challenging position in a reputable organization to expand my learnings, knowledge, and skills.</p>
        </div>
    
        <div class="skills">    
            <h2>Main Skills</h2>
            <ul>
                <li><?php echo $leadersubject; ?></li>
                <li><?php echo $teamworksubject; ?></li>
                <li><?php echo $consultationSubject; ?></li>
                <li><?php echo $skillsPHP; ?></li>
                <li><?php echo $skillsJS; ?></li>
                <li><?php echo $skillsHTML; ?></li>
                <li><?php echo $skilsJava; ?></li>
                <li><?php echo $skillsCPP; ?></li>
                <li><?php echo $skillsKotlin; ?></li>
            </ul>
            <h2>Side Skills</h2>
            <ul>
                <li><?php echo $sideGraphicDesign; ?></li>
                <li><?php echo $sideVideoEditing; ?></li>
                <li><?php echo $sideLogoDesign; ?></li>
            </ul>
        </div>  
        <div class="education">
            <h2>Education</h2>
            <p><?php echo $education; ?></p>
        </div>
        <div class="language">
            <h2>Language</h2>
            <ul>
                <li><?php echo $languageEnglish; ?></li>
                <li><?php echo $languageFilipino; ?></li>
                <li><?php echo $languageJapanese; ?></li>
            </ul>

        </div>

        <div class="certifications">
            <h2>Certifications</h2>
            <ul>
                <li><?php echo $JScert; ?></li>
                <li><?php echo $javaCert; ?></li>
                <li><?php echo $pythonCert; ?></li>
                <li><?php echo $DBCert; ?></li>
            </ul>
        </div>
    </div>
</body>
</html>