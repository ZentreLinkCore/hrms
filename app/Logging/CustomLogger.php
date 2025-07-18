<?php

namespace App\Logging;

use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\FilterHandler;
use Monolog\Formatter\LineFormatter;

class CustomLogger
{
    public function __invoke(array $config)
    {
        $logger = new Logger('custom');

        // Create format (timestamp, level, message)
        $format = "[%datetime%] %level_name%: %message% %context% %extra%\n";
        $formatter = new LineFormatter($format, null, true, true);

        // DEBUG, INFO, NOTICE → debug.log
        $debugStream = new StreamHandler(storage_path('logs/debug.log'), Logger::DEBUG);
        $debugStream->setFormatter($formatter);
        $debugHandler = new FilterHandler($debugStream, Logger::DEBUG, Logger::NOTICE, true);
        $logger->pushHandler($debugHandler);

        // WARNING and above → error.log
        $errorStream = new StreamHandler(storage_path('logs/error.log'), Logger::WARNING);
        $errorStream->setFormatter($formatter);
        $errorHandler = new FilterHandler($errorStream, Logger::WARNING, Logger::EMERGENCY, true);
        $logger->pushHandler($errorHandler);

        return $logger;
    }
}