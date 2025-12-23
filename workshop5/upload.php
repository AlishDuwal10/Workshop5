<?php include 'header.php'; ?>

<?php
function uploadPortfolioFile($file) {

    if (!isset($file) || $file['error'] === 4) {
        throw new Exception("No file selected.");
    }

    if ($file['error'] !== 0) {
        throw new Exception("File upload error.");
    }

    $allowedTypes = [
        "application/pdf",
        "image/png",
        "image/jpeg"
    ];

    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception("Invalid file type. Only PDF, PNG and JPG are allowed.");
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        throw new Exception("File size exceeds 2MB.");
    }

    $originalName = pathinfo($file['name'], PATHINFO_FILENAME);
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);

    $originalName = strtolower(str_replace(" ", "_", $originalName));
    $newName = time() . "_" . $originalName . "." . $extension;

    $destination = __DIR__ . "/uploads/" . $newName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new Exception("Unable to save file.");
    }

    return "File uploaded successfully!";
}

$message = "";

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $message = uploadPortfolioFile($_FILES['portfoliofile']);
    }
} catch (Exception $e) {
    $message = $e->getMessage();
}
?>

<p><?php echo $message; ?></p>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="portfoliofile" accept="*/*">
    <button type="submit">Upload File</button>
</form>

<?php include 'footer.php'; ?>
