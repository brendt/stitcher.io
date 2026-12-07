<?php

declare(strict_types=1);

namespace App\Multitrack\License\Paddle;

interface PaddleCustomers
{
    /** Returns the customer's email address. Throws when Paddle can't be reached: the webhook then fails and Paddle retries it. */
    public function emailFor(string $customerId): string;
}
