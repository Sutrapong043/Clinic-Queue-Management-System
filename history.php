<?php
// history.php
session_start();
require 'includes/db.php';

// Security Check
if (!isset($_SESSION['dev_access']) || $_SESSION['dev_access'] !== true) {
    header('Location: dev_auth.php');
    exit;
}

// Get all tables
$tables = [];
try {
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $error = "Database Error: " . $e->getMessage();
}

// Get selected table data
$selected_table = $_GET['table'] ?? ($tables[0] ?? null);
$rows = [];
$columns = [];

if ($selected_table && in_array($selected_table, $tables)) {
    try {
        // Get columns
        $stmt = $pdo->query("DESCRIBE `$selected_table`");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

        // Get data (Latest 100 rows)
        $order_col = $columns[0]; // Assume first col is primary/sortable
        $stmt = $pdo->query("SELECT * FROM `$selected_table` ORDER BY `$order_col` DESC LIMIT 100");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $table_error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database History Viewer</title>
    <!-- CSS Dependencies -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/glass.css">
    <style>
        .table-container {
            overflow-x: auto;
        }

        .sidebar {
            min-height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border-color);
        }

        .table-link.active {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
            font-weight: bold;
            border-left: 3px solid var(--primary-color);
        }

        .table-link:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        [data-theme="dark"] .table-link:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-3" style="width: 250px; flex-shrink: 0;">
            <h5 class="fw-bold mb-4 gradient-text"><i class="bi bi-database-fill me-2"></i> Database</h5>
            <div class="list-group list-group-flush rounded-3">
                <?php foreach ($tables as $table): ?>
                    <a href="?table=<?php echo $table; ?>"
                        class="list-group-item list-group-item-action bg-transparent border-0 table-link <?php echo $selected_table === $table ? 'active' : ''; ?>">
                        <i class="bi bi-table me-2"></i>
                        <?php echo $table; ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="mt-5 pt-3 border-top border-secondary border-opacity-25">
                <a href="index.php" class="btn btn-outline-secondary w-100 btn-sm mb-2"><i class="bi bi-house me-2"></i>
                    Home</a>
                <a href="javascript:void(0)" onclick="location.href='dev_auth.php?logout=true'; session_destroy();"
                    class="btn btn-danger w-100 btn-sm"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-grow-1 p-4" style="height: 100vh; overflow-y: auto;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold fs-4 mb-0">Table: <span class="text-primary">
                        <?php echo htmlspecialchars($selected_table); ?>
                    </span></h3>
                <span class="badge bg-secondary">
                    <?php echo count($rows); ?> rows shown
                </span>
            </div>

            <?php if (isset($table_error)): ?>
                <div class="alert alert-danger">
                    <?php echo $table_error; ?>
                </div>
            <?php endif; ?>

            <div class="glass-card p-0 overflow-hidden">
                <div class="table-container">
                    <table class="table table-hover table-striped mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <?php foreach ($columns as $col): ?>
                                    <th class="px-3 py-3" style="white-space: nowrap;">
                                        <?php echo $col; ?>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($rows)): ?>
                                <tr>
                                    <td colspan="<?php echo count($columns); ?>" class="text-center py-5 text-muted">
                                        No data found
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($rows as $row): ?>
                                    <tr>
                                        <?php foreach ($row as $val): ?>
                                            <td class="px-3 py-2"
                                                style="white-space: nowrap; max-width: 300px; overflow: hidden; text-overflow: ellipsis;">
                                                <?php echo htmlspecialchars($val ?? 'NULL'); ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Apply theme
        if (localStorage.getItem('theme') === 'dark') {
            document.body.setAttribute('data-theme', 'dark');
            document.body.classList.add('dark-mode');
        }
    </script>
</body>

</html>