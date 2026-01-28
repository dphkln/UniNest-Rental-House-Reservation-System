<?php
// Migration script to rename House tables and columns to Property
$servername = "localhost";
$username = "root";
$password = "";
$database = "uninest";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $database, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Database Migration - House to Property</h2>";
echo "<p><strong style='color: red;'>WARNING: This will permanently modify your database structure!</strong></p>";
echo "<p>Make sure you've created a backup before proceeding.</p>";

// Check if backup exists
$backup_exists = false;
$backup_files = glob('uninest_backup_*.sql');
if (!empty($backup_files)) {
    $backup_exists = true;
    echo "<p style='color: green;'>✅ Backup files found: " . implode(', ', $backup_files) . "</p>";
} else {
    echo "<p style='color: red;'>❌ No backup files found! Please run backup_database.php first.</p>";
}

if (isset($_POST['confirm_migration']) && $_POST['confirm_migration'] === 'YES') {
    echo "<h3>Starting Migration...</h3>";
    
    try {
        // Start transaction
        $conn->autocommit(false);
        
        // Step 1: Rename House table to Property
        echo "<p>1. Renaming House table to Property...</p>";
        $conn->query("RENAME TABLE House TO Property");
        echo "<p style='color: green;'>✅ House table renamed to Property</p>";
        
        // Step 2: Rename HouseDetails table to PropertyDetails
        echo "<p>2. Renaming HouseDetails table to PropertyDetails...</p>";
        $conn->query("RENAME TABLE HouseDetails TO PropertyDetails");
        echo "<p style='color: green;'>✅ HouseDetails table renamed to PropertyDetails</p>";
        
        // Step 3: Rename house_id columns to property_id in Property table
        echo "<p>3. Renaming house_id to property_id in Property table...</p>";
        $conn->query("ALTER TABLE Property CHANGE house_id property_id INT AUTO_INCREMENT");
        echo "<p style='color: green;'>✅ house_id renamed to property_id in Property table</p>";
        
        // Step 4: Rename house_name to property_name in Property table
        echo "<p>4. Renaming house_name to property_name in Property table...</p>";
        $conn->query("ALTER TABLE Property CHANGE house_name property_name VARCHAR(255)");
        echo "<p style='color: green;'>✅ house_name renamed to property_name in Property table</p>";
        
        // Step 5: Update PropertyDetails table foreign key
        echo "<p>5. Renaming house_id to property_id in PropertyDetails table...</p>";
        $conn->query("ALTER TABLE PropertyDetails CHANGE house_id property_id INT");
        echo "<p style='color: green;'>✅ house_id renamed to property_id in PropertyDetails table</p>";
        
        // Step 6: Update Reservation table foreign key
        echo "<p>6. Renaming house_id to property_id in Reservation table...</p>";
        $conn->query("ALTER TABLE Reservation CHANGE house_id property_id INT");
        echo "<p style='color: green;'>✅ house_id renamed to property_id in Reservation table</p>";
        
        // Step 7: Update Payment table foreign key
        echo "<p>7. Renaming house_id to property_id in Payment table...</p>";
        $conn->query("ALTER TABLE Payment CHANGE house_id property_id INT");
        echo "<p style='color: green;'>✅ house_id renamed to property_id in Payment table</p>";
        
        // Step 8: Update Cost table foreign key
        echo "<p>8. Renaming house_id to property_id in Cost table...</p>";
        $conn->query("ALTER TABLE Cost CHANGE house_id property_id INT");
        echo "<p style='color: green;'>✅ house_id renamed to property_id in Cost table</p>";
        
        // Step 9: Update Feedback table foreign key
        echo "<p>9. Renaming house_id to property_id in Feedback table...</p>";
        $conn->query("ALTER TABLE Feedback CHANGE house_id property_id INT");
        echo "<p style='color: green;'>✅ house_id renamed to property_id in Feedback table</p>";
        
        // Commit transaction
        $conn->commit();
        echo "<h3 style='color: green;'>✅ Migration completed successfully!</h3>";
        echo "<p><strong>Next steps:</strong></p>";
        echo "<ul>";
        echo "<li>Update your PHP files to use 'property_id' instead of 'house_id'</li>";
        echo "<li>Update your PHP files to use 'property_name' instead of 'house_name'</li>";
        echo "<li>Update table names from 'House' to 'Property' and 'HouseDetails' to 'PropertyDetails'</li>";
        echo "</ul>";
        
    } catch (Exception $e) {
        // Rollback on error
        $conn->rollback();
        echo "<p style='color: red;'>❌ Migration failed: " . $e->getMessage() . "</p>";
        echo "<p>Database has been rolled back to previous state.</p>";
    }
    
    $conn->autocommit(true);
} else {
    // Show confirmation form
    ?>
    <form method="POST" style="margin: 20px 0;">
        <h3>Migration Plan:</h3>
        <ul>
            <li>Rename table: <code>House</code> → <code>Property</code></li>
            <li>Rename table: <code>HouseDetails</code> → <code>PropertyDetails</code></li>
            <li>Rename column: <code>house_id</code> → <code>property_id</code> (in all tables)</li>
            <li>Rename column: <code>house_name</code> → <code>property_name</code></li>
        </ul>
        
        <?php if ($backup_exists): ?>
            <p style="color: green;">✅ Backup detected. Safe to proceed.</p>
            <label>
                <input type="checkbox" name="confirm_migration" value="YES" required>
                I understand this will permanently modify the database structure
            </label><br><br>
            <button type="submit" style="background: #d32f2f; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
                🚨 Execute Migration
            </button>
        <?php else: ?>
            <p style="color: red;">❌ Please create a backup first by running backup_database.php</p>
            <a href="backup_database.php" style="background: #1976d2; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
                Create Backup First
            </a>
        <?php endif; ?>
    </form>
    <?php
}

$conn->close();
?>
