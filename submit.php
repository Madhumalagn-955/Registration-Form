
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Function to safely display submitted data
function clean($data) {
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

// Get form values
$name = clean($_POST["fullname"] ?? "");
$email = clean($_POST["email"] ?? "");
$mobile = clean($_POST["mobile"] ?? "");
$dob = clean($_POST["dob"] ?? "");
$gender = clean($_POST["gender"] ?? "");
$course = clean($_POST["course"] ?? "");
$address = clean($_POST["address"] ?? "");

// Get selected skills
$skills = $_POST["skills"] ?? [];

if (!is_array($skills)) {
    $skills = [];
}

$allowedSkills = ["Python", "Java", "HTML", "SQL"];

$skills = array_intersect($skills, $allowedSkills);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Registration Successful</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="result-container">

    <div class="success">
        <h1>Registration Successful!</h1>
        <p>Your application has been submitted successfully.</p>
    </div>

    <h2>Student Details</h2>

    <table>

        <tr>
            <th>Full Name</th>
            <td><?php echo $name; ?></td>
        </tr>

        <tr>
            <th>Email</th>
            <td><?php echo $email; ?></td>
        </tr>

        <tr>
            <th>Mobile Number</th>
            <td><?php echo $mobile; ?></td>
        </tr>

        <tr>
            <th>Date of Birth</th>
            <td><?php echo $dob; ?></td>
        </tr>

        <tr>
            <th>Gender</th>
            <td><?php echo $gender; ?></td>
        </tr>

        <tr>
            <th>Course</th>
            <td><?php echo $course; ?></td>
        </tr>

        <tr>
            <th>Skills</th>
            <td>
                <?php
                echo !empty($skills)
                    ? implode(", ", array_map("clean", $skills))
                    : "Not selected";
                ?>
            </td>
        </tr>

        <tr>
            <th>Address</th>
            <td><?php echo nl2br($address); ?></td>
        </tr>

    </table>

    <a href="index.php" class="back-btn">
        Back to Registration
    </a>

</div>

</body>
</html>
