<?php

function loadTasks(string $file): array
{
    if (!file_exists($file)) {
        return [];
    }

    $json = file_get_contents($file);
    $tasks = json_decode($json, true);

    return is_array($tasks) ? $tasks : [];
}

function saveTasks(string $file, array $tasks): void
{
    $json = json_encode($tasks, JSON_PRETTY_PRINT);
    file_put_contents($file, $json);
}

function listTasks(array $tasks): void
{
    if (count($tasks) === 0) {
        echo "No tasks yet.\n";
        return;
    }

    foreach ($tasks as $index => $task) {
        $number = $index + 1;
        $status = $task['completed'] ? '[x]' : '[ ]';
        echo "{$number}. {$status} {$task['title']}\n";
    }
}

$file = __DIR__ . '/tasks.json';
$command = $argv[1] ?? '';

//$tasks = [];
$tasks = loadTasks($file);

if (file_exists($file)) {
    $savedTasks = json_decode(file_get_contents($file), true);
    $tasks = is_array($savedTasks) ? $savedTasks : [];
}

if ($command === 'add') {
    $title = trim($argv[2] ?? '');

    if ($title === '') {
        echo "Please provide a task title.\n";
        exit(1);
    }

    $tasks[] = [
        'title' => $title,
        'completed' => false,
    ];

    //    file_put_contents($file, json_encode($tasks, JSON_PRETTY_PRINT));
    saveTasks($file, $tasks);
    echo "Task added: {$title}\n";
} elseif ($command === 'list') {
    if (count($tasks) === 0) {
        echo "No tasks yet.\n";
        exit;
    }

    foreach ($tasks as $index => $task) {
        $number = $index + 1;
	//echo "{$number}. {$task['title']}\n";
	$status = $task['completed'] ? '[x]' : '[ ]';
	echo "{$number}. {$status} {$task['title']}\n";
    }
} elseif ($command === 'done') {
	$input = $argv[2] ?? '';

if (!ctype_digit($input) || (int) $input < 1) {
    echo "Please provide a positive task number.\n";
    exit(1);
}

$number = (int) $input;
$index = $number - 1;

if (!isset($tasks[$index])) {
    echo "Task {$number} was not found.\n";
    exit(1);
}
    $tasks[$index]['completed'] = true;

    file_put_contents($file, json_encode($tasks, JSON_PRETTY_PRINT));
    echo "Task {$number} marked as complete.\n";
} else {
    echo "Usage:\n";
    echo "  php tasks.php add \"Task title\"\n";
    echo "  php tasks.php list\n";
}
