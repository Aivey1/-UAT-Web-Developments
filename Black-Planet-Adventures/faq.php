<?php
$company = "Black Planet Adventures";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mars Travel FAQ</title>

<!-- Load the jQuery library -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<link rel="stylesheet" href="style.css">
<style>
body {
    background: #101010;
    color: white;
    font-family: Arial, sans-serif;
    margin: 0;
}
header {
    background: #8b2500;
    padding: 25px;
    text-align: center;
}
nav {
    background: #222;
    padding: 15px;
    text-align: center;
}
nav a {
    color: white;
    margin: 8px;
    text-decoration: none;
}
main {
    max-width: 700px;
    margin: auto;
    padding: 20px;
}
.question {
    background: #a83218;
    color: white;
    padding: 18px;
    width: 100%;
    border: none;
    border-radius: 8px;
    text-align: left;
    font-size: 17px;
    cursor: pointer;
    margin-top: 12px;
}
.question:hover {
    background: #ce4928;
}
.answer {
    display: none;
    background: #252525;
    padding: 20px;
    border-radius: 8px;
}
footer {
    text-align: center;
    padding: 25px;
}
</style>
</head>

<body>

<header>
<h1><?php echo $company; ?></h1>
<p>Your journey beyond Earth starts here.</p>
</header>

<nav>
<a href="index.php">Home</a>
<a href="application.php">Apply</a>
<a href="countdown.php">Countdown</a>
<a href="faq.php">FAQ</a>
<a href="tours.php">Tours</a></nav>

<main>
<h2>Mars Travel FAQ</h2>
<p>Tap a question to reveal the answer.</p>

<button class="question" aria-expanded="false">
How long does it take to reach Mars?
</button>
<div class="answer">
Approximately six to nine months.
</div>

<button class="question" aria-expanded="false">
Do passengers need training?
</button>
<div class="answer">
Yes. Safety and physical training are required.
</div>

<button class="question" aria-expanded="false">
What should I bring?
</button>
<div class="answer">
Approved personal items and clothing.
</div>

<button class="question" aria-expanded="false">
Can anyone travel to Mars?
</button>
<div class="answer">
Passengers must meet medical and safety requirements.
</div>

<button class="question" aria-expanded="false">
How can I become a pilot?
</button>
<div class="answer">
Complete our online pilot application.
</div>
</main>

<footer>
&copy; <?php echo date("Y"); ?>
Black Planet Adventures
</footer>

<script>
// Wait until the webpage is ready.
$(document).ready(function() {

    // Detect when a question is clicked.
    $(".question").on("click", function() {

        // Check if the answer is already open.
        var isOpen = $(this).attr("aria-expanded") === "true";

        // Update the accessibility status.
        $(this).attr("aria-expanded", !isOpen);

        // Find the answer and slide it open or closed.
        $(this).next(".answer").stop(true, true).slideToggle(300);

    // End the click function.
    });

// End the document ready function.
});
</script>

</body>
</html>