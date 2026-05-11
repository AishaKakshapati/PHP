<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BCA 3rd Sem TU Subjects</title>
    <style>
        /* Minimal styling for basic structure */
        body { font-family: sans-serif; padding: 20px; line-height: 1.5; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 30px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        .card-container { display: flex; flex-wrap: wrap; gap: 15px; }
        .card { border: 2px solid #333; padding: 15px; width: 250px; }
    </style>
</head>
<body>

<?php
// Data array for BCA 3rd Semester (Tribhuvan University)
$subjects = [
    ["code" => "CACS251", "name" => "Data Structures and Algorithms", "credit" => 3],
    ["code" => "CAST252", "name" => "Probability and Statistics", "credit" => 3],
    ["code" => "CACS253", "name" => "System Analysis and Design", "credit" => 3],
    ["code" => "CACS254", "name" => "Java Programming I", "credit" => 3],
    ["code" => "CACS255", "name" => "Web Technology I", "credit" => 3]
];

// 1. LIST LAYOUT
echo "<h2>List Layout</h2>";
echo "<ul>";
foreach ($subjects as $s) {
    echo "<li>" . $s['code'] . " : " . $s['name'] . "</li>";
}
echo "</ul>";

echo "<hr>";

// 2. TABLE LAYOUT
echo "<h2>Table Layout</h2>";
echo "<table>";
echo "<thead>
        <tr>
            <th>Course Code</th>
            <th>Subject Name</th>
            <th>Credits</th>
        </tr>
      </thead>";
echo "<tbody>";
foreach ($subjects as $s) {
    echo "<tr>";
    echo "<td>" . $s['code'] . "</td>";
    echo "<td>" . $s['name'] . "</td>";
    echo "<td>" . $s['credit'] . "</td>";
    echo "</tr>";
}
echo "</tbody>";
echo "</table>";

echo "<hr>";

// 3. CARD LAYOUT
echo "<h2>Card Layout</h2>";
echo "<div class='card-container'>";
foreach ($subjects as $s) {
    echo "<div class='card'>";
    echo "<strong>" . $s['code'] . "</strong>";
    echo "<h3>" . $s['name'] . "</h3>";
    echo "<p>Credit Hours: " . $s['credit'] . "</p>";
    echo "</div>";
}
echo "</div>";
?>

</body>
</html>