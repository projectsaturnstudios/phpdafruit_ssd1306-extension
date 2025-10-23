--TEST--
AdafruitGFX writeFastVLine
--FILE--
<?php
$display = new SSD1306(128, 64, '/dev/i2c-1');

// Test vertical lines
$display->writeFastVLine(10, 0, 20, 1);
$display->writeFastVLine(50, 10, 30, 1);
$display->writeFastVLine(100, 0, 64, 0);

echo "writeFastVLine completed successfully\n";
?>
--EXPECT--
writeFastVLine completed successfully
