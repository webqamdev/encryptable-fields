<?php

namespace Webqamdev\EncryptableFields\Rules\Traits;

use Illuminate\Support\Str;

trait Hashed
{
    /**
     * Create a new rule instance.
     *
     * @param  string  $table
     * @param  string  $column
     */
    public function __construct($table, $column = 'NULL', bool $addHashSuffixIfNeeded = true)
    {
        if (! Str::endsWith($column, '_hash')) {
            $column .= '_hash';
        }

        parent::__construct($table, $column);
    }

    /**
     * Convert the rule to a validation string.
     *
     * @return string
     */
    public function __toString()
    {
        return parent::__toString().',is_hashed,1';
    }

    /**
     * Get the query conditions used by the presence verifier.
     *
     * Since Laravel 13.43, the validator reads the conditions from the rule object
     * instead of parsing its string form, which drops the `is_hashed` flag appended by __toString().
     */
    public function queryConditions(): array
    {
        return [...parent::queryConditions(), 'is_hashed' => 1];
    }
}
