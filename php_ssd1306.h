/* php-ssd1306-i2c extension for PHP (c) 2025 Project Saturn Studios */

#ifndef PHP_SSD1306_H
#define PHP_SSD1306_H

extern zend_module_entry ssd1306_module_entry;
#define phpext_ssd1306_ptr &ssd1306_module_entry

#define PHP_SSD1306_VERSION "1.0.0"

#ifdef PHP_WIN32
#	define PHP_SSD1306_API __declspec(dllexport)
#elif defined(__GNUC__) && __GNUC__ >= 4
#	define PHP_SSD1306_API __attribute__ ((visibility("default")))
#else
#	define PHP_SSD1306_API
#endif

#ifdef ZTS
#include "TSRM.h"
#endif

#include <stdint.h>

/* SSD1306 class entry */
extern zend_class_entry *ssd1306_ce;

/* Include parent struct definition */
#include "../php-adafruit-gfx/php_adafruit_gfx.h"

/* SSD1306 C data structure - embeds parent GFX data like C++ inheritance 
   The parent struct MUST be the first member so pointers can be safely cast! */
typedef struct _ssd1306_object_data {
    /* Parent GFX data EMBEDDED as first member - enables safe casting */
    adafruit_gfx_object_data gfx;
    
    /* SSD1306-specific fields */
    char *i2c_device;     /* I2C device path (e.g., "/dev/i2c-1") */
    int i2c_fd;           /* I2C file descriptor (-1 if not open) */
    uint8_t i2c_addr;     /* I2C address (0x3C or 0x3D) */
    int8_t rst_pin;       /* Reset pin (-1 if not used) */
    uint32_t wire_clk;    /* I2C clock speed during transfers (default 400000 Hz) */
    uint32_t restore_clk; /* I2C clock speed after transfers (default 100000 Hz) */
    uint8_t vccstate;     /* VCC mode (set by begin()) */
    uint8_t contrast;     /* Contrast level (set by begin()) */
    uint8_t *buffer;      /* Display buffer (allocated by begin()) */
} ssd1306_object_data;

/* PHP object wrapper */
typedef struct _ssd1306_object {
    ssd1306_object_data *data;
    zend_object std;
} ssd1306_object;

/* Helper to fetch object from zend_object */
static inline ssd1306_object *ssd1306_fetch_object(zend_object *obj) {
    return (ssd1306_object *)((char *)obj - XtOffsetOf(ssd1306_object, std));
}

#define Z_SSD1306_P(zv) ssd1306_fetch_object(Z_OBJ_P(zv))

#endif	/* PHP_SSD1306_H */

