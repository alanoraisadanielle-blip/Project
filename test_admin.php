<?php
// Check admin.php for syntax errors
$filename = 'admin.php';
$content = file_get_contents($filename);

// Try to include it and catch errors
ob_start();
try {
    include $filename;
    $output = ob_get_clean();
    echo "✅ admin.php loaded successfully!\n";
    echo "Output length: " . strlen($output) . " characters\n";
} catch (Throwable $e) {
    ob_get_clean();
    echo "❌ Error in admin.php:\n";
    echo $e->getMessage() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
?>
