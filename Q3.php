<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BCA Grade Sheet Generator</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .marksheet { border: 1px solid #333; padding: 20px; width: 500px; margin-top: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .result-info { text-align: right; font-weight: bold; margin-top: 15px; }
        form { margin-bottom: 30px; border-bottom: 2px solid #ccc; padding-bottom: 20px; }
    </style>
</head>
<body>

    <h2>Enter BCA 3rd Sem Marks</h2>
    <form method="POST" action="">
        <label>Student Name:</label><br>
        <input type="text" name="student_name" required><br><br>

        <label>Data Structures (CACS251):</label><br>
        <input type="number" name="marks[]" min="0" max="100" required><br>
        
        <label>Probability & Stats (CAST252):</label><br>
        <input type="number" name="marks[]" min="0" max="100" required><br>
        
        <label>System Analysis (CACS253):</label><br>
        <input type="number" name="marks[]" min="0" max="100" required><br>
        
        <label>Java Programming I (CACS254):</label><br>
        <input type="number" name="marks[]" min="0" max="100" required><br>
        
        <label>Web Technology I (CACS255):</label><br>
        <input type="number" name="marks[]" min="0" max="100" required><br><br>
        
        <input type="submit" name="generate" value="Generate Marksheet">
    </form>

    <?php
    if (isset($_POST['generate'])) {
        $name = $_POST['student_name'];
        $marks = $_POST['marks']; // This is an array of the 5 inputs
        
        // Subject metadata
        $subjects = [
            ["CACS251", "Data Structures and Algorithms", 3],
            ["CAST252", "Probability and Statistics", 3],
            ["CACS253", "System Analysis and Design", 3],
            ["CACS254", "Java Programming I", 3],
            ["CACS255", "Web Technology I", 3]
        ];

        // Function to convert marks to Grade (Simple TU Logic)
        function getGrade($m) {
            if ($m >= 90) return "A+";
            if ($m >= 80) return "A";
            if ($m >= 70) return "B+";
            if ($m >= 60) return "B";
            if ($m >= 50) return "C";
            return "F";
        }

        echo "<div class='marksheet'>";
        echo "<h2>BCA 3rd Semester Grade Sheet</h2>";
        echo "<h3>Student: " . $name . "</h3>";
        
        echo "<table>";
        echo "<thead>
                <tr>
                    <th>Code</th>
                    <th>Course Name</th>
                    <th>Credits</th>
                    <th>Grade</th>
                </tr>
              </thead>";
        echo "<tbody>";
        
        $total_credits = 0;
        foreach ($subjects as $index => $sub) {
            $current_mark = $marks[$index];
            $grade = getGrade($current_mark);
            
            echo "<tr>";
            echo "<td>" . $sub[0] . "</td>";
            echo "<td>" . $sub[1] . "</td>";
            echo "<td>" . $sub[2] . "</td>";
            echo "<td>" . $grade . "</td>";
            echo "</tr>";
            
            $total_credits += $sub[2];
        }
        
        echo "</tbody>";
        echo "</table>";
        
        echo "<div class='result-info'>";
        echo "Total Credits: " . $total_credits . "<br>";
        echo "Status: COMPLETED";
        echo "</div>";
        echo "</div>";
    }
    ?>

</body>
</html>