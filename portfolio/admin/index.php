<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Get messages from database
$sql = "SELECT * FROM messages ORDER BY created_at DESC";
$stmt = $pdo->query($sql);
$messages = $stmt->fetchAll();

// Get statistics
$total_messages = count($messages);
$new_messages = count(array_filter($messages, function($msg) { return $msg['status'] === 'new'; }));
$read_messages = count(array_filter($messages, function($msg) { return $msg['status'] === 'read'; }));
$replied_messages = count(array_filter($messages, function($msg) { return $msg['status'] === 'replied'; }));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Portfolio</title>
    <link rel="stylesheet" href="admin-styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-user-shield"></i> Admin Panel</h2>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li class="active">
                        <a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    </li>
                    <li>
                        <a href="messages.php"><i class="fas fa-envelope"></i> Messages</a>
                    </li>
                    <li>
                        <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
                    </li>
                    <li>
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="content-header">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </header>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $total_messages; ?></h3>
                        <p>Total Messages</p>
                    </div>
                </div>

                <div class="stat-card new">
                    <div class="stat-icon">
                        <i class="fas fa-envelope-open"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $new_messages; ?></h3>
                        <p>New Messages</p>
                    </div>
                </div>

                <div class="stat-card read">
                    <div class="stat-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $read_messages; ?></h3>
                        <p>Read Messages</p>
                    </div>
                </div>

                <div class="stat-card replied">
                    <div class="stat-icon">
                        <i class="fas fa-reply"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $replied_messages; ?></h3>
                        <p>Replied Messages</p>
                    </div>
                </div>
            </div>

            <!-- Recent Messages -->
            <div class="recent-messages">
                <div class="section-header">
                    <h2>Recent Messages</h2>
                    <a href="messages.php" class="view-all-btn">View All</a>
                </div>

                <div class="messages-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Project Type</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($messages, 0, 5) as $message): ?>
                            <tr class="status-<?php echo $message['status']; ?>">
                                <td><?php echo htmlspecialchars($message['name']); ?></td>
                                <td><?php echo htmlspecialchars($message['email']); ?></td>
                                <td><?php echo htmlspecialchars($message['subject']); ?></td>
                                <td><?php echo htmlspecialchars($message['project_type'] ?: 'N/A'); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $message['status']; ?>">
                                        <?php echo ucfirst($message['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, Y', strtotime($message['created_at'])); ?></td>
                                <td>
                                    <a href="view_message.php?id=<?php echo $message['id']; ?>" class="action-btn view" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="reply_message.php?id=<?php echo $message['id']; ?>" class="action-btn reply" title="Reply">
                                        <i class="fas fa-reply"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <div class="section-header">
                    <h2>Quick Actions</h2>
                </div>
                <div class="actions-grid">
                    <a href="compose_email.php" class="action-card">
                        <i class="fas fa-paper-plane"></i>
                        <h3>Send Email</h3>
                        <p>Send email to all newsletter subscribers</p>
                    </a>
                    <a href="export_messages.php" class="action-card">
                        <i class="fas fa-download"></i>
                        <h3>Export Data</h3>
                        <p>Export messages to CSV format</p>
                    </a>
                    <a href="backup_database.php" class="action-card">
                        <i class="fas fa-database"></i>
                        <h3>Backup Database</h3>
                        <p>Create database backup</p>
                    </a>
                </div>
            </div>
        </main>
    </div>

    <script src="admin-script.js"></script>
</body>
</html>
