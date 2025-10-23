--TEST--
AdafruitGFX drawRect
--FILE--
<?php
$display = new SSD1306(128, 64, '/dev/i2c-1');

// Test rectangle outline drawing
$display->drawRect(0, 0, 20, 20, 1);
$display->drawRect(30, 10, 50, 30, 1);
$display->drawRect(90, 40, 30, 20, 1);

echo "drawRect completed successfully\n";
?>
--EXPECT--
drawRect completed successfully
