<?php
/**
 * Script to move existing pendaftaran photos from writable to public folder
 * Run this once: php move_pendaftaran_photos.php
 */

$writablePath = __DIR__ . '/writable/uploads/pendaftaran/';
$publicPath = __DIR__ . '/public/uploads/pendaftaran/';

// Create public directory if not exists
if (!is_dir($publicPath)) {
    mkdir($publicPath, 0755, true);
    echo "Created directory: {$publicPath}\n";
}

// Check if writable directory exists
if (!is_dir($writablePath)) {
    echo "No photos to move. Writable directory doesn't exist.\n";
    exit(0);
}

// Get all files from writable directory
$files = scandir($writablePath);
$movedCount = 0;

foreach ($files as $file) {
    if ($file != '.' && $file != '..') {
        $source = $writablePath . $file;
        $destination = $publicPath . $file;
        
        if (is_file($source)) {
            if (copy($source, $destination)) {
                echo "Moved: {$file}\n";
                $movedCount++;
            } else {
                echo "Failed to move: {$file}\n";
            }
        }
    }
}

echo "\nTotal photos moved: {$movedCount}\n";
echo "Done!\n";
