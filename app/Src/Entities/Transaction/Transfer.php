<?php

namespace App\Src\Entities\Transaction;

use App\Src\Common\Amount;
use App\Src\Entities\User\Account;
use DomainException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $sender_id
 * @property int $recipient_id
 * @property int $amount
 * @property string $type
 * @property string $comment
 */
class Transfer extends Model
{
    use SoftDeletes;

    const TYPE_DEPOSIT = 'deposit';
    const TYPE_WITHDRAW = 'withdraw';
    const TYPE_P2P = 'p2p';

    protected $table = 'transfers';

    public static function createForDeposit(Account $sender, Account $recipient, Amount $amount, Comment $comment): self
    {
        $entity = new self();
        $entity->sender_id = $sender->id;
        $entity->recipient_id = $recipient->id;
        $entity->amount = $amount->getValue();
        $entity->type = self::TYPE_DEPOSIT;
        $entity->comment = $comment->getValue();
        return $entity;
    }

    public static function createForWithdraw(Account $sender, Account $recipient, Amount $amount, Comment $comment): self
    {
        $entity = new self();
        $entity->sender_id = $sender->id;
        $entity->recipient_id = $recipient->id;
        $entity->amount = $amount->getValue();
        $entity->type = self::TYPE_WITHDRAW;
        $entity->comment = $comment->getValue();
        return $entity;
    }

    public static function createForP2P(Account $sender, Account $recipient, Amount $amount, Comment $comment): self
    {
        if ($sender->id === $recipient->id) {
            throw new DomainException('Sender and recipient cannot be the same user.');
        }

        $entity = new self();
        $entity->sender_id = $sender->id;
        $entity->recipient_id = $recipient->id;
        $entity->amount = $amount->getValue();
        $entity->type = self::TYPE_P2P;
        $entity->comment = $comment->getValue();
        return $entity;
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'sender_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'recipient_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
