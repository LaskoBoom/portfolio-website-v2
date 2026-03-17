<?php
  $title = "PHP + SASS Test Page";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $title; ?></title>
  <link rel="stylesheet" href="css/main.css">
</head>
<body>
  <header>
    <h1><?php echo $title; ?></h1>
  </header>

  <main>
    <p>This is a test page to see if PHP, SASS, and BrowserSync are working.</p>
    <button id="testBtn">Click me!</button>
  </main>
  <script src="js/main.js"></script>
</body>
</html>