
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['fullname']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $dob = htmlspecialchars($_POST['dob']);
    $gender = htmlspecialchars($_POST['gender']);
    $college = htmlspecialchars($_POST['college']);
    $course = htmlspecialchars($_POST['course']);
    $year = htmlspecialchars($_POST['year']);
    $address = htmlspecialchars($_POST['address']);

} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="result-container">

    <div class="success-icon">&#10003;</div>

    <h1>Registration Successful!</h1>

    <p class="success-message">
        Your application has been submitted successfully.
    </p>

    <div class="result-card">

        <h2>Submitted Student Details</h2>

        <div class="result-row">
            <strong>Full Name:</strong>
            <span><?php echo $name; ?></span>
        </div>

        <div class="result-row">
            <strong>Email:</strong>
            <span><?php echo $email; ?></span>
        </div>

        <div class="result-row">
            <strong>Phone:</strong>
            <span><?php echo $phone; ?></span>
        </div>

        <div class="result-row">
            <strong>Date of Birth:</strong>
            <span><?php echo $dob; ?></span>
        </div>

        <div class="result-row">
            <strong>Gender:</strong>
            <span><?php echo $gender; ?></span>
        </div>

        <div class="result-row">
            <strong>College:</strong>
            <span><?php echo $college; ?></span>
        </div>

        <div class="result-row">
            <strong>Course:</strong>
            <span><?php echo $course; ?></span>
        </div>

        <div class="result-row">
            <strong>Year:</strong>
            <span><?php echo $year; ?></span>
        </div>

        <div class="result-row">
            <strong>Address:</strong>
            <span><?php echo $address; ?></span>
        </div>

    </div>

    <div class="action-buttons">

        <button class="print-btn" onclick="window.print()">
            Print
        </button>

        <button class="pdf-btn" onclick="window.print()">
            Save as PDF
        </button>

    </div>

    <a href="index.php" class="back-btn">Back to Registration</a>

</div>

</body>
</html>
