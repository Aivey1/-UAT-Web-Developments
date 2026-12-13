<?php
// Start a secure employee session.
session_start();
header("Cache-Control: no-store");

$error = "";
$page = $_GET["page"] ?? "login";

// Logout must still work if the database goes offline.
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/database.php';
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $db = connectDatabase();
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

<link rel="stylesheet" href="style.css">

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

<?php require __DIR__ . '/navigation.php'; ?>

<main class="panel">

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
