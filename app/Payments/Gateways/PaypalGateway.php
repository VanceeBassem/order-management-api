<?php
namespace App\Payments\Gateways;
use App\Payments\Contracts\PaymentGateway;
use App\Models\Order;

class PaypalGateway implements PaymentGateway
{
    public function process(Order $order): bool
    {
        return rand(0, 1) === 1;
    }
}
