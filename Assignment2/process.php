
<?php

// Check whether the form was submitted

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form values

    $name = trim($_POST["fullname"] ?? "");
    $dob = $_POST["dob"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $email = trim($_POST["email"] ?? "");
    $mobile = $_POST["mobile"] ?? "";
    $pincode = $_POST["pincode"] ?? "";
    $address = trim($_POST["address"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $state = trim($_POST["state"] ?? "");

    $usn = trim($_POST["usn"] ?? "");
    $college = trim($_POST["college"] ?? "");
    $course = $_POST["course"] ?? "";
    $semester = $_POST["semester"] ?? "";
    $cgpa = $_POST["cgpa"] ?? "";
    $school10 = trim($_POST["school10"] ?? "");
    $college12 = trim($_POST["college12"] ?? "");

    $skills = $_POST["skills"] ?? [];
    $database = $_POST["database"] ?? "";
    $interests = trim($_POST["interests"] ?? "");
    $hobbies = trim($_POST["hobbies"] ?? "");

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    // Validate form information

    $errors = [];

    if (!preg_match("/^[A-Za-z ]+$/", $name)) {
        $errors[] = "Invalid name.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if (!preg_match("/^[0-9]{10}$/", $mobile)) {
        $errors[] = "Mobile number must contain exactly 10 digits.";
    }

    if (!preg_match("/^[0-9]{6}$/", $pincode)) {
        $errors[] = "PIN code must contain exactly 6 digits.";
    }

    if (strtotime($dob) === false || strtotime($dob) > time()) {
        $errors[] = "Invalid date of birth.";
    }

    if (!is_numeric($cgpa) || $cgpa < 0 || $cgpa > 10) {
        $errors[] = "CGPA must be between 0 and 10.";
    }

    if (strlen($password) < 8) {
        $errors[] = "Password must contain at least 8 characters.";
    }

    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }

    if (!is_array($skills)) {
        $errors[] = "Invalid skills selection.";
        $skills = [];
    }

    $allowedSkills = ["Python", "Java", "C", "C++"];

    foreach ($skills as $skill) {
        if (!in_array($skill, $allowedSkills, true)) {
            $errors[] = "Invalid skill selection.";
            break;
        }
    }

    // Check required fields

    $requiredFields = [
        $name, $dob, $gender, $email, $mobile,
        $pincode, $address, $city, $state, $usn,
        $college, $course, $semester, $cgpa,
        $school10, $college12, $username,
        $password, $confirmPassword
    ];

    foreach ($requiredFields as $value) {
        if ($value === "") {
            $errors[] = "Please fill in all required fields.";
            break;
        }
    }

    // Display result

    function clean($value) {
        return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
    }

    if (count($errors) > 0) {

        echo "<h2>Registration Failed</h2>";

        foreach ($errors as $error) {
            echo "<p>" . clean($error) . "</p>";
        }

        echo '<a href="index.html">Go Back</a>';

    } else {

        echo "<h1>Registration Successful!</h1>";

        echo "<h2>Student Details</h2>";

        echo "<p><b>Name:</b> " . clean($name) . "</p>";

        echo "<p><b>Email:</b> " . clean($email) . "</p>";

        echo "<p><b>Mobile:</b> " . clean($mobile) . "</p>";

        echo "<p><b>USN:</b> " . clean($usn) . "</p>";

        echo "<p><b>College:</b> " . clean($college) . "</p>";

        echo "<p><b>Course:</b> " . clean($course) . "</p>";

        echo "<p><b>Semester:</b> " . clean($semester) . "</p>";

        echo "<p><b>CGPA:</b> " . clean($cgpa) . "</p>";

        echo "<p><b>Skills:</b> " .
             clean(implode(", ", $skills)) . "</p>";

        echo "<p>Your application has been submitted.</p>";

        echo '<a href="index.html">Back to Home</a>';

    }

} else {

    echo "Please submit the registration form first.";

}

?>
