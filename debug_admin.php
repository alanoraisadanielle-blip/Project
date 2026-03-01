<?php
// Debug admin.php step by step
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Step 1: Starting...<br>";

// Test 1: Check if db.php loads
echo "Step 2: Loading db.php...<br>";
require_once 'db.php';
echo "Step 3: db.php loaded successfully!<br>";

// Test 2: Check getAllWords
echo "Step 4: Testing getAllWords...<br>";
$words = getAllWords($pdo);
echo "Step 5: getAllWords returned " . count($words) . " words<br>";

// Test 3: Check first word
echo "Step 6: Testing first word...<br>";
if (count($words) > 0) {
    $first = $words[0];
    echo "First word: " . htmlspecialchars($first['word']) . "<br>";
    echo "Meanings: " . count($first['meanings']) . "<br>";
    echo "Synonyms: " . count($first['synonyms']) . "<br>";
    echo "Antonyms: " . count($first['antonyms']) . "<br>";
}

echo "<br>✅ All tests passed! The database functions are working.";
echo "<br>The issue is likely in the HTML/JS part of admin.php";
?>
