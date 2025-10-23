<?php

/**
 * @generate-class-entries
 * @undocumentable
 */

class SSD1306 extends AdafruitGFX
{
    public function __construct(
        int $width, 
        int $height, 
        string $i2cDevicePath,
        int $rstPin = -1,
        int $wireClk = 400000,
        int $restoreClk = 100000
    ) {}
    
    // I2C Configuration Getters
    public function getDevicePath(): string {}
    public function getI2CAddress(): int {}
    public function getI2CFileDescriptor(): int {}
    public function getResetPin(): int {}
    public function getWireClk(): int {}
    public function getRestoreClk(): int {}
    
    // Display State Getters
    public function getVCCState(): int {}
    public function getContrast(): int {}
    public function hasBuffer(): bool {}
    
    // Low-level command functions
    public function ssd1306_command(int $command): void {}
    public function ssd1306_commandList(array $commands): void {}
    
    // Display initialization and buffer management
    public function begin(int $vccstate = 0x02, int $i2caddr = 0, bool $reset = true): bool {}
    public function clearDisplay(): void {}
    
    // Drawing functions
    public function drawPixel(int $x, int $y, int $color): void {}
    public function display(): void {}
    public function drawFastHLine(int $x, int $y, int $w, int $color): void {}
    public function drawFastVLine(int $x, int $y, int $h, int $color): void {}
    
    // Utility functions
    public function getPixel(int $x, int $y): bool {}
    public function dim(bool $dim): void {}
    
    // Display control functions
    public function invertDisplay(bool $invert): void {}
    
    // Hardware scrolling functions
    public function startscrollright(int $start, int $stop): void {}
    public function startscrollleft(int $start, int $stop): void {}
    public function startscrolldiagright(int $start, int $stop): void {}
    public function startscrolldiagleft(int $start, int $stop): void {}
    public function stopscroll(): void {}
}
