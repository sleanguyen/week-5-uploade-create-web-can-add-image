<?php
try {
    include __DIR__ . '/includes/DatabaseConnection.php';

    $sql = 'SELECT id, joketext, jokedate, image FROM joke';
    $result = $pdo->query($sql);

    $jokes = $result->fetchAll(PDO::FETCH_ASSOC);

    $title = 'Jokes list';

    ob_start();
    include __DIR__ . '/templates/jokes.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include __DIR__ . '/templates/layout.html.php';
