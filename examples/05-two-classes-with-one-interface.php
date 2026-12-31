<?php

use Symfony\Component\DependencyInjection\Attribute\{AsAlias, Target};

#[AsAlias(Payment::class)]          // the main one
class CardPayment implements Payment { }

class CashPayment implements Payment { }
