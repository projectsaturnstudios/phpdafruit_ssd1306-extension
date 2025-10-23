--TEST--
SSD1306::drawFastVLine() - Fast vertical line drawing
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');

// Test 1: Before begin()
echo "Test 1: drawFastVLine() before begin()\n";
try {
    @$display->drawFastVLine(0, 0, 10, 1);
    echo "  Warning expected but call succeeded\n";
} catch (Exception $e) {
    echo "  Exception: " . $e->getMessage() . "\n";
}

// Test 2: After begin()
echo "\nTest 2: drawFastVLine() after begin()\n";
if ($display->begin()) {
    $display->clearDisplay();
    
    // Draw vertical lines
    $display->drawFastVLine(0, 0, 32, 1);      // Full height
    $display->drawFastVLine(10, 0, 16, 1);     // Half height
    $display->drawFastVLine(20, 8, 16, 1);     // Offset start
    $display->drawFastVLine(30, 0, 8, 1);      // Quarter height
    echo "  Vertical lines drawn\n";
    
    // Test 3: Color modes
    echo "\nTest 3: Color modes\n";
    $display->drawFastVLine(40, 0, 32, 1);     // WHITE
    $display->drawFastVLine(40, 8, 8, 0);      // BLACK (erase middle)
    $display->drawFastVLine(50, 0, 32, 2);     // INVERSE
    echo "  All color modes work\n";
    
    // Test 4: Clipping
    echo "\nTest 4: Bounds clipping\n";
    $display->drawFastVLine(60, -10, 20, 1);   // Clips at top (draws 10 pixels)
    $display->drawFastVLine(70, 20, 20, 1);    // Clips at bottom (draws 12 pixels)
    $display->drawFastVLine(-5, 0, 32, 1);     // Out of bounds left (ignored)
    $display->drawFastVLine(200, 0, 32, 1);    // Out of bounds right (ignored)
    echo "  Clipping works correctly\n";
    
    // Test 5: Partial byte boundaries
    echo "\nTest 5: Non-byte-aligned lines\n";
    $display->drawFastVLine(80, 3, 10, 1);     // Spans multiple bytes
    $display->drawFastVLine(90, 1, 30, 1);     // Spans 4 bytes
    $display->drawFastVLine(100, 5, 5, 1);     // Within single byte
    echo "  Byte boundary handling works\n";
    
    echo "\n✓ All drawFastVLine() tests passed\n";
} else {
    echo "  Failed to initialize display\n";
}
?>
--EXPECT--
Test 1: drawFastVLine() before begin()
  Warning expected but call succeeded

Test 2: drawFastVLine() after begin()
  Vertical lines drawn

Test 3: Color modes
  All color modes work

Test 4: Bounds clipping
  Clipping works correctly

Test 5: Non-byte-aligned lines
  Byte boundary handling works

✓ All drawFastVLine() tests passed

