<?php
namespace flat\test\Unit\Cloud;
use PHPUnit\Framework\TestCase;
use flat\cloud\authorize;
use flat\test\Support\AuthorizeCustomerFixture;
use flat\test\Support\AuthorizeGatewayDouble as Gateway;

/**
 * KD-98: when Authorize.Net gives no usable answer (no reply at all, or one that is not its answer) flat's
 * customer handler raises no_response; before, the legacy SDK's empty response looked like a success.
 */
class AuthorizeCustomerNoResponseTest extends TestCase
{
    /** @dataProvider unusableReplies */
    public function testNoUsableReplyRaisesNoResponseThatSaysWhatHappened($reply)
    {
        $customer = new AuthorizeCustomerFixture;
        $customer->gateway->replies = [$reply];
        try { $customer->update(['customerProfileId'=>'42', 'email'=>'a@example.invalid']); }
        catch (authorize\no_response $error) {
            $this->assertInstanceOf(authorize\unexpected_response::class, $error);
            $this->assertStringContainsString('no usable reply from Authorize.Net', $error->getMessage());
            $this->assertStringContainsString('temporary issue', $error->getMessage());
            $this->assertStringContainsString('may or may not have been processed', $error->getMessage());
            $this->assertCount(1, $customer->gateway->sent, 'the request was sent');
            return;
        }
        $this->fail('no_response was not raised');
    }
    public static function unusableReplies()
    {
        return [[false], [''], ['not json at all'], ['<html><body>502 Bad Gateway</body></html>'], ['<empty/>'], ['{}'], ['[]'], ['{"unexpected":true}']];
    }

    public function testNoReplyIsNoResponseForEveryCall()
    {
        $payment = ['billTo'=>['firstName'=>'Local']];
        $calls = [
            'get'=>['customerProfileId'=>'42'], 'create'=>['email'=>'a@example.invalid'],
            'create_paymethod'=>['customerProfileId'=>'42', 'payment'=>$payment],
            'update_paymethod'=>['customerProfileId'=>'42', 'customerPaymentProfileId'=>'7', 'payment'=>$payment],
            'delete_paymethod'=>['customerProfileId'=>'42', 'customerPaymentProfileId'=>'7'],
            'create_transaction'=>['authcapture'=>['amount'=>'1.00']],
        ];
        foreach ($calls as $method=>$params) {
            $customer = new AuthorizeCustomerFixture;
            try { $customer->$method($params); $this->fail("$method() did not raise no_response"); }
            catch (authorize\no_response $expected) { $this->assertCount(1, $customer->gateway->sent, $method); }
        }
    }

    public function testAnAuthorizeNetErrorIsStillAnAnswerNotNoResponse()
    {
        $customer = new AuthorizeCustomerFixture;
        $customer->gateway->replies = [Gateway::error('E00007', 'User authentication failed due to invalid authentication values.')];
        try { $customer->update(['customerProfileId'=>'42', 'email'=>'a@example.invalid']); }
        catch (authorize\response_error $error) {
            $this->assertNotInstanceOf(authorize\no_response::class, $error);
            $this->assertSame('E00007', $error->get_message_code());
            return;
        }
        $this->fail('response_error was not raised');
    }

    public function testAReplyWithABomIsAnAnswer()
    {
        // Authorize.Net's real answers start with a UTF-8 byte-order mark.
        $customer = new AuthorizeCustomerFixture;
        $customer->gateway->replies = ["\xEF\xBB\xBF".Gateway::ok(['customerProfileId'=>'1001'])];
        $this->assertSame('1001', $customer->create(['email'=>'a@example.invalid']));
    }
}
