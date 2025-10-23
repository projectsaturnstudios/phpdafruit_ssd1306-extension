--TEST--
SSD1306 drawTriangle() - Triangle outlines
--EXTENSIONS--
adafruit_gfx
ssd1306
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Right triangle
$display->drawTriangle(10, 5, 30, 5, 10, 25, 1);
echo "Right triangle: OK\n";

// Equilateral-ish triangle
$display->drawTriangle(40, 5, 30, 25, 50, 25, 1);
echo "Equilateral triangle: OK\n";

// Tall thin triangle
$display->drawTriangle(60, 5, 55, 28, 65, 28, 1);
echo "Tall thin triangle: OK\n";

// Wide flat triangle
$display->drawTriangle(10, 15, 70, 15, 40, 20, 1);
echo "Wide flat triangle: OK\n";

// Inverted triangle
$display->drawTriangle(80, 25, 70, 5, 90, 5, 1);
echo "Inverted triangle: OK\n";

// Obtuse triangle
$display->drawTriangle(100, 5, 120, 25, 95, 28, 1);
echo "Obtuse triangle: OK\n";

// Single point (degenerate)
$display->drawTriangle(10, 10, 10, 10, 10, 10, 1);
echo "Degenerate triangle: OK\n";

// Different colors
$display->drawTriangle(10, 5, 30, 5, 20, 25, 0); // BLACK
echo "BLACK color: OK\n";

$display->drawTriangle(40, 5, 60, 5, 50, 25, 2); // INVERSE
echo "INVERSE color: OK\n";

echo "All drawTriangle tests passed\n";
?>
--EXPECT--
Right triangle: OK
Equilateral triangle: OK
Tall thin triangle: OK
Wide flat triangle: OK
Inverted triangle: OK
Obtuse triangle: OK
Degenerate triangle: OK
BLACK color: OK
INVERSE color: OK
All drawTriangle tests passed

