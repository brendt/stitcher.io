<?php

declare(strict_types=1);

namespace App\Multitrack\Legal;

use App\Multitrack\MultitrackConfig;
use Tempest\Router\Get;
use Tempest\View\View;

use function Tempest\View\view;

final readonly class LegalController
{
    public const int REFUND_DAYS = 30;

    private const string UPDATED = 'December 8, 2026';

    public function __construct(
        private MultitrackConfig $config,
    ) {}

    #[Get('/multitrack/terms')]
    public function terms(): View
    {
        return $this->render('terms.view.php');
    }

    #[Get('/multitrack/privacy')]
    public function privacy(): View
    {
        return $this->render('privacy.view.php');
    }

    #[Get('/multitrack/refunds')]
    public function refunds(): View
    {
        return $this->render('refunds.view.php');
    }

    private function render(string $view): View
    {
        return view(
            __DIR__ . '/' . $view,
            supportEmail: $this->config->supportEmail,
            refundDays: self::REFUND_DAYS,
            updated: self::UPDATED,
        );
    }
}
