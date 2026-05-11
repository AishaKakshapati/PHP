<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if there was an error during the upload process
    if (isset($_FILES['photo']['error']) && $_FILES['photo']['error'] == 0) {
        
        // 1. Validate File Size (100kb limit)
        if ($_FILES['photo']['size'] <= 100000) {
            
            // 2. Validate File Type (Only PNG)
            if ($_FILES['photo']['type'] == 'image/png') {
                
                // Create the directory if it doesn't exist
                if (!is_dir('photos/')) {
                    mkdir('photos/', 0777, true);
                }

                // 3. Move the file from temp location to 'photos' folder
                $destination = 'photos/' . $_FILES['photo']['name'];
                
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
                    echo "File uploaded successfully: " . $_FILES['photo']['name'];
                } else {
                    echo "Failed to move the uploaded file.";
                }

            } else {
                echo "Please upload png file only";
            }
        } else {
            echo "Please upload upto 100kb file";
        }
    } else {
        echo "Please choose a file or check for upload errors.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>File Upload Demo</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { border: 1px solid #ccc; padding: 15px; width: 300px; }
    </style>
</head>
<body>
    <h1>File Upload</h1>
    <form action="" method="post" enctype="multipart/form-data">
        <label>Image (PNG only, max 100kb):</label><br><br>
        <input type="file" name="photo" /><br><br>
        <input type="submit" value="Upload" />
    </form>
</body>
</html>