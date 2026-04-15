<?php
if (file_exists("notes.xml")) {
    $xml = simplexml_load_file("notes.xml");
} else {
    $xml = new SimpleXMLElement("<notes></notes>");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Notes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Available Notes</h2>

    <table>
        <tr>
            <th>Title</th>
            <th>Subject</th>
            <th>Download</th>
        </tr>

        <?php foreach ($xml->note as $note): ?>
        <tr>
            <td><?= $note->title ?></td>
            <td><?= $note->subject ?></td>
            <td>
                <a href="<?= $note->file ?>" download>Download</a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

    <a href="index.php">⬅ Back</a>
</div>

</body>
</html>