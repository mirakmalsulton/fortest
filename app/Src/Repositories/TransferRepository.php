<?php

namespace App\Src\Repositories;

use App\Src\Entities\Transaction\Transfer;
use App\Src\Entities\User\Account;

class TransferRepository
{
    public function findOneById(int $id): ?Account
    {
        return Account::find($id);
    }

    public function save(Transfer $transfer)
    {
        $transfer->save();
    }
}
