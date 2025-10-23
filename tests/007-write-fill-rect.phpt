--TEST--
AdafruitGFX writeFillRect
--FILE--
<?php
$display = new SSD1306(128, 64, '/dev/i2c-1');

// Test filled rectangles
$display->writeFillRect(0, 0, 10, 10, 1);
$display->writeFillRect(20, 20, 30, 20, 1);
$display->writeFillRect(60, 10, 50, 40, 0);

echo "writeFillRect completed successfully\n";
?>
--EXPECT--
writeFillRect completed successfully
