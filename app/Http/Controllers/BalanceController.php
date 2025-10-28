<?php

namespace App\Http\Controllers;

use App\Src\Repositories\AccountRepository;
use Illuminate\Http\JsonResponse;

class BalanceController
{
    public function __construct(private AccountRepository $accountRepository)
    {
    }

    public function __invoke(int $user_id): JsonResponse
    {
        if (!$account = $this->accountRepository->findOneByUserId($user_id)) {
            return response()->json(['status' => 'error', 'message' => 'User not found'], 404);
        }

        return response()->json(['status' => 'ok', 'data' => [
            'user_id' => $user_id,
            'balance' => $account->balance
        ]]);
    }
}
