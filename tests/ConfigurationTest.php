<?php

namespace NomanHameed\DiscordNotify\Tests;

use PHPUnit\Framework\Attributes\Test;

class ConfigurationTest extends TestCase
{
    #[Test]
    public function it_has_default_configuration()
    {
        $config = config('discord-notifications');

        $this->assertIsArray($config);

        foreach (['default_username', 'default_avatar_url', 'timeout', 'channels', 'log_errors', 'throw_exceptions'] as $key) {
            $this->assertArrayHasKey($key, $config);
        }
    }

    #[Test]
    public function it_can_override_configuration()
    {
        config()->set('discord-notifications.timeout', 30);

        $this->assertEquals(30, config('discord-notifications.timeout'));
    }

    #[Test]
    public function it_can_configure_multiple_channels()
    {
        config()->set('discord-notifications.channels', [
            'channel1' => ['webhook_url' => 'url1'],
            'channel2' => ['webhook_url' => 'url2'],
        ]);

        $channels = config('discord-notifications.channels');

        $this->assertCount(2, $channels);
        $this->assertArrayHasKey('channel1', $channels);
        $this->assertArrayHasKey('channel2', $channels);
    }
}
