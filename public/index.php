<?php
echo"";

?>
<!Doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To do List</title>
    
</head>
<body>
    <h1>To do list</h1>

    <h2>Tasks</h2>
    
    <form action ="index.php" method ="post">
        <label for="body">Your to-do task</label>
        <br>
        <textarea name="body" id="body" cols="30" rows="10" maxlength="1000" required></textarea>
        <br> <br>

        <button type ="submit">Add Task to List</button>
    </form>

    <form action = "index.php" method = "get">
        <label for ="search">Search task list </label>
        <input type="text" name="search" id="search" required>
        <button type="submit">Search</button>
    </form>

    <h3>Task List</h3>

    <?php if (empty($tasks)) : ?>
        <p>No tasks found.</p>
    <?php endif; ?>

    <?php // Display each task with author and timestamp ?>
    <?php foreach ($tasks as $task) : ?>
    <div class="task">
        <list>
            <h4>
                <?php echo htmlspecialchars($task['username'], ENT_QUOTES, "UTF-8"); ?>
            </h4>

            <?php // escape the task text before converting it to html ?>
            <p> <!-- intentionally insecure, message is stored as html -->
                <?php echo $task['body']; ?>
            </p>

            <p>
                <?php echo htmlspecialchars($task['created_at'], ENT_QUOTES, "UTF-8"); ?>
            </p>
        </list>
    </div>
    <?php endforeach; ?>
</body>
</html>