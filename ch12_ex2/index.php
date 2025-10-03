<?php

$lifetime = 60 * 60 * 24 * 365; 
session_set_cookie_params($lifetime, '/');
session_start();

if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = array();
}

$action = filter_input(INPUT_POST, 'action');
if ($action === NULL) {
    $action = filter_input(INPUT_GET, 'action');
    if ($action === NULL) {
        $action = 'show_task_list';
    }
}

switch($action) {
    case 'add':
        $new_task = filter_input(INPUT_POST, 'newtask');
        if (!empty($new_task)) {
            $_SESSION['tasks'][] = htmlspecialchars($new_task);
        }
        break;
        
    case 'delete':
        $task_index = filter_input(INPUT_POST, 'taskid', FILTER_VALIDATE_INT);
        if ($task_index !== NULL && $task_index !== FALSE && isset($_SESSION['tasks'][$task_index])) {
            unset($_SESSION['tasks'][$task_index]);
            $_SESSION['tasks'] = array_values($_SESSION['tasks']);
        }
        break;
        
    case 'end_session':
        $_SESSION = array();
        session_destroy();
        $name = session_name();
        $expire = strtotime('-1 year');
        $params = session_get_cookie_params();
        setcookie($name, '', $expire, $params['path'], $params['domain'], 
                  $params['secure'], $params['httponly']);
        header('Location: .');
        exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Task List Manager</title>
    <link rel="stylesheet" type="text/css" href="main.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Task List Manager</h1>
        </header>
        
        <main>
            <div class="task-section">
                <h2>Your Tasks</h2>

                <div class="session-info">
                    <p><strong>Session ID:</strong> <?php echo session_id(); ?></p>
                    <p><strong>Session Lifetime:</strong> 1 year</p>
                </div>
                
                <hr>

                <?php if (empty($_SESSION['tasks'])) : ?>
                    <p>There are no tasks in the list.</p>
                <?php else : ?>
                    <ul>
                    <?php foreach($_SESSION['tasks'] as $index => $task) : ?>
                        <li>
                            <?php echo $task; ?>
                            <form action="." method="post" style="display: inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="taskid" value="<?php echo $index; ?>">
                                <input type="submit" value="Delete">
                            </form>
                        </li>
                    <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                
                <hr>

                <h2>Add Task</h2>
                <form action="." method="post">
                    <input type="hidden" name="action" value="add">
                    <label>Task:</label>
                    <input type="text" name="newtask" maxlength="100" required>
                    <input type="submit" value="Add Task">
                </form>
                
                <hr>

                <p><a href=".?action=end_session">End Session and Delete Cookie</a></p>
                <p><strong>Total Tasks:</strong> <?php echo count($_SESSION['tasks']); ?></p>
            </div>
        </main>
    </div>
</body>
</html>