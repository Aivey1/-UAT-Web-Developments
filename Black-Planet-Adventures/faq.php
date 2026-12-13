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
<script src="jquery-3.7.1.min.js"></script>

<link rel="stylesheet" href="style.css">

</head>

<body>

<header>
<h1><?php echo $company; ?></h1>
<p>Your journey beyond Earth starts here.</p>
</header>

<?php require __DIR__ . '/navigation.php'; ?>

<main class="panel">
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