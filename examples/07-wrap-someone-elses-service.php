<?php

#[AsDecorator(Payment::class)]
class LoggedPayment implements Payment
{
    public function __construct(private Payment $inner, private LoggerInterface $logger) {}

    public function pay(int $sum): string
    {
        $this->logger->info('Payment', ['sum' => $sum]);

        return $this->inner->pay($sum);
    }
}
