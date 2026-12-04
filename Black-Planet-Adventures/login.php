<?php
// Start a secure employee session.
session_start();
header("Cache-Control: no-store");

$error = "";
$page = $_GET["page"] ?? "login";

// Connect to the existing Mars tourism database.
try {
    $db = new PDO(
        "mysql:host=localhost;dbname=mars_tourism;charset=utf8mb4",
        "root",
        ""
    );

    // Create the login table if it does not exist.
    $db->exec("CREATE TABLE IF NOT EXISTS employee_login (
        userid VARCHAR(50) PRIMARY KEY,
        password_hash VARCHAR(255) NOT NULL
    )");

    // Create a demonstration account for local testing only.
    if (in_array($_SERVER["REMOTE_ADDR"], ["127.0.0.1", "::1"], true)) {
        $stmt = $db->prepare(
            "INSERT IGNORE INTO employee_login
            (userid, password_hash) VALUES (?, ?)"
        );
        $stmt->execute([
            "employee",
            password_hash("Mars2026", PASSWORD_DEFAULT)
        ]);
    }

    // Process login and logout requests.
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        if (isset($_POST["logout"])) {
            session_unset();
            session_destroy();
            header("Location: login.php");
            exit;
        }

        $userid = trim($_POST["userid"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($userid === "" || $password === "") {
            $error = "Enter your user ID and password.";
        } else {
            // Prepared statements protect against SQL injection.
            $stmt = $db->prepare(
                "SELECT password_hash FROM employee_login
                 WHERE userid = ?"
            );
            $stmt->execute([$userid]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verify the stored password hash.
            if ($user && password_verify(
                $password, $user["password_hash"]
            )) {
                session_regenerate_id(true);
                $_SESSION["logged_in"] = true;
                $_SESSION["userid"] = $userid;

                header("Location: login.php?page=intranet");
                exit;
            }

            $error = "Invalid user ID or password.";
        }
    }

} catch (PDOException $e) {
    $error = "Database connection failed.";
}

// Prevent unauthorized access to the intranet.
if ($page === "intranet" && empty($_SESSION["logged_in"])) {
    header("Location: login.php");
    exit;
}

$showIntranet = $page === "intranet"
    && !empty($_SESSION["logged_in"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Black Planet Adventures</title>

<style>
* {
    box-sizing: border-box;
}
body {
    margin: 0;
    background: #101522;
    color: white;
    font-family: Arial, sans-serif;
}
header {
    background: #080b12;
    padding: 30px;
    text-align: center;
}
header h1 {
    color: #ff783c;
}
nav {
    background: #202a3c;
    padding: 18px;
    text-align: center;
}
nav a {
    color: white;
    margin: 10px;
    text-decoration: none;
    display: inline-block;
}
nav a:hover {
    color: orange;
}
main {
    max-width: 750px;
    margin: 40px auto;
    padding: 30px;
    background: #202a3c;
    border-radius: 12px;
}
input {
    width: 100%;
    padding: 14px;
    margin: 10px 0 20px;
    border-radius: 6px;
    border: 1px solid gray;
}
button {
    background: #e65c24;
    color: white;
    padding: 14px 25px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
button:hover {
    background: #b94315;
}
.info {
    background: #303d52;
    padding: 20px;
    margin: 15px 0;
    border-radius: 8px;
}
.error {
    color: #ff9999;
}
footer {
    text-align: center;
    padding: 25px;
    color: #cccccc;
}
</style>

<script>
// Validate both fields before submitting the login form.
function validateLogin() {
    let userid = document.getElementById("userid").value.trim();
    let password = document.getElementById("password").value;

    if (userid === "" || password === "") {
        alert("Please enter your user ID and password.");
        return false;
    }
    return true;
}
</script>
</head>

<body>

<header>
    <h1>Black Planet Adventures</h1>
    <p>Employee Mission Control</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="application.php">Pilot Application</a>
    <a href="countdown.php">Countdown</a>
    <a href="login.php">Employee Login</a>
    <a href="login.php?page=intranet">Intranet</a>
</nav>

<main>

<?php if ($showIntranet): ?>

    <!-- Private employee intranet content. -->
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["userid"]); ?>!</h2>

    <p>You have successfully logged in.</p>

    <div class="info">
        <h3>Next Mars Mission</h3>
        <p>Destination: Mars</p>
        <p>Tourists booked: 48</p>
        <p>Available seats: 12</p>
        <p>Mission status: Preparing for launch</p>
        <small>Sample mission data</small>
    </div>

    <div class="info">
        <h3>Employee Announcements</h3>
        <p>All crew members must complete safety training before departure.</p>
    </div>

    <div class="info">
        <h3>Human Resources</h3>
        <p>Remember to complete your interplanetary travel authorization forms.</p>
    </div>

    <form method="POST">
        <button type="submit" name="logout">Log Out</button>
    </form>

<?php else: ?>

    <!-- Public employee login form. -->
    <h2>Employee Login</h2>
    <p>Enter your credentials to access Mission Control.</p>

    <p class="error">
        <?php echo htmlspecialchars($error); ?>
    </p>

    <form method="POST" onsubmit="return validateLogin()">

        <label for="userid">User ID</label>
        <input type="text" id="userid" name="userid"
               placeholder="Enter user ID">

        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               placeholder="Enter password">

        <button type="submit">Log In</button>

    </form>

<?php endif; ?>

</main>

<footer>
    Black Planet Adventures | Employee Services
</footer>

</body>
</html>
