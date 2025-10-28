<?php

namespace App\Src\Entities\Transaction;

use App\Src\Common\Amount;
use App\Src\Entities\User\Account;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $transfer_id
 * @property int $account_id
 * @property int $amount
 * @property string $entry_type
 */
class Transaction extends Model
{
    const TYPE_IN = 'transfer_in';
    const TYPE_OUT = 'transfer_out';

    protected $table = 'transactions';

    public static function createForOut(Account $account, Amount $amount): self
    {
        $entity = new self();
        $entity->account_id = $account->id;
        $entity->amount = $amount->getValue();
        $entity->entry_type = self::TYPE_OUT;
        return $entity;
    }

    public static function createForIn(Account $account, Amount $amount): self
    {
        $entity = new self();
        $entity->account_id = $account->id;
        $entity->amount = $amount->getValue();
        $entity->entry_type = self::TYPE_IN;
        return $entity;
    }
}
