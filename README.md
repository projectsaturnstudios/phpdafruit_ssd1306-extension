# PHP SSD1306 I2C Extension

A PHP extension for controlling SSD1306 OLED displays via I2C. This extension provides a hardware driver that extends [php-adafruit-gfx](../php-adafruit-gfx), giving you access to all graphics primitives plus SSD1306-specific display control.

## Overview

The SSD1306 is a popular monochrome OLED display controller used in 128x64 and 128x32 displays. This extension provides:

- **I2C communication** with SSD1306 displays
- **Complete graphics library** via AdafruitGFX inheritance
- **Hardware-accelerated** horizontal/vertical line drawing
- **Display control**: brightness, inversion, scrolling
- **Buffer management**: offscreen rendering with display update

## Hardware Requirements

- **SSD1306 OLED Display** (128x64 or 128x32)
- **I2C Interface** (e.g., `/dev/i2c-7` on Jetson Orin Devices)
- Linux system with I2C support

### Wiring (I2C)
```
SSD1306    →    Host
VCC        →    3.3V or 5V
GND        →    GND
SDA        →    I2C SDA (GPIO pin)
SCL        →    I2C SCL (GPIO pin)
```

### Finding Your I2C Device

```bash
# List I2C buses
ls /dev/i2c-*

# Scan for devices on I2C bus 7
i2cdetect -y 7

# Common SSD1306 addresses: 0x3C (128x32) or 0x3D (128x64)
```

## Requirements

- PHP 8.3+
- **[php-adafruit-gfx](../php-adafruit-gfx) extension** (must be installed first)
- Linux with I2C device access
- User must have permissions for `/dev/i2c-*` (add to `i2c` group)

```bash
sudo usermod -aG i2c $USER
```

## Installation

### 1. Install php-adafruit-gfx First

```bash
cd ../php-adafruit-gfx
phpize
./configure
make
sudo make install
```

Create `/etc/php/8.3/cli/conf.d/20-adafruit_gfx.ini`:
```ini
extension=adafruit_gfx.so
```

### 2. Build php-ssd1306-i2c

```bash
cd ../php-ssd1306-i2c
phpize
./configure
make
```

### 3. Install System-Wide

```bash
sudo make install
```

### 4. Enable the Extension

Create `/etc/php/8.3/cli/conf.d/25-ssd1306.ini`:
```ini
extension=ssd1306.so
```

**Note:** The number prefix (25) must be higher than adafruit_gfx (20) to ensure proper load order.

### 5. Verify Installation

```bash
php -m | grep -E 'adafruit_gfx|ssd1306'
```

You should see both extensions listed.

---

## Quick Start

```php
<?php
// Initialize display: width, height, I2C device path
$display = new SSD1306(128, 32, '/dev/i2c-7');

// Allocate display buffer and initialize hardware
$display->begin();

// Clear the buffer
$display->clearDisplay();

// Draw some graphics
$display->fillRect(10, 5, 30, 20, 1);
$display->drawCircle(80, 16, 12, 1);

// Set text properties
$display->setTextSize(1, 1);
$display->setTextColor(1, 0);
$display->setCursor(0, 0);

// Write text
foreach (str_split("Hello!") as $c) {
    $display->write(ord($c));
}

// Push buffer to physical display
$display->display();
```

---

## API Reference

### Constructor

#### `new SSD1306(int $width, int $height, string $i2c_device, int $i2c_addr = -1)`

Create a new SSD1306 display instance.

**Parameters:**
- `$width`: Display width in pixels (typically 128)
- `$height`: Display height in pixels (32 or 64)
- `$i2c_device`: Path to I2C device (e.g., `/dev/i2c-7`)
- `$i2c_addr`: I2C address (optional, auto-detected: 0x3C for 32px height, 0x3D for 64px)

```php
// 128x32 display on I2C bus 7 (auto address: 0x3C)
$display = new SSD1306(128, 32, '/dev/i2c-7');

// 128x64 display with explicit address
$display = new SSD1306(128, 64, '/dev/i2c-1', 0x3D);
```

---

### Display Initialization

#### `begin(): bool`
Initialize the display and allocate the frame buffer.
- **Must be called** before any drawing operations
- Returns `true` on success, `false` on I2C failure

```php
if (!$display->begin()) {
    die("Failed to initialize display\n");
}
```

---

### Display Configuration Getters

#### `getI2CDevice(): string`
Get the I2C device path (e.g., `/dev/i2c-7`).

#### `getI2CAddr(): int`
Get the I2C address (e.g., `0x3C` or `0x3D`).

#### `getVccState(): int`
Get VCC generation state (typically `0x14` for external VCC).

---

### Buffer Management

#### `clearDisplay(): void`
Clear the display buffer (set all pixels to 0).
- Does **not** update the physical display
- Call `display()` to show changes

```php
$display->clearDisplay();  // Clear buffer
$display->display();       // Push to screen
```

#### `display(): void`
Push the frame buffer to the physical display.
- Call this after drawing operations to make them visible

```php
$display->fillCircle(64, 16, 10, 1);  // Draw in buffer
$display->display();                   // Show on screen
```

---

### Pixel Operations

#### `drawPixel(int $x, int $y, int $color): void`
Draw a single pixel.
- `$color`: 1 = white/on, 0 = black/off

#### `getPixel(int $x, int $y): int`
Read a pixel from the buffer.
- Returns: 1 if pixel is set, 0 if clear

```php
$display->drawPixel(64, 16, 1);
$isSet = $display->getPixel(64, 16);  // Returns 1
```

---

### Optimized Line Drawing

These methods use hardware-optimized algorithms:

#### `drawFastHLine(int $x, int $y, int $w, int $color): void`
Draw a horizontal line.

#### `drawFastVLine(int $x, int $y, int $h, int $color): void`
Draw a vertical line.

```php
// Draw a cross
$display->drawFastHLine(0, 16, 128, 1);  // Horizontal across center
$display->drawFastVLine(64, 0, 32, 1);   // Vertical down center
```

---

### Display Control

#### `dim(bool $dim): void`
Adjust display brightness/contrast.
- `true`: Dim display (0x00 contrast)
- `false`: Normal brightness (0xCF contrast)

```php
$display->dim(true);   // Reduce brightness
sleep(2);
$display->dim(false);  // Restore brightness
```

#### `invertDisplay(bool $invert): void`
Toggle hardware display inversion.
- `true`: Invert (0=white, 1=black)
- `false`: Normal (0=black, 1=white)

```php
$display->invertDisplay(true);   // White on black → Black on white
$display->invertDisplay(false);  // Back to normal
```

---

### Hardware Scrolling

The SSD1306 supports hardware scrolling that doesn't require redrawing.

#### `startScrollRight(int $start, int $stop): void`
Scroll display content right.
- `$start`: Start page (0-7)
- `$stop`: Stop page (0-7)

#### `startScrollLeft(int $start, int $stop): void`
Scroll display content left.

#### `startScrollDiagRight(int $start, int $stop): void`
Scroll diagonally (right and up).

#### `startScrollDiagLeft(int $start, int $stop): void`
Scroll diagonally (left and up).

#### `stopScroll(): void`
Stop any active scrolling.

```php
// Scroll entire display right
$display->startScrollRight(0, 7);
sleep(3);
$display->stopScroll();

// Scroll just top half left
$display->startScrollLeft(0, 3);
sleep(3);
$display->stopScroll();
```

---

### Low-Level Command Functions

#### `ssd1306_command(int $cmd): bool`
Send a single command byte to the display.
- Returns `true` on success, `false` on I2C error

#### `ssd1306_commandList(array $commands): bool`
Send multiple command bytes.
- `$commands`: Array of command bytes

```php
// Set contrast manually
$display->ssd1306_command(0x81);  // Set contrast command
$display->ssd1306_command(0x7F);  // Contrast value (0-255)
```

---

## Inherited from AdafruitGFX

The SSD1306 class inherits **all graphics functions** from [php-adafruit-gfx](../php-adafruit-gfx):

### Drawing Functions
- `drawLine()`, `drawRect()`, `fillRect()`, `fillScreen()`
- `drawCircle()`, `fillCircle()`, `drawEllipse()`, `fillEllipse()`
- `drawTriangle()`, `fillTriangle()`
- `drawRoundRect()`, `fillRoundRect()`

### Text Functions
- `setFont()`, `setTextSize()`, `setTextColor()`, `setTextWrap()`
- `setCursor()`, `getCursorX()`, `getCursorY()`
- `write()`, `drawChar()`, `getTextBounds()`

### Bitmap Functions
- `drawBitmap()`, `drawXBitmap()`, `drawGrayscaleBitmap()`

### Display Control
- `setRotation()`, `getRotation()`
- `width()`, `height()`, `getDisplayWidth()`, `getDisplayHeight()`

See the [AdafruitGFX README](../php-adafruit-gfx/README.md) for complete documentation.

---

## Examples

### Basic Drawing

```php
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();
$display->clearDisplay();

// Border
$display->drawRect(0, 0, 128, 32, 1);

// Shapes
$display->fillCircle(20, 16, 8, 1);
$display->fillTriangle(40, 8, 50, 24, 30, 24, 1);
$display->drawRect(60, 8, 20, 16, 1);

// Text
$display->setTextSize(1, 1);
$display->setCursor(90, 12);
foreach (str_split("Hi!") as $c) {
    $display->write(ord($c));
}

$display->display();
```

### Dashboard Example

See [`examples/dashboard_final.php`](examples/dashboard_final.php) for a complete dashboard demo with:
- Icon row (WiFi, battery, status indicators)
- Dynamic content area (text, graphs, alerts)
- Multiple display states

```bash
php examples/dashboard_final.php
```

### Custom Fonts

```php
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();
$display->clearDisplay();

// Use different fonts
$display->setFont('TomThumb');  // Tiny 3x5 font
$display->setCursor(0, 8);
foreach (str_split("Tiny text") as $c) {
    $display->write(ord($c));
}

$display->setFont('FreeSans12pt7b');  // Large font
$display->setCursor(0, 28);
foreach (str_split("Big!") as $c) {
    $display->write(ord($c));
}

$display->display();
```

### Bitmap Icons

```php
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();
$display->clearDisplay();

// 8x8 WiFi icon
$wifi = [
    0b00000000,
    0b00011000,
    0b00100100,
    0b01000010,
    0b10011001,
    0b00100100,
    0b00000000,
    0b00011000
];

// 8x8 Battery icon
$battery = [
    0b01111110,
    0b10000001,
    0b10111101,
    0b10111101,
    0b10111101,
    0b10111101,
    0b10000001,
    0b01111110
];

$display->drawBitmap(10, 10, $wifi, 8, 8, 1);
$display->drawBitmap(30, 10, $battery, 8, 8, 1);
$display->display();
```

### Animation

```php
<?php
$display = new SSD1306(128, 32, '/dev/i2c-7');
$display->begin();

// Bouncing ball
$x = 64;
$y = 16;
$dx = 2;
$dy = 1;

for ($i = 0; $i < 200; $i++) {
    $display->clearDisplay();
    
    // Draw ball
    $display->fillCircle($x, $y, 3, 1);
    
    // Update position
    $x += $dx;
    $y += $dy;
    
    // Bounce off edges
    if ($x <= 3 || $x >= 125) $dx = -$dx;
    if ($y <= 3 || $y >= 29) $dy = -$dy;
    
    $display->display();
    usleep(20000);  // 20ms delay
}
```

---

## Testing

The extension includes 49 PHPT tests covering all functionality:

```bash
make test
```

**Test Categories:**
- Basic getters and I2C communication
- Drawing primitives (pixels, lines, shapes)
- Text rendering with multiple fonts
- Bitmap drawing
- Display control (brightness, inversion, scrolling)
- Buffer management

---

## Troubleshooting

### "Failed to open I2C device"
- Check device path: `ls /dev/i2c-*`
- Verify permissions: `sudo chmod 666 /dev/i2c-7` or add user to `i2c` group
- Check wiring and power to display

### "Failed to write I2C command"
- Verify I2C address with `i2cdetect -y 7`
- Check SDA/SCL connections
- Ensure display has power (VCC connected)

### "Display buffer not allocated"
- Call `$display->begin()` before drawing
- Check return value: `if (!$display->begin()) { /* error */ }`

### Nothing appears on display
- Call `$display->display()` after drawing
- Check display contrast with `dim(false)`
- Verify color parameter (1 = on, 0 = off)

### Text not rendering
- Ensure font is set: `setFont(null)` for default
- Check cursor position: `setCursor($x, $y)`
- Use `drawChar()` for direct character placement

---

## Performance Tips

1. **Batch drawing operations** - Draw everything, then call `display()` once
2. **Use hardware functions** - `drawFastHLine/VLine` are optimized
3. **Minimize display updates** - Only call `display()` when changes are complete
4. **Use appropriate fonts** - Smaller fonts = faster rendering

---

## Color Modes

SSD1306 is monochrome (1-bit):
- `0` = Pixel off (black)
- `1` = Pixel on (white/yellow/blue depending on display)

For functions with background color:
- `-1` = Transparent background
- `0` = Black background
- `1` = White background

---

## Display Specifications

| Model | Resolution | I2C Address | VCC |
|-------|-----------|-------------|-----|
| 0.96" OLED | 128x64 | 0x3D (default) | 3.3-5V |
| 0.91" OLED | 128x32 | 0x3C (default) | 3.3-5V |

---

## License

Based on the [Adafruit SSD1306 Library](https://github.com/adafruit/Adafruit_SSD1306).

## See Also

- [php-adafruit-gfx](../php-adafruit-gfx) - Graphics library documentation
- [Adafruit GFX Library](https://github.com/adafruit/Adafruit-GFX-Library) - Original C++ library
- [SSD1306 Datasheet](https://cdn-shop.adafruit.com/datasheets/SSD1306.pdf)

## Contributing

Report issues and submit pull requests on GitHub.

