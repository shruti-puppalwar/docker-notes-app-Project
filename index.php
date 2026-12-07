<?php
$host = 'db';
$db = 'notesdb';
$user = 'root';
$pass = getenv('MYSQL_ROOT_PASSWORD');

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE TABLE IF NOT EXISTS notes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        content VARCHAR(255) NOT NULL
    )");

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['note'])) {
        $stmt = $pdo->prepare("INSERT INTO notes (content) VALUES (?)");
        $stmt->execute([$_POST['note']]);
    }

    $notes = $pdo->query("SELECT * FROM notes ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database connection failed. Please try again.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Notes App</title>
</head>
<body>
    <h1>My Notes Application</h1>

    <form method="POST">
        <input type="text" name="note" placeholder="Enter your note" required>
        <button type="submit">Add Note</button>
    </form>

    <h2>Saved Notes</h2>

    <?php foreach ($notes as $note): ?>
        <p><?= htmlspecialchars($note['content']) ?></p>
    <?php endforeach; ?>
</body>
</html>