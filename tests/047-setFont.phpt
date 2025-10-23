--TEST--
SSD1306 setFont() - Set default and custom fonts
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Test setting font to NULL (default font)
$display->setFont(null);
echo "setFont(null) successful\n";

// Test setting to FreeSans9pt7b
$display->setFont('FreeSans9pt7b');
echo "setFont('FreeSans9pt7b') successful\n";

// Test setting to TomThumb
$display->setFont('TomThumb');
echo "setFont('TomThumb') successful\n";

// Try unknown font (should warn)
$display->setFont('NonExistentFont');
echo "Unknown font warning handled\n";

// Try invalid type (should warn)
$display->setFont(['invalid']);
echo "Invalid type warning handled\n";

// Back to default
$display->setFont(null);
echo "Back to default font\n";

?>
--EXPECTF--
setFont(null) successful
setFont('FreeSans9pt7b') successful
setFont('TomThumb') successful

Warning: AdafruitGFX::setFont(): Unknown font 'NonExistentFont'. Available fonts: FreeMono9pt7b, FreeMono12pt7b, FreeSans9pt7b, FreeSans12pt7b, TomThumb in %s on line %d
Unknown font warning handled

Warning: AdafruitGFX::setFont(): setFont() expects string font name or NULL in %s on line %d
Invalid type warning handled
Back to default font

