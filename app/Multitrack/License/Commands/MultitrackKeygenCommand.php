<?php

declare(strict_types=1);

namespace App\Multitrack\License\Commands;

use Tempest\Console\ConsoleCommand;
use Tempest\Console\HasConsole;

final class MultitrackKeygenCommand
{
    use HasConsole;

    #[ConsoleCommand(name: 'multitrack:keygen', description: 'Generate a new Ed25519 keypair for signing Multitrack Recorder license tokens')]
    public function __invoke(string $kid): void
    {
        $keypair = sodium_crypto_sign_keypair();
        $seed = substr(sodium_crypto_sign_secretkey($keypair), 0, SODIUM_CRYPTO_SIGN_SEEDBYTES);

        $this->writeln('Put these in the server\'s secrets (never in git):');
        $this->writeln();
        $this->writeln("MULTITRACK_SIGNING_KID={$kid}");
        $this->writeln('MULTITRACK_SIGNING_SEED=' . bin2hex($seed));
        $this->writeln();
        $this->writeln('Send this to the app project, it gets compiled into the app:');
        $this->writeln();
        $this->writeln("kid:        {$kid}");
        $this->writeln('public key: ' . bin2hex(sodium_crypto_sign_publickey($keypair)));
        $this->writeln();
        $this->writeln('When rotating, add the old kid and public key to MULTITRACK_RETIRED_PUBLIC_KEYS, so tokens signed with it can still be refreshed.');
    }
}
