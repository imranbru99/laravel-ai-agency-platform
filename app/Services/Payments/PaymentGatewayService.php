<?php

namespace App\Services\Payments;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class PaymentGatewayService
{
    public function recordManualPayment(Invoice $invoice, float $amount, string $reference, ?string $proofPath = null): Payment
    {
        return Payment::create([
            'invoice_id' => $invoice->id,
            'client_user_id' => $invoice->client_user_id,
            'gateway' => 'manual',
            'transaction_ref' => $reference,
            'amount' => $amount,
            'currency' => $invoice->currency,
            'status' => 'pending',
            'proof_path' => $proofPath,
        ]);
    }

    public function createStripeCheckoutUrl(Invoice $invoice, string $successUrl, string $cancelUrl): string
    {
        $secret = (string) setting('payments.stripe_secret_key', '');
        if (! (bool) setting('payments.stripe_enabled', false) || trim($secret) === '') {
            throw new RuntimeException('Stripe is not enabled or missing secret key in Admin > Platform Settings > Payments.');
        }

        $balance = $invoice->balanceDue();
        if ($balance <= 0) {
            throw new RuntimeException('This invoice has no remaining balance.');
        }

        $payment = Payment::create([
            'invoice_id' => $invoice->id,
            'client_user_id' => $invoice->client_user_id,
            'gateway' => 'stripe',
            'transaction_ref' => 'STR-'.strtoupper(Str::random(10)),
            'amount' => $balance,
            'currency' => $invoice->currency,
            'status' => 'pending',
        ]);

        $response = Http::withBasicAuth($secret, '')
            ->asForm()
            ->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'payment',
                'success_url' => $successUrl,
                'cancel_url' => $cancelUrl,
                'client_reference_id' => (string) $payment->id,
                'line_items[0][price_data][currency]' => strtolower($invoice->currency),
                'line_items[0][price_data][unit_amount]' => (int) round($balance * 100),
                'line_items[0][price_data][product_data][name]' => "Invoice {$invoice->invoice_number}",
                'line_items[0][quantity]' => 1,
                'metadata[payment_id]' => (string) $payment->id,
                'metadata[invoice_id]' => (string) $invoice->id,
            ]);

        if (! $response->successful() || ! $response->json('url')) {
            $payment->update(['status' => 'failed', 'gateway_payload' => $response->json()]);
            throw new RuntimeException('Unable to initialize Stripe Checkout session.');
        }

        $payment->update([
            'transaction_ref' => $response->json('id'),
            'gateway_payload' => ['checkout_session_id' => $response->json('id')],
        ]);

        return (string) $response->json('url');
    }

    public function createSslCommerzUrl(Invoice $invoice, string $successUrl, string $failUrl, string $cancelUrl, string $ipnUrl): string
    {
        $storeId = (string) setting('payments.sslcommerz_store_id', '');
        $storePassword = (string) setting('payments.sslcommerz_store_password', '');

        if (! (bool) setting('payments.sslcommerz_enabled', false) || trim($storeId) === '' || trim($storePassword) === '') {
            throw new RuntimeException('SSLCommerz is not enabled or missing Store ID / Password in Admin > Platform Settings > Payments.');
        }

        $balance = $invoice->balanceDue();
        if ($balance <= 0) {
            throw new RuntimeException('This invoice has no remaining balance.');
        }

        $tranId = 'SSL-'.now()->format('YmdHis').'-'.strtoupper(Str::random(5));

        $payment = Payment::create([
            'invoice_id' => $invoice->id,
            'client_user_id' => $invoice->client_user_id,
            'gateway' => 'sslcommerz',
            'transaction_ref' => $tranId,
            'amount' => $balance,
            'currency' => $invoice->currency,
            'status' => 'pending',
        ]);

        $endpoint = (bool) setting('payments.sslcommerz_sandbox', true)
            ? 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php'
            : 'https://securepay.sslcommerz.com/gwprocess/v4/api.php';

        $response = Http::asForm()->post($endpoint, [
            'store_id' => $storeId,
            'store_passwd' => $storePassword,
            'total_amount' => $balance,
            'currency' => strtoupper($invoice->currency),
            'tran_id' => $tranId,
            'success_url' => $successUrl,
            'fail_url' => $failUrl,
            'cancel_url' => $cancelUrl,
            'ipn_url' => $ipnUrl,
            'cus_name' => $invoice->client->name,
            'cus_email' => $invoice->client->email,
            'cus_phone' => $invoice->client->phone ?: '01700000000',
            'cus_add1' => 'Dhaka',
            'cus_city' => 'Dhaka',
            'cus_country' => 'Bangladesh',
            'shipping_method' => 'NO',
            'product_name' => "Invoice {$invoice->invoice_number}",
            'product_category' => 'AI Services',
            'product_profile' => 'non-physical-goods',
        ]);

        $gatewayUrl = $response->json('GatewayPageURL');
        if (! $response->successful() || ! $gatewayUrl) {
            $payment->update(['status' => 'failed', 'gateway_payload' => $response->json()]);
            throw new RuntimeException('Unable to initialize SSLCommerz payment session.');
        }

        return (string) $gatewayUrl;
    }

    public function markPaymentCompleted(Payment $payment, array $payload = []): void
    {
        $payment->update([
            'status' => 'completed',
            'paid_at' => now(),
            'gateway_payload' => array_merge($payment->gateway_payload ?? [], $payload),
        ]);

        $payment->invoice->recalculatePaymentStatus();
    }
}
