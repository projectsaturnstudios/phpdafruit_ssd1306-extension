--TEST--
SSD1306 drawBitmap() - Draw monochrome bitmaps
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();
$display->clearDisplay();

// Create a simple 8x8 smiley face bitmap
// Format: each byte represents 8 horizontal pixels (MSB first)
$smiley = [
    0b00111100, // Row 0:   ****  
    0b01000010, // Row 1:  *    * 
    0b10100101, // Row 2: * *  * *
    0b10000001, // Row 3: *      *
    0b10100101, // Row 4: * *  * *
    0b10011001, // Row 5: *  **  *
    0b01000010, // Row 6:  *    * 
    0b00111100, // Row 7:   ****  
];

// Test 1: Draw with transparent background
$display->drawBitmap(0, 0, $smiley, 8, 8, 1);
echo "Bitmap drawn with transparent background\n";

// Test 2: Draw with opaque background  
$display->drawBitmap(16, 0, $smiley, 8, 8, 1, 0);
echo "Bitmap drawn with opaque background\n";

// Test 3: Draw inverted (white on black)
$display->drawBitmap(32, 0, $smiley, 8, 8, 0, 1);
echo "Bitmap drawn inverted\n";

$display->display();
echo "Displaying bitmaps for 5 seconds...\n";
sleep(5);
echo "drawBitmap completed successfully\n";
?>
--EXPECTF--
Bitmap drawn with transparent background
Bitmap drawn with opaque background
Bitmap drawn inverted
Displaying bitmaps for 5 seconds...
drawBitmap completed successfully

