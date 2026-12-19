<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, title, level, weeks, image FROM courses WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$title = $record['title'];
$level = $record['level'];
$weeks = $record['weeks'];
$allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $weeksRaw = trim($_POST['weeks'] ?? '');
    $weeks = filter_var($weeksRaw, FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }
    if (!in_array($level, $allowedLevels, true)) {
        $errors[] = 'Please choose a valid level.';
    }
    if ($weeks === false || $weeks < 1) {
        $errors[] = 'Weeks must be a whole number of at least 1.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE courses SET title = :title, level = :level, weeks = :weeks WHERE id = :id'
        );
        $stmt->execute([
            'title' => $title,
            'level' => $level,
            'weeks' => $weeks,
            'id' => $id,
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<?php if ($errors): ?>
    <ul class="errors">
    <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
    <label for="title">Title</label>
    <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>">

    <label for="level">Level</label>
    <select id="level" name="level">
        <?php foreach ($allowedLevels as $opt): ?>
            <option value="<?= htmlspecialchars($opt) ?>" <?= $level === $opt ? 'selected' : '' ?>>
                <?= htmlspecialchars($opt) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="weeks">Weeks</label>
    <input type="number" id="weeks" name="weeks" min="1" value="<?= htmlspecialchars((string) $weeks) ?>">

    <button type="submit">Save changes</button>
</form>
