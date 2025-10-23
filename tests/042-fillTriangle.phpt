--TEST--
SSD1306 fillTriangle() - Filled triangles
--EXTENSIONS--
adafruit_gfx
ssd1306
--FILE--
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Right filled triangle
$display->fillTriangle(10, 5, 30, 5, 10, 25, 1);
echo "Right filled triangle: OK\n";

// Equilateral-ish filled triangle
$display->fillTriangle(40, 5, 30, 25, 50, 25, 1);
echo "Equilateral filled triangle: OK\n";

// Tall thin filled triangle
$display->fillTriangle(60, 5, 55, 28, 65, 28, 1);
echo "Tall thin filled triangle: OK\n";

// Wide flat filled triangle
$display->fillTriangle(10, 15, 70, 15, 40, 20, 1);
echo "Wide flat filled triangle: OK\n";

// Inverted filled triangle
$display->fillTriangle(80, 25, 70, 5, 90, 5, 1);
echo "Inverted filled triangle: OK\n";

// Obtuse filled triangle
$display->fillTriangle(100, 5, 120, 25, 95, 28, 1);
echo "Obtuse filled triangle: OK\n";

// Flat triangle (all on same Y)
$display->fillTriangle(10, 15, 30, 15, 50, 15, 1);
echo "Flat filled triangle: OK\n";

// Different colors
$display->fillTriangle(10, 5, 30, 5, 20, 25, 0); // BLACK
echo "BLACK fill: OK\n";

$display->fillTriangle(40, 5, 60, 5, 50, 25, 2); // INVERSE
echo "INVERSE fill: OK\n";

echo "All fillTriangle tests passed\n";
?>
--EXPECT--
Right filled triangle: OK
Equilateral filled triangle: OK
Tall thin filled triangle: OK
Wide flat filled triangle: OK
Inverted filled triangle: OK
Obtuse filled triangle: OK
Flat filled triangle: OK
BLACK fill: OK
INVERSE fill: OK
All fillTriangle tests passed

