<?php
namespace App;

interface Payment
{
    public function pay(int $sum): string;
}

class CardPayment implements Payment
{
    public function pay(int $sum): string { return "💳 Paid $sum by card"; }
}

class Discount
{
    public function apply(int $sum): int { return $sum > 1000 ? (int) ($sum * 0.9) : $sum; }
}

class Checkout
{
    public function __construct(private Payment $payment, private Discount $discount) {}

    public function finish(int $sum): string
    {
        return $this->payment->pay($this->discount->apply($sum));
    }
}

$checkout = service(Checkout::class);
echo $checkout->finish(300), "\n";
echo $checkout->finish(2000), "\n";

echo 'The same object: ';
var_dump($checkout === service(Checkout::class));
