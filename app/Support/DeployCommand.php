<?php

declare(strict_types=1);

namespace App\Support;

use Tempest\Console\ConsoleCommand;
use Tempest\Console\HasConsole;

final readonly class DeployCommand
{
    use HasConsole;

    #[ConsoleCommand('deploy')]
    public function __invoke(bool $backend = false, bool $staging = false): void
    {
        $this->info('Starting deploy');

        $folder = $staging ? 'staging.stitcher.io' : 'stitcher.io';
        $branch = $staging ? 'staging' : 'main';

        $this->info('Pulling changes');
        passthru("ssh forge@stitcher.io 'cd {$folder} && git fetch origin && git reset --hard origin/{$branch}'");
        $this->success('Done');

        $deployScript = match (true) {
            $backend => 'deploy-backend.sh',
            default => 'deploy-full.sh',
        };

        $this->info("Running deploy script `{$deployScript}`");
        passthru("ssh forge@stitcher.io 'cd {$folder} && bash app/Deploy/{$deployScript}'");

        $this->success('Deploy success');
    }
}
