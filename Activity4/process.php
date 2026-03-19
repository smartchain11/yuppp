<?php
session_start();
$dataFile = 'tasks.json';

if (file_exists($dataFile)) {
    $todoItems = json_decode(file_get_contents($dataFile), true) ?: [];
} else {
    $todoItems = [];
}

function showMenu() {
    echo "\033[1;36m====== TASK MANAGER ======\033[0m\n";
    echo "\033[34m1. Add Task\033[0m\n";
    echo "\033[34m2. List Tasks\033[0m\n";
    echo "\033[34m3. Mark Task Complete\033[0m\n";
    echo "\033[34m4. Remove Task\033[0m\n";
    echo "\033[34m5. Show Completed Tasks\033[0m\n";
    echo "\033[34m6. Exit\033[0m\n";
    echo "\033[1;33mChoose option: \033[0m";
}

$input = $_POST['command'] ?? '';

if ($input === 'init') {
    showMenu();
    exit;
}

$state = $_SESSION['state'] ?? 'MENU';

if ($state === 'WAITING_FOR_TASK') {
    if (!empty($input)) {
        $todoItems[] = ["task" => $input, "completed" => false];
        file_put_contents($dataFile, json_encode($todoItems));
        echo "\033[1;32mTask added successfully!\033[0m\n\n";
    }
    $_SESSION['state'] = 'MENU';
    showMenu();
} elseif ($state === 'WAITING_FOR_COMPLETE') {
    $idx = (int)$input - 1;
    if (isset($todoItems[$idx])) {
        $todoItems[$idx]['completed'] = true;
        file_put_contents($dataFile, json_encode($todoItems));
        echo "\033[1;32mTask marked as completed!\033[0m\n\n";
    } else {
        echo "\033[1;31mInvalid task number.\033[0m\n\n";
    }
    $_SESSION['state'] = 'MENU';
    showMenu();
} elseif ($state === 'WAITING_FOR_REMOVE') {
    $idx = (int)$input - 1;
    if (isset($todoItems[$idx])) {
        array_splice($todoItems, $idx, 1);
        file_put_contents($dataFile, json_encode($todoItems));
        echo "\033[1;32mTask removed successfully!\033[0m\n\n";
    } else {
        echo "\033[1;31mInvalid task number.\033[0m\n\n";
    }
    $_SESSION['state'] = 'MENU';
    showMenu();
} else {
    switch ($input) {
        case '1':
            echo "\033[1;33mEnter task description: \033[0m";
            $_SESSION['state'] = 'WAITING_FOR_TASK';
            break;
        case '2':
            if (empty($todoItems)) {
                echo "\033[1;31mNo tasks available.\033[0m\n\n";
            } else {
                echo "\n\033[1;36m--- TASK LIST ---\033[0m\n";
                foreach ($todoItems as $idx => $item) {
                    $status = $item['completed'] ? "\033[1;32m✔ Completed\033[0m" : "\033[1;31m❌ Not Done\033[0m";
                    echo ($idx + 1) . ". " . $item['task'] . " - " . $status . "\n";
                }
                echo "\n";
            }
            showMenu();
            break;
        case '3':
            echo "\033[1;33mEnter task number to mark complete: \033[0m";
            $_SESSION['state'] = 'WAITING_FOR_COMPLETE';
            break;
        case '4':
            echo "\033[1;33mEnter task number to remove: \033[0m";
            $_SESSION['state'] = 'WAITING_FOR_REMOVE';
            break;
        case '5':
            echo "\n\033[1;36m--- COMPLETED TASKS ---\033[0m\n";
            $found = false;
            foreach ($todoItems as $idx => $item) {
                if ($item['completed']) {
                    echo ($idx + 1) . ". " . $item['task'] . "\n";
                    $found = true;
                }
            }
            if (!$found) echo "\033[1;31mNo completed tasks.\033[0m\n";
            echo "\n";
            showMenu();
            break;
        case '6':
            echo "\033[1;36mExiting Task Manager... Goodbye!\033[0m\n";
            break;
        default:
            echo "\033[1;31mInvalid option. Try again.\033[0m\n\n";
            showMenu();
            break;
    }
}
?>