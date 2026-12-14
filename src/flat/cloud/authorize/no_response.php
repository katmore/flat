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
/**
 * Authorize.Net gave no usable answer: the request got no reply at all (network failure, timeout, a certificate
 *    that is not trusted, the service unavailable) or a reply the SDK could not read as an Authorize.Net response.
 *    Unlike a \flat\cloud\authorize\response_error, nothing says whether the request was processed.
 *
 */
class no_response extends \flat\cloud\authorize\unexpected_response {
   /**
    * the exception for a reply Authorize.Net's SDK could not read as a response.
    *
    * The clients in this namespace all report an unusable reply the same way; the wording lives here so
    * they cannot drift apart.
    *
    * @return \flat\cloud\authorize\no_response
    */
   public static function no_usable_reply() {
      return new self(
         'no usable reply from Authorize.Net (a network failure, a timeout, an untrusted certificate or the service '
         . 'being unavailable). This may be a temporary issue. The request may or may not have been processed: '
         . 'check before repeating it'
      );
   }
}
