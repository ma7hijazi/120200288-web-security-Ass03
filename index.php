<?php
// Database connection
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'university_db';

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Search - Prepared Statements</title>
</head>
<body>
    <h1>Secure Student Search</h1>
    
    <form method="GET" action="">
        <input type="text" name="name" placeholder="Enter student name">
        <input type="submit" value="Search">
    </form>
    
    <?php
    if (isset($_GET['name']) && !empty($_GET['name'])) {
        $search_name = $_GET['name'];
        
        echo "<h2>Searching for: " . htmlspecialchars($search_name) . "</h2>";
        
        $sql = "SELECT * FROM students WHERE name LIKE ?";
        $stmt = $conn->prepare($sql);
        $search_param = "%" . $search_name . "%";
        $stmt->bind_param("s", $search_param);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            echo "<table border='1'>";
            echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Major</th></tr>";
            
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["major"]) . "</td>";
                echo "</tr>";
            }
            
            echo "</table>";
        } else {
            echo "No students found.";
        }
        
        $stmt->close();
    }
    
    $conn->close();
    ?>
</body>
</html>