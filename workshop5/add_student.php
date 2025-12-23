<?php include 'header.php'; ?>

<?php
// Custom Functions
function formatName($name) {
    return ucwords(trim($name));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    $skills = explode(",", $string);
    return array_map('trim', $skills);
}

function saveStudent($name, $email, $skillsArray) {
    $line = $name . " | " . $email . " | " . implode(",", $skillsArray) . PHP_EOL;
    file_put_contents("students.txt", $line, FILE_APPEND);
}

$message = "";

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = formatName($_POST['name']);
        $email = $_POST['email'];
        $skillsInput = $_POST['skills'];

        if (empty($name) || empty($email) || empty($skillsInput)) {
            throw new Exception("All fields are required.");
        }

        if (!validateEmail($email)) {
            throw new Exception("Invalid email format.");
        }

        $skillsArray = cleanSkills($skillsInput);
        saveStudent($name, $email, $skillsArray);

        $message = "Student added successfully!";
    }
} catch (Exception $e) {
    $message = $e->getMessage();
}
?>

<p><?php echo $message; ?></p>

<form method="POST">
    <input type="text" name="name" placeholder="Enter your name">
    <input type="email" name="email" placeholder="Enter your email">
    <input type="text" name="skills" placeholder="Add comma separated skills">
    <button type="submit">Add Student</button>
</form>

<?php include 'footer.php'; ?>
