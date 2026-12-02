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
        $token = str_repeat('ab', 20);
        $responses = new MockHandler([
            new Response(
                200,
                ['Content-Type' => 'application/json'],
                json_encode([
                    'token' => $token,
                    'expiry' => '2026-12-01T12:15:00.000Z'
                ])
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
                'number' => str_repeat('4', 15) . '8',
                'expiry_month' => 9,
                'expiry_year' => 2030,
                'cvc' => '123'
            ]),
            'binding' => new TokenizeUcpRequestBinding([
                'type' => 'dev.ucp.shopping.checkout',
                'id' => 'chk_abc123'
            ]),
            'identity' => new TokenizeUcpRequestIdentity([
                'access_token' => 'example-merchant'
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
        $this->assertSame($token, $result->getToken());
        $this->assertEquals(new \DateTime('2026-12-01T12:15:00.000Z'), $result->getExpiry());
    }
}
