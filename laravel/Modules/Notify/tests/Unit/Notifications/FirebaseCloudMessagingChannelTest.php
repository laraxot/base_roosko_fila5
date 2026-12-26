<?php

declare(strict_types=1);

use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Foundation\Application;
use Illuminate\Log\LogManager;
use Illuminate\Support\Facades\Facade;
use Kreait\Firebase\Contract\Messaging;
use Modules\Notify\Notifications\Channels\FirebaseCloudMessagingChannel;
use Monolog\Handler\TestHandler;
use Monolog\Logger;
use PHPUnit\Framework\Assert;

it('uses the configured logger without requiring a firebase channel', function (bool $hasFirebaseChannel): void {
    $previousContainer = Container::getInstance();
    $previousFacadeApplication = Facade::getFacadeApplication();

    try {
        $app = new Application(dirname(__DIR__, 6));
        $channels = ['default' => ['driver' => 'memory']];

        if ($hasFirebaseChannel) {
            $channels['firebase'] = ['driver' => 'memory'];
        }

        $app->instance('config', new Repository([
            'logging' => [
                'default' => 'default',
                'channels' => $channels,
                'emergency' => ['path' => 'php://memory'],
            ],
        ]));
        $handler = new TestHandler;
        $logs = new LogManager($app);
        $logs->extend('memory', fn (): Logger => new Logger('testing', [$handler]));
        $app->instance('log', $logs);
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication($app);

        $messaging = Mockery::mock(Messaging::class);
        Assert::assertInstanceOf(Messaging::class, $messaging);
        new FirebaseCloudMessagingChannel($messaging);

        $logger = new ReflectionProperty(FirebaseCloudMessagingChannel::class, 'logger');
        Assert::assertSame($logs->channel($hasFirebaseChannel ? 'firebase' : 'default'), $logger->getValue());
        $logs->channel($hasFirebaseChannel ? 'firebase' : 'default')->error('FCM regression test');
        Assert::assertTrue($handler->hasErrorRecords());
        Assert::assertFalse($handler->hasEmergencyRecords());
    } finally {
        Mockery::close();
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication($previousFacadeApplication);
        Container::setInstance($previousContainer);
    }
})->with([
    'default channel' => false,
    'dedicated firebase channel' => true,
]);
