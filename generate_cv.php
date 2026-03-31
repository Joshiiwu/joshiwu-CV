<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Setup Uploads
    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

    // 2. Collect Data
    $name = htmlspecialchars($_POST['name']);
    $pos = htmlspecialchars($_POST['position']);
    $summary = htmlspecialchars($_POST['summary']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $address = htmlspecialchars($_POST['address']);
    $school = htmlspecialchars($_POST['school']);
    $edu = htmlspecialchars($_POST['edu_details']);
    $skills = explode("\n", $_POST['skills']); // Convert lines to array

    // 3. Handle Image
    $img_path = "https://via.placeholder.com/150"; // Default
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === 0) {
        $name_file = 'p_' . time() . '_' . $_FILES['profile_picture']['name'];
        move_uploaded_file($_FILES['profile_picture']['tmp_name'], $upload_dir . $name_file);
        $img_path = $upload_dir . $name_file;
    }
} else { header("Location: index.php"); exit; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $name; ?> - Professional CV</title>
    <style>
        :root { --brown: #a67c52; --light-brown: #c4a484; }
        body { background: #f0f0f0; font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        
        .cv-page {
            width: 210mm; min-height: 297mm;
            background: white; margin: auto;
            position: relative; overflow: hidden;
            display: grid; grid-template-columns: 38% 62%;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        /* Top & Bottom Brown Shapes */
        .cv-page::before {
            content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 120px;
            background: var(--brown); clip-path: polygon(0 0, 100% 0, 50% 100%); z-index: 1;
        }
        .cv-page::after {
            content: ""; position: absolute; bottom: 0; left: 0; width: 100%; height: 80px;
            background: var(--brown); clip-path: polygon(50% 0, 0 100%, 100% 100%);
        }

        /* Left Side */
        .sidebar { padding: 140px 30px 40px; background: #fff; z-index: 2; border-right: 1px solid #eee; }
        .profile-img { 
            width: 180px; height: 180px; border-radius: 50%; border: 8px solid var(--brown);
            margin: 0 auto 20px; overflow: hidden; display: block; object-fit: cover;
        }
        .sidebar h2 { text-transform: uppercase; text-align: center; margin: 10px 0 5px; letter-spacing: 2px; }
        .sidebar .job-title { text-align: center; color: var(--brown); font-weight: bold; margin-bottom: 30px; }
        
        /* Right Side */
        .main-content { padding: 140px 40px 40px 20px; z-index: 2; }
        .section-header { 
            background: var(--brown); color: white; padding: 10px 25px; 
            border-radius: 0 30px 30px 0; margin-left: -20px; margin-bottom: 20px;
            text-transform: uppercase; font-weight: bold; font-size: 18px;
        }

        .timeline-box { display: flex; margin-bottom: 25px; }
        .year { width: 70px; font-weight: bold; font-size: 14px; border-right: 2px solid #ddd; margin-right: 15px; }
        .details h4 { margin: 0; color: #333; }
        .details p { font-size: 13px; color: #666; margin: 5px 0; }

        .skill-item { margin-bottom: 15px; }
        .skill-name { font-size: 14px; font-weight: bold; display: inline-block; width: 100px; }
        .skill-bar { display: inline-block; width: 120px; height: 10px; background: #eee; border-radius: 5px; }
        .skill-fill { height: 100%; background: var(--brown); border-radius: 5px; }

        .contact-info { font-size: 13px; line-height: 1.8; margin-bottom: 40px; }
    </style>
</head>
<body>
    <div class="cv-page">
        <div class="sidebar">
            <img src="<?php echo $img_path; ?>" class="profile-img">
            <h2><?php echo $name; ?></h2>
            <div class="job-title"><?php echo $pos; ?></div>
            
            <p style="font-size: 13px; line-height: 1.5; color: #555;"><?php echo $summary; ?></p>
            
            <h3 style="border-bottom: 2px solid var(--brown); padding-bottom: 5px;">CONTACT</h3>
            <div class="contact-info">
                📧 <?php echo $email; ?><br>
                📞 <?php echo $phone; ?><br>
                📍 <?php echo $address; ?>
            </div>

            <h3 style="border-bottom: 2px solid var(--brown); padding-bottom: 5px;">SKILLS</h3>
            <?php foreach($skills as $s): if(trim($s)): ?>
                <div class="skill-item">
                    <span class="skill-name"><?php echo trim($s); ?></span>
                    <div class="skill-bar"><div class="skill-fill" style="width: <?php echo rand(60, 95); ?>%;"></div></div>
                </div>
            <?php endif; endforeach; ?>
        </div>

        <div class="main-content">
            <div class="section-header">Education</div>
            <div class="timeline-box">
                <div class="year">2013<br>2015</div>
                <div class="details">
                    <h4><?php echo $school; ?></h4>
                    <p><?php echo nl2br($edu); ?></p>
                </div>
            </div>

            <div class="section-header">Experience</div>
            <div class="timeline-box">
                <div class="year">2021<br>2024</div>
                <div class="details">
                    <h4>Professional Career</h4>
                    <p>Monitored and reported on the performance of marketing campaigns, extracting valuable insights and assessing against predetermined goals.</p>
                </div>
            </div>
        </div>
    </div>
    
    <div style="text-align:center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">Save as PDF</button>
    </div>
</body>
</html>