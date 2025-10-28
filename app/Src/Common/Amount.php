<?php

namespace App\Src\Common;

use Webmozart\Assert\Assert;

class Amount
{
    public function __construct(private int $value)
    {
        Assert::greaterThan($value, 0);
    }

    public function getValue(): int
    {
        return $this->value;
    }
}
