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

use \net\authorize\api\contract\v1 as AnetAPI;
use \net\authorize\api\controller as AnetController;
use \net\authorize\api\controller\base\ApiOperationBase;

/**
 * @deprecated since v1.73.1. Authorize.Net no longer supports the legacy SDK classes this is built on
 *    (AuthorizeNetAIM, AuthorizeNetARB, AuthorizeNetCIM). It will be removed in v2.X; see
 *    docs/modernization/DEFERRED-V2.md, item 2.
 */
abstract class customer extends \flat\cloud\authorize
implements 
   \flat\core\ccgateway\customer,
   \flat\core\ccgateway\transaction
{
   /**
    * runs a Customer Information Manager request on the Authorize.Net API and returns its answer.
    *
    * @param \net\authorize\api\controller\base\ApiOperationBase $controller
    *
    * @return \net\authorize\api\contract\v1\ANetApiResponseType
    *
    * @throws \flat\cloud\authorize\no_response when Authorize.Net gave no usable reply: nothing says whether
    *    the request was processed.
    * @throws \flat\cloud\authorize\response_error when Authorize.Net answered with an error.
    */
   private function _run(ApiOperationBase $controller) {
      try {
         return $this->_executeWithApiResponse($controller);
      } catch (response_error $error) {
         $response = $error->get_response();
         if (!($response instanceof AnetAPI\ANetApiResponseType) || !($response->getMessages() instanceof AnetAPI\MessagesType)) {
            throw new no_response(
               'no usable reply from Authorize.Net (a network failure, a timeout, an untrusted certificate or the service '
               . 'being unavailable). This may be a temporary issue. The request may or may not have been processed: '
               . 'check before repeating it'
            );
         }
         throw $error;
      }
   }
   
   /**
    * builds a request: the merchant authentication, and the calls to make on it.
    */
   private function _request($class) {
      $request = new $class();
      $request->setMerchantAuthentication($this->_load_MerchantAuthentication());
      return $request;
   }
   
   /**
    * retrieves an existing customer's info
    * 
    * @return \flat\cloud\authorize\customer\profile
    */
   public function get(array $params) {
      
      if (!isset($params['customerProfileId'])) {
         throw new missing_required_param(['customerProfileId']);
      }
      $request = $this->_request(AnetAPI\GetCustomerProfileRequest::class);
      $request->setCustomerProfileId($params['customerProfileId']);
      $response = $this->_run(new AnetController\GetCustomerProfileController($request));
      
      $masked = $response->getProfile();
      if ($masked instanceof AnetAPI\CustomerProfileMaskedType) {
         $data = [];
         foreach (['customerProfileId','merchantCustomerId','description','email'] as $field) {
            $value = $masked->{'get'.ucfirst($field)}();
            if ($value !== null) $data[$field] = $value;
         }
         return new customer\profile($data);
      }
   }
   
   /**
    * updates a CIM customer.
    * 
    * @param array $params assoc array of params:
    *    int $params['customerProfileId'] specify the customerProfileId to update.
    *    int $params['id'] (optional) alias of $params['customerProfileId'].
    *    int $params['merchantCustomerId'] (optional) if specified,
    *       updates the specified customerProfile 'merchantCustomerId' field to this value.
    *    int $params['description'] (optional) if specified,
    *       updates the specified customerProfile 'description' field to this value.
    *    int $params['email'] (optional) if specified,
    *       updates the specified customerProfile 'email' field to this value.
    * 
    * @return void
    * 
    * @throws \flat\cloud\authorize\missing_required_param
    * @throws \flat\cloud\authorize\response_error
    * @throws \flat\cloud\authorize\bad_param
    */
   public function update(array $params) {
      /*
    public merchantCustomerId;
    public description;
    public email;
       */
      //$customerProfileId;
      if (!empty($params['id'])) {
         $customerProfileId = $params['id'];
      } elseif (!empty($params['customerProfileId'])) {
         $customerProfileId = $params['customerProfileId'];
      } else {
         throw new missing_required_param("customerProfileId");
      }
      
      $update = [];
      foreach(['merchantCustomerId','description','email'] as $prop) {
         if (isset($params[$prop])) $update[$prop] = $params[$prop];
      }
      
      if (count($update)<1) {
         throw new bad_param("params","must specify at least one of the following: 'merchantCustomerId','description','email'");
      }
      
      //$customerProfile = new customer\profile_Customer( new customer\profile($update) );
      
      $customerProfile = new customer\profile_Customer( new customer\profile($update) );
      $customerProfile->customerProfileId = $customerProfileId;
      
      $request = $this->_request(AnetAPI\UpdateCustomerProfileRequest::class);
      $request->setProfile(self::_profile_to_sdk($customerProfile, new AnetAPI\CustomerProfileExType()));
      $this->_run(new AnetController\UpdateCustomerProfileController($request));
   }
   /**
    * determines validationMode from specified params assoc array.
    * 
    * @return string
    * 
    * @param array $params:
    *    bool | string $params['validate']  (optional) default bool true. 
    *       defines any extra payment processor validation. if (bool) true 
    *       or (string) "liveMode". specifies "liveMode" validationMode. if 
    *       (bool) false or (string) "none" specifies no additional payment 
    *       processor validation should occur. if (string) "testMode", 
    *       specifies "testMode" validationMode.
    *    bool | string $params['validationMode'] (optional) alias of $params['validate'].
    *    
    * @throws \flat\cloud\authorize\bad_param
    */
   private static function _params_to_validationMode(array $params) {
      $validationMode = "liveMode";
      if (isset($params['validate'])) {
          if (is_string($params['validate'])) {
             if (in_array($params['validate'],['liveMode','testMode','none'])) {
                $validationMode = $params['validate'];
             } else {
                throw new bad_param('validate',"must be (bool) or (string) with value 'liveMode','testMode','none'");
             }
          }elseif (is_bool($params['validate'])) {
             if ($params['validate']) {
                $validationMode = "liveMode";
             } else {
                $validationMode = "none";
             }
          }
      } elseif 
      /*
       * recursion if alias 'validationMode' specified
       */
      (isset($params['validationMode'])) {
          return self::_params_to_validationMode(['validate'=>$params['validationMode']]);
      }
      
      return $validationMode;
   }
   /**
    * copies a flat customer profile onto an SDK profile object. Like Authorize.Net's own clients always have, it
    *    leaves out every field with an empty value.
    *
    * @return \net\authorize\api\contract\v1\CustomerProfileBaseType
    */
   private static function _profile_to_sdk(customer\profile_Customer $profile, AnetAPI\CustomerProfileBaseType $destination) {
      foreach (['merchantCustomerId','description','email'] as $field) {
         if ($profile->$field) $destination->{'set'.ucfirst($field)}($profile->$field);
      }
      if ($destination instanceof AnetAPI\CustomerProfileExType && $profile->customerProfileId) {
         $destination->setCustomerProfileId($profile->customerProfileId);
      }
      return $destination;
   }
   /**
    * the fields each part of a payment profile accepts: the ones flat has always accepted, which are the
    *    ones Authorize.Net defines.
    */
   private const PAYMENT_FIELDS = [
      'billTo'=>['firstName','lastName','company','address','city','state','zip','country','phoneNumber','faxNumber'],
      'creditCard'=>['cardNumber','expirationDate','cardCode'],
      'bankAccount'=>['accountType','routingNumber','accountNumber','nameOnAccount','echeckType','bankName'],
   ];
   /**
    * fills the SDK payment profile from the 'payment' param. Does nothing if there is none.
    *
    * @return bool true if the params have a 'payment', and the profile has been filled from it
    *
    * @throws \flat\cloud\authorize\bad_param
    */
   private static function _params_to_payment_profile(array $params, AnetAPI\CustomerPaymentProfileType $profile) {
      if (!isset($params['payment'])) {
         return false;
      }
      $payment = $params['payment'];
      if ($payment instanceof customer\payment_profile) {
         $spec = ['billTo'=>$payment->billTo, 'payment'=>$payment->payment];
         if (property_exists($payment, 'customerType')) {
            $spec['customerType'] = $payment->customerType;
         }
      } elseif (is_array($payment)) {
         $spec = $payment;
      } else {
         throw new bad_param(
               "payment",
               "must be assoc array or ".'\flat\cloud\authorize\customer\payment_profile object'
         );
      }
      if (isset($spec['customerType']) && $spec['customerType']) {
         $profile->setCustomerType($spec['customerType']);
      }
      if (isset($spec['billTo'])) {
         $billTo = new AnetAPI\CustomerAddressType();
         if (self::_copy_fields($spec['billTo'], $billTo, 'payment.billTo', self::PAYMENT_FIELDS['billTo'])) {
            $profile->setBillTo($billTo);
         }
      }
      if (isset($spec['payment'])) {
         $destination = new AnetAPI\PaymentType();
         self::_copy_payment($spec['payment'], $destination);
         if ($destination->getCreditCard() || $destination->getBankAccount()) {
            $profile->setPayment($destination);
         }
      }
      if (!isset($spec['customerType']) && !isset($spec['billTo']) && !isset($spec['payment'])) {
         throw new bad_param("payment","must specify at least one of: 'billTo','payment','customerType'");
      }
      return true;
   }
   /**
    * copies the 'payment' part of a payment profile: a payment object, an assoc array with a 'creditCard' or
    *    'bankAccount' element, or an assoc array of card or bank account fields.
    *
    * @throws \flat\cloud\authorize\bad_param
    */
   private static function _copy_payment($payment, AnetAPI\PaymentType $destination) {
      if ($payment instanceof customer\payment) {
         $type = $payment::get_data_type();
         $fields = get_object_vars($payment);
         unset($fields['type']); // flat's own marker of the payment type, not a field Authorize.Net defines
      } elseif (is_array($payment)) {
         if (isset($payment['creditCard']) && isset($payment['bankAccount'])) {
            throw new bad_param('payment.payment', 'only one payment type can be specified');
         }
         if (isset($payment['creditCard'])) {
            $type = 'creditCard'; $fields = $payment['creditCard'];
         } elseif (isset($payment['bankAccount'])) {
            $type = 'bankAccount'; $fields = $payment['bankAccount'];
         } elseif (isset($payment['cardNumber'])) {
            $type = 'creditCard'; $fields = $payment;
         } elseif (isset($payment['accountNumber']) || isset($payment['routingNumber']) || isset($payment['accountType'])) {
            $type = 'bankAccount'; $fields = $payment;
         } else {
            throw new bad_param('payment.payment', "must specify creditCard or bankAccount payment");
         }
      } else {
         throw new bad_param('payment.payment', "must be assoc array or ".'\flat\cloud\authorize\customer\payment object');
      }
      $method = $type === 'creditCard' ? new AnetAPI\CreditCardType() : new AnetAPI\BankAccountType();
      if (self::_copy_fields($fields, $method, "payment.payment.$type", self::PAYMENT_FIELDS[$type])) {
         $destination->{'set'.ucfirst($type)}($method);
      }
   }
   /**
    * copies fields from an assoc array or flat data object onto an SDK object, leaving out the empty ones.
    *
    * @return int the number of fields copied
    *
    * @throws \flat\cloud\authorize\bad_param
    */
   private static function _copy_fields($fields, $destination, $name, array $allowed) {
      if (is_object($fields)) {
         $fields = get_object_vars($fields);
      }
      if (!is_array($fields)) {
         throw new bad_param($name, "must be assoc array or object of fields");
      }
      $copied = 0;
      foreach ($fields as $field=>$value) {
         if (!in_array($field, $allowed, true)) {
            throw new bad_param($name, "unknown field '$field'");
         }
         if ($value) {
            $destination->{'set'.ucfirst($field)}($value);
            $copied++;
         }
      }
      return $copied;
   }

   /**
    * creates a CIM customer. returns the customerProfileId.
    *
    * @return string
    * 
    * @param array $params:
    *    \flat\cloud\authorize\customer\profile | array $params['profile'] customer profile data, 
    *       or assoc array specifying profile data fields.
    *    bool | string $params['validate']  (optional) default bool true. 
    *       defines any extra payment processor validation. if (bool) true 
    *       or (string) "liveMode". specifies "liveMode" validationMode. if 
    *       (bool) false or (string) "none" specifies no additional payment 
    *       processor validation should occur. if (string) "testMode", 
    *       specifies "testMode" validationMode. it applies only when a 'payment'
    *       is given; without one the mode is always "none".
    *    bool | string $params['validationMode'] (optional) alias of $params['validate'].
    *    int $params['merchantCustomerId'] (optional) if specified,
    *       updates the specified customerProfile 'merchantCustomerId' field to this value.
    *    int $params['description'] (optional) if specified,
    *       updates the specified customerProfile 'description' field to this value.
    *    int $params['email'] (optional) if specified,
    *       updates the specified customerProfile 'email' field to this value.
    *       
    * @throws \flat\cloud\authorize\bad_param
    * @throws \flat\cloud\authorize\missing_required_param
    * @throws \flat\cloud\authorize\response_error
    */
   public function create(array $params) {
      
      $create = [];
      
      $validationMode = self::_params_to_validationMode($params);
      
      foreach(['merchantCustomerId','description','email'] as $prop) {
         if (isset($params[$prop])) $create[$prop] = $params[$prop];
      }
      
      if (count($create)<1) {
         throw new bad_param("params","must specify at least one of the following: 'merchantCustomerId','description','email'");
      }
      
      $customerProfile = self::_profile_to_sdk(
         new customer\profile_Customer(new customer\profile($create)),
         new AnetAPI\CustomerProfileType()
      );
      
      /*
       * set customerProfile payment profiles as specified
       *    with self::_params_to_payment_profile()
       */
      $payment_profile = new AnetAPI\CustomerPaymentProfileType();
      if (self::_params_to_payment_profile($params, $payment_profile)) {
         $customerProfile->addToPaymentProfiles($payment_profile);
      } else {
         // A validation mode only applies to a payment profile; Authorize.Net refuses one without it (E00013).
         $validationMode = 'none';
      }
      
      /*
       * run API request and return customerProfileId if success
       */
      $request = $this->_request(AnetAPI\CreateCustomerProfileRequest::class);
      $request->setProfile($customerProfile);
      if ($validationMode !== 'none') {
         $request->setValidationMode($validationMode);
      }
      $response = $this->_run(new AnetController\CreateCustomerProfileController($request));
      return $response->getCustomerProfileId();
   }
    
   /**
    * adds a payment method to an existing CIM customer.
    *    returns the customerPaymentProfileId.
    *
    * @param array $params assoc array of parameters:
    *    string $params['customerProfileId'] (required) the customer.
    *    array | \flat\cloud\authorize\customer\payment_profile $params['payment'] (required) the payment profile:
    *       array | \flat\cloud\authorize\customer\billTo $params['payment']['billTo'] (optional) billing name and address.
    *       string $params['payment']['customerType'] (optional) 'individual' or 'business'.
    *       $params['payment']['payment'] the payment details: an array with a 'creditCard' or 'bankAccount'
    *          element, an array of card fields (cardNumber, expirationDate, cardCode) or bank account fields
    *          (accountType, routingNumber, accountNumber, nameOnAccount, echeckType, bankName), or a
    *          \flat\cloud\authorize\customer\payment\creditCard or bankAccount object.
    *    
    * @return string
    * 
    * @throws \flat\cloud\authorize\bad_param
    * @throws \flat\cloud\authorize\missing_required_param
    * @throws \flat\cloud\authorize\response_error
    */
   public function create_paymethod(array $params) {
      
      if (empty($params['customerProfileId'])) {
         throw new missing_required_param('customerProfileId');
      }
      
      if (!isset($params['payment'])) {
         throw new missing_required_param('payment');
      }
      $payment_profile = new AnetAPI\CustomerPaymentProfileType();
      self::_params_to_payment_profile($params, $payment_profile);
      
      $request = $this->_request(AnetAPI\CreateCustomerPaymentProfileRequest::class);
      $request->setCustomerProfileId($params['customerProfileId']);
      $request->setPaymentProfile($payment_profile);
      $response = $this->_run(new AnetController\CreateCustomerPaymentProfileController($request));
      
      $customerPaymentProfileId = $response->getCustomerPaymentProfileId();
      if(!empty($customerPaymentProfileId)){
         return (string) $customerPaymentProfileId;
      }
      throw new unexpected_response("could not find 'customerPaymentProfileId'");
   }
   
   /**
    * edits a customer's existing payment method
    *
    * @param array $params assoc array of parameters:
    *    string $params['customerProfileId'] (required) the customer.
    *    string $params['customerPaymentProfileId'] (required) the payment method to change.
    *    array | \flat\cloud\authorize\customer\payment_profile $params['payment'] (required) the new details,
    *       as for create_paymethod().
    * 
    * @return void
    * 
    * @throws \flat\cloud\authorize\bad_param
    * @throws \flat\cloud\authorize\response_error
    * @throws \flat\cloud\authorize\missing_required_param
    */
   public function update_paymethod(array $params) {
      foreach(['customerPaymentProfileId','customerProfileId'] as $key) {
         if (empty($params[$key])) {
            throw new missing_required_param($key);
         }
      }
      if (!isset($params['payment'])) {
         throw new missing_required_param('payment');
      }
      $payment_profile = new AnetAPI\CustomerPaymentProfileExType();
      self::_params_to_payment_profile($params, $payment_profile);
      $payment_profile->setCustomerPaymentProfileId($params['customerPaymentProfileId']);
      
      $request = $this->_request(AnetAPI\UpdateCustomerPaymentProfileRequest::class);
      $request->setCustomerProfileId($params['customerProfileId']);
      $request->setPaymentProfile($payment_profile);
      $this->_run(new AnetController\UpdateCustomerPaymentProfileController($request));
   }
   
   /**
    * removes an existing payment method from a customer
    * 
    * @param array $params assoc array of parameters:
    *    int $params['customerPaymentProfileId'] specify the 
    *       customerPaymentProfileId to be removed.
    *    int $params['customerProfileId'] specify the 
    *       customerPaymentProfileId to be removed.
    * 
    * @return void
    * 
    * @throws \flat\cloud\authorize\response_error
    * @throws \flat\cloud\authorize\missing_required_param
    */
   public function delete_paymethod(array $params) {
      foreach(['customerPaymentProfileId','customerProfileId'] as $key) {
         if (empty($params[$key])) {
            throw new missing_required_param($key);
         }
      }
      $request = $this->_request(AnetAPI\DeleteCustomerPaymentProfileRequest::class);
      $request->setCustomerProfileId($params['customerProfileId']);
      $request->setCustomerPaymentProfileId($params['customerPaymentProfileId']);
      $this->_run(new AnetController\DeleteCustomerPaymentProfileController($request));
   }
   
   public function void_transaction(array $params) {
      // RETIRED by owner decision: never implemented (empty body returned null).
      throw new \BadMethodCallException('authorize customer void_transaction() is not implemented');
   }
   
   public function refund_transaction(array $params) {
      // RETIRED by owner decision: never implemented (empty body returned null).
      throw new \BadMethodCallException('authorize customer refund_transaction() is not implemented');
   }
   
   public function authonly($customerProfileId,$customerPaymentProfileId,$amount,array $extra_params=NULL) {
      // RETIRED by owner decision: never implemented (empty body returned null).
      throw new \BadMethodCallException("authorize customer authonly() is not implemented; use create_transaction() with transactionType 'authonly'");
   }
   
   public function authcapture($customerProfileId,$customerPaymentProfileId,$amount,array $extra_params=NULL) {
      // RETIRED by owner decision: never implemented (empty body returned null).
      throw new \BadMethodCallException("authorize customer authcapture() is not implemented; use create_transaction() with transactionType 'authcapture'");
   }
   
   /**
    * creates a payment transaction.
    * 
    * @param array $params assoc array of parameters:
    *    array | \flat\cloud\authorize\customer\transaction $params['transaction'] customer transaction object OR
    *       assoc array of transaction specifications:
    *       string $params['transaction']['transactionType'] (required) transaction type. acceptable values are
    *          'authcapture' and 'authonly'.
    *       string $params['transaction']['amount'] (required) amount.
    *       mixed $params['transaction'][(optional)] other transaction fields to specify.
    *    if $params['transaction'] is not specified then ONE of the following is required:
    *       array | \flat\cloud\authorize\customer\transaction\authonly $params['authonly'].
    *       array | \flat\cloud\authorize\customer\transaction\authonly $params['authcapture'].
    * 
    * @return \flat\cloud\authorize\customer\transaction\response\success | \flat\cloud\authorize\customer\transaction\response\failure
    * 
    * @throws \flat\cloud\authorize\bad_param
    * @throws \flat\cloud\authorize\response_error
    * @throws \flat\cloud\authorize\missing_required_param
    */
   public function create_transaction(array $params) {
      
      $transaction = null;
      $transtypes = [
         'authcapture'=>'AuthCapture',
         'authonly'=>'AuthOnly',
      ];
      if (isset($params['transaction'])) {
         foreach ($transtypes as $key=>$type) {
            if (isset($params[$key])) unset($params[$key]);
         }
         if (is_object($params['transaction'])) {
            if (!$params['transaction'] instanceof customer\transaction) {
               throw new bad_param("transaction","if specified must be a ".
                  '\flat\cloud\authorize\customer\transaction object or array ".
                  "defining fields for that class of object'
               );
            }
            $params[$params['transaction']->get_customer_transaction_type()] = $params['transaction'];
         } elseif(is_array($params['transaction'])) {
            if (!isset($params['transaction']['transactionType'])) {
               throw new missing_required_param("transaction.transactionType");
            }
            $customer_transaction_type = "";
            foreach ($transtypes as $key=>$type) {
               if ($params['transaction']['transactionType']==$type) {
                  $params['transaction']['transactionType'] = $key;
               }
            }
            $customer_transaction_type = $params['transaction']['transactionType'];
            if (!isset($transtypes[$customer_transaction_type])) {
               throw new bad_param(
                  "transaction.transactionType",
                  "unknown transactionType specified"
               );
            }
            unset($params['transaction']['transactionType']);
            $params[$customer_transaction_type] = $params['transaction'];
         } else {
            throw new bad_param("transaction","if specified must be a ".
               '\flat\cloud\authorize\customer\transaction object or array ".
               "defining fields for that class of object'
            );
         }
      }
      foreach($transtypes as $key=>$type) {
         if (isset($params[$key])) {
            $classname = '\flat\cloud\authorize\customer\transaction'."\\$key";
            if (is_array($params[$key])) {
               $transaction = new $classname($params[$key]);
            } elseif (is_object($params[$key]) && is_a($params[$key],$classname)) {
               $transaction = $params[$key];
            } else {
               throw new bad_param(
                  $key,
                  "must be '$classname' object or assoc array ".
                  "specifying fields of '$classname' class"
               );
            }
            break 1;
         }
      }
      if (empty($transaction)) {
         throw new missing_required_param($transtypes);
      }
      
      // The SDK needs its own transaction object: flat's adapter for this type checks the type and copies the fields.
      $adapter = '\flat\cloud\authorize\customer\transaction'."\\$key\\AuthorizeNetTransaction";
      $adapter = new $adapter($transaction);
      
      $request = $this->_request(AnetAPI\CreateCustomerProfileTransactionRequest::class);
      $request->setTransaction($adapter->get_profile_transaction());
      $response = $this->_run(new AnetController\CreateCustomerProfileTransactionController($request));
      
      $reply = $response->getTransactionResponse();
      if (!($reply instanceof AnetAPI\TransactionResponseType)) {
         throw new unexpected_response("could not find 'transactionResponse'");
      }
      return customer\transaction\response::load($reply);
   }
   
   /**
    * retrieves info on a past transaction
    * 
    * @return \flat\cloud\authorize\transaction
    */
   public function get_transaction(array $params) {
      // RETIRED by owner decision: never implemented (empty body returned null).
      throw new \BadMethodCallException('authorize customer get_transaction() is not implemented');
   }
}









