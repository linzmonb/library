<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>PHP Test</title>
</head>
<body>
    <h1>PHP Test Page</h1>
    <?php
        echo "<p>Current Time: " . date('Y-m-d H:i:s') . "</p>";
        echo "<p>PHP Version: " . phpversion() . "</p>";
    ?>
</body>
</html>