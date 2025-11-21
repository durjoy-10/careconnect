<?php
require_once 'vendor/autoload.php';

class StripePayment {
    private $stripe;
    private $secretKey;
    
    public function __construct() {
        $this->secretKey = 'sk_test_your_stripe_secret_key'; // Replace with your Stripe key
        $this->stripe = new \Stripe\StripeClient($this->secretKey);
    }
    
    public function createPaymentIntent($amount, $currency = 'usd', $metadata = []) {
        try {
            $paymentIntent = $this->stripe->paymentIntents->create([
                'amount' => $amount * 100, // Convert to cents
                'currency' => $currency,
                'metadata' => $metadata
            ]);
            
            return [
                'success' => true,
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    public function confirmPayment($paymentIntentId) {
        try {
            $paymentIntent = $this->stripe->paymentIntents->retrieve($paymentIntentId);
            return $paymentIntent->status === 'succeeded';
        } catch (Exception $e) {
            return false;
        }
    }
}
?>