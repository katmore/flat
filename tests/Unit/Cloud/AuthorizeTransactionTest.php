<?php
namespace flat\test\Unit\Cloud;
use PHPUnit\Framework\TestCase;
use flat\cloud\authorize\customer\transaction;
class TransactionClassProbe extends transaction\authcapture
{
    public static function legacyClassName($type) { return parent::_typed_classname($type); }
}
class ControlledTransactionAdapter extends transaction\AuthorizeNetTransaction
{
    public static $validation;
    protected function _validate_transaction_type(transaction $transaction) { return self::$validation; }
}
class AuthorizeTransactionTest extends TestCase
{
    /** @dataProvider kinds */
    public function testTransactionKindsAreLoadableTypedData($kind)
    {
        $class = transaction::class.'\\'.$kind; $data = new $class;
        $this->assertInstanceOf(\flat\data\typed\loader::class,$data);
        $this->assertSame($kind,$class::get_data_type());
        $this->assertSame($kind,$data->get_customer_transaction_type());
        $this->assertSame($kind,$class::typed_name([]));
        $this->assertSame('\\'.$class,transaction::typed_class($kind));
    }
    public static function kinds() { return [['authonly'],['authcapture']]; }
    public function testLegacyClassNameHookStillUsesItsOriginalCustomerPrefix()
    {
        $this->assertSame('\\flat\\cloud\\authorize\\customer\\authcapture',TransactionClassProbe::legacyClassName('authcapture'));
    }
    /** @dataProvider kinds */
    public function testSdkAdaptersAcceptOnlyTheirMatchingType($kind)
    {
        $class = transaction::class.'\\'.$kind; $adapter = $class.'\\AuthorizeNetTransaction';
        $this->assertInstanceOf(\net\authorize\api\contract\v1\ProfileTransactionType::class,(new $adapter(new $class))->get_profile_transaction());
        $other = $kind === 'authonly' ? transaction\authcapture::class : transaction\authonly::class;
        try { new $adapter(new $other); }
        catch (\flat\cloud\authorize\bad_param $error) {
            $this->assertSame('transaction',$error->get_param_key());
            $this->assertSame('must be '.$kind,$error->get_reason());
            return;
        }
        $this->fail('Expected mismatched transaction rejection');
    }
    public function testAdapterMapsEveryDeclaredSdkField()
    {
        $tax = (object)['amount'=>'1.00','name'=>'tax','description'=>'local'];
        $data = new transaction\authcapture(['amount'=>'12.34','tax'=>$tax]);
        $adapter = new transaction\authcapture\AuthorizeNetTransaction($data);
        $this->assertSame($tax,$adapter->tax);
        $this->assertSame('12.34',$adapter->amount);
    }
    public function testOnlyTrueValidationPasses()
    {
        try {
            foreach ([false=>'invalid transaction type', 'null'=>'invalid transaction type', 'reason'=>'reason'] as $returned=>$reason) {
                ControlledTransactionAdapter::$validation = $returned === 'null' ? null : ($returned === 0 ? false : $returned);
                try { new ControlledTransactionAdapter(new transaction\authcapture); $this->fail('Expected rejection'); }
                catch (\flat\cloud\authorize\bad_param $error) { $this->assertSame($reason,$error->get_reason()); }
            }
            ControlledTransactionAdapter::$validation = true;
            $this->assertInstanceOf(transaction\AuthorizeNetTransaction::class,new ControlledTransactionAdapter(new transaction\authcapture));
        } finally { ControlledTransactionAdapter::$validation = null; }
    }
    public function testLegacyPaymentTypeNamesAutoloadWithoutRenamingTheirImplementations()
    {
        $card = new \flat\cloud\authorize\customer\payment\creditCard(['cardNumber'=>'local-card']);
        $bank = new \flat\cloud\authorize\customer\payment\bankAccount(['accountNumber'=>'local-account']);
        $this->assertSame('creditCard',$card::get_data_type()); $this->assertSame('local-card',$card->cardNumber);
        $this->assertSame('bankAccount',$bank::get_data_type()); $this->assertSame('local-account',$bank->accountNumber);
    }
}
