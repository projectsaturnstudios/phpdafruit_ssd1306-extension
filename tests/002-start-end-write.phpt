--TEST--
AdafruitGFX startWrite and endWrite
--FILE--
<?php
$display = new SSD1306(128, 64, '/dev/i2c-1');

$display->startWrite();
$display->endWrite();

echo "startWrite and endWrite completed successfully\n";
?>
--EXPECT--
startWrite and endWrite completed successfully
