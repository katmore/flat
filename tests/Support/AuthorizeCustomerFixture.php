<?php
namespace flat\test\Support;

use net\authorize\api\controller\base\ApiOperationBase;

/** flat's customer handler with the SDK's HTTP client replaced by an AuthorizeGatewayDouble. */
class AuthorizeCustomerFixture extends \flat\cloud\authorize\customer
{
    public $gateway;
    public function __construct(AuthorizeGatewayDouble $gateway = null) { $this->gateway = $gateway ?: new AuthorizeGatewayDouble; }
    protected function _get_login_id() { return 'local-login'; }
    protected function _get_transaction_key() { return 'local-key'; }
    protected function _get_end_point() { return 'https://gateway.invalid'; }
    protected function _executeWithApiResponse(ApiOperationBase $controller)
    {
        $controller->httpClient = $this->gateway->client();
        return parent::_executeWithApiResponse($controller);
    }
}
