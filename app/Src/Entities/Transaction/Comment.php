<?php

namespace App\Src\Entities\Transaction;

use Webmozart\Assert\Assert;

class Comment
{
    public function __construct(private ?string $value)
    {
        if ($value !== null) {
            Assert::lengthBetween($value, 1, 50);
        }
    }

    public function getValue(): ?string
    {
        return $this->value;
    }
}
