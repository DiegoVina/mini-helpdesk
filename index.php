<?php

declare(strict_types=1);

require __DIR__ . '/src/Ticket.php';

use Helpdesk\Ticket;

try {
    $pdo = new PDO('sqlite:' . __DIR__ . '/data/app.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $pdo->exec("CREATE TABLE IF NOT EXISTS tickets (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        email TEXT NOT NULL,
        priority TEXT NOT NULL DEFAULT 'low',
        status TEXT NOT NULL DEFAULT 'new',
        created_at TEXT NOT NULL
    )");

    $filter_status = $_GET['status'] ?? 'all';
    $search_term = $_GET['search'] ??? '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
        $title = trim($_POST['title'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $priority = $_POST['priority'] ?? 'low';

        if ($title === '' || $email === '') {
            $error = 'Title and email are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email.';
        } elseif (!in_array($priority, ['low', 'medium', 'high'], true)) {
            $error = 'Invalid priority.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO tickets (title, email, priority, status, created_at) VALUES (?, ?, ?, 'new', ?)");
            $stmt->execute([$title, $email, $priority, (new DateTimeImmutable())->format('Y-m-d H:i:s')]);
            $success = 'Ticket created.';
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'resolve') {
        $ticket_id = (int) ($_POST['ticket_id'] ?? 0);
        if ($ticket_id > 0) {
            $stmt = $pdo->prepare("UPDATE tickets SET status = 'resolved' WHERE id = ?");
            $stmt->execute([$ticket_id]);
            $success = "Ticket solved.";
        }
    }

    $sql = "SELECT * FROM tickets WHERE 1=1";
    $params = [];

    if ($filter_status !== 'all'){
       $sql .= "AND status = ?";
       $params[] = $filter_status;
    }

    if(!empty($search_term)){
        $sql .= "AND title LIKE ?";
        $params[] = '%' . $search_term . '%';
    }

    $sql .= " ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    $tickets = [];
    while ($row = $stmt->fetch()) {
        $tickets[] = Ticket::fromRow($row);
    }

} catch (Throwable $e) {
    $error = 'Error: ' . $e->getMessage();
    $tickets = [];
}

$e = fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mini Helpdesk</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 800px; margin: 40px auto; padding: 0 16px; }
        form { display: grid; gap: 8px; margin-bottom: 24px; }
        input, select, button { padding: 8px; font: inherit; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #e4e7eb; }
        .error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; }
        .success { background: #dcfce7; color: #166534; padding: 12px; border-radius: 6px; }
         .filters { margin-bottom: 16px; display: flex; gap: 8px; align-items: center; }
    </style>
</head>
<body>
<h1>Mini Helpdesk</h1>

<?php if (!empty($error)): ?><p class="error"><?= $e($error) ?></p><?php endif; ?>
<?php if (!empty($success)): ?><p class="success"><?= $e($success) ?></p><?php endif; ?>

<div class="filters">
    <form method="get" style="display:flex; gap:8px; align-items:flex-end;">
        <div>
            <label for="status">Status:</label>
            <select name="status" id="status" onchange="this.form.submit()">
                <option value="all" <?= $filter_status === 'all' ? 'selected' : '' ?>>All</option>
                <option value="new" <?= $filter_status === 'new' ? 'selected' : '' ?>>New</option>
                <option value="resolved" <?= $filter_status === 'resolved' ? 'selected' : '' ?>>Resolved</option>
            </select>
        </div>
        <div>
            <label for="search">Search:</label>
            <input type="text" name="search" id="search" placeholder="By title..." value="<?= htmlspecialchars($search_term) ?>" style="width:200px">
        </div>
        <button type="submit">Apply</button>
    </form>
    <a href="?" style="padding:8px; text-decoration:none; border:1px solid #ccc; border-radius:4px;">Clear Filters</a>
</div>  

<form method="post">
    <input type="hidden" name="action" value="create">
    <input name="title" placeholder="Title" required>
    <input name="email" placeholder="user@example.com" required>
    <select name="priority">
        <option value="low">Low</option>
        <option value="medium">Medium</option>
        <option value="high">High</option>
    </select>
    <button type="submit">Create</button>
</form>

<table>
    <thead><tr><th>ID</th><th>Title</th><th>Email</th><th>Priority</th><th>Status</th><th>Created</th></tr></thead>
    <tbody>
    <?php foreach ($tickets as $t): ?>
        <tr>
            <td><?= $t->id ?></td>
            <td><?= $e($t->title) ?></td>
            <td><?= $e($t->email) ?></td>
            <td><?= $e($t->priority) ?></td>
            <td><?= $e($t->status) ?></td>
            <td><?= $e($t->createdAt) ?></td>
            <td>
                <?php if ($t->status !== 'resolved'): ?>
                    <from method="post" style="display:inline">
                        <input type="hidden" name="action" value="resolve">
                        <input type="hidden" name="id" value="<?= $t->id ?>">
                        <button type="submit" style="padding: 8px; font: inherit;">Resolve</button>
                    </from>
                <?php else: ?>
                    <span style="color: #33E894;">Resolved</span>    
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>