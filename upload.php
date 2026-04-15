<?php
if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $subject = $_POST['subject'];

    // Check uploads folder
    if (!is_dir("uploads")) {
        mkdir("uploads");
    }

    $fileName = time() . "_" . basename($_FILES['file']['name']);
    $targetPath = "uploads/" . $fileName;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {

        // Check XML exists
        if (!file_exists("notes.xml")) {
            $xml = new SimpleXMLElement("<notes></notes>");
            $xml->asXML("notes.xml");
        }

        $xml = simplexml_load_file("notes.xml");

        $note = $xml->addChild("note");
        $note->addChild("title", htmlspecialchars($title));
        $note->addChild("subject", htmlspecialchars($subject));
        $note->addChild("file", $targetPath);

        $xml->asXML("notes.xml");

        echo "<script>alert('Uploaded Successfully');</script>";
    } else {
        echo "<script>alert('Upload Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Notes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Upload Notes</h2>

    <form method="post" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Enter Title" required>
        <input type="text" name="subject" placeholder="Enter Subject" required>
        <input type="file" name="file" required>

        <button type="submit" name="submit">Upload</button>
    </form>

    <a href="index.php">⬅ Back</a>
</div>

</body>
</html>