<?php
namespace flat\test\Support;

/** What a test fixture needs to talk to the double: the queue of replies, and the requests it received. */
class AuthorizeGatewayDouble
{
    /** @var array replies still to give */
    public $replies = [];
    /** @var array each request received, decoded: [requestName => fields] */
    public $sent = [];
    /** @var array the URL each request was posted to */
    public $urls = [];

    public function client() { return new AuthorizeFakeHttpClient($this); }

    /** The reply of a successful call: $fields are the elements besides the messages. */
    public static function ok(array $fields = [])
    {
        return json_encode($fields + ['messages'=>['resultCode'=>'Ok', 'message'=>[['code'=>'I00001', 'text'=>'Successful.']]]]);
    }
    /** The reply of a refused call. */
    public static function error($code, $text, array $fields = [])
    {
        return json_encode($fields + ['messages'=>['resultCode'=>'Error', 'message'=>[['code'=>$code, 'text'=>$text]]]]);
    }
    /** The one request received, as [name, fields]. */
    public function request($index = 0)
    {
        $name = key($this->sent[$index]);
        return [$name, $this->sent[$index][$name]];
    }
}
