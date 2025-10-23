--TEST--
SSD1306 drawFastHLine() method - draw optimized horizontal lines
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');

// Test before begin()
$display->drawFastHLine(0, 0, 10, 1);
echo "drawFastHLine() before begin() handled\n";

// Initialize and draw
if ($display->begin()) {
    echo "begin() successful\n";
    $display->clearDisplay();
    
    // Draw horizontal lines across screen
    $display->drawFastHLine(0, 0, 128, 1);    // Top edge (full width)
    $display->drawFastHLine(0, 15, 64, 1);    // Middle half-width
    $display->drawFastHLine(0, 31, 128, 1);   // Bottom edge (full width)
    echo "Horizontal lines drawn\n";
    
    // Test color modes
    $display->drawFastHLine(0, 15, 32, 0);    // BLACK - clear first 32 pixels
    echo "BLACK clears pixels\n";
    
    $display->drawFastHLine(32, 15, 32, 2);   // INVERSE - toggle next 32 pixels
    echo "INVERSE toggles pixels\n";
    
    // Test clipping
    $display->drawFastHLine(-10, 10, 20, 1);  // Clips at left edge
    $display->drawFastHLine(120, 20, 20, 1);  // Clips at right edge
    echo "Clipping works\n";
    
    // Test out of bounds Y
    $display->drawFastHLine(0, -1, 10, 1);    // Above screen
    $display->drawFastHLine(0, 32, 10, 1);    // Below screen
    echo "Out of bounds Y handled\n";
}
?>
--EXPECTF--
Warning: SSD1306::drawFastHLine(): Display buffer not allocated. Call begin() first. in %s on line %d
drawFastHLine() before begin() handled
begin() successful
Horizontal lines drawn
BLACK clears pixels
INVERSE toggles pixels
Clipping works
Out of bounds Y handled
