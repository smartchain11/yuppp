<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Midterm Project Portal | PHP Portfolio</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="background-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <div class="container">
        <header>
            <div class="badge">Midterm Project</div>
            <h1>NECRY COMPILATION</h1>
            <p>A comprehensive showcase of PHP modules and application logic.</p>
        </header>

        <main class="modules-grid">
            <!-- Activity 1-3 Combined -->
            <a href="Activity1-3/index.php" class="module-card">
                <div class="icon">🚀</div>
                <div class="card-content">
                    <h2>Activity 1-3: PHP Fundamentals</h2>
                    <p>Combined module featuring basic greetings, logic control, and a functional calculator.</p>
                </div>
            </a>

            <!-- Activity 4 -->
            <a href="Activity4/index.php" class="module-card">
                <div class="icon">📋</div>
                <div class="card-content">
                    <h2>Activity 4: Task Manager</h2>
                    <p>Interactive Web Terminal for task management with JSON persistence.</p>
                </div>
            </a>

            <!-- Activity 5 -->
            <a href="Activity5/index.php" class="module-card">
                <div class="icon">🛡️</div>
                <div class="card-content">
                    <h2>Activity 5: Contact App</h2>
                    <p>Secure form with CSRF protection, file uploads, and MySQL integration.</p>
                </div>
            </a>

            <!-- Activity 6 -->
            <a href="Activity6/index.php" class="module-card">
                <div class="icon">💾</div>
                <div class="card-content">
                    <h2>Activity 6: CRUD Core</h2>
                    <p>Advanced database operations using prepared statements for security.</p>
                </div>
            </a>

            <!-- Activity 7 -->
            <a href="Activity7/login.php" class="module-card">
                <div class="icon">🔐</div>
                <div class="card-content">
                    <h2>Activity 7: User Portal</h2>
                    <p>Session-based authentication, user preferences, and secure file handling.</p>
                </div>
            </a>

            <!-- Activity 8 -->
            <a href="Activity8/index.php" class="module-card">
                <div class="icon">📦</div>
                <div class="card-content">
                    <h2>Activity 8: Inventory Sys</h2>
                    <p>Full-scale CRUD application for managing products and contacts.</p>
                </div>
            </a>
        </main>

        <footer>
            <div class="footer-content">
                <p>&copy; <?php echo date("Y"); ?> Midterm Project. Built with PHP & Modern CSS.</p>
            </div>
        </footer>
    </div>
</body>
</html>