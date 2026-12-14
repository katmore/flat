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
namespace flat\cloud\authorize\customer\transaction;

use \net\authorize\api\contract\v1\TransactionResponseType;

/**
 * @deprecated since v1.73.1. Authorize.Net no longer supports the legacy SDK classes this is built on
 *    (AuthorizeNetAIM, AuthorizeNetARB, AuthorizeNetCIM). It will be removed in v2.X; see
 *    docs/modernization/DEFERRED-V2.md, item 2.
 */
abstract class response extends \flat\data 
   implements \flat\data\ready
{
//    const APPROVED = 1;
//    const DECLINED = 2;
//    const ERROR = 3;
//    const HELD = 4;
   /**
    * @var string transaction status description. acceptable values are:
    *    'APPROVED', 'DECLINED', 'ERROR', and 'HELD'
    */
   public $status;
   
   /**
    * @var string payment processor message, ie: "This transaction has been approved."
    */
   public $message;
   
   /**
    * @var string transaction type
    */
   public $transactionType;
   
   /**
    * @var \net\authorize\api\contract\v1\TransactionResponseType transactionResponse from authorize.net
    */
   protected $transactionResponse;
   
   /**
    * @var int maps to success::$status if provided.
    *    'APPROVED' = 1, 'DECLINED' = 2, 'ERROR' = 3, and 'HELD' = 4
    * @uses success:$status
    */
   protected $reponse_code;
   
   /**
    * retrieves value of a transactionResponse field
    *    if response::$transactionResponse is a TransactionResponseType object
    *    and specified field exists.
    *
    * The field names are the ones flat has always used, those of the direct response Authorize.Net's legacy
    *    clients parsed. A field the transaction response of the current API has no equivalent of
    *    (such as 'response_subcode') is null.
    *
    * @param string $field transactionResponse field (property) name
    *
    * @return mixed
    */
   protected function _get_transactionResponse_field($field) {
      $response = $this->transactionResponse;
      if (!$response instanceof TransactionResponseType) {
         return null;
      }
      $messages = $response->getMessages();
      $errors = $response->getErrors();
      switch ($field) {
         case 'response_code': return $response->getResponseCode();
         case 'authorization_code': return $response->getAuthCode();
         // The reason of the answer: the error if there is one, otherwise the message (such as "approved").
         case 'response_reason_code':
            if ($errors) return $errors[0]->getErrorCode();
            return $messages ? $messages[0]->getCode() : null;
         case 'response_reason_text':
            if ($errors) return $errors[0]->getErrorText();
            return $messages ? $messages[0]->getDescription() : null;
         case 'avs_response': return $response->getAvsResultCode();
         case 'card_code_response': return $response->getCvvResultCode();
         case 'cavv_response': return $response->getCavvResultCode();
         case 'transaction_id': return $response->getTransId();
         case 'account_number': return $response->getAccountNumber();
         case 'card_type': return $response->getAccountType();
      }
      return null;
   }
   
   /**
    * loads a transaction success or failure object corresponding 
    *    to a TransactionResponseType response object.
    * 
    * @param \net\authorize\api\contract\v1\TransactionResponseType $transactionResponse
    * 
    * @return \flat\cloud\authorize\cusotmer\transaction\success | \flat\cloud\authorize\cusotmer\transaction\failure
    */
   public static function load(TransactionResponseType $transactionResponse) {
      $status = [1=>'APPROVED',2=>'DECLINED',3=>'ERROR',4=>'HELD'];
      $code = $transactionResponse->getResponseCode();
      foreach([1,4] as $success_code) {
         if ($code == $success_code) {
            return new response\success(['transactionResponse'=>$transactionResponse,'status'=>$status[$success_code]]);
         }
      }
      foreach([2,3] as $failure_code) {
         if ($code == $failure_code) {
            return new response\failure(['transactionResponse'=>$transactionResponse,'status'=>$status[$failure_code]]);
         }
      }
   }
   
   public function data_ready() {
      if (empty($this->status) && is_int($this->status_int)) {
         foreach(['APPROVED' => 1, 'DECLINED' => 2, 'ERROR' => 3, 'HELD' => 4] as $code => $int) {
            if ($this->status_int==$int) {
               $this->status = $code;
               break 1;
            }
         }
      }
   }
   
}
