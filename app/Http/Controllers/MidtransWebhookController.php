<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    /**
     * Handle the incoming Midtrans notification webhook.
     */
    public function handle(Request $request, MidtransService $midtransService)
    {
        Log::info('Midtrans Webhook Received: ', $request->all());

        $orderId = $request->input('order_id');
        $statusCode = $request->input('status_code');
        $grossAmount = $request->input('gross_amount');
        $signatureKey = $request->input('signature_key');

        // 1. Verify Signature Key
        if (!$midtransService->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            Log::warning('Midtrans Webhook: Invalid Signature', [
                'order_id' => $orderId,
                'signature_received' => $signatureKey,
            ]);
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid signature key',
            ], 403);
        }

        // 2. Find Transaction
        $transaction = Transaction::where('order_id', $orderId)->first();

        if (!$transaction) {
            Log::warning('Midtrans Webhook: Transaction not found', ['order_id' => $orderId]);
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction not found',
            ], 404);
        }

        // 3. Prevent duplicate processing (idempotency)
        $midtransStatus = $request->input('transaction_status');
        $paymentType = $request->input('payment_type');
        
        Log::info("Webhook status: {$midtransStatus} for transaction: {$orderId}");

        if ($transaction->isPending()) {
            $mappedStatus = $midtransStatus;
            if ($midtransStatus === 'capture') {
                $mappedStatus = Transaction::STATUS_SETTLEMENT;
            }

            // Update transaction status
            $transaction->update([
                'status' => $mappedStatus,
                'payment_type' => $paymentType ?: $transaction->payment_type,
            ]);

            // If transaction becomes successful, decrement stock
            if ($transaction->isSuccess()) {
                $book = $transaction->book;
                if ($book->stock > 0) {
                    $book->decrement('stock');
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Webhook processed successfully',
        ]);
    }
}
