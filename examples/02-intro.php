<?php

#[Route('/pay', methods: ['POST'])]
public function pay(Checkout $checkout): Response
{
    return new Response($checkout->finish(300));
}
