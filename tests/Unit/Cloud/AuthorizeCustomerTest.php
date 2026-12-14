<?php
namespace flat\test\Unit\Cloud;
use PHPUnit\Framework\TestCase;
use flat\cloud\authorize;
use flat\test\Support\AuthorizeCustomerFixture;
use flat\test\Support\AuthorizeGatewayDouble as Gateway;

/**
 * flat's customer handler on the current Authorize.Net API. The SDK's HTTP client is replaced (see
 * AuthorizeGatewayDouble); the requests it records are exactly what would be posted, and what a test proves is
 * what flat sends and how flat reads an answer, not what Authorize.Net does with it.
 */
class AuthorizeCustomerTest extends TestCase
{
    private function customer(...$replies)
    {
        $customer = new AuthorizeCustomerFixture;
        $customer->gateway->replies = $replies;
        return $customer;
    }
    private static function profileReply() { return Gateway::ok(['customerProfileId'=>'profile-42']); }

    public function testRequestsCarryTheCredentialsAndGoToTheEndPointOfTheHandler()
    {
        $customer = $this->customer(Gateway::ok());
        $customer->delete_paymethod(['customerProfileId'=>'42','customerPaymentProfileId'=>'7']);
        list($name, $fields) = $customer->gateway->request();
        $this->assertSame('deleteCustomerPaymentProfileRequest', $name);
        $this->assertSame(['name'=>'local-login','transactionKey'=>'local-key'], $fields['merchantAuthentication']);
        $this->assertSame('https://gateway.invalid/xml/v1/request.api', $customer->gateway->urls[0]);
    }
    public function testGetMapsProfileAndMissingProfileReturnsNull()
    {
        $customer = $this->customer(Gateway::ok(), Gateway::ok(['profile'=>['customerProfileId'=>'42','email'=>'local@example.invalid']]));
        $this->assertNull($customer->get(['customerProfileId'=>'42']));
        $profile = $customer->get(['customerProfileId'=>'42']);
        $this->assertSame('42', $profile->id);
        $this->assertSame('local@example.invalid', $profile->email);
        $this->assertNull($profile->description);
        list($name, $fields) = $customer->gateway->request(1);
        $this->assertSame('getCustomerProfileRequest', $name);
        $this->assertSame('42', $fields['customerProfileId']);
    }

    public function testProfileAliasDoesNotReplaceExplicitId()
    {
        $profile = new authorize\customer\profile(['id'=>'original', 'customerProfileId'=>'alias']);
        $this->assertSame('original', $profile->id);
        $dto = new authorize\customer\profile_Customer($profile);
        $this->assertSame('original', $dto->customerProfileId);
    }

    public function testProfileFieldsReachTheProfileObject()
    {
        $profile = new authorize\customer\profile(['merchantCustomerId'=>'m-1', 'description'=>'a customer', 'email'=>'a@example.invalid']);
        $dto = new authorize\customer\profile_Customer($profile);
        $this->assertSame('m-1', $dto->merchantCustomerId);
        $this->assertSame('a customer', $dto->description);
        $this->assertSame('a@example.invalid', $dto->email);
        $this->assertNull($dto->customerProfileId);
        $this->assertSame([], $dto->paymentProfiles);
        $this->assertSame([], $dto->shipToList);
    }

    public function testProfileFieldsReachTheRequest()
    {
        $customer = $this->customer(self::profileReply());
        $this->assertSame('profile-42', $customer->create(['merchantCustomerId'=>'m-1', 'description'=>'a customer', 'email'=>'a@example.invalid']));
        list($name, $fields) = $customer->gateway->request();
        $this->assertSame('createCustomerProfileRequest', $name);
        $this->assertSame(['merchantCustomerId'=>'m-1', 'description'=>'a customer', 'email'=>'a@example.invalid'], $fields['profile']);
    }

    /** @dataProvider createModes */
    public function testCreateForwardsValidationMode($options, $expected)
    {
        $customer = $this->customer(self::profileReply());
        $this->assertSame('profile-42', $customer->create($options + ['email'=>'local@example.invalid', 'payment'=>['billTo'=>['firstName'=>'Local']]]));
        list($name, $fields) = $customer->gateway->request();
        $this->assertSame('createCustomerProfileRequest', $name);
        $this->assertSame('local@example.invalid', $fields['profile']['email']);
        $this->assertSame($expected, $fields['validationMode'] ?? 'none');
    }
    /** @dataProvider createModes */
    public function testWithoutAPaymentTheValidationModeIsAlwaysNone($options)
    {
        // Authorize.Net refuses any validation mode for a profile without payment profiles (E00013, seen on the sandbox).
        $customer = $this->customer(self::profileReply());
        $customer->create($options + ['email'=>'local@example.invalid']);
        list(, $fields) = $customer->gateway->request();
        $this->assertArrayNotHasKey('validationMode', $fields);
        $this->assertArrayNotHasKey('paymentProfiles', $fields['profile']);
    }
    public static function createModes()
    {
        return [[[], 'liveMode'], [['validate'=>true], 'liveMode'], [['validate'=>false], 'none'],
            [['validate'=>'liveMode'], 'liveMode'], [['validate'=>'none'], 'none'],
            [['validationMode'=>'testMode'], 'testMode'], [['validate'=>123], 'liveMode']];
    }

    public function testExplicitPaymentObjectIsPartOfTheProfile()
    {
        $customer = $this->customer(self::profileReply());
        $payment = new class extends authorize\customer\payment_profile { public function get_data_type() { return 'fixture'; } };
        $payment->billTo = new authorize\customer\billTo(['firstName'=>'Local']);
        $customer->create(['description'=>'local customer', 'payment'=>$payment]);
        list(, $fields) = $customer->gateway->request();
        $this->assertSame('Local', $fields['profile']['paymentProfiles'][0]['billTo']['firstName']);
    }

    /** @dataProvider invalidRequests */
    public function testInvalidRequestsStopBeforeAnyRequestIsSent($method, $params, $exception)
    {
        $customer = $this->customer(Gateway::ok());
        try { $customer->$method($params); }
        catch (\Throwable $error) {
            $this->assertInstanceOf($exception, $error);
            $this->assertSame([], $customer->gateway->sent);
            return;
        }
        $this->fail('Expected validation failure');
    }
    public function testCaptureOnlyIsGoneBecauseAuthorizeNetWithdrewIt()
    {
        $this->assertFalse(class_exists(authorize\customer\transaction::class.'\\captureonly'));
        $this->assertFalse(method_exists(authorize\customer::class, 'captureonly'));
    }
    public static function invalidRequests()
    {
        $missing = authorize\missing_required_param::class; $bad = authorize\bad_param::class;
        return [['get', [], $missing], ['update', [], $missing], ['update', ['id'=>'42'], $bad],
            ['create', [], $bad], ['create', ['email'=>'a', 'validate'=>'invalid'], $bad],
            ['create', ['email'=>'a', 'payment'=>'invalid'], $bad],
            ['create', ['email'=>'a', 'payment'=>[]], $bad],
            ['create_paymethod', [], $missing], ['update_paymethod', [], $missing],
            ['update_paymethod', ['customerPaymentProfileId'=>'7'], $missing],
            ['delete_paymethod', [], $missing], ['delete_paymethod', ['customerPaymentProfileId'=>'7'], $missing],
            ['create_transaction', [], $missing], ['create_transaction', ['transaction'=>new \stdClass], $bad],
            ['create_transaction', ['transaction'=>'invalid'], $bad],
            ['create_transaction', ['transaction'=>[]], $missing],
            ['create_transaction', ['transaction'=>['transactionType'=>'unknown']], $bad],
            ['create_transaction', ['transaction'=>['transactionType'=>'captureonly','amount'=>'1.00']], $bad],
            ['create_transaction', ['captureonly'=>['amount'=>'1.00']], $missing],
            ['create_transaction', ['authonly'=>false], $bad]];
    }

    /** @dataProvider profileIds */
    public function testUpdateAndDeleteForwardIds($params)
    {
        $customer = $this->customer(Gateway::ok(), Gateway::ok());
        $this->assertNull($customer->update($params + ['email'=>'updated@example.invalid']));
        list($name, $fields) = $customer->gateway->request();
        $this->assertSame('updateCustomerProfileRequest', $name);
        $this->assertSame(['email'=>'updated@example.invalid', 'customerProfileId'=>'42'], $fields['profile']);
        $this->assertNull($customer->delete_paymethod(['customerProfileId'=>'42','customerPaymentProfileId'=>'7']));
        list($name, $fields) = $customer->gateway->request(1);
        $this->assertSame('deleteCustomerPaymentProfileRequest', $name);
        $this->assertSame(['42','7'], [$fields['customerProfileId'], $fields['customerPaymentProfileId']]);
    }
    public static function profileIds() { return [[['id'=>'42']], [['customerProfileId'=>'42']]]; }

    /** @dataProvider failingCalls */
    public function testGatewayRejectionBecomesResponseError($method, $params)
    {
        $customer = $this->customer(Gateway::error('E00040', 'The record cannot be found.'));
        try { $customer->$method($params); }
        catch (authorize\response_error $error) {
            $this->assertSame('E00040', $error->get_message_code());
            $this->assertSame('The record cannot be found.', $error->get_message_text());
            $this->assertStringContainsString('E00040', $error->getMessage());
            return;
        }
        $this->fail('response_error was not raised');
    }
    public static function failingCalls()
    {
        return [['get',['customerProfileId'=>'42']], ['update',['id'=>'42','email'=>'a']],
            ['create',['email'=>'a']], ['delete_paymethod',['customerProfileId'=>'42','customerPaymentProfileId'=>'7']]];
    }

    /** @dataProvider retiredOperations */
    public function testRetiredConvenienceOperationsFailClearlyWithoutCallingTheGateway($method,array $arguments,$hint)
    {
        $customer = $this->customer();
        try {
            $customer->$method(...$arguments);
            $this->fail("$method() should be retired");
        } catch (\BadMethodCallException $e) {
            $this->assertStringContainsString("$method() is not implemented".$hint, $e->getMessage());
        }
        $this->assertSame([], $customer->gateway->sent);
    }
    public static function retiredOperations()
    {
        $useCreate = function ($type) { return "; use create_transaction() with transactionType '$type'"; };
        return [
            'void' => ['void_transaction', [[]], ''],
            'refund' => ['refund_transaction', [[]], ''],
            'get' => ['get_transaction', [[]], ''],
            'authonly' => ['authonly', ['42','7','1.00'], $useCreate('authonly')],
            'authcapture' => ['authcapture', ['42','7','1.00'], $useCreate('authcapture')],
        ];
    }
    public function testMissingPaymentIdDoesNotRaiseAnIndexZeroNotice()
    {
        $customer = $this->customer(Gateway::ok());
        $previous = set_error_handler(function ($severity,$message,$file,$line) { throw new \ErrorException($message,0,$severity,$file,$line); });
        try {
            $this->expectException(authorize\unexpected_response::class);
            $customer->create_paymethod(['customerProfileId'=>'42','payment'=>['billTo'=>['firstName'=>'Local']]]);
        } finally { restore_error_handler(); }
    }
    /** @dataProvider rejectedPaymentMethods */
    public function testPaymentMethodRejectionUsesExistingResponseError($method,$params)
    {
        $customer = $this->customer(Gateway::error('E00007', 'User authentication failed due to invalid authentication values.'));
        $this->expectException(authorize\response_error::class);
        $customer->$method($params);
    }
    public static function rejectedPaymentMethods()
    {
        $payment = ['billTo'=>['firstName'=>'Local']];
        return [['create_paymethod',['customerProfileId'=>'42','payment'=>$payment]], ['update_paymethod',['customerProfileId'=>'42','customerPaymentProfileId'=>'7','payment'=>$payment]]];
    }

    private static function transactionReply($code = '1', $extra = [])
    {
        return Gateway::ok(['transactionResponse'=>[
            'responseCode'=>$code, 'authCode'=>'local-auth', 'transId'=>'60000000001',
            'messages'=>[['code'=>'1', 'description'=>'This transaction has been approved.']],
        ] + $extra]);
    }
    /** @dataProvider transactionSpecifications */
    public function testTransactionSpecificationsNormalizeAndReachTheGateway($params,$element,$class)
    {
        $customer = $this->customer(self::transactionReply());
        $response = $customer->create_transaction($params);
        $this->assertInstanceOf(authorize\customer\transaction\response\success::class,$response);
        $this->assertSame('APPROVED',$response->status); $this->assertSame('local-auth',$response->authorization_code);
        list($name, $fields) = $customer->gateway->request();
        $this->assertSame('createCustomerProfileTransactionRequest',$name);
        $this->assertSame([$element], array_keys($fields['transaction']));
    }
    public static function transactionSpecifications()
    {
        $rows = [];
        foreach (['authcapture'=>'profileTransAuthCapture','authonly'=>'profileTransAuthOnly'] as $kind=>$element) {
            $label = $kind === 'authcapture' ? 'AuthCapture' : 'AuthOnly';
            $class = authorize\customer\transaction::class.'\\'.$kind;
            $rows[] = [[$kind=>['amount'=>'1.00']],$element,$class];
            $rows[] = [[$kind=>new $class],$element,$class];
            $rows[] = [['transaction'=>['transactionType'=>$label,'amount'=>'1.00']],$element,$class];
            $rows[] = [['transaction'=>['transactionType'=>$kind]],$element,$class];
            $rows[] = [['transaction'=>new $class,'authonly'=>false],$element,$class];
        }
        return $rows;
    }
    public function testTransactionRejectionIsPropagatedBeforeDecoding()
    {
        $customer = $this->customer(Gateway::error('E00027', 'The transaction was unsuccessful.'));
        $this->expectException(authorize\response_error::class);
        $customer->create_transaction(['authcapture'=>[]]);
    }
    public function testAnApprovedAnswerWithoutATransactionResponseIsUnexpected()
    {
        $customer = $this->customer(Gateway::ok());
        $this->expectException(authorize\unexpected_response::class);
        $customer->create_transaction(['authcapture'=>['amount'=>'1.00']]);
    }
}
