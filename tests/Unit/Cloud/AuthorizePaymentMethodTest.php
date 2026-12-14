<?php
namespace flat\test\Unit\Cloud;
use PHPUnit\Framework\TestCase;
use flat\cloud\authorize;
use flat\cloud\authorize\customer as c;
use flat\test\Support\AuthorizeCustomerFixture;
use flat\test\Support\AuthorizeGatewayDouble as Gateway;

/**
 * KD-100: payment methods (create_paymethod, update_paymethod, and a payment given to create) become the request
 * Authorize.Net defines. The SDK's HTTP client records what it would send, so no network is used.
 */
class AuthorizePaymentMethodTest extends TestCase
{
    /** A customer wrapper whose gateway answers with a success and records what it was sent. */
    private function customer()
    {
        $customer = new AuthorizeCustomerFixture;
        $customer->gateway->replies = [Gateway::ok(['customerPaymentProfileId'=>'2001', 'customerProfileId'=>'1001'])];
        return $customer;
    }

    private static function card()
    {
        return ['cardNumber'=>'4111111111111111', 'expirationDate'=>'2030-12', 'cardCode'=>'123'];
    }

    /** Built in the test, not in a data provider: providers run outside code coverage. */
    private function paymentSpecification($name)
    {
        $card = self::card();
        $person = ['firstName'=>'Flat', 'lastName'=>'Test'];
        switch ($name) {
            case 'array with a creditCard element': return ['billTo'=>$person, 'payment'=>['creditCard'=>$card]];
            case 'array with card fields': return ['billTo'=>$person, 'payment'=>$card];
            case 'array with a payment object': return ['billTo'=>new c\billTo($person), 'payment'=>new c\payment\creditCard($card)];
            case 'payment_profile object':
                $profile = new class extends c\payment_profile { public $customerType = 'individual'; public function get_data_type() { return 'creditCard'; } };
                $profile->billTo = new c\billTo($person);
                $profile->payment = new c\payment\creditCard($card);
                return $profile;
        }
        throw new \LogicException($name);
    }

    public static function paymentSpecifications()
    {
        return [['array with a creditCard element'], ['array with card fields'], ['array with a payment object'], ['payment_profile object']];
    }

    /** @dataProvider paymentSpecifications */
    public function testACardPaymentMethodBecomesTheRequestAuthorizeNetDefines($name)
    {
        $payment = $this->paymentSpecification($name);
        $customer = $this->customer();
        $this->assertSame('2001', $customer->create_paymethod(['customerProfileId'=>'1001', 'payment'=>$payment]));
        list($request, $fields) = $customer->gateway->request();
        $this->assertSame('createCustomerPaymentProfileRequest', $request);
        $this->assertSame('1001', $fields['customerProfileId']);
        $profile = $fields['paymentProfile'];
        $this->assertSame('Flat', $profile['billTo']['firstName']);
        $this->assertSame(self::card(), $profile['payment']['creditCard']);
        $this->assertArrayNotHasKey('bankAccount', $profile['payment'], 'an empty bank account is left out');
        $this->assertArrayNotHasKey('type', $profile['payment']['creditCard'], 'no field Authorize.Net does not define');
        $this->assertSame($name === 'payment_profile object' ? 'individual' : null, $profile['customerType'] ?? null);
    }

    public function testACustomerTypeIsSent()
    {
        $customer = $this->customer();
        $customer->create_paymethod(['customerProfileId'=>'1001', 'payment'=>['customerType'=>'business', 'payment'=>self::card()]]);
        $this->assertSame('business', $customer->gateway->request()[1]['paymentProfile']['customerType']);
    }

    public function testBankAccountFieldsWithoutAWrapperAreRecognised()
    {
        $customer = $this->customer();
        $customer->create_paymethod(['customerProfileId'=>'1001', 'payment'=>['payment'=>['routingNumber'=>'125000024', 'accountNumber'=>'12345678']]]);
        $this->assertSame('12345678', $customer->gateway->request()[1]['paymentProfile']['payment']['bankAccount']['accountNumber']);
    }

    public function testABankAccountPaymentMethodBecomesBankAccountRequest()
    {
        $customer = $this->customer();
        $customer->create_paymethod(['customerProfileId'=>'1001', 'payment'=>['payment'=>['bankAccount'=>[
            'accountType'=>'checking', 'routingNumber'=>'125000024', 'accountNumber'=>'12345678', 'nameOnAccount'=>'Flat Test']]]]);
        $payment = $customer->gateway->request()[1]['paymentProfile']['payment'];
        $this->assertSame('125000024', $payment['bankAccount']['routingNumber']);
        $this->assertSame('checking', $payment['bankAccount']['accountType']);
        $this->assertArrayNotHasKey('creditCard', $payment);
    }

    public function testUpdatingAPaymentMethodNamesTheMethodInsideThePaymentProfile()
    {
        $customer = $this->customer();
        $this->assertNull($customer->update_paymethod(['customerProfileId'=>'1001', 'customerPaymentProfileId'=>'2001', 'payment'=>['payment'=>self::card()]]));
        list($request, $fields) = $customer->gateway->request();
        $this->assertSame('updateCustomerPaymentProfileRequest', $request);
        $this->assertSame('1001', $fields['customerProfileId']);
        $this->assertSame('2001', $fields['paymentProfile']['customerPaymentProfileId']);
        $this->assertSame('4111111111111111', $fields['paymentProfile']['payment']['creditCard']['cardNumber']);
        $this->assertArrayNotHasKey('validationMode', $fields);
    }

    public function testAPaymentGivenToCreateAProfileIsPartOfTheProfile()
    {
        $customer = $this->customer();
        $customer->create(['email'=>'a@example.invalid', 'payment'=>['payment'=>self::card()]]);
        $profile = $customer->gateway->request()[1]['profile'];
        $this->assertSame('a@example.invalid', $profile['email']);
        $this->assertSame('4111111111111111', $profile['paymentProfiles'][0]['payment']['creditCard']['cardNumber']);
    }

    public function testAPaymentIsRequired()
    {
        $customer = $this->customer();
        foreach (['create_paymethod'=>['customerProfileId'=>'1'], 'update_paymethod'=>['customerProfileId'=>'1', 'customerPaymentProfileId'=>'2']] as $method=>$params) {
            try { $customer->$method($params); $this->fail("$method needs a payment"); }
            catch (authorize\missing_required_param $expected) { $this->assertSame([], $customer->gateway->sent); }
        }
    }

    /** @dataProvider invalidPayments */
    public function testAnInvalidPaymentStopsBeforeAnyRequest($payment)
    {
        $customer = $this->customer();
        try { $customer->create_paymethod(['customerProfileId'=>'1', 'payment'=>$payment]); $this->fail('bad_param was not raised'); }
        catch (authorize\bad_param $expected) { $this->assertSame([], $customer->gateway->sent); }
    }

    public static function invalidPayments()
    {
        $card = self::card();
        return [
            'a string' => ['card'],
            'nothing in it' => [[]],
            'both payment types' => [['payment'=>['creditCard'=>$card, 'bankAccount'=>['accountNumber'=>'1']]]],
            'payment without a type' => [['payment'=>['nothing'=>'useful']]],
            'payment that is not an array' => [['payment'=>'card']],
            'an unknown card field' => [['payment'=>['creditCard'=>$card + ['colour'=>'red']]]],
            'an unknown billTo field' => [['billTo'=>['nickname'=>'x'], 'payment'=>$card]],
            'billTo that is not fields' => [['billTo'=>'Flat', 'payment'=>$card]],
        ];
    }
}
