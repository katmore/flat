<?php
namespace flat\test\Unit\Cloud;
use PHPUnit\Framework\TestCase;
use flat\cloud\authorize;

/** The SDK's HTTP client without the network: records each request body and answers from a queue. */
class ScriptedHttpClient extends \net\authorize\util\HttpClient
{
    public $sent = [];
    public $replies = [];
    public function _sendRequest($request)
    {
        $this->sent[] = $request;
        $reply = array_shift($this->replies);
        if ($reply instanceof \Throwable) throw $reply;
        return $reply;
    }
}

/**
 * The subscription wrapper with flat's real ARB client and the real SDK request and response classes, offline:
 * only the HTTP transport is replaced (KD-101, KD-102, KD-98). What this proves is flat's reading of the SDK's JSON
 * request and response format; it does not prove what the live service accepts.
 */
class AuthorizeSubscriptionSdkTest extends TestCase
{
    /** A reply as the service sends it, with the byte-order mark real replies start with. */
    private static function reply($body = [], $result = 'Ok', $code = 'I00001', $text = 'Successful.')
    {
        return "\xEF\xBB\xBF" . json_encode($body + ['messages'=>['resultCode'=>$result, 'message'=>[['code'=>$code, 'text'=>$text]]]]);
    }

    private function wrap($http)
    {
        $arb = new authorize\AuthorizeNetARB('login', 'key', 'https://apitest.authorize.net');
        $arb->setHttpClient($http);
        return new class($arb) extends authorize\subscription {
            private $arb;
            public function __construct($arb) { $this->arb = $arb; }
            protected function _get_login_id() { return 'login'; }
            protected function _get_transaction_key() { return 'key'; }
            protected function _get_end_point() { return 'https://apitest.authorize.net'; }
            protected function _prepare_AuthorizeNetRequest($client) { return $client; }
            protected function _get_ARB() { return $this->arb; }
            public function void_transaction(array $params) { throw new \LogicException('unused'); }
            public function refund_transaction(array $params) { throw new \LogicException('unused'); }
            public function create_transaction(array $params) { throw new \LogicException('unused'); }
        };
    }

    /** A wrapper whose client answers from a queue instead of the network. */
    private function service(array $replies, &$http = null)
    {
        $http = new ScriptedHttpClient();
        $http->replies = $replies;
        return $this->wrap($http);
    }

    public function testGetInfoReadsTheListResponseTheSdkParses()
    {
        $service = $this->service([
            self::reply(['status'=>'active']),
            self::reply(['totalNumInResultSet'=>1, 'subscriptionDetails'=>[['id'=>3001, 'name'=>'flat test', 'status'=>'active']]]),
        ], $http);
        $info = $service->get_info(['subscriptionId'=>'3001']);
        $this->assertSame('flat test', $info->name);
        $this->assertSame(3001, $info->id);
        $list = json_decode(substr($http->sent[1], strpos($http->sent[1], '{')), true)['ARBGetSubscriptionListRequest'];
        $this->assertSame('subscriptionActive', $list['searchType']);
        $this->assertEquals(['limit'=>1000, 'offset'=>1], $list['paging']);
    }

    public function testASubscriptionMissingFromTheListIsNotFound()
    {
        $service = $this->service([
            self::reply(['status'=>'active']),
            self::reply(['totalNumInResultSet'=>0, 'subscriptionDetails'=>[]]),
        ]);
        $this->expectException(authorize\subscription\not_found::class);
        $service->get_info(['subscriptionId'=>'3001']);
    }

    public function testEachCallSendsOnlyItsOwnData()
    {
        // One wrapper and one client, several calls: no call may carry the data of an earlier one (KD-101).
        $service = $this->service([self::reply(), self::reply(['status'=>'active']), self::reply()], $http);
        $service->update_amount(['subscriptionId'=>'9', 'amount'=>7]);
        $service->get_status(['subscriptionId'=>'9']);
        $service->cancel(['subscriptionId'=>'9']);
        $this->assertCount(3, $http->sent);
        $bodies = array_map(fn ($sent) => json_decode($sent, true), $http->sent);
        $this->assertSame(['ARBUpdateSubscriptionRequest'], array_keys($bodies[0]));
        $this->assertSame(['ARBGetSubscriptionStatusRequest'], array_keys($bodies[1]));
        $this->assertSame(['ARBCancelSubscriptionRequest'], array_keys($bodies[2]));
        $this->assertSame(7, $bodies[0]['ARBUpdateSubscriptionRequest']['subscription']['amount']);
        foreach ([1, 2] as $later) {
            $request = array_values($bodies[$later])[0];
            $this->assertSame('9', $request['subscriptionId']);
            $this->assertArrayNotHasKey('subscription', $request, 'a later request does not carry the earlier amount');
            $this->assertStringNotContainsString('amount', $http->sent[$later]);
            $this->assertSame(['name'=>'login', 'transactionKey'=>'key'], $request['merchantAuthentication']);
        }
    }

    public function testCreateSendsTheScheduleThePaymentAndTheOrder()
    {
        $service = $this->service([self::reply(['subscriptionId'=>'3001'])], $http);
        $id = $service->create([
            'amount'=>'12.34',
            'name'=>'flat order',
            'payment'=>[
                'cardNumber'=>'4111111111111111',
                'expirationDate'=>'2031-12',
                'schedule'=>['interval'=>['unit'=>'months', 'length'=>1], 'startDate'=>'2030-02-03', 'totalOccurrences'=>3],
            ],
            'order'=>['invoiceNumber'=>'inv-1', 'description'=>'a description'],
            'billTo'=>['firstName'=>'Flat', 'lastName'=>'Sandbox'],
        ]);
        $this->assertSame('3001', $id);
        $subscription = json_decode($http->sent[0], true)['ARBCreateSubscriptionRequest']['subscription'];
        $this->assertSame('flat order', $subscription['name']);
        $this->assertSame('12.34', $subscription['amount']);
        $this->assertSame(['interval'=>['length'=>1, 'unit'=>'months'], 'startDate'=>'2030-02-03', 'totalOccurrences'=>3], $subscription['paymentSchedule']);
        $this->assertSame(['creditCard'=>['cardNumber'=>'4111111111111111', 'expirationDate'=>'2031-12']], $subscription['payment']);
        $this->assertSame(['invoiceNumber'=>'inv-1', 'description'=>'a description'], $subscription['order']);
        $this->assertSame(['firstName'=>'Flat', 'lastName'=>'Sandbox'], $subscription['billTo']);
    }

    public function testAnAuthorizeNetErrorIsAResponseErrorNotNoResponse()
    {
        $service = $this->service([self::reply([], 'Error', 'E00007', 'User authentication failed due to invalid authentication values.')]);
        try { $service->get_status(['subscriptionId'=>'9']); $this->fail('response_error was not raised'); }
        catch (authorize\response_error $error) {
            $this->assertNotInstanceOf(authorize\no_response::class, $error);
            $this->assertSame('E00007', $error->get_message_code());
        }
    }

    /** @dataProvider unusableReplies */
    public function testNoUsableReplyRaisesNoResponseThatSaysWhatHappened($reply)
    {
        $calls = [
            fn ($service) => $service->get_status(['subscriptionId'=>'9']),
            fn ($service) => $service->update_amount(['subscriptionId'=>'9', 'amount'=>7]),
            fn ($service) => $service->cancel(['subscriptionId'=>'9']),
        ];
        foreach ($calls as $call) {
            $service = $this->service([$reply]);
            try { $call($service); }
            catch (authorize\no_response $error) {
                $this->assertInstanceOf(authorize\unexpected_response::class, $error);
                $this->assertStringContainsString('no usable reply from Authorize.Net', $error->getMessage());
                $this->assertStringContainsString('temporary issue', $error->getMessage());
                $this->assertStringContainsString('may or may not have been processed', $error->getMessage());
                continue;
            }
            $this->fail('no_response was not raised');
        }
    }
    public static function unusableReplies()
    {
        return [[false], [null], [''], ['not json at all'], ['<html><body>502 Bad Gateway</body></html>'], ['[]'], ['{}'], ['123'], ['"text"'],
            ['{"messages":{"resultCode":""}}'], [new \RuntimeException('Authorize.Net request failed: could not resolve host')]];
    }
}
