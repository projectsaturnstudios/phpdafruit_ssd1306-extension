--TEST--
SSD1306 drawXBitmap() - Draw XBitmap format bitmaps  
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();
$display->clearDisplay();

// XBitmap format uses LSB-first bit order (opposite of drawBitmap)
// This is the format exported by GIMP as .xbm files
// Create an 8x8 checkerboard pattern
$checkerboard = [
    0b10101010, // Row 0: * * * *  (LSB first)
    0b01010101, // Row 1:  * * * * 
    0b10101010, // Row 2: * * * *  
    0b01010101, // Row 3:  * * * * 
    0b10101010, // Row 4: * * * *  
    0b01010101, // Row 5:  * * * * 
    0b10101010, // Row 6: * * * *  
    0b01010101, // Row 7:  * * * * 
];

// Test 1: Draw XBitmap at origin
$display->drawXBitmap(0, 0, $checkerboard, 8, 8, 1);
echo "XBitmap drawn at (0,0)\n";

// Test 2: Draw XBitmap at different position
$display->drawXBitmap(16, 0, $checkerboard, 8, 8, 1);
echo "XBitmap drawn at (16,0)\n";

// Test 3: Draw larger XBitmap (16x8)
$largePattern = [
    0b10101010, 0b10101010,
    0b01010101, 0b01010101,
    0b10101010, 0b10101010,
    0b01010101, 0b01010101,
    0b10101010, 0b10101010,
    0b01010101, 0b01010101,
    0b10101010, 0b10101010,
    0b01010101, 0b01010101,
];
$display->drawXBitmap(32, 0, $largePattern, 16, 8, 1);
echo "Large XBitmap drawn at (32,0)\n";

$display->display();
echo "Displaying XBitmaps for 5 seconds...\n";
sleep(5);
echo "drawXBitmap completed successfully\n";
?>
--EXPECTF--
XBitmap drawn at (0,0)
XBitmap drawn at (16,0)
Large XBitmap drawn at (32,0)
Displaying XBitmaps for 5 seconds...
drawXBitmap completed successfully

