<?php

namespace Monei\Test\Api;

use Monei\Api\UCPApi;
use Monei\Configuration;
use Monei\Internal\GuzzleHttp\Client;
use Monei\Internal\GuzzleHttp\Handler\MockHandler;
use Monei\Internal\GuzzleHttp\HandlerStack;
use Monei\Internal\GuzzleHttp\Middleware;
use Monei\Internal\GuzzleHttp\Psr7\Response;
use Monei\Model\TokenizeUcpRequest;
use Monei\Model\TokenizeUcpRequestBinding;
use Monei\Model\TokenizeUcpRequestCredential;
use Monei\Model\TokenizeUcpRequestIdentity;
use Monei\Model\TokenizeUcpRequestUsageLimits;
use Monei\Model\TokenizeUcpResponse;
use PHPUnit\Framework\TestCase;

class UCPApiTest extends TestCase
{
    public function testTokenizeDeserializesTokenAndExpiry(): void
    {
        $responses = new MockHandler([
            new Response(
                200,
                ['Content-Type' => 'application/json'],
                '{"token":"0123456789abcdef0123456789abcdef01234567","expiry":"2026-12-01T12:15:00.000Z"}'
            )
        ]);
        $history = [];
        $handler = HandlerStack::create($responses);
        $handler->push(Middleware::history($history));
        $config = new Configuration();
        $config->setApiKey('Authorization', 'test_api_key');
        $api = new UCPApi(new Client(['handler' => $handler]), $config);

        $result = $api->tokenize(new TokenizeUcpRequest([
            'credential' => new TokenizeUcpRequestCredential([
                'type' => 'pan',
                'number' => '4111111111111111',
                'expiry_month' => 9,
                'expiry_year' => 2030,
                'cvc' => '123'
            ]),
            'binding' => new TokenizeUcpRequestBinding([
                'type' => 'dev.ucp.shopping.checkout',
                'id' => 'chk_abc123'
            ]),
            'identity' => new TokenizeUcpRequestIdentity([
                'access_token' => 'aa9333ba-82de-400c-9ae7-087b9f8d2242'
            ]),
            'usage_limits' => new TokenizeUcpRequestUsageLimits([
                'max_amount' => 4990,
                'currency' => 'EUR'
            ])
        ]));

        $request = $history[0]['request'];
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/v1/ucp/tokenize', $request->getUri()->getPath());
        $this->assertInstanceOf(TokenizeUcpResponse::class, $result);
        $this->assertSame('0123456789abcdef0123456789abcdef01234567', $result->getToken());
        $this->assertEquals(new \DateTime('2026-12-01T12:15:00.000Z'), $result->getExpiry());
    }
}
