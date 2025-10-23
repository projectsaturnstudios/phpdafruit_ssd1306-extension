--TEST--
AdafruitGFX fillCircle
--FILE--
<?php
$display = new SSD1306(128, 64, '/dev/i2c-1');

// Test filled circle drawing
$display->fillCircle(64, 32, 10, 1);
$display->fillCircle(30, 30, 20, 1);
$display->fillCircle(100, 40, 15, 0);

echo "fillCircle completed successfully\n";
?>
--EXPECT--
fillCircle completed successfully
