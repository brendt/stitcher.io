<?php

namespace Tests\Multitrack;

use App\Multitrack\License\Paddle\PaddleCustomers;
use RuntimeException;

final class FakePaddleCustomers implements PaddleCustomers
{
    public int $calls = 0;

    public bool $fail = false;

    public function emailFor(string $customerId): string
    {
        $this->calls++;

        if ($this->fail) {
            throw new RuntimeException('Paddle is down');
        }

        return "{$customerId}@example.com";
    }
}
