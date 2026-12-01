<?php
require_once __DIR__ . "/config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "add") {
        $title = trim($_POST["title"]);
        if ($title !== "") {
            $stmt = $pdo->prepare("INSERT INTO tasks (title) VALUES (?)");
            $stmt->execute([$title]);
        }
    }

    if ($action === "done") {
        $stmt = $pdo->prepare("UPDATE tasks SET status = 'done' WHERE id = ?");
        $stmt->execute([$_POST["id"]]);
    }

    if ($action === "delete") {
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->execute([$_POST["id"]]);
    }

    header("Location: index.php");
    exit;
}

$tasks = $pdo->query("SELECT * FROM tasks ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>My Tasks</h1>

        <form method="POST" class="add-form">
            <input type="hidden" name="action" value="add">
            <input type="text" name="title" placeholder="Naya task likhein" required>
            <button type="submit" class="btn-add">Add</button>
        </form>

        <ul>
            <?php foreach ($tasks as $task): ?>
                <li>
                    <span class="<?= $task["status"] === "done" ? "done-text" : "" ?>">
                        <?= htmlspecialchars($task["title"]) ?>
                    </span>

                    <div class="actions">
                        <?php if ($task["status"] === "pending"): ?>
                            <form method="POST">
                                <input type="hidden" name="action" value="done">
                                <input type="hidden" name="id" value="<?= $task["id"] ?>">
                                <button type="submit" class="btn-done">Done</button>
                            </form>
                        <?php endif; ?>

                        <form method="POST">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $task["id"] ?>">
                            <button type="submit" class="btn-delete">Delete</button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>