# MONEI PHP SDK

[![Latest Stable Version](https://img.shields.io/packagist/v/monei/monei-php-sdk.svg)](https://packagist.org/packages/monei/monei-php-sdk)
[![Total Downloads](https://img.shields.io/packagist/dt/monei/monei-php-sdk.svg)](https://packagist.org/packages/monei/monei-php-sdk)
[![License](https://img.shields.io/packagist/l/monei/monei-php-sdk.svg)](https://packagist.org/packages/monei/monei-php-sdk)
[![PHP Version](https://img.shields.io/packagist/php-v/monei/monei-php-sdk.svg)](https://packagist.org/packages/monei/monei-php-sdk)

The MONEI PHP SDK provides convenient access to the [MONEI](https://monei.com/) API from applications written in server-side PHP.

For collecting customer and payment information in the browser, use [monei.js](https://docs.monei.com/docs/monei-js-overview).

## Table of Contents

- [MONEI PHP SDK](#monei-php-sdk)
  - [Table of Contents](#table-of-contents)
  - [Requirements](#requirements)
  - [Installation](#installation)
  - [Basic Usage](#basic-usage)
    - [API Keys](#api-keys)
      - [Types of API Keys](#types-of-api-keys)
      - [API Key Security](#api-key-security)
    - [Test Mode](#test-mode)
    - [Basic Client Usage](#basic-client-usage)
  - [Payment Operations](#payment-operations)
    - [Creating a Payment](#creating-a-payment)
    - [Retrieving a Payment](#retrieving-a-payment)
    - [Refunding a Payment](#refunding-a-payment)
  - [Customer Operations](#customer-operations)
    - [Creating a Customer](#creating-a-customer)
    - [Charging a Customer's Default Payment Method](#charging-a-customers-default-payment-method)
    - [Managing Saved Payment Methods](#managing-saved-payment-methods)
  - [Products, Prices and Tax Rates](#products-prices-and-tax-rates)
    - [Creating a Product with a Price](#creating-a-product-with-a-price)
  - [Checkout Sessions](#checkout-sessions)
    - [Creating a Checkout Session](#creating-a-checkout-session)
  - [Integration Methods](#integration-methods)
    - [Using the Prebuilt Payment Page](#using-the-prebuilt-payment-page)
      - [Features](#features)
      - [Integration Flow](#integration-flow)
  - [Webhooks](#webhooks)
    - [Managing Webhook Endpoints](#managing-webhook-endpoints)
    - [Signature Verification](#signature-verification)
    - [Signing Secrets](#signing-secrets)
    - [Handling Payment Callbacks](#handling-payment-callbacks)
      - [Important Notes About Webhooks](#important-notes-about-webhooks)
  - [MONEI Connect for Partners](#monei-connect-for-partners)
    - [Account ID](#account-id)
      - [Setting Account ID after initialization](#setting-account-id-after-initialization)
    - [Custom User-Agent](#custom-user-agent)
      - [Examples with Proper User-Agent Format](#examples-with-proper-user-agent-format)
    - [Managing Multiple Merchant Accounts](#managing-multiple-merchant-accounts)
  - [Connect with MONEI for Shop Plugins](#connect-with-monei-for-shop-plugins)
    - [Starting a Connect](#starting-a-connect)
    - [Handling the Callback](#handling-the-callback)
  - [Development](#development)
    - [Building the SDK](#building-the-sdk)
  - [Tests](#tests)
  - [Code Style](#code-style)
  - [Documentation](#documentation)

## Requirements

- PHP 7.4 or later

## Installation

Install the package using Composer:

```bash
composer require monei/monei-php-sdk
```

Then run `composer install`

## Basic Usage

### API Keys

The MONEI API uses API keys for authentication. You can obtain and manage your API keys in the [MONEI Dashboard](https://dashboard.monei.com/settings/api).

#### Types of API Keys

MONEI provides two types of API keys:

- **Test API Keys**: Use these for development and testing. Transactions made with test API keys are not processed by real payment providers.
- **Live API Keys**: Use these in production environments. Transactions made with live API keys are processed by real payment providers and will move actual money.

Each API key has a distinct prefix that indicates its environment:

- Test API keys start with `pk_test_` (e.g., `pk_test_12345abcdef`)
- Live API keys start with `pk_live_` (e.g., `pk_live_12345abcdef`)

By checking the prefix of an API key, you can quickly determine which environment you're working in. This is especially useful when you're managing multiple projects or environments.

#### API Key Security

Your API keys carry significant privileges, so be sure to keep them secure:

- Keep your API keys confidential and never share them in publicly accessible areas such as GitHub, client-side code, or in your frontend application.
- Use environment variables or a secure vault to store your API keys.
- Restrict API key access to only the IP addresses that need them.
- Regularly rotate your API keys, especially if you suspect they may have been compromised.

```php
// Example of loading API key from environment variable (recommended)
$apiKey = getenv('MONEI_API_KEY');
$monei = new Monei\MoneiClient($apiKey);
```

### Test Mode

To test your integration with MONEI, you need to switch to **test mode** using the toggle in the header of your MONEI Dashboard. When in test mode:

1. Generate your test API key in [MONEI Dashboard → Settings → API Access](https://dashboard.monei.com/settings/api)
2. Configure your payment methods in [MONEI Dashboard → Settings → Payment Methods](https://dashboard.monei.com/settings/payment-methods)

**Important:** Account ID and API key generated in test mode are different from those in live (production) mode and can only be used for testing purposes.

When using test mode, you can simulate various payment scenarios using test card numbers, Bizum phone numbers, and PayPal accounts provided in the [MONEI Testing documentation](https://docs.monei.com/docs/testing/).

### Basic Client Usage

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

use Monei\Model\CreatePaymentRequest;
use Monei\Model\PaymentCustomer;

// Instantiate the client using the API key
$monei = new Monei\MoneiClient('YOUR_API_KEY');

try {
    // Using request classes for better type safety and IDE autocompletion
    $request = new CreatePaymentRequest([
        'amount' => 1250, // 12.50€
        'order_id' => '100100000001',
        'currency' => 'EUR',
        'description' => 'Items description',
        'customer' => new PaymentCustomer([
            'email' => 'john.doe@monei.com',
            'name' => 'John Doe'
        ])
    ]);
    
    $result = $monei->payments->create($request);
    print_r($result);
} catch (Exception $e) {
    echo 'Error while creating payment: ', $e->getMessage(), PHP_EOL;
}
?>
```

### Timeouts

A request through `MoneiClient` stops after 35 seconds, or after 10 seconds when the connection does not open. A synchronous method then throws a `Monei\ApiException` with code `0`.

The result of the request is not known: a payment can still succeed. Read the payment, or wait for the webhook, before you try again. After a create that timed out you have no payment ID: look up the order by its `orderId` first, because a second create makes a second payment.

## Payment Operations

### Creating a Payment

Create a payment with customer information:

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

use Monei\Model\CreatePaymentRequest;
use Monei\Model\PaymentCustomer;
use Monei\Model\PaymentBillingDetails;
use Monei\Model\Address;

$monei = new Monei\MoneiClient('YOUR_API_KEY');

try {
    $request = new CreatePaymentRequest([
        'amount' => 1999, // Amount in cents (19.99)
        'order_id' => '12345',
        'currency' => 'EUR',
        'description' => 'Order #12345',
        'customer' => new PaymentCustomer([
            'email' => 'customer@example.com',
            'name' => 'John Doe',
            'phone' => '+34600000000'
        ]),
        'billing_details' => new PaymentBillingDetails([
            'address' => new Address([
                'line1' => '123 Main St',
                'city' => 'Barcelona',
                'country' => 'ES',
                'zip' => '08001'
            ])
        ]),
        'complete_url' => 'https://example.com/success',
        'fail_url' => 'https://example.com/failure',
        'callback_url' => 'https://example.com/webhook'
    ]);
    
    $result = $monei->payments->create($request);
    print_r($result);
} catch (Exception $e) {
    echo 'Error while creating payment: ', $e->getMessage(), PHP_EOL;
}
?>
```

### Retrieving a Payment

Retrieve an existing payment by ID:

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

use Monei\ApiException;

$monei = new Monei\MoneiClient('YOUR_API_KEY');

try {
    $payment = $monei->payments->get('pay_123456789');
    echo "Payment status: " . $payment->getStatus() . PHP_EOL;
} catch (ApiException $e) {
    echo 'Error retrieving payment: ', $e->getMessage(), PHP_EOL;
}
?>
```

### Refunding a Payment

Process a full or partial refund:

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

use Monei\Model\RefundPaymentRequest;
use Monei\ApiException;

$monei = new Monei\MoneiClient('YOUR_API_KEY');

try {
    $refundRequest = new RefundPaymentRequest([
        'amount' => 500, // Partial refund of 5.00€
        'refund_reason' => 'requested_by_customer'
    ]);
    
    $result = $monei->payments->refund('pay_123456789', $refundRequest);
    echo "Payment status after refund: " . $result->getStatus() . PHP_EOL;
} catch (ApiException $e) {
    echo 'Error refunding payment: ', $e->getMessage(), PHP_EOL;
}
?>
```

## Customer Operations

### Creating a Customer

Create the customer once and keep its `id`. Pass it as `customer_id` on payments and subscriptions to link them to this buyer:

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

use Monei\Model\CreateCustomerRequest;
use Monei\Model\CreatePaymentRequest;
use Monei\ApiException;

$monei = new Monei\MoneiClient('YOUR_API_KEY');

try {
    $customer = $monei->customers->create(new CreateCustomerRequest([
        'email' => 'john.doe@monei.com',
        'name' => 'John Doe',
        'metadata' => ['userId' => '42']
    ]));

    // The payment method saved with this payment is stored under the customer
    $payment = $monei->payments->create(new CreatePaymentRequest([
        'amount' => 1250,
        'currency' => 'EUR',
        'order_id' => '100100000001',
        'customer_id' => $customer->getId(),
        'generate_payment_token' => true
    ]));
} catch (ApiException $e) {
    echo 'Error creating customer: ', $e->getMessage(), PHP_EOL;
}
?>
```

### Charging a Customer's Default Payment Method

Set `use_default_payment_method` to charge the customer's default payment method without looking up its token. It requires `customer_id` and cannot be combined with `payment_token` or `payment_method`:

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

use Monei\Model\CreatePaymentRequest;

$monei = new Monei\MoneiClient('YOUR_API_KEY');

$payment = $monei->payments->create(new CreatePaymentRequest([
    'amount' => 1250,
    'currency' => 'EUR',
    'order_id' => '100100000002',
    'customer_id' => 'a4e1d1dd-e0c2-4f7a-a2b1-2b0f1f9b6b1e',
    'use_default_payment_method' => true
]));
?>
```

### Managing Saved Payment Methods

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

use Monei\Model\UpdateCustomerRequest;

$monei = new Monei\MoneiClient('YOUR_API_KEY');
$customerId = 'a4e1d1dd-e0c2-4f7a-a2b1-2b0f1f9b6b1e';

// List saved payment methods (expired ones are left out)
foreach ($monei->customers->listPaymentMethods($customerId) as $method) {
    echo $method->getId(), ' ', $method->getType(), PHP_EOL;
}

// Change the default payment method
$monei->customers->update($customerId, new UpdateCustomerRequest([
    'default_token_id' => '7cc38b08ff471ccd313ad62b23b9f362b107560b'
]));

// Delete a saved payment method
$monei->customers->deletePaymentMethod($customerId, '7cc38b08ff471ccd313ad62b23b9f362b107560b');
?>
```

## Products, Prices and Tax Rates

### Creating a Product with a Price

A product describes what you sell, and a price sets how much and how often it bills. Start a subscription from a `RECURRING` price with `price_id`: the subscription copies the price's amount, currency and interval. A later change to the price does not change the subscription.

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

use Monei\Model\CreatePriceRequest;
use Monei\Model\CreateProductRequest;
use Monei\Model\CreateSubscriptionRequest;
use Monei\Model\CreateTaxRateRequest;
use Monei\Model\PriceRecurring;
use Monei\ApiException;

$monei = new Monei\MoneiClient('YOUR_API_KEY');

try {
    $taxRate = $monei->taxRates->create(new CreateTaxRateRequest([
        'display_name' => 'IVA',
        'percentage' => 21
    ]));

    $product = $monei->products->create(new CreateProductRequest([
        'name' => 'Gold plan',
        'tax_rate_id' => $taxRate->getId()
    ]));

    $price = $monei->prices->create(new CreatePriceRequest([
        'product_id' => $product->getId(),
        'unit_amount' => 1990,
        'currency' => 'EUR',
        'recurring' => new PriceRecurring([
            'interval' => 'month',
            'interval_count' => 1
        ])
    ]));

    $subscription = $monei->subscriptions->create(new CreateSubscriptionRequest([
        'price_id' => $price->getId(),
        'customer_id' => 'a4e1d1dd-e0c2-4f7a-a2b1-2b0f1f9b6b1e'
    ]));

    // List the product's prices
    foreach ($monei->prices->callList($product->getId())->getItems() as $item) {
        echo $item->getId(), ' ', $item->getUnitAmount(), PHP_EOL;
    }
} catch (ApiException $e) {
    echo 'Error creating the price: ', $e->getMessage(), PHP_EOL;
}
?>
```

## Checkout Sessions

### Creating a Checkout Session

A checkout session is a cart of prices that a buyer pays on one MONEI page. Send price IDs and quantities: MONEI computes every amount with the tax of each product and returns the session with its `url`. Send the buyer to the `url` to pay.

A cart has from 1 to 20 lines, all in the same currency. At most one price is `RECURRING`: with one, paying the session also creates a subscription (`SUBSCRIPTION` mode). A session is `OPEN` until the buyer pays it (`COMPLETE`) or it reaches `expires_at` unpaid (`EXPIRED`). Subscribe a webhook to `checkout_session.completed` and `checkout_session.expired` to learn when a session ends. The payment and the subscription it creates carry its ID in `checkout_session_id`.

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

use Monei\Model\CheckoutSessionLineItemRequest;
use Monei\Model\CreateCheckoutSessionRequest;
use Monei\ApiException;

$monei = new Monei\MoneiClient('YOUR_API_KEY');

try {
    $session = $monei->checkoutSessions->create(new CreateCheckoutSessionRequest([
        'line_items' => [
            new CheckoutSessionLineItemRequest([
                'price_id' => '7d4e2a91-3c6b-4f8e-a5d0-2b9c1e7f6a34',
                'quantity' => 2
            ]),
            new CheckoutSessionLineItemRequest([
                'price_id' => '3c5a1f8e-2b7d-4e9a-9c41-7d2e6b0f5a13',
                'quantity' => 1
            ])
        ],
        'success_url' => 'https://example.com/checkout/success',
        'cancel_url' => 'https://example.com/cart',
        'business_purchase' => 'OPTIONAL'
    ]));

    // Send the buyer to this page to pay
    $checkoutUrl = $session->getUrl();

    // Read the session again to check its status
    $session = $monei->checkoutSessions->get($session->getId());
    echo $session->getStatus(), ' ', $session->getAmountTotal(), PHP_EOL;

    // List the latest sessions
    foreach ($monei->checkoutSessions->callList(20)->getItems() as $item) {
        echo $item->getId(), ' ', $item->getStatus(), PHP_EOL;
    }
} catch (ApiException $e) {
    echo 'Error creating the checkout session: ', $e->getMessage(), PHP_EOL;
}
?>
```

## Integration Methods

### Using the Prebuilt Payment Page

MONEI Hosted Payment Page is the simplest way to securely collect payments from your customers without building your own payment form.

#### Features

- **Designed to remove friction** — Real-time card validation with built-in error messaging
- **Mobile-ready** — Fully responsive design
- **International** — Supports 13 languages
- **Multiple payment methods** — Supports multiple payment methods including Cards, PayPal, Bizum, GooglePay, Apple Pay & Click to Pay
- **Customization and branding** — Customizable logo, buttons and background color
- **3D Secure** — Supports 3D Secure - SCA verification process
- **Fraud and compliance** — Simplified PCI compliance and SCA-ready

You can customize the appearance in your MONEI Dashboard → Settings → Branding.

#### Integration Flow

1. **Create a payment on your server**

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

use Monei\Model\CreatePaymentRequest;
use Monei\Model\PaymentCustomer;

$monei = new Monei\MoneiClient('YOUR_API_KEY');

try {
    $request = new CreatePaymentRequest([
        'amount' => 110, // Amount in cents (1.10)
        'currency' => 'EUR',
        'order_id' => '14379133960355',
        'description' => 'Test Shop - #14379133960355',
        'customer' => new PaymentCustomer([
            'email' => 'customer@example.com'
        ]),
        'callback_url' => 'https://example.com/checkout/callback', // For asynchronous notifications
        'complete_url' => 'https://example.com/checkout/complete', // Redirect after payment
        'cancel_url' => 'https://example.com/checkout/cancel' // Redirect if the customer goes back without paying
    ]);
    
    $result = $monei->payments->create($request);
    
    // Redirect the customer to the payment page
    $nextAction = $result->getNextAction();
    if ($nextAction && $nextAction->getRedirectUrl()) {
        header('Location: ' . $nextAction->getRedirectUrl());
        exit;
    }
} catch (Exception $e) {
    echo 'Error while creating payment: ', $e->getMessage(), PHP_EOL;
}
?>
```

2. **Redirect the customer to the payment page**

After creating a payment, you'll receive a response with a `nextAction.redirectUrl`. Redirect your customer to this URL to show them the MONEI Hosted payment page.

3. **Customer completes the payment**

The customer enters their payment information and completes any required verification steps (like 3D Secure).

4. **Customer is redirected back to your website**

- If the customer completes the payment, they are redirected to the `complete_url` with the payment `id`, `status` and [other query parameters](https://docs.monei.com/integrations/use-prebuilt-payment-page/)
- A failed payment also goes to the `complete_url` when you set no `fail_url`
- If the customer goes back to the shop without paying, they are redirected to the `cancel_url`

5. **Receive asynchronous notification**

MONEI sends an HTTP POST request to your `callback_url` with the payment result. This ensures you receive the payment status even if the customer closes their browser during the redirect.

For more information about the hosted payment page, visit the [MONEI Hosted Payment Page documentation](https://docs.monei.com/docs/integrations/use-prebuilt-payment-page).

## Webhooks

Webhooks can be configured in the [MONEI Dashboard → Settings → Webhooks](https://dashboard.monei.com/settings/webhooks).

### Managing Webhook Endpoints

Use `$monei->webhooks` to create, list, update and delete endpoints. New endpoints are enabled by default. When you create or update an enabled endpoint, it must answer the `webhook.test` request with a 2xx status.

The signing secret is returned only when you create the endpoint. Store it securely and pass it to `verifySignature()` when handling deliveries.

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

use Monei\ApiException;
use Monei\Model\CreateWebhookRequest;
use Monei\Model\UpdateWebhookRequest;

$monei = new Monei\MoneiClient('YOUR_API_KEY');
$url = 'https://shop.example.com/webhooks/monei';
$eventTypes = ['CHARGE_SUCCEEDED', 'CHARGE_REFUNDED'];

try {
    $webhook = $monei->webhooks->create(new CreateWebhookRequest([
        'url' => $url,
        'event_types' => $eventTypes
    ]));
    $webhookId = $webhook->getId();
    $signingSecret = $webhook->getSigningSecret();

    foreach ($monei->webhooks->callList()->getItems() as $item) {
        echo $item->getId(), ' ', $item->getUrl(), PHP_EOL;
    }

    // To pause deliveries, update the endpoint with all three fields.
    $monei->webhooks->update($webhookId, new UpdateWebhookRequest([
        'url' => $url,
        'event_types' => $eventTypes,
        'enabled' => false
    ]));

    // Delete the endpoint when you no longer need it.
    // $monei->webhooks->delete($webhookId);
} catch (ApiException $e) {
    echo 'Error managing the webhook: ', $e->getMessage(), PHP_EOL;
}
?>
```

### Signature Verification

When receiving webhooks from MONEI, you should verify the signature to ensure the request is authentic:

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

use Monei\Model\PaymentStatus;
use Monei\ApiException;

$monei = new Monei\MoneiClient('YOUR_API_KEY');

// Parse raw body for signature verification
$rawBody = file_get_contents('php://input');

// Get the signature from the headers
$signature = $_SERVER['HTTP_MONEI_SIGNATURE'] ?? '';

try {
    // Verify the signature and get the decoded payload
    $payload = $monei->verifySignature($rawBody, $signature);
    
    // Process the webhook
    $eventType = $payload->type;
    
    // The data field contains the Payment object
    $payment = $payload->object;
    
    // Access Payment object properties directly
    $paymentId = $payment->id;
    $amount = $payment->amount;
    $currency = $payment->currency;
    $status = $payment->status;
    
    // Handle the event based on its type
    switch ($eventType) {
        case 'payment.succeeded':
            // Handle successful payment
            echo "Payment {$paymentId} succeeded: " . ($amount/100) . " {$currency}\n";
            break;
        case 'payment.failed':
            // Handle failed payment
            echo "Payment {$paymentId} failed with status: {$status}\n";
            break;
        // Handle other event types
    }
    
    http_response_code(200);
    echo json_encode(['received' => true]);
} catch (ApiException $e) {
    // Invalid signature
    http_response_code(401);
    echo json_encode(['error' => 'Invalid signature']);
}
?>
```

### Signing Secrets

The `MONEI-Signature` header has the form `t=<timestamp>[,v1=<hex>][,v2=<hex>...]`. Each element except `t` can be absent, and the header can contain more elements. Do not parse it with a strict pattern.

- `v1` is signed with your API key. `verifySignature($rawBody, $signature)` checks `v1`.
- `v2` is signed with a signing secret. Each new webhook endpoint has its own secret (`whsec_...`). An older endpoint gets a secret when you roll it for the first time. A callback of a payment or a subscription that you create with a scoped API key (`mk_...`) is signed with the signing secret of that key (`mksec_...`).

To check `v2`, give the secret as the third argument. When you give a secret, the SDK does not use `v1`:

```php
// $signingSecret is the whsec_ or mksec_ secret from your configuration
$payload = $monei->verifySignature($rawBody, $signature, $signingSecret);
```

When `$secret` is `null`, the SDK checks `v1` with your API key. An empty string, `false` (what `getenv()` gives for an unset variable) or another value that is not a string fails the check.

When you roll the secret of a webhook endpoint, MONEI signs each request with the new and the old secret for 24 hours. The header then has two `v2` values. The signature is valid when one of them matches the secret that you give, so you can change to the new secret during this period. If you roll the secret again in these 24 hours, the oldest secret stops at once. Roll again only after a leak.

When you create a webhook endpoint, MONEI sends a `webhook.test` request before you can see the secret of the endpoint. Your handler must answer `webhook.test` with a 2xx status, also when it cannot verify the signature yet. Do not process this request:

```php
try {
    $payload = $monei->verifySignature($rawBody, $signature, $signingSecret);
} catch (ApiException $e) {
    $event = json_decode($rawBody);
    // Acknowledge the test request, but do not process it
    http_response_code(isset($event->type) && $event->type === 'webhook.test' ? 200 : 401);
    exit;
}
```

### Handling Payment Callbacks

MONEI sends an HTTP POST request to your `callback_url` with the payment result. This ensures you receive the payment status even if the customer closes their browser during the redirect.

Example of handling the callback in a PHP script:

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

use Monei\Model\PaymentStatus;
use Monei\ApiException;

$monei = new Monei\MoneiClient('YOUR_API_KEY');

// Parse raw body for signature verification
$rawBody = file_get_contents('php://input');
$signature = $_SERVER['HTTP_MONEI_SIGNATURE'] ?? '';

try {
    // Verify the signature
    $payment = $monei->verifySignature($rawBody, $signature);
    
    // Update your order status based on the payment status
    if ($payment->status === PaymentStatus::SUCCEEDED) {
        // Payment successful - fulfill the order
        // Update your database, send confirmation email, etc.
    } else if ($payment->status === PaymentStatus::FAILED) {
        // Payment failed - notify the customer
        // Log the failure, update your database, etc.
    } else if ($payment->status === PaymentStatus::AUTHORIZED) {
        // Payment is authorized but not yet captured
        // You can capture it later
    } else if ($payment->status === PaymentStatus::CANCELED) {
        // Payment was canceled
    }
    
    // Acknowledge receipt of the webhook
    http_response_code(200);
    echo json_encode(['received' => true]);
} catch (ApiException $e) {
    // Invalid signature
    http_response_code(401);
    echo json_encode(['error' => 'Invalid signature']);
}
?>
```

#### Important Notes About Webhooks

1. Always verify the signature to ensure the webhook is coming from MONEI
2. Use the raw request body for signature verification
3. Return a 2xx status code to acknowledge receipt of the webhook
4. Process webhooks asynchronously for time-consuming operations
5. Implement idempotency to handle duplicate webhook events

## MONEI Connect for Partners

If you're a partner or platform integrating with MONEI, you can act on behalf of your merchants by providing their Account ID. This is part of [MONEI Connect](https://docs.monei.com/docs/monei-connect/), which allows platforms to manage multiple merchant accounts.

**Important:** When using Account ID functionality, you must:

1. Use a partner API key (not a regular merchant API key)
2. Provide a custom User-Agent to identify your platform

For more information about MONEI Connect and becoming a partner, visit the [MONEI Connect documentation](https://docs.monei.com/docs/monei-connect/).

### Account ID

#### Setting Account ID after initialization

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

use Monei\Model\CreatePaymentRequest;

// Initialize with your partner API key
$monei = new Monei\MoneiClient('YOUR_PARTNER_API_KEY');

// Set a custom User-Agent for your platform (required before setting Account ID)
$monei->setUserAgent('MONEI/YourPlatform/1.0.0');

// Set Account ID to act on behalf of a merchant
$monei->setAccountId('MERCHANT_ACCOUNT_ID');

// Make API calls on behalf of the merchant
try {
    $request = new CreatePaymentRequest([
        'amount' => 1250,
        'order_id' => '12345',
        'currency' => 'EUR'
    ]);
    
    $result = $monei->payments->create($request);
    print_r($result);
} catch (Exception $e) {
    echo 'Error while creating payment: ', $e->getMessage(), PHP_EOL;
}
?>
```

### Custom User-Agent

When integrating as a MONEI Connect partner, your User-Agent should follow this format:

```
MONEI/<PARTNER_NAME>/<VERSION>
```

For example: `MONEI/YourPlatform/1.0.0`

This format helps MONEI identify your platform in API requests and is required when using the Partner API Key.

#### Examples with Proper User-Agent Format

```php
<?php
// For a platform named "ShopManager" with version 2.1.0
$monei->setUserAgent('MONEI/ShopManager/2.1.0');

// For a platform named "PaymentHub" with version 3.0.1
$monei->setUserAgent('MONEI/PaymentHub/3.0.1');
?>
```

> **Note:** When using Account ID, you must set a custom User-Agent before making any API calls. The User-Agent is validated when making API requests.
>
> **Important:** To use this feature, you need to be registered as a MONEI partner and use your partner API key. Please contact connect@monei.com to register as a partner.

### Managing Multiple Merchant Accounts

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

use Monei\Model\CreatePaymentRequest;

// Initialize with your partner API key
$monei = new Monei\MoneiClient('YOUR_PARTNER_API_KEY');

// Set a custom User-Agent for your platform
$monei->setUserAgent('MONEI/YourPlatform/1.0.0');

// Function to process payments for multiple merchants
function processPaymentsForMerchants($monei, $merchantAccounts) {
    $results = [];

    foreach ($merchantAccounts as $merchantId) {
        // Set the current merchant account
        $monei->setAccountId($merchantId);

        // Process payment for this merchant
        try {
            $request = new CreatePaymentRequest([
                'amount' => 1000,
                'order_id' => 'order-' . $merchantId . '-' . time(),
                'currency' => 'EUR'
            ]);
            
            $payment = $monei->payments->create($request);
            $results[$merchantId] = [
                'success' => true,
                'payment' => $payment
            ];
        } catch (Exception $e) {
            $results[$merchantId] = [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    return $results;
}

// Example usage
$merchantAccounts = ['merchant_1', 'merchant_2', 'merchant_3'];
$results = processPaymentsForMerchants($monei, $merchantAccounts);
print_r($results);
?>
```

## Connect with MONEI for Shop Plugins

`Monei\Connect` runs the "Connect with MONEI" flow of the WooCommerce, PrestaShop, Magento and Sylius plugins. The merchant signs in to MONEI and consents. The shop then gets its own scoped API key (`mk_...`) and signing secret (`mksec_...`) for each mode, Live and Test. Each method is static. The client is `woocommerce`, `prestashop`, `magento` or `sylius`.

### Starting a Connect

When the settings page renders, check the callback URL that the start route will send. Show "Use manual keys" instead of the Connect button when `callbackProblem` returns a code or `canonicalRedirectUri` throws:

```php
use Monei\Connect;

try {
    $redirectUri = Connect::canonicalRedirectUri($callbackUrl);
    $problem = Connect::callbackProblem('woocommerce', $redirectUri);
} catch (\InvalidArgumentException $e) {
    $problem = 'invalid';
}
$showConnectButton = $problem === null;
```

- `canonicalRedirectUri` gives the canonical form that MONEI requires: lower-case scheme and host, an IDN host as punycode, no default port and `/` for an empty path. A non-ASCII host needs ext-intl; without it, the method throws.
- `callbackProblem` returns the code that MONEI would refuse the URI with, such as `notHttps`, `localhost`, `moneiHost`, `callbackDepth` or `nameLength`, or `null`. It makes no request. MONEI can still refuse a URI that passes, for example a blocked host. The merchant then sees the error on the MONEI page.

Run `start` only when an admin clicks the button, never when the page renders:

```php
$start = Connect::start('woocommerce', $redirectUri);
// Store $start['verifier'] and $redirectUri under $start['state'] for 20 minutes
header('Location: ' . $start['url']);
```

### Handling the Callback

MONEI redirects to the callback URL with `code` and `state`. Accept the request only when `state` is stored and younger than 20 minutes, and delete the entry before you continue, so that a `state` is used once. Continue only when your delete removed the entry: of two callbacks at the same time, only one may continue. Only an admin route of the shop may store an entry, so that each `state` comes from an admin of that shop. Keep the admin session in the entry, and accept the callback only in that session. Keep the shop (or store scope) in the entry, and save the keys for that shop. Then exchange the code:

```php
use Monei\ConnectException;

try {
    $result = Connect::exchange($_GET['code'], $entry['verifier'], 'woocommerce', $entry['redirectUri']);
} catch (ConnectException $e) {
    // $e->getError(): invalid_request, invalid_client, invalid_grant, access_denied or temporarily_unavailable
}
```

The result has a `live` and a `test` entry for each mode that got a key, and `errors` for each mode that did not:

```php
[
    'test' => ['accountId' => '...', 'apiKey' => 'mk_...', 'signingSecret' => 'mksec_...'],
    'errors' => ['live' => 'not_approved'],
]
```

- `test.accountId` is the test account of the merchant, not the live account.
- An `errors` code is `blocked`, `ineligible`, `cap` (the account has too many keys: revoke unused keys in the MONEI Dashboard), `not_approved` (no Live key before the account is approved) or `temporarily_unavailable`.
- A result can have only `errors`, when MONEI refuses both modes.
- Make one test call with each new key before you replace the stored credentials.
- Verify callbacks with the new signing secret, as in [Signing Secrets](#signing-secrets). A callback of a payment made with an older key has no `v2` of the new secret. When `v2` does not verify, take only the payment `id` from the body, get that payment with your key (`$monei->payments->get($id)`), and use the payment you got, not the body.
- A malformed answer from MONEI, for example an empty key, or keys and an `errors` code for the same mode, throws a `ConnectException` with `temporarily_unavailable`.
- The exchange waits up to 35 seconds. The message of a `ConnectException` never holds a key or a secret.

`start` and `exchange` take the broker base URL as an optional last argument. The default is `https://oauth.monei.com` (`Connect::BASE_URL`). Change it only to test against a development broker.

## Development

### Building the SDK

The SDK is built using OpenAPI Generator. To build the SDK from the OpenAPI specification:

```bash
# Install dependencies
pnpm install

# Generate SDK from remote OpenAPI spec
pnpm run build

# Generate SDK from local OpenAPI spec
pnpm run build:local
```

## Tests

To run the unit tests:

```bash
composer install
./vendor/bin/phpunit
```

## Code Style

This project follows the [PSR-12](https://www.php-fig.org/psr/psr-12/) coding standard. We use [PHP CS Fixer](https://github.com/FriendsOfPHP/PHP-CS-Fixer) to enforce the coding standards.

To check the code style:

```bash
composer cs-check
```

To automatically fix code style issues:

```bash
composer cs-fix
```

## Documentation

For the full documentation, check our [Documentation portal](https://docs.monei.com/).

For a comprehensive overview of all MONEI features and integration options, visit our [main documentation portal](https://docs.monei.com/). There you can explore guides for:

- Using a prebuilt payment page with MONEI Hosted payment page
- Building a custom checkout with MONEI UI components
- Integrating with multiple e-commerce platforms
- Connecting with business platforms and marketplaces