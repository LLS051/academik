<?php

namespace App\Enums;

/**
 * Typefaces available for the texts of the login cover. The value is the
 * font family name, which must also be registered in vite.config.ts.
 */
enum LoginFont: string
{
    case Newsreader = 'Newsreader';
    case PlayfairDisplay = 'Playfair Display';
    case Lora = 'Lora';
    case Manrope = 'Manrope';
    case InstrumentSans = 'Instrument Sans';
}
