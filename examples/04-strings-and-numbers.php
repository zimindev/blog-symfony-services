<?php

use Symfony\Component\DependencyInjection\Attribute\Autowire;

final class Uploader
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/var/uploads')]
        private string $folder,
        #[Autowire(env: 'BANK_KEY')]
        private string $key,
    ) {}
}
