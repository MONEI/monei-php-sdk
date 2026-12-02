<?php

namespace Monei\Test\Api;

use Monei\Api\WebhooksApi;
use Monei\Configuration;
use Monei\Internal\GuzzleHttp\Client;
use Monei\Internal\GuzzleHttp\Handler\MockHandler;
use Monei\Internal\GuzzleHttp\HandlerStack;
use Monei\Internal\GuzzleHttp\Middleware;
use Monei\Internal\GuzzleHttp\Psr7\Response;
use Monei\Model\CreateWebhookRequest;
use Monei\Model\UpdateWebhookRequest;
use PHPUnit\Framework\TestCase;

class WebhooksApiTest extends TestCase
{
    /** @var WebhooksApi */
    protected $webhooksApi;

    /** @var MockHandler */
    protected $mockHandler;

    /** @var array */
    protected $container = [];

    public function setUp(): void
    {
        $this->mockHandler = new MockHandler();
        $handlerStack = HandlerStack::create($this->mockHandler);
        $handlerStack->push(Middleware::history($this->container));
        $client = new Client(['handler' => $handlerStack]);

        $config = new Configuration();
        $config->setApiKey('Authorization', 'test_api_key');

        $this->webhooksApi = new WebhooksApi($client, $config);
    }

    public function testCreateReturnsSigningSecretAndDefaultsToEnabled(): void
    {
        $this->mockHandler->append(new Response(
            200,
            ['Content-Type' => 'application/json'],
            json_encode([
                'id' => 'a4e1d1dd-e0c2-4f7a-a2b1-2b0f1f9b6b1e',
                'url' => 'https://shop.example.com/webhooks/monei',
                'eventTypes' => ['CHARGE_SUCCEEDED', 'CHARGE_REFUNDED'],
                'enabled' => true,
                'createdAt' => 1636366897,
                'signingSecret' => 'example-signing-secret'
            ])
        ));

        $webhook = $this->webhooksApi->create(new CreateWebhookRequest([
            'url' => 'https://shop.example.com/webhooks/monei',
            'event_types' => ['CHARGE_SUCCEEDED', 'CHARGE_REFUNDED']
        ]));

        $request = $this->container[0]['request'];
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/v1/webhooks', $request->getUri()->getPath());
        $this->assertSame(
            [
                'url' => 'https://shop.example.com/webhooks/monei',
                'eventTypes' => ['CHARGE_SUCCEEDED', 'CHARGE_REFUNDED'],
                'enabled' => true
            ],
            json_decode((string) $request->getBody(), true)
        );
        $this->assertSame('a4e1d1dd-e0c2-4f7a-a2b1-2b0f1f9b6b1e', $webhook->getId());
        $this->assertSame('example-signing-secret', $webhook->getSigningSecret());
    }

    public function testCallListDeserializesWebhookItems(): void
    {
        $this->mockHandler->append(new Response(
            200,
            ['Content-Type' => 'application/json'],
            json_encode(['items' => [[
                'id' => 'a4e1d1dd-e0c2-4f7a-a2b1-2b0f1f9b6b1e',
                'url' => 'https://shop.example.com/webhooks/monei',
                'eventTypes' => ['CHARGE_SUCCEEDED'],
                'enabled' => true,
                'createdAt' => 1636366897
            ]]])
        ));

        $webhooks = $this->webhooksApi->callList();

        $request = $this->container[0]['request'];
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('/v1/webhooks', $request->getUri()->getPath());
        $this->assertCount(1, $webhooks->getItems());
        $this->assertSame('a4e1d1dd-e0c2-4f7a-a2b1-2b0f1f9b6b1e', $webhooks->getItems()[0]->getId());
        $this->assertSame(['CHARGE_SUCCEEDED'], $webhooks->getItems()[0]->getEventTypes());
    }

    public function testUpdatePreservesExplicitFalse(): void
    {
        $this->mockHandler->append(new Response(
            200,
            ['Content-Type' => 'application/json'],
            json_encode([
                'id' => 'a4e1d1dd-e0c2-4f7a-a2b1-2b0f1f9b6b1e',
                'url' => 'https://shop.example.com/webhooks/monei',
                'eventTypes' => ['CHARGE_SUCCEEDED'],
                'enabled' => false,
                'createdAt' => 1636366897
            ])
        ));

        $webhook = $this->webhooksApi->update('a4e1d1dd-e0c2-4f7a-a2b1-2b0f1f9b6b1e', new UpdateWebhookRequest([
            'url' => 'https://shop.example.com/webhooks/monei',
            'event_types' => ['CHARGE_SUCCEEDED'],
            'enabled' => false
        ]));

        $request = $this->container[0]['request'];
        $this->assertSame('PUT', $request->getMethod());
        $this->assertSame('/v1/webhooks/a4e1d1dd-e0c2-4f7a-a2b1-2b0f1f9b6b1e', $request->getUri()->getPath());
        $this->assertSame(
            [
                'url' => 'https://shop.example.com/webhooks/monei',
                'eventTypes' => ['CHARGE_SUCCEEDED'],
                'enabled' => false
            ],
            json_decode((string) $request->getBody(), true)
        );
        $this->assertFalse($webhook->getEnabled());
    }

    public function testUpdateHasNoEnabledDefault(): void
    {
        $update = new UpdateWebhookRequest([
            'url' => 'https://shop.example.com/webhooks/monei',
            'event_types' => ['CHARGE_SUCCEEDED']
        ]);

        $request = $this->webhooksApi->updateRequest('a4e1d1dd-e0c2-4f7a-a2b1-2b0f1f9b6b1e', $update);

        $this->assertArrayNotHasKey('enabled', json_decode((string) $request->getBody(), true));
        $this->assertFalse($update->valid());
    }

    public function testDeleteDeserializesSuccess(): void
    {
        $this->mockHandler->append(new Response(
            200,
            ['Content-Type' => 'application/json'],
            '{"success":true}'
        ));

        $deleted = $this->webhooksApi->delete('a4e1d1dd-e0c2-4f7a-a2b1-2b0f1f9b6b1e');

        $request = $this->container[0]['request'];
        $this->assertSame('DELETE', $request->getMethod());
        $this->assertSame('/v1/webhooks/a4e1d1dd-e0c2-4f7a-a2b1-2b0f1f9b6b1e', $request->getUri()->getPath());
        $this->assertTrue($deleted->getSuccess());
    }
}
