<?php
// Script to update all PHP files after database migration
echo "<h2>PHP Files Update Progress</h2>";
echo "<p>Updating all PHP files to use new Property database structure...</p>";

$files_to_update = [
    'addNew.php',
    'editHouse.php', 
    'houselistingOwner.php',
    'homepageOwner.php',
    'listingpage.php',
    'payment_form.php',
    'payment_process.php',
    'property-details.php',
    'reservationForm.php',
    'reservationOwner.php',
    'report.php',
    'tenants.php',
    'updatestatus.php',
    'submitAFeedback.php'
];

$replacements = [
    // Table names
    'FROM House' => 'FROM Property',
    'JOIN House' => 'JOIN Property', 
    'INTO House' => 'INTO Property',
    'UPDATE House' => 'UPDATE Property',
    'FROM HouseDetails' => 'FROM PropertyDetails',
    'JOIN HouseDetails' => 'JOIN PropertyDetails',
    'INTO HouseDetails' => 'INTO PropertyDetails', 
    'UPDATE HouseDetails' => 'UPDATE PropertyDetails',
    
    // Column names in SQL
    'house_id' => 'property_id',
    'house_name' => 'property_name',
    
    // PHP variables (some common ones)
    '$house_id' => '$property_id',
    '$house_name' => '$property_name',
    
    // URL parameters
    'house_id=' => 'property_id=',
    '?house_id' => '?property_id',
    '&house_id' => '&property_id',
    
    // Array keys
    "['house_id']" => "['property_id']",
    "['house_name']" => "['property_name']",
    '[\"house_id\"]' => '[\"property_id\"]',
    '[\"house_name\"]' => '[\"property_name\"]',
];

foreach ($files_to_update as $file) {
    if (file_exists($file)) {
        echo "<h3>Updating: $file</h3>";
        $content = file_get_contents($file);
        $original_content = $content;
        
        foreach ($replacements as $search => $replace) {
            $count = 0;
            $content = str_replace($search, $replace, $content, $count);
            if ($count > 0) {
                echo "<p>✅ Replaced '$search' with '$replace' ($count times)</p>";
            }
        }
        
        if ($content !== $original_content) {
            file_put_contents($file, $content);
            echo "<p style='color: green;'>✅ $file updated successfully!</p>";
        } else {
            echo "<p style='color: orange;'>⚠️ No changes needed in $file</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ File not found: $file</p>";
    }
}

echo "<h3 style='color: green;'>✅ All files updated!</h3>";
echo "<p><strong>Next steps:</strong></p>";
echo "<ul>";
echo "<li>Test your website functionality</li>";
echo "<li>Check if all pages load without errors</li>";
echo "<li>Verify database operations work correctly</li>";
echo "</ul>";
?>
