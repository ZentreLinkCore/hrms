<?php

namespace App\Traits;

trait CastNumericStrings
{
    /**
     * Keys that represent formatted identifiers or codes and must NEVER be cast to numeric.
     *
     * @var array<int, string>
     */
    protected array $uncastedNumericKeys = [
        'empid',
        'cnumber',
        'pnumber',
        'mobile',
        'phone',
        'tin',
        'sss',
        'philhealth',
        'pagibig',
        'zipcode',
        'addr_code',
        'per_code',
        'postal',
        'account_no',
        'bank_account',
    ];

    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);

        if ($value === null || !is_numeric($value)) {
            return $value;
        }

        // Never cast explicit string identifiers / codes
        if (in_array(strtolower($key), $this->uncastedNumericKeys, true)) {
            return (string) $value;
        }

        // If it is a string with leading zeros (e.g. '00355', '0123'), preserve it as string
        if (is_string($value) && strlen($value) > 1 && $value[0] === '0' && $value[1] !== '.') {
            return $value;
        }

        // Convert to float if it has a decimal point
        if (strpos((string) $value, '.') !== false) {
            return (float) $value;
        }

        // Only convert to integer if the round-trip string matches exactly (preserves signs & avoids zero-loss)
        if ((string)(int) $value === (string) $value) {
            return (int) $value;
        }

        return $value;
    }
}

