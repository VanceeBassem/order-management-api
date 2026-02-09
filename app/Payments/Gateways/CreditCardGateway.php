<?php
namespace App\Payments\Gateways;
use App\Payments\Contracts\PaymentGateway;
use App\Models\Order;

class CreditCardGateway implements PaymentGateway
{
    public function process(Order $order): bool
    {
        return true;
    }
}
