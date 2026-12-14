<?php
namespace flat\test\Unit\Cloud;
use PHPUnit\Framework\TestCase;
use flat\cloud\authorize;

class ArbResponseDouble
{
    public $status = 'ACTIVE';
    public $totals = 1;
    public $details = [];
    public $subscriptionId = 'sub-created';
    public function getSubscriptionId() { return $this->subscriptionId; }
    public function getStatus() { return $this->status; }
    public function getTotalNumInResultSet() { return $this->totals; }
    public function getSubscriptionDetails() { return $this->details; }
}
/** Stands in for flat's ARB client: like it, answers an error as a response_error. */
class ArbClientDouble
{
    public $calls = [];
    public $response;
    public $responses = [];
    public $error = false;
    public function __construct() { $this->response = new ArbResponseDouble; }
    public function __call($method,$arguments)
    {
        $this->calls[] = [$method,$arguments];
        if ($this->error) throw new authorize\response_error('E-local','local rejection');
        return $this->responses ? array_shift($this->responses) : $this->response;
    }
}
class PagingArbClientDouble extends ArbClientDouble
{
    public $offsets = [];
    public function __call($method,$arguments)
    {
        if ($method === 'getSubscriptionList') $this->offsets[] = $arguments[2];
        return parent::__call($method,$arguments);
    }
}
class CountingArbClientDouble extends ArbClientDouble
{
    public $count = 0;
    public function __call($method,$arguments) { $this->count++; return $this->response; }
}
function arbDetail($id = null, $name = null)
{
    $detail = new \net\authorize\api\contract\v1\SubscriptionDetailType();
    if ($id !== null) $detail->setId($id);
    if ($name !== null) $detail->setName($name);
    return $detail;
}
class SubscriptionFixture extends authorize\subscription
{
    public $client;
    public function __construct() { $this->client = new ArbClientDouble; }
    protected function _get_ARB() { return $this->client; }
    protected function _get_login_id() { return 'local-login'; }
    protected function _get_transaction_key() { return 'local-key'; }
    protected function _get_end_point() { return 'https://gateway.invalid'; }
    public function void_transaction(array $params) { throw new \LogicException('Not used by subscription tests'); }
    public function refund_transaction(array $params) { throw new \LogicException('Not used by subscription tests'); }
    public function create_transaction(array $params) { throw new \LogicException('Not used by subscription tests'); }
}
/** answers the status lookup, then rejects the list request */
class ListRejectingArbClientDouble extends ArbClientDouble
{
    public function __call($method,$arguments)
    {
        if ($method === 'getSubscriptionList') throw new authorize\response_error('E-local','local rejection');
        return parent::__call($method,$arguments);
    }
}
class BoundedSubscriptionFixture extends SubscriptionFixture
{
    const arb_search_max_tics = 2;
}
class NativeArbFixture extends SubscriptionFixture
{
    public $prepared = 0;
    protected function _prepare_AuthorizeNetRequest($client) { $this->prepared++; return $client; }
    protected function _get_ARB() { return $this->nativeClient(); }
    public function nativeClient() { return authorize\subscription::_get_ARB(); }
}
class AuthorizeSubscriptionTest extends TestCase
{
    private static function payment() { return ['creditCard'=>['cardNumber'=>'local-card']]; }
    private static function createParams() { return ['payment'=>self::payment()+['schedule'=>['interval'=>['unit'=>'months','length'=>1]]],'amount'=>'12.34']; }
    public function testNativeArbConstructionUsesTheApplicationPreparationHookAndCachesItsClient()
    {
        $service = new NativeArbFixture;
        $client = $service->nativeClient();
        $this->assertInstanceOf(authorize\AuthorizeNetARB::class,$client);
        $this->assertSame($client,$service->nativeClient()); $this->assertSame(1,$service->prepared);
    }
    /** @dataProvider requiredIdMethods */
    public function testExistingSubscriptionOperationsRequireTheirIdentifier($method)
    {
        $this->expectException(authorize\missing_required_param::class);
        (new SubscriptionFixture)->$method([]);
    }
    public static function requiredIdMethods() { return array_map(function ($m) { return [$m]; },['update_amount','update_paymethod','cancel','get_status','get_info']); }
    public function testUpdateAmountAndCancelPassValidatedIdentifiersToTheirClient()
    {
        $service = new SubscriptionFixture;
        $this->assertNull($service->update_amount(['subscriptionId'=>'sub','amount'=>12]));
        $this->assertSame('sub',$service->client->calls[0][1][0]);
        $this->assertSame(12,$service->client->calls[0][1][1]->getAmount());
        $this->assertNull($service->cancel(['subscriptionId'=>'sub']));
        $this->assertSame(['cancelSubscription',['sub']],$service->client->calls[1]);
    }
    public function testRetiredGetTransactionFailsClearlyWithoutCallingTheGateway()
    {
        $service = new SubscriptionFixture;
        $this->expectException(\BadMethodCallException::class);
        $this->expectExceptionMessage('authorize subscription get_transaction() is not implemented');
        try { $service->get_transaction([]); }
        finally { $this->assertSame([], $service->client->calls); }
    }
    /** @dataProvider invalidAmounts */
    public function testUpdateAmountRetainsItsExistingIntegerRestriction($params,$kind)
    {
        $this->expectException($kind); (new SubscriptionFixture)->update_amount(['subscriptionId'=>'sub']+$params);
    }
    public static function invalidAmounts() { return [[[],authorize\missing_required_param::class],[['amount'=>'12'],authorize\bad_param::class]]; }
    /** @dataProvider statusValues */
    public function testStatusAndUpdatabilityUseTheExistingStatusMethod($status,$expected)
    {
        $service = new SubscriptionFixture; $service->client->response->status = $status;
        $this->assertSame(strtolower($status),$service->get_status(['subscriptionId'=>'sub']));
        $this->assertSame($expected,$service->is_updatable(['subscriptionId'=>'sub']));
    }
    public static function statusValues() { return [['ACTIVE',true],['SUSPENDED',true],['CANCELLED',false]]; }
    /** @dataProvider rejectedOperations */
    public function testGatewayRejectionsUseTheDeclaredResponseError($method,$params)
    {
        $service = new SubscriptionFixture; $service->client->error = true;
        $this->expectException(authorize\response_error::class); $this->expectExceptionMessage('E-local');
        $service->$method(['subscriptionId'=>'sub']+$params);
    }
    public static function rejectedOperations()
    {
        return [['update_amount',['amount'=>12]],['cancel',[]],['get_status',[]],['update_paymethod',['payment'=>self::payment()]],['create',self::createParams()]];
    }
    /** @dataProvider paymentForms */
    public function testPaymentFormsProduceRealSdkSubscriptionObjects($payment,$property,$expected)
    {
        $service = new SubscriptionFixture;
        $this->assertNull($service->update_paymethod(['subscriptionId'=>'sub','payment'=>$payment]));
        $dto = $service->client->calls[0][1][1];
        $property = $property === 'cardNumber' ? fn ($d) => $d->getPayment()->getCreditCard()->getCardNumber() : fn ($d) => $d->getPayment()->getBankAccount()->getAccountNumber();
        $this->assertInstanceOf(\net\authorize\api\contract\v1\ARBSubscriptionType::class,$dto); $this->assertSame($expected,$property($dto));
    }
    public static function paymentForms()
    {
        return [[self::payment(),'cardNumber','local-card'],
            [['cardNumber'=>'raw-card'],'cardNumber','raw-card'],
            [['accountType'=>'checking','accountNumber'=>'raw-bank'],'accountNumber','raw-bank'],
            [['bankAccount'=>['accountNumber'=>'nested-bank']],'accountNumber','nested-bank'],
            [new authorize\subscription\payment\creditCard(['cardNumber'=>'typed-card']),'cardNumber','typed-card'],
            [['bankAccount'=>new authorize\subscription\payment\bankAccount(['accountNumber'=>'typed-bank'])],'accountNumber','typed-bank']];
    }
    /** @dataProvider rejectedPayments */
    public function testInvalidPaymentShapesFailBeforeClientTransmission($params,$kind)
    {
        $service = new SubscriptionFixture;
        try { $service->update_paymethod(['subscriptionId'=>'sub']+$params); $this->fail('Expected invalid payment'); }
        catch (\Exception $error) { $this->assertInstanceOf($kind,$error); $this->assertSame([],$service->client->calls); }
    }
    public static function rejectedPayments()
    {
        return [[[],authorize\missing_required_param::class],
            [['payment'=>['creditCard'=>[],'bankAccount'=>[]]],authorize\bad_param::class],
            [['payment'=>['creditCard'=>42]],authorize\bad_param::class],
            [['payment'=>[]],authorize\bad_param::class]];
    }
    public function testCreateMapsItsFieldsAndReturnsTheSubscriptionId()
    {
        $service = new SubscriptionFixture; $params=self::createParams();
        $params['order']=['name'=>'local order']; $params['billTo']=new authorize\subscription\billTo(['firstName'=>'Local']);
        $this->assertSame('sub-created',$service->create($params));
        $dto=$service->client->calls[0][1][0]; $this->assertSame('12.34',$dto->getAmount()); $this->assertSame('local order',$dto->getName());
        $this->assertSame('Local',$dto->getBillTo()->getFirstName());
        $this->assertSame('months',$dto->getPaymentSchedule()->getInterval()->getUnit()); $this->assertSame(1,$dto->getPaymentSchedule()->getInterval()->getLength());
        $params['order']=new authorize\subscription\order(['name'=>'object order']); $service->create($params);
        $this->assertSame('object order',$service->client->calls[1][1][0]->getName());
    }
    /** @dataProvider invalidCreate */
    public function testCreateRejectsMissingOrMalformedDocumentedFields($change,$kind)
    {
        $params=self::createParams();
        if ($change==='missing amount') unset($params['amount']);
        if ($change==='invalid amount') $params['amount']=false;
        if ($change==='missing schedule') unset($params['payment']['schedule']);
        if ($change==='invalid schedule') $params['payment']['schedule']='invalid';
        if ($change==='invalid order') $params['order']=42;
        $this->expectException($kind); (new SubscriptionFixture)->create($params);
    }
    public static function invalidCreate() { return [['missing amount',authorize\missing_required_param::class],['invalid amount',authorize\bad_param::class],['missing schedule',authorize\missing_required_param::class],['invalid schedule',authorize\bad_param::class],['invalid order',authorize\bad_param::class]]; }
    public function testCreateAcceptsAnExistingScheduleObject()
    {
        $service=new SubscriptionFixture; $params=self::createParams();
        $params['payment']['schedule']=new authorize\subscription\schedule(['interval'=>['unit'=>'months','length'=>1]]);
        $this->assertSame('sub-created',$service->create($params)); $this->assertCount(1,$service->client->calls);
    }
    public function testInfoSurfacesAListRejectionAfterSuccessfulStatusLookup()
    {
        $service=new SubscriptionFixture; $service->client=new ListRejectingArbClientDouble;
        $this->expectException(authorize\response_error::class); $service->get_info(['subscriptionId'=>'sub']);
    }
    public function testInfoStopsAfterFullPageExceedsDeclaredTotal()
    {
        $service=new SubscriptionFixture;
        $service->client->response->details=array_fill(0,1000,arbDetail('other'));
        $this->expectException(authorize\subscription\not_found::class); $service->get_info(['subscriptionId'=>'sub']);
    }
    public function testInfoCircuitBreakerBoundsRepeatedFullPages()
    {
        $this->assertSame(100000,authorize\subscription::arb_search_max_tics);
        $service=new BoundedSubscriptionFixture; $service->client=new CountingArbClientDouble;
        $service->client->response->totals=PHP_INT_MAX;
        $service->client->response->details=array_fill(0,1000,arbDetail());
        try { $service->get_info(['subscriptionId'=>'sub']); $this->fail('Expected bounded not found'); }
        catch (authorize\subscription\not_found $error) { $this->assertSame('sub',$error->get_subscriptionId()); }
        $this->assertSame(BoundedSubscriptionFixture::arb_search_max_tics+3,$service->client->count);
    }
    public function testInfoRequestsEachPageInTurn()
    {
        $service=new SubscriptionFixture; $service->client=new PagingArbClientDouble;
        $page=function (array $details) { $r=new ArbResponseDouble; $r->totals=2000; $r->details=$details; return $r; };
        $service->client->responses=[new ArbResponseDouble,
            $page(array_fill(0,1000,arbDetail('other'))),
            $page([arbDetail('sub','second page')])];
        $this->assertSame('second page',$service->get_info(['subscriptionId'=>'sub'])->name);
        $this->assertSame([1,2],$service->client->offsets);
    }
    public function testInfoFindsASubscriptionInActualXmlDetails()
    {
        $service=new SubscriptionFixture; $service->client->response->details=[arbDetail('sub','local')];
        $this->assertSame('local',$service->get_info(['subscriptionId'=>'sub'])->name);
        $this->assertSame(['getSubscriptionList',['subscriptionActive',1000,1]],$service->client->calls[1]);
    }
    public function testInfoMissingTotalUsesUnexpectedResponseWithoutAnIndexZeroWarning()
    {
        $service=new SubscriptionFixture; $service->client->response->totals=null;
        $this->expectException(authorize\unexpected_response::class); $service->get_info(['subscriptionId'=>'sub']);
    }
    public function testInactiveInfoWithoutAMatchUsesNotFound()
    {
        $service=new SubscriptionFixture; $service->client->response->status='CANCELLED';
        $service->client->response->details=[arbDetail(null,'no identifier')];
        try { $service->get_info(['subscriptionId'=>'sub']); $this->fail('Expected not found'); }
        catch (authorize\subscription\not_found $error) { $this->assertSame('sub',$error->get_subscriptionId()); }
        $this->assertSame('subscriptionInactive',$service->client->calls[1][1][0]);
    }
}
