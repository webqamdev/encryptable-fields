<?php

namespace Webqamdev\EncryptableFields\Rules\Traits;

use Webqamdev\EncryptableFields\Support\DB;

trait Encrypted
{
    public function __construct($table, $column = 'NULL')
    {
        parent::__construct($table, $column);

        $this->column = sprintf('"%s"', DB::getClause($column));
    }

    /**
     * Convert the rule to a validation string.
     *
     * @return string
     */
    public function __toString()
    {
        return parent::__toString().',is_encrypted,1';
    }

    /**
     * Get the query conditions used by the presence verifier.
     *
     * Since Laravel 13.43, the validator reads the conditions from the rule object
     * instead of parsing its string form, which drops the `is_encrypted` flag appended by __toString().
     */
    public function queryConditions(): array
    {
        return [...parent::queryConditions(), 'is_encrypted' => 1];
    }
}
