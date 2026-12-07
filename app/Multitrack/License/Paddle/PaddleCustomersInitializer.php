<?php

declare(strict_types=1);

namespace App\Multitrack\License\Paddle;

use Tempest\Container\Container;
use Tempest\Container\Initializer;
use Tempest\Container\Singleton;

final readonly class PaddleCustomersInitializer implements Initializer
{
    #[Singleton]
    public function initialize(Container $container): PaddleCustomers
    {
        return $container->get(PaddleApiCustomers::class);
    }
}
