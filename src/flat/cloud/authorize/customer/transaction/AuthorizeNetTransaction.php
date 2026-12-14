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
/**
 * @deprecated since v1.73.1. Authorize.Net no longer supports the legacy SDK classes this is built on
 *    (AuthorizeNetAIM, AuthorizeNetARB, AuthorizeNetCIM). It will be removed in v2.X; see
 *    docs/modernization/DEFERRED-V2.md, item 2.
 */
abstract class AuthorizeNetTransaction {
   
   public $amount;
   public $tax;
   public $shipping;
   public $duty;
   public $lineItems = array();
   public $customerProfileId;
   public $customerPaymentProfileId;
   public $customerShippingAddressId;
   public $order;
   public $taxExempt;
   public $recurringBilling;
   public $cardCode;
   
   /**
    * @var string the kind of transaction: 'authcapture' or 'authonly'
    */
   private $_kind;
   
   /**
    * returns (bool) false or (string) if invalid, if return value
    *    is (string), the value is the error message.
    *
    * @return bool | string
    */
   abstract protected function _validate_transaction_type(\flat\cloud\authorize\customer\transaction $transaction);
   
   public function __construct(\flat\cloud\authorize\customer\transaction $transaction) {

      //validate transaction object
      $validate = $this->_validate_transaction_type($transaction);
      // Only true passes; a string is the validation error message.
      if ($validate!==true) {
         if (is_string($validate)) {
            throw new \flat\cloud\authorize\bad_param("transaction",$validate);
         }
         throw new \flat\cloud\authorize\bad_param("transaction","invalid transaction type");
      }
      $this->_kind = $transaction->get_customer_transaction_type();
      
      foreach ($transaction as $prop=>$val) {
         if (property_exists($this,$prop) && $prop !== '_kind') $this->$prop = $val;
      }
      
   }
   
   /**
    * the transaction as the Authorize.Net SDK defines it. Like Authorize.Net's own clients always have, it leaves
    *    out every field with an empty value.
    *
    * @return \net\authorize\api\contract\v1\ProfileTransactionType
    *
    * @throws \flat\cloud\authorize\bad_param
    */
   public function get_profile_transaction() {
      $kinds = [
         'authcapture'=>[\net\authorize\api\contract\v1\ProfileTransAuthCaptureType::class, 'setProfileTransAuthCapture'],
         'authonly'=>[\net\authorize\api\contract\v1\ProfileTransAuthOnlyType::class, 'setProfileTransAuthOnly'],
      ];
      if (!isset($kinds[$this->_kind])) {
         throw new \flat\cloud\authorize\bad_param("transaction","invalid transaction type");
      }
      list($class, $setter) = $kinds[$this->_kind];
      $sdk = new $class();
      
      foreach (['amount','customerProfileId','customerPaymentProfileId','customerShippingAddressId','cardCode'] as $field) {
         if ($this->$field) $sdk->{'set'.ucfirst($field)}($this->$field);
      }
      foreach (['taxExempt','recurringBilling'] as $field) {
         if ($this->$field) $sdk->{'set'.ucfirst($field)}(self::_boolean($this->$field, $field));
      }
      foreach (['tax','shipping','duty'] as $field) {
         if ($this->$field) {
            $amount = new \net\authorize\api\contract\v1\ExtendedAmountType();
            self::_copy($this->$field, $amount, $field, ['amount','name','description']);
            $sdk->{'set'.ucfirst($field)}($amount);
         }
      }
      if ($this->order) {
         $order = new \net\authorize\api\contract\v1\OrderExType();
         self::_copy($this->order, $order, 'order', ['invoiceNumber','description','purchaseOrderNumber']);
         $sdk->setOrder($order);
      }
      if ($this->lineItems) {
         if (!is_array($this->lineItems)) {
            throw new \flat\cloud\authorize\bad_param("transaction","lineItems must be an array");
         }
         foreach ($this->lineItems as $item) {
            $line = new \net\authorize\api\contract\v1\LineItemType();
            self::_copy($item, $line, 'lineItems', ['itemId','name','description','quantity','unitPrice','taxable']);
            $sdk->addToLineItems($line);
         }
      }
      
      $transaction = new \net\authorize\api\contract\v1\ProfileTransactionType();
      $transaction->$setter($sdk);
      return $transaction;
   }
   
   /**
    * copies the non-empty fields of an object or assoc array onto an SDK object.
    */
   private static function _copy($fields, $destination, $name, array $allowed) {
      if (is_object($fields)) {
         $fields = get_object_vars($fields);
      }
      if (!is_array($fields)) {
         throw new \flat\cloud\authorize\bad_param("transaction","$name must be an object or array of fields");
      }
      foreach ($fields as $field=>$value) {
         if (!in_array($field, $allowed, true)) {
            throw new \flat\cloud\authorize\bad_param("transaction","$name has an unknown field '$field'");
         }
         if ($value) {
            if ($field === 'taxable') $value = self::_boolean($value, "$name.$field");
            $destination->{'set'.ucfirst($field)}($value);
         }
      }
   }
   
   private static function _boolean($value, $name) {
      $boolean = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
      if ($boolean === null) {
         throw new \flat\cloud\authorize\bad_param("transaction","$name must be a boolean");
      }
      return $boolean;
   }
}
