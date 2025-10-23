--TEST--
AdafruitGFX drawLine
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Test line drawing
$display->drawLine(0, 0, 10, 10, 1);
$display->drawLine(0, 0, 127, 31, 1);
$display->drawLine(10, 10, 50, 25, 1);
// Test vertical optimization
$display->drawLine(30, 0, 30, 31, 1);
// Test horizontal optimization
$display->drawLine(0, 20, 127, 20, 1);

echo "drawLine completed successfully\n";
?>
--EXPECT--
drawLine completed successfully
