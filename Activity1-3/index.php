<?php
// --- Greeting Logic (Activity 1) ---
$firstName = "Necry";
$lastName = "Talkie";
$fullName = $firstName . " " . $lastName;

// --- Submission Logic (Activity 3) ---
define("SUBMISSION_LIMIT", 5);
$submittedCount = 3;

// --- Calculator Logic (Activity 2) ---
$finalResult = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['calcAction'])) {
    $firstValue = $_POST["firstValue"];
    $secondValue = $_POST["secondValue"];
    $calcAction = $_POST["calcAction"];

    if (is_numeric($firstValue) && is_numeric($secondValue)) {
        switch ($calcAction) {
            case "add": $finalResult = $firstValue + $secondValue; break;
            case "subtract": $finalResult = $firstValue - $secondValue; break;
            case "multiply": $finalResult = $firstValue * $secondValue; break;
            case "divide": 
                $finalResult = ($secondValue != 0) ? $firstValue / $secondValue : "Error: Zero division!";
                break;
        }
    } else {
        $finalResult = "Invalid input.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity 1-3 Combined</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: #1e293b; padding: 2rem; margin: 0; }
        .container { max-width: 900px; margin: auto; }
        .card { background: white; padding: 2rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 2rem; }
        .section-header { display: flex; align-items: center; gap: 10px; margin-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; }
        .section-header h2 { margin: 0; color: #6366f1; }
        .badge { padding: 5px 12px; border-radius: 12px; font-size: 0.8rem; font-weight: 600; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef9c3; color: #854d0e; }
        
        /* Calculator Styling */
        .calculator { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; max-width: 400px; }
        input { padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 1rem; }
        .btns { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-top: 15px; }
        button { padding: 12px; border: none; border-radius: 8px; background: #6366f1; color: white; cursor: pointer; transition: 0.2s; font-weight: bold; }
        button:hover { background: #4f46e5; transform: scale(1.05); }
        .result-box { margin-top: 15px; padding: 15px; background: #f1f5f9; border-radius: 10px; font-weight: bold; }
        
        .back-btn { display: inline-block; margin-top: 2rem; color: #64748b; text-decoration: none; font-weight: 500; }
        .back-btn:hover { color: #6366f1; }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="section-header">
            <h2>👋 Activity 1: Hello Module</h2>
        </div>
        <p>Hello, <strong><?php echo $fullName; ?></strong>! Welcome to your PHP Portfolio.</p>
    </div>

    <div class="card">
        <div class="section-header">
            <h2>🔢 Activity 2: Calculator</h2>
        </div>
        <form method="post">
            <div class="calculator">
                <input type="number" name="firstValue" placeholder="First Number" required>
                <input type="number" name="secondValue" placeholder="Second Number" required>
            </div>
            <div class="btns">
                <button type="submit" name="calcAction" value="add">+</button>
                <button type="submit" name="calcAction" value="subtract">-</button>
                <button type="submit" name="calcAction" value="multiply">×</button>
                <button type="submit" name="calcAction" value="divide">÷</button>
            </div>
        </form>
        <?php if ($finalResult !== ""): ?>
            <div class="result-box">Result: <?php echo $finalResult; ?></div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="section-header">
            <h2>⚖️ Activity 3: Submission Monitor</h2>
        </div>
        <p>Limit: <strong><?php echo SUBMISSION_LIMIT; ?></strong></p>
        <?php if ($submittedCount < SUBMISSION_LIMIT): ?>
            <span class="badge badge-success">Available</span>
            <p>You can still submit. Current: <?php echo $submittedCount; ?></p>
        <?php else: ?>
            <span class="badge badge-warning">Limit Reached</span>
            <p>Maximum number of submissions reached.</p>
        <?php endif; ?>
    </div>

    <a href="../index.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>