<?php

namespace App\Traits;

use App\Models\Payments;
use App\Models\StripeTransaction;
use App\Traits\UserTrait;
use App\Traits\ServiceTrait;
use App\Models\TherapyBooking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

trait PaymentTrait
{ 
    use UserTrait, ServiceTrait;

    /**
     * Insert or update payment record
     */
    protected function insertUpdatePayment($bookingid, $newinfo = [], $type = "all")
    {
        $booking = TherapyBooking::find($bookingid);
        if (!$booking || $booking->status != 'confirmed') {
            return null;
        }

        $userdata = $this->getUserDetail($booking->customer_id);
        if (!$userdata) {
            return null;
        }

        $price = round((float)($booking->price ?? 0), 2);

        if ($type == "all") {
            $paymentdata = Payments::updateOrCreate(
                ['booking_id' => $bookingid],
                [
                    'name'           => $newinfo['name'] ?? $userdata['full_name'],
                    'email'          => $newinfo['email'] ?? $userdata['email'],
                    'phone'          => $newinfo['phone'] ?? $userdata['phone_number'],
                    'amount'         => $price,
                    'currency'       => $newinfo['currency'] ?? 'INR',
                    'notes'          => $newinfo['notes'] ?? '',
                    'order_id'       => $newinfo['order_id'] ?? '',
                    'receipt'        => $newinfo['receipt'] ?? '',
                    'method'         => $newinfo['method'] ?? 'stripe',
                    'vpa'            => $newinfo['vpa'] ?? '',
                    'user_id'        => $userdata['id'],
                    'status'         => $newinfo['status'] ?? 'requested',
                    'transaction_id' => $newinfo['transaction_id'] ?? null,
                ]
            );
        } elseif ($type == "pi") {
            $paymentdata = Payments::updateOrCreate(
                ['booking_id' => $bookingid],
                [
                    'signature'      => $newinfo['signature'] ?? '',
                    'payment_id'     => $newinfo['payment_id'] ?? '',
                    'transaction_id' => $newinfo['transaction_id'] ?? null,
                    'method'         => $newinfo['method'] ?? 'stripe',
                    'vpa'            => $newinfo['vpa'] ?? '',
                    'status'         => $newinfo['status'] ?? 'pending'
                ]
            );
        } else {
            $paymentdata = Payments::updateOrCreate(
                ['booking_id' => $bookingid],
                [
                    'status' => $newinfo['status'] ?? 'failed'
                ]
            );
        }

        return $paymentdata;
    }

    /**
     * Save Stripe response to database
     */
    protected function saveStripeResponse($bookingId, $paymentIntent, $type = 'payment_intent')
    {
        try {
            $stripeTransaction = StripeTransaction::create([
                'booking_id'          => $bookingId,
                'stripe_id'           => $paymentIntent->id ?? null,
                'type'                => $type,
                'amount'              => isset($paymentIntent->amount) ? $paymentIntent->amount / 100 : 0,
                'currency'            => $paymentIntent->currency ?? 'inr',
                'status'              => $paymentIntent->status ?? 'unknown',
                'client_secret'       => $paymentIntent->client_secret ?? null,
                'payment_method'      => $paymentIntent->payment_method ?? null,
                'payment_method_types'=> json_encode($paymentIntent->payment_method_types ?? []),
                'metadata'            => json_encode($paymentIntent->metadata ?? []),
                'raw_response'        => json_encode($paymentIntent->toArray()),
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);

            return $stripeTransaction;

        } catch (\Exception $e) {
            Log::error('Failed to save Stripe response', [
                'error'      => $e->getMessage(),
                'booking_id' => $bookingId
            ]);
            return null;
        }
    }

    /**
     * Update Stripe transaction after verification
     */
    protected function updateStripeTransaction($stripeId, $paymentIntent)
    {
        try {
            $transaction = StripeTransaction::where('stripe_id', $stripeId)->first();
            
            if ($transaction) {
                $transaction->update([
                    'status'              => $paymentIntent->status ?? $transaction->status,
                    'payment_method'      => $paymentIntent->payment_method ?? $transaction->payment_method,
                    'charge_id'           => $paymentIntent->latest_charge ?? null,
                    'receipt_url'         => $this->getReceiptUrl($paymentIntent),
                    'raw_response'        => json_encode($paymentIntent->toArray()),
                    'verified_at'         => now(),
                    'updated_at'          => now(),
                ]);
            }

            return $transaction;

        } catch (\Exception $e) {
            Log::error('Failed to update Stripe transaction', [
                'error'     => $e->getMessage(),
                'stripe_id' => $stripeId
            ]);
            return null;
        }
    }

    /**
     * Get receipt URL from charge
     */
    private function getReceiptUrl($paymentIntent)
    {
        try {
            if (isset($paymentIntent->latest_charge) && $paymentIntent->latest_charge) {
                $charge = \Stripe\Charge::retrieve($paymentIntent->latest_charge);
                return $charge->receipt_url ?? null;
            }
        } catch (\Exception $e) {
            Log::error('Failed to get receipt URL', ['error' => $e->getMessage()]);
        }
        return null;
    }

    /**
     * Get payment info before booking
     */
    protected function getPaymentInfoBeforeBook($service_id, $customer_id)
    {
        $cur_india = env('CURRENCY_IN', 'INR');
        $cur_outside_india = env('CURRENCY_OUTSIDE_IN', 'USD');

        $service = $this->getService($service_id);
        $userdata = $this->getUserDetail($customer_id);
        $currency = $service->currency ?? $cur_india;
        $price = $service->price ?? 0;

        return [
            'currency' => $currency,
            'price'    => $price
        ];
    }
}