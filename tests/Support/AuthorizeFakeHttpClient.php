<?php
namespace flat\test\Support;

/**
 * The network boundary of the Authorize.Net SDK, replaced: the SDK's own HTTP client, answering from a queue and
 * recording what it was asked to send. Everything above it (request objects, JSON encoding and decoding, flat's
 * error handling) is the real code. A reply is the JSON text the gateway would send, or false for no reply at all.
 */
class AuthorizeFakeHttpClient extends \net\authorize\util\HttpClient
{
    private $gateway;
    public function __construct(AuthorizeGatewayDouble $gateway) { parent::__construct(); $this->gateway = $gateway; }
    public function _sendRequest($xmlRequest)
    {
        $this->gateway->urls[] = $this->_getPostUrl();
        $this->gateway->sent[] = json_decode($xmlRequest, true);
        return $this->gateway->replies ? array_shift($this->gateway->replies) : false;
    }
}
