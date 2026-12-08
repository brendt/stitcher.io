<?php

declare(strict_types=1);

namespace App\Multitrack\License\Commands;

use App\Multitrack\License\Paddle\PaddleWebhookController;
use App\Multitrack\License\Signing\TokenSigner;
use App\Multitrack\MultitrackConfig;
use Tempest\Console\ConsoleCommand;
use Tempest\Console\HasConsole;
use Tempest\Core\Environment;

use function Tempest\Router\uri;

final class MultitrackStatusCommand
{
    use HasConsole;

    public function __construct(
        private readonly MultitrackConfig $config,
        private readonly TokenSigner $signer,
        private readonly Environment $environment,
    ) {}

    #[ConsoleCommand(name: 'multitrack:status', description: 'Show the license server configuration as this server sees it, without secrets')]
    public function __invoke(): void
    {
        $prices = [];

        foreach ($this->config->paddlePrices as $priceId => $majors) {
            $prices[] = sprintf('%s → [%s]', $priceId, implode(', ', $majors));
        }

        $this->writeln('Environment:        ' . $this->environment->value);
        $this->writeln('Signing kid:        ' . $this->signer->kid);
        $this->writeln('Signing public key: ' . $this->signer->publicKey);
        $this->writeln('Paddle environment: ' . $this->config->paddleEnvironment);
        $this->writeln('Paddle prices:      ' . ($prices === [] ? '(none: purchases will be ignored)' : implode(', ', $prices)));
        $this->writeln('Checkout price:     ' . ($this->config->checkoutPriceId ?? '(not set: no Buy button)'));
        $this->writeln('API key:            ' . $this->isSet($this->config->paddleApiKey));
        $this->writeln('Client token:       ' . $this->isSet($this->config->paddleClientToken));
        $this->writeln('Webhook secret:     ' . $this->isSet($this->config->paddleWebhookSecret));
        $this->writeln('Webhook URL:        ' . uri(PaddleWebhookController::PATH));
    }

    private function isSet(?string $value): string
    {
        return $value === null || $value === '' ? 'not set' : 'set';
    }
}
