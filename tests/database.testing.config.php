<?php

use Tempest\Database\Config\MysqlConfig;

use function Tempest\env;

return new MysqlConfig(
    port: env('TESTING_DATABASE_PORT', default: '3306'),
    database: 'stitcher-testing',
);
