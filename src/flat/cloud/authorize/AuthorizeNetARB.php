<?php
/**
 * class definition 
 *
 * PHP version >=7.1
 * 
 * Copyright (c) 2012-2017 Doug Bird. 
 *    All Rights Reserved. 
 * 
 * COPYRIGHT NOTICE:
 * The flat framework. https://github.com/katmore/flat
 * Copyright (c) 2012-2017  Doug Bird.
 * ALL RIGHTS RESERVED. THIS COPYRIGHT APPLIES TO THE ENTIRE CONTENTS OF THE WORKS HEREIN
 * UNLESS A DIFFERENT COPYRIGHT NOTICE IS EXPLICITLY PROVIDED WITH AN EXPLANATION OF WHERE
 * THAT DIFFERENT COPYRIGHT APPLIES. WHERE SUCH A DIFFERENT COPYRIGHT NOTICE IS PROVIDED
 * IT SHALL APPLY EXCLUSIVELY TO THE MATERIAL AS DETAILED WITHIN THE NOTICE.
 * 
 * The flat framework is copyrighted free software.
 * You can redistribute it and/or modify it under either the terms and conditions of the
 * "The MIT License (MIT)" (see the file MIT-LICENSE.txt); or the terms and conditions
 * of the "GPL v3 License" (see the file GPL-LICENSE.txt).
 * 
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 * 
 * @license The MIT License (MIT) http://opensource.org/licenses/MIT
 * @license GNU General Public License, version 3 (GPL-3.0) http://opensource.org/licenses/GPL-3.0
 * @link https://github.com/katmore/flat
 * @author     D. Bird <retran@gmail.com>
 * @copyright  Copyright (c) 2012-2017 Doug Bird. All Rights Reserved.
 */
namespace flat\cloud\authorize;

use net\authorize\api\contract\v1 as AnetAPI;
use net\authorize\api\controller\base\ApiOperationBase;

/**
 * flat's client for Authorize.Net's ARB (automatic recurring billing) API, on the current SDK (net\authorize\api).
 *
 * Each call builds its own request object, so one client can make any number of calls and none carries another's
 * data. A call returns the SDK's response object when Authorize.Net answers "Ok", throws
 * \flat\cloud\authorize\response_error when it answers with an error, and throws \flat\cloud\authorize\no_response
 * when it gives no usable answer at all (network failure, timeout, untrusted certificate, a reply that is not an
 * Authorize.Net response): without an answer nothing says whether the request was processed.
 *
 * @deprecated since v1.73.1. Authorize.Net no longer supports the legacy SDK classes this is built on
 *    (AuthorizeNetAIM, AuthorizeNetARB, AuthorizeNetCIM). It will be removed in v2.X; see
 *    docs/modernization/DEFERRED-V2.md, item 2.
 */
class AuthorizeNetARB extends \flat\cloud\authorize {
   const search_active = 'subscriptionActive';
   const search_inactive = 'subscriptionInactive';

   private $_login_id;
   private $_transaction_key;
   private $_end_point;
   private $_http_client;

   /**
    * @param string $login_id Authorize.Net API login id
    * @param string $transaction_key Authorize.Net transaction key
    * @param string $end_point a \net\authorize\api\constants\ANetEnvironment value (the sandbox, by default)
    */
   public function __construct($login_id, $transaction_key, $end_point = \net\authorize\api\constants\ANetEnvironment::SANDBOX) {
      $this->_login_id = $login_id;
      $this->_transaction_key = $transaction_key;
      $this->_end_point = $end_point;
   }

   protected function _get_login_id() {
      return $this->_login_id;
   }

   protected function _get_transaction_key() {
      return $this->_transaction_key;
   }

   protected function _get_end_point() {
      return $this->_end_point;
   }

   /**
    * uses the given HTTP client for every request, instead of the SDK's own (for example, to trust another CA file).
    */
   public function setHttpClient(\net\authorize\util\HttpClient $http_client) {
      $this->_http_client = $http_client;
   }

   /**
    * @return \net\authorize\api\contract\v1\ARBCreateSubscriptionResponse
    * @throws \flat\cloud\authorize\response_error
    * @throws \flat\cloud\authorize\no_response
    */
   public function createSubscription(AnetAPI\ARBSubscriptionType $subscription) {
      $request = new AnetAPI\ARBCreateSubscriptionRequest();
      $request->setMerchantAuthentication($this->_load_MerchantAuthentication());
      $request->setSubscription($subscription);
      return $this->_call(new \net\authorize\api\controller\ARBCreateSubscriptionController($request));
   }

   /**
    * @param string $subscription_id
    * @return \net\authorize\api\contract\v1\ARBUpdateSubscriptionResponse
    * @throws \flat\cloud\authorize\response_error
    * @throws \flat\cloud\authorize\no_response
    */
   public function updateSubscription($subscription_id, AnetAPI\ARBSubscriptionType $subscription) {
      $request = new AnetAPI\ARBUpdateSubscriptionRequest();
      $request->setMerchantAuthentication($this->_load_MerchantAuthentication());
      $request->setSubscriptionId($subscription_id);
      $request->setSubscription($subscription);
      return $this->_call(new \net\authorize\api\controller\ARBUpdateSubscriptionController($request));
   }

   /**
    * @param string $subscription_id
    * @return \net\authorize\api\contract\v1\ARBCancelSubscriptionResponse
    * @throws \flat\cloud\authorize\response_error
    * @throws \flat\cloud\authorize\no_response
    */
   public function cancelSubscription($subscription_id) {
      $request = new AnetAPI\ARBCancelSubscriptionRequest();
      $request->setMerchantAuthentication($this->_load_MerchantAuthentication());
      $request->setSubscriptionId($subscription_id);
      return $this->_call(new \net\authorize\api\controller\ARBCancelSubscriptionController($request));
   }

   /**
    * @param string $subscription_id
    * @return \net\authorize\api\contract\v1\ARBGetSubscriptionStatusResponse
    * @throws \flat\cloud\authorize\response_error
    * @throws \flat\cloud\authorize\no_response
    */
   public function getSubscriptionStatus($subscription_id) {
      $request = new AnetAPI\ARBGetSubscriptionStatusRequest();
      $request->setMerchantAuthentication($this->_load_MerchantAuthentication());
      $request->setSubscriptionId($subscription_id);
      return $this->_call(new \net\authorize\api\controller\ARBGetSubscriptionStatusController($request));
   }

   /**
    * @param string $search_type self::search_active or self::search_inactive
    * @param int $limit subscriptions per page
    * @param int $offset the page number, from 1
    * @return \net\authorize\api\contract\v1\ARBGetSubscriptionListResponse
    * @throws \flat\cloud\authorize\response_error
    * @throws \flat\cloud\authorize\no_response
    */
   public function getSubscriptionList($search_type, $limit = 1000, $offset = 1) {
      $paging = new AnetAPI\PagingType();
      $paging->setLimit($limit);
      $paging->setOffset($offset);
      $request = new AnetAPI\ARBGetSubscriptionListRequest();
      $request->setMerchantAuthentication($this->_load_MerchantAuthentication());
      $request->setSearchType($search_type);
      $request->setPaging($paging);
      return $this->_call(new \net\authorize\api\controller\ARBGetSubscriptionListController($request));
   }

   /**
    * sends the request and returns its response, telling "no usable answer" from an answer that says "error".
    */
   private function _call(ApiOperationBase $controller) {
      if ($this->_http_client) $controller->httpClient = $this->_http_client;
      try {
         return $this->_executeWithApiResponse($controller);
      } catch (response_error $error) {
         if ($this->_is_usable($controller->getApiResponse())) throw $error;
      } catch (\Throwable $error) {
         // the SDK returns nothing for a failed transfer, and the generic handler fails on a reply it cannot read
         if ($this->_is_usable($controller->getApiResponse())) throw $error;
      }
      throw new no_response(
         'no usable reply from Authorize.Net (a network failure, a timeout, an untrusted certificate or the service '
         . 'being unavailable). This may be a temporary issue. The request may or may not have been processed: '
         . 'check before repeating it'
      );
   }

   private function _is_usable($response) {
      return ($response instanceof AnetAPI\ANetApiResponseType)
         && ($response->getMessages() instanceof AnetAPI\MessagesType)
         && ((string) $response->getMessages()->getResultCode() !== '');
   }
}
