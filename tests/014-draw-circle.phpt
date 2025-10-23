--TEST--
AdafruitGFX drawCircle
--FILE--
<?php
$display = new SSD1306(128, 64, '/dev/i2c-1');

// Test circle outline drawing
$display->drawCircle(64, 32, 10, 1);
$display->drawCircle(30, 30, 20, 1);
$display->drawCircle(100, 40, 15, 1);

echo "drawCircle completed successfully\n";
?>
--EXPECT--
drawCircle completed successfully
