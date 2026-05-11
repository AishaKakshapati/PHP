<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP File Manager</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .result-box { 
            border: 1px solid #000; 
            padding: 10px; 
            margin-top: 20px; 
            background-color: #f9f9f9; 
            white-space: pre-wrap; 
        }
        form { margin-bottom: 20px; }
        textarea { width: 100%; max-width: 500px; height: 100px; }
    </style>
</head>
<body>

    <h1>File Operations Manager</h1>

    <form method="POST" action="">
        <label>Enter Content:</label><br>
        <textarea name="content" placeholder="Type text here..."></textarea><br><br>
        
        <input type="submit" name="action" value="Write">
        <input type="submit" name="action" value="Append">
        <input type="submit" name="action" value="Read">
    </form>

    <hr>

    <?php
    $filename = "user_data.txt";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $user_text = $_POST['content'];
        $action = $_POST['action'];

        if ($action == "Write") {
            // 'w' mode: Overwrites file
            $file = fopen($filename, "w");
            if ($file) {
                fwrite($file, $user_text . "\n");
                fclose($file);
                echo "<b>Status:</b> Successfully overwritten into $filename.";
            } else {
                echo "<b>Error:</b> Cannot open file for writing. Check folder permissions.";
            }
        } 
        
        elseif ($action == "Append") {
            // 'a' mode: Adds to the end
            if (!empty($user_text)) {
                $file = fopen($filename, "a");
                if ($file) {
                    fwrite($file, $user_text . "\n");
                    fclose($file);
                    echo "<b>Status:</b> Successfully added content to $filename.";
                } else {
                    echo "<b>Error:</b> Cannot open file for appending.";
                }
            } else {
                echo "<b>Status:</b> Please enter some text to append.";
            }
        } 
        
        elseif ($action == "Read") {
            // 'r' mode: Reads file content
            if (file_exists($filename)) {
                $file = fopen($filename, "r");
                echo "<h3>File Content:</h3>";
                echo "<div class='result-box'>";
                
                // Read until End of File
                while (!feof($file)) {
                    $line = fgets($file);
                    echo $line;
                }
                
                fclose($file);
                echo "</div>";
            } else {
                echo "<b>Error:</b> File does not exist yet. Write something first!";
            }
        }
    }
    ?>

</body>
</html>