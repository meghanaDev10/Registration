
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

function clean($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

$name = clean($_POST["name"] ?? "");
$email = clean($_POST["email"] ?? "");
$phone = clean($_POST["phone"] ?? "");
$dob = clean($_POST["dob"] ?? "");
$gender = clean($_POST["gender"] ?? "");
$course = clean($_POST["course"] ?? "");
$address = clean($_POST["address"] ?? "");

$allowedGenders = ["Female", "Male", "Other"];

$allowedCourses = [
    "Computer Science",
    "Information Science",
    "Electronics",
    "Mechanical",
    "Civil"
];

$allowedSkills = [
    "HTML",
    "CSS",
    "JavaScript",
    "Python"
];

$errors = [];

if ($name === "") {
    $errors[] = "Name is required.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email address.";
}

if (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors[] = "Enter a valid 10-digit phone number.";
}

if ($dob === "") {
    $errors[] = "Date of birth is required.";
}

if (!in_array($gender, $allowedGenders, true)) {
    $errors[] = "Please select a valid gender.";
}

if (!in_array($course, $allowedCourses, true)) {
    $errors[] = "Please select a valid course.";
}

if ($address === "") {
    $errors[] = "Address is required.";
}

$submittedSkills = $_POST["skills"] ?? [];

if (!is_array($submittedSkills)) {
    $submittedSkills = [];
}

$skills = array_intersect($submittedSkills, $allowedSkills);
$skills = array_map("clean", $skills);

if (!empty($errors)) {
    echo "<h2>Application could not be submitted</h2>";

    foreach ($errors as $error) {
        echo "<p>" . clean($error) . "</p>";
    }

    echo '<a href="index.php">Go Back</a>';
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="result-container">

    <h1>Application Submitted Successfully!</h1>

    <p class="success">
        Thank you for registering.
        Your details are displayed below.
    </p>

    <div class="result-card">

        <h2>Student Details</h2>

        <p><b>Full Name:</b> <?php echo $name; ?></p>

        <p><b>Email:</b> <?php echo $email; ?></p>

        <p><b>Phone:</b> <?php echo $phone; ?></p>

        <p><b>Date of Birth:</b> <?php echo $dob; ?></p>

        <p><b>Gender:</b> <?php echo $gender; ?></p>

        <p><b>Course:</b> <?php echo $course; ?></p>

        <p><b>Skills:</b>
            <?php
            echo !empty($skills)
                ? implode(", ", $skills)
                : "Not specified";
            ?>
        </p>

        <p><b>Address:</b> <?php echo $address; ?></p>

    </div>

    <a href="index.php" class="back-button">
        Back to Registration
    </a>

</div>

</body>
</html>
