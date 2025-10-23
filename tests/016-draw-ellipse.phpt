--TEST--
AdafruitGFX drawEllipse
--FILE--
<?php
$display = new SSD1306(128, 64, '/dev/i2c-1');

// Test ellipse drawing
$display->drawEllipse(64, 32, 30, 20, 1);
$display->drawEllipse(40, 20, 25, 15, 1);
$display->drawEllipse(100, 45, 20, 10, 1);

echo "drawEllipse completed successfully\n";
?>
--EXPECT--
drawEllipse completed successfully
