<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\Payments\PaymentGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentCallbackController extends Controller
{
    public function stripeWebhook(Request $request, PaymentGatewayService $gateways): JsonResponse
    {
        $webhookSecret = (string) setting('payments.stripe_webhook_secret', '');
        $payload = $request->getContent();

        if (trim($webhookSecret) !== '') {
            $sigHeader = (string) $request->header('Stripe-Signature', '');
            if (! $this->verifyStripeSignature($payload, $sigHeader, $webhookSecret)) {
                return response()->json(['error' => 'Invalid Stripe signature'], 400);
            }
        }

        $event = json_decode($payload, true);
        if (($event['type'] ?? null) === 'checkout.session.completed') {
            $paymentId = $event['data']['object']['metadata']['payment_id'] ?? null;
            if ($paymentId && ($payment = Payment::find($paymentId)) && $payment->status !== 'completed') {
                $gateways->markPaymentCompleted($payment, ['stripe_event_id' => $event['id'] ?? null]);
            }
        }

        return response()->json(['received' => true]);
    }

    public function sslCommerzSuccess(Request $request, PaymentGatewayService $gateways): RedirectResponse
    {
        $tranId = (string) $request->input('tran_id', '');
        $payment = Payment::where('transaction_ref', $tranId)->where('gateway', 'sslcommerz')->first();

        if ($payment && $payment->status !== 'completed') {
            $gateways->markPaymentCompleted($payment, $request->only(['val_id', 'bank_tran_id', 'card_type', 'status']));
        }

        return redirect()->route('portal.dashboard')->with('status', 'SSLCommerz payment completed.');
    }

    public function sslCommerzFail(Request $request): RedirectResponse
    {
        $tranId = (string) $request->input('tran_id', '');
        Payment::where('transaction_ref', $tranId)->where('gateway', 'sslcommerz')->update(['status' => 'failed']);

        return redirect()->route('portal.dashboard')->with('status', 'Payment failed or declined.');
    }

    public function sslCommerzCancel(Request $request): RedirectResponse
    {
        return redirect()->route('portal.dashboard')->with('status', 'Payment was cancelled.');
    }

    public function sslCommerzIpn(Request $request, PaymentGatewayService $gateways): JsonResponse
    {
        $tranId = (string) $request->input('tran_id', '');
        $status = strtoupper((string) $request->input('status', ''));
        $payment = Payment::where('transaction_ref', $tranId)->where('gateway', 'sslcommerz')->first();

        if ($payment && in_array($status, ['VALID', 'VALIDATED'], true) && $payment->status !== 'completed') {
            $gateways->markPaymentCompleted($payment, $request->only(['val_id', 'bank_tran_id', 'status']));
        }

        return response()->json(['ok' => true]);
    }

    private function verifyStripeSignature(string $payload, string $sigHeader, string $secret): bool
    {
        $parts = [];
        foreach (explode(',', $sigHeader) as $item) {
            [$k, $v] = array_pad(explode('=', trim($item), 2), 2, '');
            $parts[$k] = $v;
        }

        if (empty($parts['t']) || empty($parts['v1'])) {
            return false;
        }

        $expected = hash_hmac('sha256', $parts['t'].'.'.$payload, $secret);

        return hash_equals($expected, $parts['v1']);
    }
}
