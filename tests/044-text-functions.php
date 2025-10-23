<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Test setCursor
$display->setCursor(10, 5);
echo "setCursor(10, 5): OK\n";

// Test getCursorX and getCursorY
$x = $display->getCursorX();
$y = $display->getCursorY();
echo "getCursorX(): $x\n";
echo "getCursorY(): $y\n";

// Test setTextSize with one parameter
$display->setTextSize(2);
echo "setTextSize(2): OK\n";

// Test setTextSize with two parameters
$display->setTextSize(3, 2);
echo "setTextSize(3, 2): OK\n";

// Test setTextColor with one parameter (transparent background)
$display->setTextColor(1);
echo "setTextColor(1): OK\n";

// Test setTextColor with two parameters (opaque background)
$display->setTextColor(1, 0);
echo "setTextColor(1, 0): OK\n";

// Test setTextWrap
$display->setTextWrap(true);
echo "setTextWrap(true): OK\n";

$display->setTextWrap(false);
echo "setTextWrap(false): OK\n";

// Test cp437 with no parameter (default true)
$display->cp437();
echo "cp437(): OK\n";

// Test cp437 with parameter
$display->cp437(true);
echo "cp437(true): OK\n";

$display->cp437(false);
echo "cp437(false): OK\n";

// Test drawChar with 6 parameters
$display->drawChar(0, 0, 65, 1, 0, 1); // 'A' at (0,0), white on black, size 1
echo "drawChar(0, 0, 65, 1, 0, 1): OK\n";

// Test drawChar with 7 parameters  
$display->drawChar(10, 0, 66, 1, 0, 2, 2); // 'B' at (10,0), size 2x2
echo "drawChar(10, 0, 66, 1, 0, 2, 2): OK\n";

// Test drawChar with different sizes
$display->drawChar(30, 0, 67, 1, 0, 3, 1); // 'C' at (30,0), size 3x1
echo "drawChar(30, 0, 67, 1, 0, 3, 1): OK\n";

// Test multiple characters
for ($i = 0; $i < 5; $i++) {
    $display->drawChar($i * 6, 10, 48 + $i, 1, 0, 1); // '0' through '4'
}
echo "Multiple characters: OK\n";

// Test cursor positioning
$display->setCursor(0, 0);
$display->setCursor(127, 31);
$display->setCursor(64, 16);
echo "Cursor positioning: OK\n";

echo "All text function tests passed\n";
?>
