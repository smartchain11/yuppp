<?php
$dataFile = 'tasks.json';

if (file_exists($dataFile)) {
    $todoItems = json_decode(file_get_contents($dataFile), true);
    if (!is_array($todoItems)) {
        $todoItems = [];
    }
} else {
    $todoItems = [];
}

while (true) {
    echo "\n\033[1;36m====== TASK MANAGER ======\033[0m\n";
    echo "\033[34m1. Add Task\033[0m\n";
    echo "\033[34m2. List Tasks\033[0m\n";
    echo "\033[34m3. Mark Task Complete\033[0m\n";
    echo "\033[34m4. Remove Task\033[0m\n";
    echo "\033[34m5. Show Completed Tasks\033[0m\n";
    echo "\033[34m6. Exit\033[0m\n";
    echo "\033[1;33mChoose option: \033[0m";

    $menuSelection = trim(fgets(STDIN));

    switch ($menuSelection) {
        case 1:
            echo "\033[1;33mEnter task description: \033[0m";
            $taskDesc = trim(fgets(STDIN));
            if ($taskDesc == "") {
                echo "\033[1;31mTask cannot be empty.\033[0m\n";
            } else {
                addTask($todoItems, $taskDesc, $dataFile);
            }
            break;
        case 2:
            listTasks($todoItems);
            break;
        case 3:
            echo "\033[1;33mEnter task number to mark complete: \033[0m";
            $targetIdx = trim(fgets(STDIN));
            markComplete($todoItems, $targetIdx - 1, $dataFile);
            break;
        case 4:
            echo "\033[1;33mEnter task number to remove: \033[0m";
            $targetIdx = trim(fgets(STDIN));
            removeTask($todoItems, $targetIdx - 1, $dataFile);
            break;
        case 5:
            filterCompleted($todoItems);
            break;
        case 6:
            echo "\033[1;36mExiting Task Manager...\033[0m\n";
            exit;
        default:
            echo "\033[1;31mInvalid option. Try again.\033[0m\n";
    }
}

function saveTasks($itemsArray, $dataFile) {
    file_put_contents($dataFile, json_encode($itemsArray, JSON_PRETTY_PRINT));
}

function addTask(&$itemsArray, $taskDesc, $dataFile) {
    $itemsArray[] = ["task" => $taskDesc, "completed" => false];
    saveTasks($itemsArray, $dataFile);
    echo "\033[1;32mTask added successfully!\033[0m\n";
}

function listTasks($itemsArray) {
    if (empty($itemsArray)) {
        echo "\033[1;31mNo tasks available.\033[0m\n";
        return;
    }
    echo "\n\033[1;36m--- TASK LIST ---\033[0m\n";
    foreach ($itemsArray as $idx => $itemData) {
        $displayStatus = $itemData["completed"] ? "\033[1;32m✔ Completed\033[0m" : "\033[1;31m❌ Not Done\033[0m";
        echo ($idx + 1) . ". " . $itemData["task"] . " - " . $displayStatus . "\n";
    }
}

function markComplete(&$itemsArray, $idx, $dataFile) {
    if (!isset($itemsArray[$idx])) {
        echo "\033[1;31mInvalid task number.\033[0m\n";
        return;
    }
    $itemsArray[$idx]["completed"] = true;
    saveTasks($itemsArray, $dataFile);
    echo "\033[1;32mTask marked as completed!\033[0m\n";
}

function removeTask(&$itemsArray, $idx, $dataFile) {
    if (!isset($itemsArray[$idx])) {
        echo "\033[1;31mInvalid task number.\033[0m\n";
        return;
    }
    array_splice($itemsArray, $idx, 1);
    saveTasks($itemsArray, $dataFile);
    echo "\033[1;32mTask removed successfully!\033[0m\n";
}

function filterCompleted($itemsArray) {
    echo "\n\033[1;36m--- COMPLETED TASKS ---\033[0m\n";
    $hasCompleted = false;
    foreach ($itemsArray as $idx => $itemData) {
        if ($itemData["completed"]) {
            echo ($idx + 1) . ". " . $itemData["task"] . "\n";
            $hasCompleted = true;
        }
    }
    if (!$hasCompleted) {
        echo "\033[1;31mNo completed tasks.\033[0m\n";
    }
}
?>