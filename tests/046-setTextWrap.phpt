--TEST--
SSD1306 setTextWrap() - Enable/disable text wrapping
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Test enabling text wrap
$display->setTextWrap(true);
echo "Text wrap enabled\n";

// Test disabling text wrap
$display->setTextWrap(false);
echo "Text wrap disabled\n";

// Test re-enabling
$display->setTextWrap(true);
echo "Text wrap re-enabled\n";

echo "setTextWrap completed successfully\n";
?>
--EXPECT--
Text wrap enabled
Text wrap disabled
Text wrap re-enabled
setTextWrap completed successfully

