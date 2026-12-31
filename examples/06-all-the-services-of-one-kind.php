<?php

use Symfony\Component\DependencyInjection\Attribute\{AutoconfigureTag, AutowireIterator};

#[AutoconfigureTag]
interface Report { public function name(): string; }

final class ReportPage
{
    /** @param iterable<Report> $reports */
    public function __construct(#[AutowireIterator(Report::class)] private iterable $reports) {}
}
