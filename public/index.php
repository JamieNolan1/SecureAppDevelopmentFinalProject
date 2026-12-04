<?php
session_start();
require __DIR__ . "/../app/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
$error = "";

//process the task when the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $taskTitle = trim($_POST["title"] ?? "");
    $taskBody  = trim($_POST["body"] ?? "");

    //reject empty title/body, and bodies longer than 1000 characters
    if ($taskTitle === "" || $taskBody === "" || strlen($taskBody) > 1000) {
        $error = "Title and task are required (task max 1000 characters).";
    } else {
        //prepared statement — insert the logged-in user's id, title and description
        $query = $db->prepare("INSERT INTO tasks (user_id, title, description) VALUES (:user_id, :title, :description)");
        $query->execute([
            ":user_id"     => $_SESSION["user_id"],
            ":title"       => $taskTitle,
            ":description" => $taskBody,
        ]);

        //redirect after saving the data to prevent accidental resubmission of the form
        header("Location: index.php");
        exit();
    }
}

$search = trim($_GET["search"] ?? "");


//test line, uncomment the following line and comment the actual query below it to check the error handling +log to rhe error.log file
//$sql = "SELECT * FROM null_table";
//fixed insecurity, search input is a paramter, preventing SQL injection
$userID = $_SESSION["user_id"];
$sql = "SELECT tasks.title, tasks.description, tasks.created_at, users.username
        FROM tasks
        JOIN users ON tasks.user_id = users.user_id
        WHERE tasks.user_id = :user_id AND (tasks.title LIKE :search OR tasks.description LIKE :search)
        ORDER BY tasks.created_at DESC";


$stmt = $db->prepare($sql);
$stmt->execute([
    ':user_id' => $userID,
    ':search' => "%" . $search . "%",
]);

$tasks = $stmt->fetchAll();
?>
<!Doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To do List</title>

</head>
<body>

    <p>
        Logged in as <?php echo htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8"); ?> |
        <form action="logout.php" method="post" style="display:inline;">
            <button type="submit">Log out</button>
        </form>
    </p>
    <h1>To do list</h1>

    <h2>Tasks</h2>

    <?php if ($error !== ""): ?>
        <p style="color: red;"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>

    <form action="index.php" method="post">
        <label for="title">Task title</label>
        <br>
        <input type="text" name="title" id="title" maxlength="100" required>
        <br> <br>

        <label for="body">Your to-do task</label>
        <br>
        <textarea name="body" id="body" cols="30" rows="10" maxlength="1000" required></textarea>
        <br> <br>

        <button type="submit">Add Task to List</button>
    </form>

    <form action="index.php" method="get">
        <label for="search">Search task list </label>
        <input type="text" name="search" id="search" required>
        <button type="submit">Search</button>
    </form>

    <!-- fixed insecurity, search term is properly escaped, preventing reflected XSS -->
    <?php if ($search !== ""): ?>
        <p>Search results for: <?php echo htmlspecialchars($search, ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>
    <h3>Task List</h3>

    <!--fixed insecurity, search result is properly escaped, preventing DOM based  XSS -->
    <div id="search-result">  </div>
   <script>
        console.log("HASH:", JSON.stringify(location.hash));
        var term = decodeURIComponent(location.hash.substring(1));
        console.log("TERM:", JSON.stringify(term));
        document.getElementById('search-result').textContent = term;
    </script>

    <?php if (empty($tasks)) : ?>
        <p>No tasks found.</p>
    <?php endif; ?>

    <?php // Display each task with title, author and timestamp ?>
    <?php foreach ($tasks as $task) : ?>
    <div class="task">
        <ul>
            <li>
                <h4><?php echo htmlspecialchars($task['title'], ENT_QUOTES, "UTF-8"); ?></h4>
                <p>by <?php echo htmlspecialchars($task['username'], ENT_QUOTES, "UTF-8"); ?></p>
                <?php // fixed insecurity, description is properly escaped, preventing stored XSS ?>
                <p><?php echo htmlspecialchars($task['description'], ENT_QUOTES, "UTF-8"); ?></p>
                <p><?php echo htmlspecialchars($task['created_at'], ENT_QUOTES, "UTF-8"); ?></p>
            </li>
        </ul>
    </div>
    <?php endforeach; ?>
</body>
</html>