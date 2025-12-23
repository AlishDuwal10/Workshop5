<?php include 'header.php'; ?>

<h2>Student List</h2>

<?php
if (!file_exists("students.txt")) {
    echo "<p>No students found.</p>";
} else {
    $students = file("students.txt");

    foreach ($students as $student) {
        list($name, $email, $skills) = explode("|", $student);
        $skillsArray = explode(",", trim($skills));

        echo "<p>";
        echo "<strong>Name:</strong> $name <br>";
        echo "<strong>Email:</strong> $email <br>";
        echo "<strong>Skills:</strong> ";

        foreach ($skillsArray as $skill) {
            echo trim($skill) . " ";
        }

        echo "</p><hr>";
    }
}
?>

<?php include 'footer.php'; ?>
