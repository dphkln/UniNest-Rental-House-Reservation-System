<?php

include 'dbconn.php';

// Function to check if a column exists in a table
function columnExists($conn, $table, $column) {
    $result = $conn->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
    return $result->num_rows > 0;
}

// Function to check if a table exists
function tableExists($conn, $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    return $result->num_rows > 0;
}

echo "<h1>UniNest Database Migration</h1>";
echo "<p>Starting migration to normalized database structure...</p>";

try {
    // Step 1: Create UserProfile table if it doesn't exist
    if (!tableExists($conn, 'UserProfile')) {
        echo "<p>Creating UserProfile table...</p>";
        $sql = "CREATE TABLE `UserProfile` (
          `profile_id` INT AUTO_INCREMENT PRIMARY KEY,
          `user_id` INT NOT NULL,
          `full_name` VARCHAR(100),
          `contact_number` VARCHAR(20),
          `student_card_image` VARCHAR(255),
          `acceptance_letter` VARCHAR(255),
          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
          FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
          UNIQUE KEY `unique_user_profile` (`user_id`)
        )";
        
        if ($conn->query($sql)) {
            echo "<p style='color: green;'>✓ UserProfile table created successfully.</p>";
        } else {
            echo "<p style='color: red;'>✗ Error creating UserProfile table: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color: blue;'>→ UserProfile table already exists.</p>";
    }

    // Step 2: Check if we need to migrate data from old Reservation structure
    $needMigration = false;
    $oldColumns = ['student_name', 'contact_number', 'email', 'student_card_image', 'uni_letter'];
    
    foreach ($oldColumns as $column) {
        if (columnExists($conn, 'Reservation', $column)) {
            $needMigration = true;
            break;
        }
    }

    if ($needMigration) {
        echo "<p>Migrating existing reservation data to UserProfile table...</p>";
        
        // Migrate data to UserProfile
        $migrationSql = "INSERT IGNORE INTO UserProfile (user_id, full_name, contact_number, student_card_image, acceptance_letter)
                        SELECT DISTINCT user_id, 
                               COALESCE(student_name, '') as full_name, 
                               COALESCE(contact_number, '') as contact_number,
                               COALESCE(student_card_image, '') as student_card_image,
                               COALESCE(uni_letter, '') as acceptance_letter
                        FROM Reservation 
                        WHERE user_id IS NOT NULL";
        
        if ($conn->query($migrationSql)) {
            $migratedRows = $conn->affected_rows;
            echo "<p style='color: green;'>✓ Migrated $migratedRows user profiles.</p>";
            
            // Remove redundant columns from Reservation table
            echo "<p>Removing redundant columns from Reservation table...</p>";
            
            foreach ($oldColumns as $column) {
                if (columnExists($conn, 'Reservation', $column)) {
                    $dropSql = "ALTER TABLE Reservation DROP COLUMN `$column`";
                    if ($conn->query($dropSql)) {
                        echo "<p style='color: green;'>✓ Dropped column '$column' from Reservation table.</p>";
                    } else {
                        echo "<p style='color: orange;'>⚠ Warning: Could not drop column '$column': " . $conn->error . "</p>";
                    }
                }
            }
            
        } else {
            echo "<p style='color: red;'>✗ Error migrating data: " . $conn->error . "</p>";
        }
    } 
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Migration failed: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database connection and try again.</p>";
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>UniNest Database Migration</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        h1 { color: #333; }
        p { margin: 10px 0; }
        ul { margin: 10px 0; padding-left: 20px; }
    </style>
</head>
<body>
</body>
</html>
