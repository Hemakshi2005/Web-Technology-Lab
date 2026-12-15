
<?php

require_once "includes/functions.php";

// Accept only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Collect personal information
$fullname = clean($_POST["fullname"] ?? "");
$usn = clean($_POST["usn"] ?? "");
$email = clean($_POST["email"] ?? "");
$phone = clean($_POST["phone"] ?? "");
$college = clean($_POST["college"] ?? "");
$department = clean($_POST["department"] ?? "");
$year = clean($_POST["year"] ?? "");

$registrationType = clean($_POST["registration_type"] ?? "");

// Collect selected events and teams
$events = $_POST["events"] ?? [];
$teams = $_POST["teams"] ?? [];

// Validate basic information
$errors = [];

if ($fullname === "") {
    $errors[] = "Full name is required.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

if (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors[] = "Phone number must contain exactly 10 digits.";
}

if (!in_array($registrationType, ["Performer", "Organizing Team", "Both"], true)) {
    $errors[] = "Please select a valid registration type.";
}

if (($registrationType === "Performer" || $registrationType === "Both")
    && empty($events)) {
    $errors[] = "Please select at least one cultural event.";
}

if (($registrationType === "Organizing Team" || $registrationType === "Both")
    && empty($teams)) {
    $errors[] = "Please select at least one organizing team.";
}

if (!isset($_POST["declaration"]) || !isset($_POST["guidelines"])) {
    $errors[] = "Please accept both declarations.";
}

// Display errors
if (!empty($errors)) {
    echo "<h2>Registration could not be completed</h2>";
    foreach ($errors as $error) {
        echo "<p>" . clean($error) . "</p>";
    }
    echo '<a href="index.php">Go Back to Registration</a>';
    exit();
}

// Generate registration reference
$reference = generateReference();

// Collect additional information
$participationType = clean($_POST["participation_type"] ?? "");
$teamName = clean($_POST["team_name"] ?? "");
$participants = clean($_POST["participants"] ?? "");
$teamMembers = clean($_POST["team_members"] ?? "");
$performanceDescription = clean($_POST["performance_description"] ?? "");

$experience = clean($_POST["experience"] ?? "");
$skills = clean($_POST["skills"] ?? "");
$availability = clean($_POST["availability"] ?? "");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Successful | Festiva</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <main class="registration-section">

        <div class="form-card">

            <div class="section-heading">
                <h2>Registration Successful!</h2>
                <p>Thank you for being a part of Festiva.</p>
            </div>

            <h3>Registration Receipt</h3>

            <p><strong>Reference Number:</strong> <?php echo $reference; ?></p>
            <p><strong>Registration Date:</strong> <?php echo date("d-m-Y"); ?></p>

            <hr>

            <h3>Personal Information</h3>

            <p><strong>Name:</strong> <?php echo $fullname; ?></p>
            <p><strong>USN:</strong> <?php echo $usn; ?></p>
            <p><strong>Email:</strong> <?php echo $email; ?></p>
            <p><strong>Phone:</strong> <?php echo $phone; ?></p>
            <p><strong>College:</strong> <?php echo $college; ?></p>
            <p><strong>Department:</strong> <?php echo $department; ?></p>
            <p><strong>Year:</strong> <?php echo $year; ?></p>

            <hr>

            <h3>Registration Details</h3>

            <p><strong>Registration Type:</strong> <?php echo $registrationType; ?></p>

            <?php if ($registrationType === "Performer" || $registrationType === "Both"): ?>

                <h4>Cultural Events</h4>

                <p><strong>Selected Events:</strong>
                    <?php echo displayList($events); ?>
                </p>

                <p><strong>Participation Type:</strong> <?php echo $participationType; ?></p>
                <p><strong>Team Name:</strong> <?php echo $teamName; ?></p>
                <p><strong>Number of Participants:</strong> <?php echo $participants; ?></p>
                <p><strong>Team Members:</strong> <?php echo $teamMembers; ?></p>
                <p><strong>Performance Description:</strong> <?php echo $performanceDescription; ?></p>

            <?php endif; ?>

            <?php if ($registrationType === "Organizing Team" || $registrationType === "Both"): ?>

                <h4>Organizing Team Application</h4>

                <p><strong>Selected Responsibilities:</strong>
                    <?php echo displayList($teams); ?>
                </p>

                <p><strong>Previous Experience:</strong> <?php echo $experience; ?></p>
                <p><strong>Skills:</strong> <?php echo $skills; ?></p>
                <p><strong>Availability:</strong> <?php echo $availability; ?></p>

            <?php endif; ?>

            <hr>

            <p>Keep your reference number for future communication.</p>

            <button class="submit-btn" onclick="window.print()">
                Print / Save as PDF
            </button>

            <a href="index.php" class="register-btn">
                Back to Festiva
            </a>

        </div>

    </main>

</body>
</html>
