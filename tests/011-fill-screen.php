<?php
$display = new SSD1306(128, 64, '/dev/i2c-1');

// Test screen fill
$display->fillScreen(1);
$display->fillScreen(0);

echo "fillScreen completed successfully\n";
?>
