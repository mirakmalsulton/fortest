<?php

namespace Tests\Unit;

use App\Exceptions\InsufficientFundsException;
use App\Src\Common\Amount;
use App\Src\Entities\User\Account;
use PHPUnit\Framework\TestCase;

class AccountTest extends TestCase
{
    public function test_deposit_increases_balance()
    {
        $account = Account::make();
        $account->deposit(new Amount(500));

        $this->assertEquals(500, $account->balance);
    }

    public function test_withdraw_decreases_balance()
    {
        $account = Account::make();
        $account->deposit(new Amount(500));
        $account->withdraw(new Amount(200));

        $this->assertEquals(300, $account->balance);
    }

    public function test_withdraw_throws_exception_when_insufficient_funds()
    {
        $account = Account::make();
        $account->deposit(new Amount(100));

        $this->expectException(InsufficientFundsException::class);

        $account->withdraw(new Amount(200));
    }
}
