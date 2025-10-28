<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientFundsException;
use App\Exceptions\UserNotFoundException;
use App\Src\Services\AccountService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class WithdrawController
{
    public function __construct(private AccountService $accountService)
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'comment' => ['nullable', 'string', 'max:50'],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $userId = $data['user_id'];
        $amount = $data['amount'];
        $comment = $data['comment'];

        try {
            $this->accountService->processWithdraw($userId, $amount, $comment ?? null);
            return response()->json(['status' => 'ok', 'message' => 'Средства успешно списаны',]);
        } catch (UserNotFoundException) {
            return response()->json(['status' => 'error', 'message' => 'Пользователь не найден'], 404);
        } catch (InsufficientFundsException) {
            return response()->json(['status' => 'error', 'message' => 'Недостаточно средств'], 409);
        } catch (DomainException $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 409);
        } catch (Throwable) {
            return response()->json(['status' => 'error', 'message' => 'Внутренняя ошибка сервера',], 500);
        }
    }
}
