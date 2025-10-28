<?php

namespace Tests\Unit;

use App\Src\Common\Amount;
use PHPUnit\Framework\TestCase;

class AmountTest extends TestCase
{
    public function test_amount_throws_exception_when_negative()
    {
        $this->expectException(\InvalidArgumentException::class);

        new Amount(-100);
    }

    public function test_amount_throws_exception_when_zero()
    {
        $this->expectException(\InvalidArgumentException::class);

        new Amount(0);
    }

    public function test_amount_accepts_positive_value()
    {
        $amount = new Amount(150);

        $this->assertSame(150, $amount->getValue());
    }
}
