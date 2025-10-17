<?php
try {
    include __DIR__ . '/includes/DatabaseConnection.php';

    if (isset($_POST['joketext']) && $_POST['joketext'] != '') {

        $imageName = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/images/';
            $imageName = basename($_FILES['image']['name']);
            $targetPath = $uploadDir . $imageName;

            move_uploaded_file($_FILES['image']['tmp_name'], $targetPath);
        }

        $sql = 'INSERT INTO joke (joketext, jokedate, image) VALUES (:joketext, CURDATE(), :image)';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);
        $stmt->bindValue(':image', $imageName);
        $stmt->execute();

        header('Location: jokes.php');
        exit();
    } else {
        $title = 'Add a new joke';

        ob_start();
        include __DIR__ . '/templates/addjoke.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include __DIR__ . '/templates/layout.html.php';
