--TEST--
SSD1306 drawChar() - Draw characters with default and custom fonts
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();
$display->clearDisplay();

// Test default 5x7 font
$display->setFont(null);
$display->drawChar(0, 0, ord('A'), 1, 0, 1);
echo "Drew 'A' in default font\n";

$display->drawChar(10, 0, ord('B'), 1, 0, 2);
echo "Drew 'B' in default font size 2x\n";

// Test FreeSans9pt7b
$display->setFont('FreeSans9pt7b');
$display->drawChar(30, 10, ord('C'), 1, 0, 1);
echo "Drew 'C' in FreeSans9pt7b\n";

// Test FreeMono12pt7b
$display->setFont('FreeMono12pt7b');
$display->drawChar(50, 15, ord('D'), 1, 0, 1);
echo "Drew 'D' in FreeMono12pt7b\n";

// Test TomThumb (tiny font)
$display->setFont('TomThumb');
$display->drawChar(70, 10, ord('!'), 1, 0, 1);
echo "Drew '!' in TomThumb\n";

// Back to default
$display->setFont(null);
$display->drawChar(80, 0, ord('E'), 1, 0, 1);
echo "Drew 'E' back in default font\n";

// Push to display
$display->display();
echo "Display updated\n";

?>
--EXPECTF--
Drew 'A' in default font
Drew 'B' in default font size 2x
Drew 'C' in FreeSans9pt7b
Drew 'D' in FreeMono12pt7b
Drew '!' in TomThumb
Drew 'E' back in default font
Display updated

