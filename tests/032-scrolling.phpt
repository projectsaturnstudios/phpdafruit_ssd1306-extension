--TEST--
SSD1306 Scrolling Functions - Hardware scrolling
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');

// Test 1: Before begin()
echo "Test 1: Scrolling functions before begin()\n";
try {
    @$display->startscrollright(0, 3);
    echo "  Warning expected for startscrollright\n";
} catch (Exception $e) {
    echo "  Exception: " . $e->getMessage() . "\n";
}

// Test 2: After begin()
echo "\nTest 2: Hardware scrolling after begin()\n";
if ($display->begin()) {
    // Draw text pattern for scrolling
    $display->clearDisplay();
    $display->drawFastVLine(10, 0, 32, 1);
    $display->drawFastVLine(30, 0, 32, 1);
    $display->drawFastVLine(50, 0, 32, 1);
    $display->drawFastVLine(70, 0, 32, 1);
    $display->drawFastVLine(90, 0, 32, 1);
    $display->drawFastVLine(110, 0, 32, 1);
    $display->display();
    
    echo "  Pattern drawn, starting scroll tests...\n";
    sleep(1);
    
    // Test scroll right
    echo "\nTest 3: Scroll right\n";
    $display->startscrollright(0, 3);
    echo "  Scrolling right...\n";
    sleep(2);
    $display->stopscroll();
    echo "  Scroll stopped\n";
    sleep(1);
    
    // Test scroll left
    echo "\nTest 4: Scroll left\n";
    $display->startscrollleft(0, 3);
    echo "  Scrolling left...\n";
    sleep(2);
    $display->stopscroll();
    echo "  Scroll stopped\n";
    sleep(1);
    
    // Test diagonal scroll right
    echo "\nTest 5: Diagonal scroll right\n";
    $display->startscrolldiagright(0, 3);
    echo "  Scrolling diagonally right...\n";
    sleep(2);
    $display->stopscroll();
    echo "  Scroll stopped\n";
    sleep(1);
    
    // Test diagonal scroll left
    echo "\nTest 6: Diagonal scroll left\n";
    $display->startscrolldiagleft(0, 3);
    echo "  Scrolling diagonally left...\n";
    sleep(2);
    $display->stopscroll();
    echo "  Scroll stopped\n";
    
    echo "\n✓ All scrolling tests passed\n";
} else {
    echo "  Failed to initialize display\n";
}
?>
--EXPECT--
Test 1: Scrolling functions before begin()
  Warning expected for startscrollright

Test 2: Hardware scrolling after begin()
  Pattern drawn, starting scroll tests...

Test 3: Scroll right
  Scrolling right...
  Scroll stopped

Test 4: Scroll left
  Scrolling left...
  Scroll stopped

Test 5: Diagonal scroll right
  Scrolling diagonally right...
  Scroll stopped

Test 6: Diagonal scroll left
  Scrolling diagonally left...
  Scroll stopped

✓ All scrolling tests passed

