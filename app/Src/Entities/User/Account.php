<?php

namespace App\Src\Entities\User;

use App\Exceptions\InsufficientFundsException;
use App\Src\Common\Amount;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $balance
 */
class Account extends Model
{
    protected $table = 'accounts';

    public static function make(): self
    {
        $entity = new self();
        $entity->balance = 0;
        return $entity;
    }

    public function deposit(Amount $amount)
    {
        $this->balance += $amount->getValue();
    }

    public function withdraw(Amount $amount)
    {
        $this->balance -= $amount->getValue();

        if ($this->balance < 0) {
            throw new InsufficientFundsException('...');
        }
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
