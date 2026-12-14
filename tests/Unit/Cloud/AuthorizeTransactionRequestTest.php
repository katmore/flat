<?php
namespace flat\test\Unit\Cloud;
use PHPUnit\Framework\TestCase;
use flat\cloud\authorize;
use flat\test\Support\AuthorizeCustomerFixture;
use flat\test\Support\AuthorizeGatewayDouble as Gateway;

/**
 * KD-105: create_transaction() sends the request Authorize.Net defines for each kind of transaction, and reads the
 * answer. The SDK's HTTP client records what it would send and answers with a transaction response of the shape
 * Authorize.Net documents; a pass proves flat agrees with that reading, not what the gateway does.
 */
class AuthorizeTransactionRequestTest extends TestCase
{
    private function reply($code, $reasonCode, $reasonText, $authCode, array $extra = [])
    {
        $detail = $code == 2 || $code == 3
            ? ['errors'=>[['errorCode'=>$reasonCode, 'errorText'=>$reasonText]]]
            : ['messages'=>[['code'=>$reasonCode, 'description'=>$reasonText]]];
        return Gateway::ok(['transactionResponse'=>[
            'responseCode'=>(string) $code, 'authCode'=>$authCode, 'avsResultCode'=>'Y', 'transId'=>'60000000001',
            'accountNumber'=>'XXXX1111', 'accountType'=>'Visa',
        ] + $detail + $extra]);
    }

    private function customer($reply)
    {
        $customer = new AuthorizeCustomerFixture;
        $customer->gateway->replies = [$reply];
        return $customer;
    }

    public static function transactionKinds()
    {
        return [['authcapture', 'profileTransAuthCapture', 'profileTransAuthOnly'], ['authonly', 'profileTransAuthOnly', 'profileTransAuthCapture']];
    }

    /** @dataProvider transactionKinds */
    public function testEachKindBecomesTheRequestAuthorizeNetDefines($kind, $element, $other)
    {
        $customer = $this->customer($this->reply(1, '1', 'This transaction has been approved.', 'ABC123'));
        $fields = ['amount'=>'5.00', 'customerProfileId'=>'1001', 'customerPaymentProfileId'=>'2001'];
        $response = $customer->create_transaction(['transaction'=>['transactionType'=>$kind] + $fields]);

        $this->assertInstanceOf(authorize\customer\transaction\response\success::class, $response);
        $this->assertSame('APPROVED', $response->status);
        $this->assertSame('ABC123', $response->authorization_code);

        list($name, $sent) = $customer->gateway->request();
        $this->assertSame('createCustomerProfileTransactionRequest', $name);
        $this->assertSame([$element], array_keys($sent['transaction']));
        $this->assertSame($fields, $sent['transaction'][$element]);
        $this->assertArrayNotHasKey('type', $sent['transaction'][$element], 'no field Authorize.Net does not define');
    }

    public function testEveryFieldOfATransactionReachesTheRequest()
    {
        $customer = $this->customer($this->reply(1, '1', 'This transaction has been approved.', 'ABC123'));
        $customer->create_transaction(['authcapture'=>[
            'amount'=>'12.34',
            'tax'=>(object) ['amount'=>'1.00', 'name'=>'tax', 'description'=>'sales tax'],
            'shipping'=>['amount'=>'2.00', 'name'=>'post'],
            'duty'=>(object) ['amount'=>'0.50'],
            'lineItems'=>[(object) ['itemId'=>'sku-1', 'name'=>'thing', 'quantity'=>'2', 'unitPrice'=>'4.00', 'taxable'=>true], ['itemId'=>'sku-2', 'name'=>'other', 'quantity'=>'1', 'unitPrice'=>'1.00']],
            'customerProfileId'=>'1001', 'customerPaymentProfileId'=>'2001', 'customerShippingAddressId'=>'3001',
            'order'=>(object) ['invoiceNumber'=>'inv-1', 'description'=>'an order', 'purchaseOrderNumber'=>'po-1'],
            'taxExempt'=>false, 'recurringBilling'=>true, 'cardCode'=>'123',
        ]]);
        $sent = $customer->gateway->request()[1]['transaction']['profileTransAuthCapture'];
        $this->assertSame('12.34', $sent['amount']);
        $this->assertSame(['amount'=>'1.00', 'name'=>'tax', 'description'=>'sales tax'], $sent['tax']);
        $this->assertSame(['amount'=>'2.00', 'name'=>'post'], $sent['shipping']);
        $this->assertSame(['amount'=>'0.50'], $sent['duty']);
        $this->assertCount(2, $sent['lineItems']['lineItem'] ?? $sent['lineItems']);
        $this->assertSame('3001', $sent['customerShippingAddressId']);
        $this->assertSame(['invoiceNumber'=>'inv-1', 'description'=>'an order', 'purchaseOrderNumber'=>'po-1'], $sent['order']);
        $this->assertTrue($sent['recurringBilling']);
        $this->assertArrayNotHasKey('taxExempt', $sent, 'an empty value is left out');
        $this->assertSame('123', $sent['cardCode']);
    }

    /** @dataProvider unknownFields */
    public function testAFieldAuthorizeNetDoesNotDefineStopsBeforeAnyRequest($fields)
    {
        $customer = $this->customer($this->reply(1, '1', 'approved', 'ABC123'));
        try { $customer->create_transaction(['authcapture'=>['amount'=>'1.00'] + $fields]); }
        catch (authorize\bad_param $error) { $this->assertSame([], $customer->gateway->sent); return; }
        $this->fail('bad_param was not raised');
    }
    public static function unknownFields()
    {
        return [[['tax'=>['colour'=>'red']]], [['order'=>['colour'=>'red']]], [['lineItems'=>[['colour'=>'red']]]], [['lineItems'=>'thing']], [['taxExempt'=>'perhaps']], [['order'=>'thing']]];
    }

    public function testADeclinedAnswerIsAFailureWithItsReason()
    {
        $customer = $this->customer($this->reply(2, '2', 'This transaction has been declined.', ''));
        $response = $customer->create_transaction(['authcapture'=>['amount'=>'5.00', 'customerProfileId'=>'1001', 'customerPaymentProfileId'=>'2001']]);
        $this->assertInstanceOf(authorize\customer\transaction\response\failure::class, $response);
        $this->assertSame('DECLINED', $response->status);
        $this->assertSame('2', $response->reason_code);
        $this->assertSame('This transaction has been declined.', $response->reason);
        $this->assertNull($response->response_subcode, 'the current API has no equivalent: Q81');
    }

    public function testTheKindIsCheckedByTheAdapterItself()
    {
        // The adapter checks the kind: an authonly object cannot be sent as an authcapture.
        $adapter = new authorize\customer\transaction\authcapture\AuthorizeNetTransaction(new authorize\customer\transaction\authcapture(['amount'=>'1.00']));
        $this->assertSame('1.00', $adapter->amount);
        $this->expectException(authorize\bad_param::class);
        new authorize\customer\transaction\authcapture\AuthorizeNetTransaction(new authorize\customer\transaction\authonly());
    }
}
