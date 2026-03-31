<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Creator - Professional Input</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #2c3e50; padding: 40px 20px; color: white; }
        .container { max-width: 600px; margin: auto; background: rgba(255,255,255,0.1); padding: 30px; border-radius: 15px; backdrop-filter: blur(10px); }
        h1 { text-align: center; color: #facc15; }
        label { display: block; margin-top: 15px; font-size: 14px; }
        input, textarea { width: 100%; padding: 10px; border-radius: 5px; border: none; margin-top: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 15px; background: #facc15; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 25px; transition: 0.3s; }
        button:hover { background: #eab308; transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="container">
        <h1>CV Builder</h1>
        <p style="text-align:center">Enter your details to generate the Anne Winston style CV</p>
        <form action="generate_cv.php" method="POST" enctype="multipart/form-data">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="e.g. Anne Winston" required>
            
            <label>Current Position</label>
            <input type="text" name="position" placeholder="e.g. Marketing Manager" required>

            <label>About Me</label>
            <textarea name="summary" rows="3" placeholder="Tell me about yourself..."></textarea>

            <label>Email & Phone</label>
            <input type="email" name="email" placeholder="email@example.com" required>
            <input type="text" name="phone" placeholder="+1 123-456-7890" required>

            <label>Address</label>
            <input type="text" name="address" placeholder="147 Wheeler Ave, San Jose, CA">

            <label>Education (School Name)</label>
            <input type="text" name="school" placeholder="Michigan University">

            <label>Education Details</label>
            <textarea name="edu_details" placeholder="Bachelor of Business Administration..."></textarea>

            <label>Top Skills (One per line)</label>
            <textarea name="skills" rows="4" placeholder="Leadership&#10;Management&#10;Marketing"></textarea>

            <label>Profile Picture</label>
            <input type="file" name="profile_picture" accept="image/*">

            <button type="submit">GENERATE PROFESSIONAL CV</button>
        </form>
    </div>
</body>
</html>