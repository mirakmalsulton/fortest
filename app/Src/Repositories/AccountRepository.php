<?php

namespace App\Src\Repositories;

use App\Src\Entities\User\Account;

class AccountRepository
{
    public function findOneById(int $id): ?Account
    {
        return Account::find($id);
    }

    public function findOneByUserId(int $id): ?Account
    {
        return Account::where('user_id', $id)->first();
    }

    public function findAndLockByUserId(int $userId): ?Account
    {
        return Account::where('user_id', $userId)
            ->lockForUpdate()
            ->first();
    }

    public function save(Account $account)
    {
        $account->save();
    }
}
