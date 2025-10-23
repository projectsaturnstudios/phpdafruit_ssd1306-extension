--TEST--
AdafruitGFX fillRect
--FILE--
<?php
$display = new SSD1306(128, 64, '/dev/i2c-1');

// Test filled rectangle drawing
$display->fillRect(0, 0, 10, 10, 1);
$display->fillRect(20, 20, 30, 20, 1);

echo "fillRect completed successfully\n";
?>
--EXPECT--
fillRect completed successfully
