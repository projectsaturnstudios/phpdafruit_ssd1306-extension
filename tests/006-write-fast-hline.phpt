--TEST--
AdafruitGFX writeFastHLine
--FILE--
<?php
$display = new SSD1306(128, 64, '/dev/i2c-1');

// Test horizontal lines
$display->writeFastHLine(0, 10, 20, 1);
$display->writeFastHLine(10, 30, 50, 1);
$display->writeFastHLine(0, 63, 128, 0);

echo "writeFastHLine completed successfully\n";
?>
--EXPECT--
writeFastHLine completed successfully
