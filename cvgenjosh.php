<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My CV</title>

<style>
body {
    font-family: Arial;
    background: #f1f5f9;
    padding: 30px;
}

.cv {
    max-width: 800px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
}

.header {
    text-align: center;
}

.header img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
}

h1 {
    margin: 10px 0 5px;
}

.job {
    color: gray;
    margin-bottom: 20px;
}

.section {
    margin-top: 20px;
}

.section h2 {
    border-bottom: 2px solid #ddd;
    padding-bottom: 5px;
}

</style>
</head>

<body>

<div class="cv">

    <div class="header">
<?php if(isset($profilePicture) && $profilePicture): ?>
            <img src="<?php echo $profilePicture; ?>">
        <?php endif; ?>

<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>
<?php echo isset($position) ? htmlspecialchars($position) : ''; ?>
<?php echo isset($email) ? htmlspecialchars($email) : ''; ?> | <?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>
    </div>

    <div class="section">
        <h2>Profile</h2>
<?php echo isset($summary) ? htmlspecialchars($summary) : ''; ?>
    </div>

    <div class="section">
        <h2>Education</h2>
<?php echo isset($school) ? htmlspecialchars($school) : ''; ?>
<?php echo isset($edu_details) ? htmlspecialchars($edu_details) : ''; ?>
    </div>

    <div class="section">
        <h2>Skills</h2>
<?php echo isset($skills) ? htmlspecialchars($skills) : ''; ?>
    </div>

</div>

</body>
</html>