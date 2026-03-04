<?php
include('connection.php');

function getDisplayTerms($current_term) {
    $all_terms = ['Term 1', 'Term 2', 'Term 3'];
    $display_terms = [];
    $found_current = false;
    foreach ($all_terms as $t) {
        if ($t == $current_term) $found_current = true;
        if ($found_current) $display_terms[] = $t;
    }
    return $display_terms;
}

echo "Testing Term Columns:\n";
foreach(['Term 1', 'Term 2', 'Term 3'] as $ct) {
    echo "$ct shows: " . implode(', ', getDisplayTerms($ct)) . "\n";
}

// Check current setting
$stmt = $conn->query("SELECT setting_value FROM settings WHERE setting_key = 'current_term'");
echo "\nCurrent Setting in DB: " . $stmt->fetchColumn() . "\n";
?>
