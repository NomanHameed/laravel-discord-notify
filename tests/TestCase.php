<?php

namespace NomanHameed\DiscordNotify\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use NomanHameed\DiscordNotify\DiscordNotificationsServiceProvider;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app)
    {
        return [
            DiscordNotificationsServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app)
    {
        return [
            'Discord' => \NomanHameed\DiscordNotify\Facades\Discord::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        config()->set('discord-notifications.default_username', 'Test Bot');
        config()->set('discord-notifications.default_avatar_url', null);
    }
}
