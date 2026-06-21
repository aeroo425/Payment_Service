<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\CreateTransactionRequest;
use App\Http\Requests\Payment\ConfirmPaymentRequest;
use App\Http\Requests\Payment\CancelTransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TransactionController extends Controller
{
    public function __construct(private TransactionService $transactionService) {}

    // ─── POST /api/transactions ───────────────────────────────────────────────
    // Buat transaksi baru — dipanggil cart-service saat checkout
    public function store(CreateTransactionRequest $request): JsonResponse
    {
        $transaction = $this->transactionService->create($request->validated());

        return $this->success(
            new TransactionResource($transaction),
            'Transaksi berhasil dibuat',
            201
        );
    }

    // ─── GET /api/transactions ─────────────────────────────────────────────────
    public function index(Request $request): JsonResponse
    {
        $paginator = $this->transactionService->list($request->only([
            'status', 'payment_method', 'from', 'to', 'search', 'limit',
        ]));

        return response()->json([
            'success'    => true,
            'message'    => 'List transaksi berhasil diambil',
            'data'       => TransactionResource::collection($paginator),
            'pagination' => [
                'page'        => $paginator->currentPage(),
                'limit'       => $paginator->perPage(),
                'total'       => $paginator->total(),
                'total_pages' => $paginator->lastPage(),
            ],
        ]);
    }

    // ─── GET /api/transactions/{id} ────────────────────────────────────────────
    public function show(int $id): JsonResponse
    {
        $transaction = $this->transactionService->findById($id);
        return $this->success(new TransactionResource($transaction));
    }

    // ─── GET /api/transactions/code/{code} ─────────────────────────────────────
    public function showByCode(string $code): JsonResponse
    {
        $transaction = $this->transactionService->findByCode($code);
        return $this->success(new TransactionResource($transaction));
    }

    // ─── PATCH /api/transactions/{id}/confirm ──────────────────────────────────
    // Konfirmasi pembayaran TRANSFER yang masih pending
    public function confirm(ConfirmPaymentRequest $request, int $id): JsonResponse
    {
        $transaction = $this->transactionService->confirm($id, $request->validated());
        return $this->success(new TransactionResource($transaction), 'Pembayaran berhasil dikonfirmasi');
    }

    // ─── PATCH /api/transactions/{id}/cancel ───────────────────────────────────
    public function cancel(CancelTransactionRequest $request, int $id): JsonResponse
    {
        $transaction = $this->transactionService->cancel($id, $request->validated());
        return $this->success(new TransactionResource($transaction), 'Transaksi berhasil dibatalkan');
    }

    // ─── HELPER ───────────────────────────────────────────────────────────────
    private function success($data, string $message = 'Success', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $status);
    }
}
