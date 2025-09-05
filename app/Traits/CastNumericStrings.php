<?php

namespace App\Traits;

trait CastNumericStrings
{
    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);

        if (is_numeric($value)) {
            // Convert to float if it has a decimal point
            if (strpos($value, '.') !== false) {
                return (float) $value;
            }
            // Otherwise, convert to integer
            return (int) $value;
        }

        return $value;
    }
}
