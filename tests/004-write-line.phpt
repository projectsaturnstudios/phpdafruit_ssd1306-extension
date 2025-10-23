--TEST--
AdafruitGFX writeLine
--FILE--
<?php
$display = new SSD1306(128, 64, '/dev/i2c-1');

// Test writeLine with various coordinates
$display->writeLine(0, 0, 10, 10, 1);
$display->writeLine(0, 0, 127, 63, 1);
$display->writeLine(10, 20, 50, 40, 1);

echo "writeLine completed successfully\n";
?>
--EXPECT--
writeLine completed successfully
