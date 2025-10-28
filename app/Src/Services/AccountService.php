<?php

namespace App\Src\Services;

use App\Exceptions\InsufficientFundsException;
use App\Exceptions\UserNotFoundException;
use App\Src\Common\Amount;
use App\Src\Entities\Transaction\Comment;
use App\Src\Entities\Transaction\Transaction;
use App\Src\Entities\Transaction\Transfer;
use App\Src\Repositories\AccountRepository;
use App\Src\Repositories\TransferRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Log\Logger;
use Throwable;

class AccountService
{
    public function __construct(
        private int $systemAccountId,
        private AccountRepository $accountRepository,
        private TransferRepository $transferRepository,
        private Logger $logger
    )
    {
    }

    /**
     * @throws Throwable
     * @throws UserNotFoundException
     */
    public function processDeposit(int $userId, float $amount, ?string $comment): Transfer
    {
        $amount = new Amount($amount);
        $comment = new Comment($comment);

        if (!$systemAccount = $this->accountRepository->findOneById($this->systemAccountId)) {
            throw new Exception('System account not found');
        }

        if (!$this->accountRepository->findOneByUserId($userId)) {
            throw new UserNotFoundException('User account not found');
        }

        DB::beginTransaction();

        try {
            if (!$userAccount = $this->accountRepository->findAndLockByUserId($userId)) {
                throw new UserNotFoundException('User account not found');
            }

            $transfer = Transfer::createForDeposit($systemAccount, $userAccount, $amount, $comment);
            $this->transferRepository->save($transfer);

            $transfer->transactions()->saveMany([
                Transaction::createForOut($systemAccount, $amount),
                Transaction::createForIn($userAccount, $amount)
            ]);

            $userAccount->deposit($amount);
            $this->accountRepository->save($userAccount);

            DB::commit();

            return $transfer;

        } catch (Throwable $e) {
            DB::rollBack();

            $this->logger->error($e->getMessage(), ['user_id' => $userId, 'amount' => $amount]);

            throw $e;
        }
    }

    /**
     * @throws Throwable
     * @throws UserNotFoundException
     */
    public function processWithdraw(int $userId, float $amount, ?string $comment): Transfer
    {
        $amount = new Amount($amount);
        $comment = new Comment($comment);

        if (!$systemAccount = $this->accountRepository->findOneById($this->systemAccountId)) {
            throw new Exception('System account not found');
        }

        if (!$this->accountRepository->findOneByUserId($userId)) {
            throw new UserNotFoundException('User account not found');
        }

        DB::beginTransaction();

        try {
            if (!$userAccount = $this->accountRepository->findAndLockByUserId($userId)) {
                throw new UserNotFoundException('User account not found');
            }

            $transfer = Transfer::createForWithdraw($userAccount, $systemAccount, $amount, $comment);
            $this->transferRepository->save($transfer);

            $transfer->transactions()->saveMany([
                Transaction::createForOut($userAccount, $amount),
                Transaction::createForIn($systemAccount, $amount)
            ]);

            $userAccount->withdraw($amount);
            $this->accountRepository->save($userAccount);

            DB::commit();

            return $transfer;

        } catch (Throwable $e) {
            DB::rollBack();

            $this->logger->error($e->getMessage(), ['user_id' => $userId, 'amount' => $amount]);

            throw $e;
        }
    }

    /**
     * @throws Throwable
     * @throws UserNotFoundException
     * @throws InsufficientFundsException
     */
    public function processP2P(int $fromUserId, int $toUserId, float $amount, ?string $comment): Transfer
    {
        $amount = new Amount($amount);
        $comment = new Comment($comment);

        if (!$this->accountRepository->findOneByUserId($fromUserId)) {
            throw new UserNotFoundException('User account not found');
        }

        if (!$this->accountRepository->findOneByUserId($toUserId)) {
            throw new UserNotFoundException('User account not found');
        }

        DB::beginTransaction();

        try {
            if (!$fromAccount = $this->accountRepository->findAndLockByUserId($fromUserId)) {
                throw new UserNotFoundException('User account not found');
            }

            if (!$toAccount = $this->accountRepository->findAndLockByUserId($toUserId)) {
                throw new UserNotFoundException('User account not found');
            }

            $transfer = Transfer::createForP2P($fromAccount, $toAccount, $amount, $comment);
            $this->transferRepository->save($transfer);

            $transfer->transactions()->saveMany([
                Transaction::createForOut($fromAccount, $amount),
                Transaction::createForIn($toAccount, $amount)
            ]);

            $fromAccount->withdraw($amount);
            $this->accountRepository->save($fromAccount);

            $toAccount->deposit($amount);
            $this->accountRepository->save($toAccount);

            DB::commit();

            return $transfer;

        } catch (Throwable $e) {
            DB::rollBack();

            $this->logger->error($e->getMessage(), [
                'from_user_id' => $fromUserId,
                'to_user_id' => $toUserId,
                'amount' => $amount
            ]);

            throw $e;
        }
    }
}
