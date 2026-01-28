<?php
// Database backup script
$servername = "localhost";
$username = "root";
$password = "";
$database = "uninest";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $database, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$backup_file = 'uninest_backup_' . date('Y-m-d_H-i-s') . '.sql';

echo "<h2>Database Backup - UniNest</h2>";
echo "<p>Creating backup of database: $database</p>";

$backup_content = "-- UniNest Database Backup\n";
$backup_content .= "-- Created: " . date('Y-m-d H:i:s') . "\n";
$backup_content .= "-- Database: $database\n\n";

$backup_content .= "CREATE DATABASE IF NOT EXISTS `$database`;\n";
$backup_content .= "USE `$database`;\n\n";

// Get all tables
$tables_result = $conn->query("SHOW TABLES");
if ($tables_result) {
    while ($table_row = $tables_result->fetch_array()) {
        $table = $table_row[0];
        
        // Get CREATE TABLE statement
        $create_result = $conn->query("SHOW CREATE TABLE `$table`");
        if ($create_result) {
            $create_row = $create_result->fetch_array();
            $backup_content .= "-- Table structure for `$table`\n";
            $backup_content .= "DROP TABLE IF EXISTS `$table`;\n";
            $backup_content .= $create_row[1] . ";\n\n";
            
            // Get table data
            $data_result = $conn->query("SELECT * FROM `$table`");
            if ($data_result && $data_result->num_rows > 0) {
                $backup_content .= "-- Data for table `$table`\n";
                
                while ($data_row = $data_result->fetch_assoc()) {
                    $columns = array_keys($data_row);
                    $values = array_values($data_row);
                    
                    // Escape values
                    $escaped_values = array();
                    foreach ($values as $value) {
                        if ($value === null) {
                            $escaped_values[] = 'NULL';
                        } else {
                            $escaped_values[] = "'" . $conn->real_escape_string($value) . "'";
                        }
                    }
                    
                    $backup_content .= "INSERT INTO `$table` (`" . implode('`, `', $columns) . "`) VALUES (" . implode(', ', $escaped_values) . ");\n";
                }
                $backup_content .= "\n";
            }
        }
    }
}

// Save backup to file
if (file_put_contents($backup_file, $backup_content)) {
    echo "<p style='color: green;'>✅ Backup created successfully: $backup_file</p>";
    echo "<p><a href='$backup_file' download>Download Backup File</a></p>";
} else {
    echo "<p style='color: red;'>❌ Failed to create backup file</p>";
}

$conn->close();
?>
