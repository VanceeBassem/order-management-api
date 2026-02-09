<?php
namespace App\Payments;
use App\Payments\Contracts\PaymentGateway;
use App\Payments\Gateways\CreditCardGateway;
use App\Payments\Gateways\PaypalGateway;

class PaymentGatewayFactory
{
    public static function make(string $method): PaymentGateway
    {
        return match ($method) {
            'credit_card' => new CreditCardGateway(),
            'paypal' => new PaypalGateway(),
            default => throw new \Exception('Unsupported payment method'),
        };
    }
}
