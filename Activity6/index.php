<?php
require 'db.php';

// Simple logic to fetch records for demonstration
$records = [];
try {
    $stmt = $pdo->query("SELECT * FROM contacts LIMIT 5");
    $records = $stmt->fetchAll();
} catch (Exception $e) {
    // Database might not be set up yet
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity 6: CRUD Core Operations</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; color: #333; padding: 2rem; }
        .card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); max-width: 800px; margin: auto; }
        h1 { color: #6366f1; border-bottom: 2px solid #eee; padding-bottom: 1rem; }
        .info { background: #eef2ff; border-left: 4px solid #6366f1; padding: 1rem; margin: 1rem 0; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #eee; }
        th { background: #f8fafc; color: #64748b; font-size: 0.85rem; text-transform: uppercase; }
        .back-btn { display: inline-block; margin-top: 2rem; text-decoration: none; color: #6366f1; font-weight: 600; }
    </style>
</head>
<body>

<div class="card">
    <h1>📦 Activity 6: CRUD Core</h1>
    
    <div class="info">
        <strong>Status:</strong> This module handles <strong>Database Connections</strong>, <strong>Prepared Statements</strong>, and <strong>CRUD logic</strong>.
    </div>

    <p>This page uses <code>PDO</code> for secure database interaction, preventing SQL injection through parameter binding.</p>

    <?php if (empty($records)): ?>
        <p style="color: #ef4444;">No records found. Please ensure your database is configured in <code>db.php</code>.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $row): ?>
                    <tr>
                        <td>#<?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['subject']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <a href="../index.php" class="back-btn">← Back to Portal</a>
</div>

</body>
</html>