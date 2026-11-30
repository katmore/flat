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
namespace flat\core\curl;

use \flat\core\curl\exception;


class request {
   public $url;
   public $url_string;
   public $content_type;
   public $data;
   public $field_count;
   
   public static function parse_url($url) {
      if (!is_string($url)) throw new exception\bad_param("url","must be string");
      if (empty($url)) throw new exception\missing_param("url");
      if (false === ($parsed = parse_url($url))) {
         throw new exception\bad_param("url","not valid url");
      }
      if (!isset($parsed['scheme'])) throw new exception\bad_param("url","missing scheme");
      if ( ($parsed['scheme']!="http") && ($parsed['scheme']!="https")) {
         throw new exception\bad_param("url","$url has bad protocol: ". $parsed['scheme'] ." (must be http or https)");
      }
      if (empty($parsed['host'])) throw new exception\bad_param("url","missing host");
      return $parsed;
   }
   
   /**
    * 
    * @param string $url
    * @param mixed $data (optional) request data
    *    URL-encoded field values must be scalar, null, or stringable.
    *    Nested form structures are rejected; use JSON to send nested data.
    * @param string $encode (optional) default to "urlencoded"
    *    other acceptable values are "none" and "json"
    * @param string $content_type (optional) ignored unless $encode = "none".
    *    
    * @throws exception\bad_param if malformed url, or data encoding issue.
    * @throws exception\bad_param if content_type is not a nonempty string
    *    and $data is provided with $encode = "none"
    */
   public function __construct($url,$data=NULL,$encode="urlencoded",$content_type=NULL) {
      $this->url = self::parse_url($url);
      $this->url_string = $url;
      // NULL means no body; JSON and raw bodies may legitimately be falsy.
      // Retain the existing empty-input behavior for form encoding.
      if ($data !== NULL && ($encode == "json" || $encode == "none" || !empty($data))) {
         if ($encode=="none") {
            if (!is_string($content_type)) throw new exception\bad_param(
               "content_type","content_type must be string if provided"
            );
            if ($content_type === '') throw new exception\bad_param(
               "content_type","must provide content_type when encode='none'"
            );
            $this->content_type = $content_type;
            $this->data = $data;
         } else
         if ($encode=="json") {
            $this->content_type = 'application/json';
            if (false === ($this->data = json_encode($data))) throw new exception\bad_param(
               "data","json_encode failed"
            );
         } else
         if ($encode=="urlencoded") {
            $this->content_type = "application/x-www-form-urlencoded";
            if (is_string($data)) {
               parse_str($data,$parse_str);
               if (empty($parse_str)) throw new exception\bad_param(
                  "data",
                  "if encoding='urlencoded' and data param is string, ".
                  "data param must be urlencoded key/value query string"
               );
               $data = $parse_str;
            }
            if (is_array($data) || is_object($data)) {
               $this->field_count=0;
               $fields_string = '';
               foreach($data as $key=>$value) {
                  if ($value !== null && !is_scalar($value) && !(is_object($value) && method_exists($value,'__toString'))) {
                     throw new exception\bad_param('data','urlencoded form values must be scalar, null, or stringable');
                  }
                  $fields_string .= urlencode((string) $key).'='.urlencode((string) $value).'&';
                  $this->field_count++;
               }
               $this->data = rtrim($fields_string, '&');
            }
         }
      }
   }
}








