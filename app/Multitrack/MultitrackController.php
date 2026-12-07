<?php

namespace App\Multitrack;

use Tempest\Router\Get;
use Tempest\View\View;

use function Tempest\View\view;

final readonly class MultitrackController
{
    public const string DOWNLOAD_URL = 'https://github.com/brendt/multitrack-recorder/releases/latest/download/Multitrack-Recorder.dmg';

    public const string RELEASES_URL = 'https://github.com/brendt/multitrack-recorder/releases/latest';

    public function __construct(
        private MultitrackConfig $config,
    ) {}

    #[Get('/multitrack')]
    public function index(): View
    {
        return view(
            'multitrack.view.php',
            downloadUrl: self::DOWNLOAD_URL,
            releasesUrl: self::RELEASES_URL,
            config: $this->config,
        );
    }
}
