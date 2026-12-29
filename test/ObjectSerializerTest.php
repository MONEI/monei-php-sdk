<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Monei\ObjectSerializer;
use Monei\Model\CreatePaymentRequest;
use Monei\Model\CreatePriceRequest;
use Monei\Model\Payment;
use Monei\Model\PaymentStatus;
use Monei\Model\PriceRecurring;
use DateTime;

class ObjectSerializerTest extends TestCase
{
    public function testSetDateTimeFormat()
    {
        // Save original format
        $reflectionClass = new \ReflectionClass(ObjectSerializer::class);
        $reflectionProperty = $reflectionClass->getProperty('dateTimeFormat');
        $reflectionProperty->setAccessible(true);
        $originalFormat = $reflectionProperty->getValue();

        // Test setting a new format
        ObjectSerializer::setDateTimeFormat('Y-m-d');
        $this->assertEquals('Y-m-d', $reflectionProperty->getValue());

        // Restore original format
        ObjectSerializer::setDateTimeFormat($originalFormat);
    }

    public function testSanitizeFilename()
    {
        $filename = 'test/file.txt';
        $sanitized = ObjectSerializer::sanitizeFilename($filename);
        $this->assertEquals('file.txt', $sanitized);
    }

    public function testSanitizeTimestamp()
    {
        $timestamp = '2023-01-01T12:00:00.123456789Z';
        $sanitized = ObjectSerializer::sanitizeTimestamp($timestamp);
        $this->assertEquals('2023-01-01T12:00:00.123456Z', $sanitized);
    }

    public function testToPathValue()
    {
        $value = 'test value';
        $pathValue = ObjectSerializer::toPathValue($value);
        $this->assertEquals('test%20value', $pathValue);
    }

    public function testToHeaderValue()
    {
        $value = 'test';
        $headerValue = ObjectSerializer::toHeaderValue($value);
        $this->assertEquals('test', $headerValue);
    }


    public function testToString()
    {
        $date = new DateTime('2023-01-01T12:00:00Z');
        $string = ObjectSerializer::toString($date);
        $this->assertEquals($date->format(DateTime::ATOM), $string);
    }

    public function testConvertBoolToQueryStringFormat()
    {
        $this->assertEquals(1, ObjectSerializer::convertBoolToQueryStringFormat(true));
        $this->assertEquals(0, ObjectSerializer::convertBoolToQueryStringFormat(false));
    }

    public function testSerializeCollection()
    {
        $collection = ['item1', 'item2', 'item3'];

        // Test 'csv' style
        $csv = ObjectSerializer::serializeCollection($collection, 'csv');
        $this->assertEquals('item1,item2,item3', $csv);

        // Test 'ssv' style
        $ssv = ObjectSerializer::serializeCollection($collection, 'ssv');
        $this->assertEquals('item1 item2 item3', $ssv);

        // Test 'tsv' style
        $tsv = ObjectSerializer::serializeCollection($collection, 'tsv');
        $this->assertEquals("item1\titem2\titem3", $tsv);

        // Test 'pipes' style
        $pipes = ObjectSerializer::serializeCollection($collection, 'pipes');
        $this->assertEquals('item1|item2|item3', $pipes);
    }

    public function testToQueryValueWithString()
    {
        $result = ObjectSerializer::toQueryValue('test', 'param', 'string');
        $this->assertEquals(['param' => 'test'], $result);
    }

    public function testToQueryValueWithArray()
    {
        $result = ObjectSerializer::toQueryValue(['item1', 'item2'], 'param', 'array', 'form', true);
        $this->assertEquals(['param' => ['item1', 'item2']], $result);
    }

    public function testToQueryValueWithObject()
    {
        $obj = new \stdClass();
        $obj->prop1 = 'value1';
        $obj->prop2 = 'value2';

        $result = ObjectSerializer::toQueryValue($obj, 'param', 'object', 'form', true);
        $this->assertEquals(['prop1' => 'value1', 'prop2' => 'value2'], $result);
    }

    public function testBuildQuery()
    {
        $data = [
            'param1' => 'value1',
            'param2' => ['subvalue1', 'subvalue2'],
            'param3' => true
        ];

        $query = ObjectSerializer::buildQuery($data);
        $this->assertEquals('param1=value1&param2=subvalue1&param2=subvalue2&param3=1', $query);
    }

    public function testSanitizeForSerializationWithScalar()
    {
        $result = ObjectSerializer::sanitizeForSerialization('test');
        $this->assertEquals('test', $result);
    }

    public function testSanitizeForSerializationWithNull()
    {
        $result = ObjectSerializer::sanitizeForSerialization(null);
        $this->assertNull($result);
    }

    public function testSanitizeForSerializationWithArray()
    {
        $data = ['item1', 'item2', null];
        $result = ObjectSerializer::sanitizeForSerialization($data);
        $this->assertEquals(['item1', 'item2', null], $result);
    }

    public function testSanitizeForSerializationWithDateTime()
    {
        $date = new DateTime('2023-01-01T12:00:00Z');
        $result = ObjectSerializer::sanitizeForSerialization($date);
        $this->assertEquals($date->format(DateTime::ATOM), $result);
    }

    public function testSanitizeForSerializationWithObject()
    {
        $obj = new \stdClass();
        $obj->prop1 = 'value1';
        $obj->prop2 = null;

        $result = ObjectSerializer::sanitizeForSerialization($obj);
        $this->assertIsObject($result);
        $this->assertEquals('value1', $result->prop1);
        $this->assertNull($result->prop2);
    }

    public function testDeserializeWithNull()
    {
        $result = ObjectSerializer::deserialize(null, 'string');
        $this->assertNull($result);
    }

    public function testDeserializeWithString()
    {
        $result = ObjectSerializer::deserialize('test', 'string');
        $this->assertEquals('test', $result);
    }

    public function testDeserializeWithInteger()
    {
        $result = ObjectSerializer::deserialize('123', 'int');
        $this->assertEquals(123, $result);
    }

    public function testDeserializeWithFloat()
    {
        $result = ObjectSerializer::deserialize('123.45', 'float');
        $this->assertEquals(123.45, $result);
    }

    public function testDeserializeWithBoolean()
    {
        $result = ObjectSerializer::deserialize('true', 'bool');
        $this->assertTrue($result);
    }

    public function testDeserializeWithArray()
    {
        $data = ['item1', 'item2'];
        $result = ObjectSerializer::deserialize($data, 'array');
        $this->assertEquals($data, $result);
    }

    public function testDeserializeWithDateTime()
    {
        $result = ObjectSerializer::deserialize('2023-01-01T12:00:00Z', '\DateTime');
        $this->assertInstanceOf(DateTime::class, $result);
        $this->assertEquals('2023-01-01T12:00:00+00:00', $result->format(DateTime::ATOM));
    }

    public function testDeserializeWithEnum()
    {
        $result = ObjectSerializer::deserialize('SUCCEEDED', PaymentStatus::class);
        $this->assertEquals(PaymentStatus::SUCCEEDED, $result);
    }

    /**
     * MONEI can add a payment method, a card brand or a status at any time. An
     * exception here makes a shop lose a payment that the buyer has paid.
     */
    public function testAPaymentKeepsValuesThatTheSdkDoesNotKnow()
    {
        $json = '{"id":"pay_1","amount":110,"currency":"EUR","livemode":true,"status":"NEW_STATUS",'
            . '"paymentMethod":{"method":"newMethod","card":{"brand":"newBrand","tokenizationMethod":"newWallet"}}}';

        $payment = ObjectSerializer::deserialize(json_decode($json), '\Monei\Model\Payment');

        $this->assertSame('NEW_STATUS', $payment->getStatus());
        $this->assertSame(110, $payment->getAmount());
        $this->assertSame('newMethod', $payment->getPaymentMethod()->getMethod());
        $this->assertSame('newBrand', $payment->getPaymentMethod()->getCard()->getBrand());
        $this->assertSame('newWallet', $payment->getPaymentMethod()->getCard()->getTokenizationMethod());
        $this->assertJsonStringEqualsJsonString($json, json_encode($payment));
    }

    public function testAMethodListKeepsAMethodThatTheSdkDoesNotKnow()
    {
        $methods = ObjectSerializer::deserialize(
            json_decode('{"livemode":true,"paymentMethods":["card","newMethod"],"metadata":{}}'),
            '\Monei\Model\PaymentMethods'
        );

        $this->assertSame(['card', 'newMethod'], $methods->getPaymentMethods());
    }

    public function testARequestStillRefusesAnUnknownEnumValue()
    {
        $request = new CreatePaymentRequest(['amount' => 110, 'transaction_type' => 'NEW_TYPE']);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('PaymentTransactionType');
        ObjectSerializer::sanitizeForSerialization($request);
    }

    /** The interval is in a nested model whose own name is not a request name. */
    public function testARequestStillRefusesAnUnknownEnumValueInANestedModel()
    {
        $request = new CreatePriceRequest(['recurring' => new PriceRecurring(['interval' => 'newInterval'])]);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('PriceInterval');
        ObjectSerializer::sanitizeForSerialization($request);
    }

    public function testAnArrayRequestBodyStillRefusesAnUnknownEnumValueInANestedModel()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('PriceInterval');
        ObjectSerializer::sanitizeForSerialization(['recurring' => new PriceRecurring(['interval' => 'newInterval'])]);
    }

    /** Bug: the model named a class that does not exist, so this answer gave a fatal error. */
    public function testASubscriptionWithAllowedPaymentMethodsIsRead()
    {
        $subscription = ObjectSerializer::deserialize(
            json_decode('{"id":"sub_1","allowedPaymentMethods":["card","bizum"]}'),
            '\Monei\Model\Subscription'
        );

        $this->assertSame(['card', 'bizum'], $subscription->getAllowedPaymentMethods());
    }
}
