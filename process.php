<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = htmlspecialchars($_POST['fullname']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $gender = htmlspecialchars($_POST['gender']);
    $course = htmlspecialchars($_POST['course']);
} else {
    echo "<h2>No data received.</h2>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Registration Success</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #f5f6fa;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .result-container {
        background: linear-gradient(135deg, #ff6a3d, #9b59b6, #3498db);
        padding: 30px;
        border-radius: 10px;
        width: 400px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        text-align: center;
    }

    h2 {
        color: #e0ed34ff;
    }

    p {
        font-size: 16px;
        margin: 10px 0;
    }

    .btn {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 15px;
        background: #007BFF;
        color: white;
        border-radius: 5px;
        text-decoration: none;
    }

    .btn:hover {
        background: #0056b3;
    }
</style>
</head>
<body>

<div class="result-container">
    <h2>Registration Successful!</h2>
    <p><strong>Name:</strong> <?php echo $fullname; ?></p>
    <p><strong>Email:</strong> <?php echo $email; ?></p>
    <p><strong>Phone:</strong> <?php echo $phone; ?></p>
    <p><strong>Gender:</strong> <?php echo $gender; ?></p>
    <p><strong>Course:</strong> <?php echo $course; ?></p>

    <a href="index.html" class="btn">Back to Form</a>
</div>

</body>
</html>
