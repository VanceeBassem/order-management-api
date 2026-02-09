<?php
namespace App\Payments\Contracts;
use App\Models\Order;

interface PaymentGateway
{
    public function process(Order $order): bool;
}
