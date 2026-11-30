<?php
/**
 * File:
 *    encode.php
 * 
 * Purpose:
 *    create XML document from given data, and vice versa
 * 
 * Dependencies:
 *    no dependencies in order to serialize data into XML
 *       encode::serialize()
 * 
 *    \flat\core\xml\dom and SPL dom extension (\DOMDocument) to unserialize XML into an object
 *       encode::unserialize()
 * 
 * Usage:
 *    static example 1:
 *       //serialize $data into XML and display
 *       $data = array('data example'); //$data can be an object, array, or scalar
 *       $xml_string = \flat\core\xml\encode::serialize($data);
 *       echo $xml_string;
 * 
 *    static example 2:
 *       //serialize $data into XML and retrieve as \DOMDocument class
 *       $data = array('data example'); //$data can be an object, array, or scalar
 *       $document = \flat\core\xml\encode::DOMDocument($data);
 *       $document->appendChild(
 *          $document->createElement('hello DOM','I am a value')
 *       );
 *       var_dump($document);
 * 
 *    instantiated object example:
 *       //create /flat/core/xml/encode object from $data
 *       $data = array('data example'); //$data can be an object, array, or scalar
 *       $xmlencode = new \flat\core\xml\encode($data);
 * 
 *       //get xml as string
 *       $str1 = $xmlencode->get_xml();
 *       echo '<hr>$str1 dump (get xml as string)<hr>';
 *       var_dump($str1);
 * 
 *       //access object as string
 *       $str2= '<!--begin $xmlencode as string-->'. $xmlencode.'<!--end $xmlencode as string-->';
 *       echo '<hr>$str2 dump (access object as string)<hr>';
 *       var_dump($str2);
 * 
 *       //get DOMDocument
 *       $document = $xmlencode->get_DOMDocument();
 *       $document->appendChild(
 *          $document->createElement('hello DOM','I am a value')
 *       );
 *       $str3 = $document->saveXML();
 *       echo '<hr>$str3 dump (get DOMDocument)<hr>';
 *       var_dump($str3);
 * 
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
 * @copyright  Copyright (c) 2012-2017 Doug Bird. All Rights Reserved.. All works herein are considered to be trade secrets, and as such are afforded 
 * all criminal and civil protections as applicable to trade secrets.
 * 
 * @package    flat/core/xml
 * @author     D. Bird <retran@gmail.com>
 * @author     Sean Barton
 * @copyright  Copyright (c) 2012-2014 Doug Bird. All Rights Reserved.
 * @link       http://www.sean-barton.co.uk/2009/03/turning-an-array-or-object-into-xml-using-php/
 * @version    1.1.0 (beta release state)
 * 
 * Created:
 *    2009-03-25 by Sean Barton
 *       Published on blog. Retrieved 2014-11-20.
 *       URL: http://www.sean-barton.co.uk/2009/03/turning-an-array-or-object-into-xml-using-php/
 * 
 * Modified:
 *    2014-11-20 by D. Bird
 *       Adapted for the flat framework. 
 */
namespace flat\core\xml;
use flat\input;

class encode implements \flat\core\serializer,\flat\core\status\beta {
   const flat_xml_ver="0.3";
   const xmlns = 'https://github.com/katmore/flat/wiki/xmlns';
   private $xml;
   public function __toString() {
      return $this->get_xml();
   }
   public function get_xml() {
      return $this->xml;
   }
   public function __construct($input, array $options=NULL) {
      $this->xml = self::_xml_encode($input, $options);
   }
   public static function unserialize($xml, array $options=NULL) {      
      $dom = dom::load_xml($xml);
      if (!is_a($dom,"\\flat\\core\\xml\\dom")) return;
      $root = $dom->get_DOMDocument()->documentElement;
      if (!$root || !in_array($root->getAttribute('xmlns'), [self::xmlns.'-object', self::xmlns.'/obj'], true)) return;
      return self::_decode_element($root, isset($options['assoc']) && $options['assoc'] === true);
      
   }
   public static function serialize($input, array $options=NULL) {
      return self::_xml_encode($input, $options);
   }
   /** Decode Flat XML values without instantiating class names from the document. */
   private static function _decode_element(\DOMElement $element, bool $assoc) {
      $type = $element->getAttributeNS(self::xmlns, 'php-type');
      if ($type === '') {
         $xsi = $element->getAttributeNS('http://www.w3.org/2001/XMLSchema-instance', 'type');
         $types = ['xs:integer'=>'integer', 'xs:decimal'=>'double', 'xs:boolean'=>'boolean',
            'extxs:Array'=>'array', 'extxs:Hashmap'=>'array', 'extxs:Object'=>'object'];
         $type = isset($types[$xsi]) ? $types[$xsi] : $element->getAttributeNS(self::xmlns, 'meta');
         if ($element->getAttributeNS('http://www.w3.org/2001/XMLSchema-instance', 'nil') === 'true') return null;
      }
      $children = [];
      foreach ($element->childNodes as $child) {
         if ($child instanceof \DOMElement && $child->namespaceURI !== self::xmlns.'-structure') $children[] = $child;
      }
      if ($type === 'array' || $type === 'object' || count($children)) {
         $result = $type === 'array' || $assoc ? [] : new \stdClass;
         foreach ($children as $child) {
            if ($child->hasAttributeNS(self::xmlns, 'php-key')) {
               $key = $child->getAttributeNS(self::xmlns, 'php-key');
               if ($child->getAttributeNS(self::xmlns, 'php-key-type') === 'integer') $key = (int) $key;
            } elseif ($child->hasAttributeNS(self::xmlns.'-extxs', 'key')) {
               $key = $child->getAttributeNS(self::xmlns.'-extxs', 'key');
            } elseif ($child->hasAttributeNS(self::xmlns.'-extxs', 'index')) {
               $key = (int) $child->getAttributeNS(self::xmlns.'-extxs', 'index');
            } else {
               $key = $child->localName;
            }
            $value = self::_decode_element($child, $assoc);
            if (is_array($result)) $result[$key] = $value;
            else $result->{(string) $key} = $value;
         }
         return $result;
      }
      $text = $element->textContent;
      // The writer inserts one formatting newline after its root opening tag.
      if ($element->parentNode instanceof \DOMDocument && substr($text, 0, 1) === "\n") $text = substr($text, 1);
      if ($type === 'NULL') return null;
      if ($type === 'integer') return (int) $text;
      if ($type === 'double') return (float) $text;
      if ($type === 'boolean') return in_array(trim($text), ['true', '1'], true);
      return $text;
   }
   private static function _ident($level=1,$size=3) {
      $ident="";
      for($i=0;$i<$size*$level;$i++) $ident.=" ";
      return $ident; 
   }
   protected static function _get_type($val) {
      if (is_scalar($val)) {
         return 'scalar';
      } else
      if (is_array($val)) {
         return "array";
      } else 
      if (is_object($val)) {
         if ("stdClass" == ($className= get_class($val))) {
            return "object";
         }
         return $className;
      }
   }
   protected static function _get_structure($input) {
      $structure = new \stdClass();
      
      if ('scalar'!=($structure->type = self::_get_type($input))) {
         if (is_array($input) || is_object($input))
         foreach ($input as $key=>$val) {
            $structure->node ??= new \stdClass();
            if ('scalar'!=($structure->node->$key = self::_get_type($val))) {
               $structure->node->$key = self::_get_structure($val);
            }
         }
      }
      
      return $structure;
   }
   protected static function _get_meta_value($input) {
      if (is_object($input)) {
         if ("stdClass" == ($className= get_class($input))) {
            return;
            //data:application/json;base64,$dump
            // $structure = json_encode(self::_get_structure( $input));
            // //return 'data:application/json;base64,'.base64_encode($structure);
            // return 'data:application/json;'.htmlspecialchars($structure,ENT_QUOTES | ENT_SUBSTITUTE);
         } else {
            return htmlspecialchars($className, ENT_QUOTES | ENT_SUBSTITUTE | ENT_XML1 | ENT_DISALLOWED,'UTF-8');
         }
      } else {
         //$type = gettype($input);
         return htmlspecialchars(gettype($input), ENT_QUOTES | ENT_SUBSTITUTE | ENT_XML1 | ENT_DISALLOWED,'UTF-8');
      }
   }
   
   protected static function _xml_encode($input, array $options=NULL) {
      
      
      
      if (!is_array($options)) $options=array();
      foreach (array(
      'top_node'=>'fx:data',
      'default_node'=>'fx:data',
      'indent_size'=>3,
      'dump_ok'=>false,
      'checksum'=>array('md5'),
      'meta'=>true,
      'meta_attr'=>null,
      'xsi_type_detect'=>true,
      ) as $opt=>$val) if (!isset($options[$opt])) $options[$opt]=$val;
      
      $meta = "";
      $metatag = "";
      if ($options['meta']===true) {
         //meta
         if (!empty($options['meta_attr'] && is_string($options['meta_attr']))) {
            $meta = ' fx:meta="'.$options['meta_attr'].'"';
         } else
         if ($meta = self::_get_meta_value($input)) {
            $meta = ' fx:meta="'.$meta.'"';
         } else {
            $meta = " fx:meta=\"extxs:structure\"";
            $structure = new \stdClass();
            $structure->structure = self::_get_structure($input);
            $metatag = self::_data_to_xml(
               $structure, 
               'structure',
               1,
               $options['indent_size'],
               false,
               array(),
               array(
                  'xsi_type'=>array(
                     'string'=>true,
                     'DateTime'=>true,
                     'hexBinary'=>true,
                     'base64Binary'=>true,
                     'anyURI'=>true,
                     'nil'=>true
                  ),
                  'namespace'=>'s',
                  'namespace_identifyer'=>self::xmlns.'-structure'
               )
            );
         } 
         
      } else
      if ($options['meta']!==false) {
         if (is_scalar($options['meta'])) {
            $meta=' fx:meta="'.htmlspecialchars($options['meta'], ENT_QUOTES | ENT_SUBSTITUTE | ENT_XML1 | ENT_DISALLOWED,'UTF-8').'"';
         } else {
            if ($meta = self::_get_meta_value($input)) {
               $meta = ' fx:meta="'.$meta.'"';
            } else {
               $meta = " fx:meta=\"extxs:structure\"";
               $structure = new \stdClass();
               $structure->structure = self::_get_structure($input);               
               $metatag = self::_data_to_xml(
                  $structure, 
                  'structure',
                  1,
                  $options['indent_size'],
                  false,
                  array(),
                  array(
                     'xsi_type'=>array(
                        'string'=>true,
                        'DateTime'=>true,
                        'hexBinary'=>true,
                        'base64Binary'=>true,
                        'anyURI'=>true,
                        'nil'=>true
                     ),
                     'namespace'=>'s',
                     'namespace_identifyer'=>self::xmlns.'-structure'
                  )
               );
            } 
         }
      }      
      $xsins = "";
      if (!empty($options['xsi_type_detect']) || !empty($options['xsi_type'])) $xsins = ' xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xs="http://www.w3.org/2001/XMLSchema" xmlns:extxs="'.self::xmlns.'-extxs"';
      // if (!$input = json_encode($input)) {
         // if (!$options['dump_ok']) return false;
         // ob_start();
         // var_dump($input);
         // $dump=ob_get_clean();
         // $input = new \stdClass();
         // $input->dump = $dump;
      // }
      $checksum_attr = "";
      $checksum_data = NULL;
      foreach ($options['checksum'] as $algo) {
         
         if (empty($checksum_data)) {
            $checksum_data = json_encode($checksum_data);
         }
         if ($hash = hash($algo,$checksum_data)) {
            if (!hexdec($hash)) continue;
            $attr = preg_replace("/[^a-zA-Z0-9]+/", "", $algo);
            if (is_numeric(substr($attr,0,1))) $attr="hash_".$attr;
            $checksum_attr .= " fx:$attr=\"$hash\"";
         }
      } 
      unset($checksum_data);
      
      $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";

      $xml .= '<' . $options['top_node'] . ' fx:created="'.date("c").'"'.$checksum_attr."$meta$xsins";
      $xml .= ' fx:php-type="'.gettype($input).'"';
      $ftypeattr = " ";
      if (is_null($input)) {
         $ftypeattr .= 'xsi:nil="true"';
      } else {
         //$ftypeattr .= self::_get_xsi_attr(self::_get_xsi_type($input));
         if (is_object($input)) {
            //$ftypeattr .= ' extxs:ObjectType="'.get_class($input).'"';
            $ftypeattr .= self::_get_object_type_attrs($input);
         } elseif (is_array($input)) {
            $ftypeattr .= self::_get_array_type_attrs($input);
         }
      }
      $xml .=" fx:flat-xml-ver=\"".self::flat_xml_ver."\" xmlns:fx=\"".self::xmlns."\" xmlns=\"".self::xmlns."-object\"$ftypeattr>\n";
      
      
      
      $xml .= self::_data_to_xml(
         $input, 
         $options['default_node'],
         1,
         $options['indent_size'],
         $options['dump_ok'],
         $options['checksum'],
         array(
            'xsi_type'=>array(
               'string'=>true,
               'DateTime'=>true,
               'hexBinary'=>true,
               'base64Binary'=>true,
               'anyURI'=>true,
               'nil'=>true
            )
         )
      );
      $xml .= $metatag;
      $xml .= '</' . $options['top_node'] . ">";

      return $xml;
    }

    private static function _get_xsi_attr($type) {

      return 'xsi:type="'.$type.'"';
       
    }

   private static function _get_xsi_type($data,array $option=NULL) {
      
      $param = array(
         'DateTime'=>true,
         'hexBinary'=>true,
         'base64Binary'=>true,
         'anyURI'=>true,
         'string'=>true,
         'Array'=>true,
         'Object'=>true,
         'other'=>true,
      );
      if (is_array($option)) foreach($option as $key=>$val) {
         if (isset($param[$key])) $param[$key] = $val;
      }
       if (is_scalar($data)) {
          if (is_int($data)) {
             return "xs:integer";
          } else
          if (is_float($data)) {
             return "xs:decimal";
          } else
          if (is_bool($data)) {
             return "xs:boolean";
          } else
          { // Scalar int/float/bool cases returned above; the remainder is string.
             // CONSERVATIVELY DISABLED original guard: if (is_string($data))
             if (is_numeric($data)) {
                
                if (intval($data)==$data) {
                   return "extxs:NumericStringInt";
                } elseif (floatval($data)==$data) {
                   return "extxs:NumericStringFloat";
                }
                
                /* CONSERVATIVELY DISABLED: for an is_numeric string, PHP 7.2
                 * numeric comparison matches its int conversion or its float
                 * conversion. NaN/INF spellings are not numeric strings.
                 * return "extxs:NumericString";
                 */
             }
             
             if ($param['DateTime'] ) {
                // Only ISO-8601 style dates and times (owner answer, known-defects Q27);
                // strtotime() alone also accepts words and single letters (time zones).
                if (preg_match('/^\d{4}-\d{2}-\d{2}(?:[T ]\d{2}:\d{2}(?::\d{2}(?:\.\d+)?)?(?:Z|[+-]\d{2}(?::?\d{2})?)?)?$/',$data)
                   && false !== ($ts = strtotime($data))) {
                   if (!empty($ts)) {
                        return "xs:DateTime";
                   }
                }
             }
             // if ($param['ip_addr']) {
                // if (filter_var($ip, FILTER_VALIDATE_IP)) {
//                    
                // }
             // }
             if ($param['hexBinary'] ) {
                // whole bytes only: xs:hexBinary has an even number of digits (owner answer, known-defects Q28)
                if (ctype_xdigit($data) && strlen($data)%2===0) return "xs:hexBinary";
             }
             // if ($analyze['base64Binary']) {
                // if (base64_decode($data)) return "base64Binary";
             // }
             if ($param['anyURI']) {
                if(filter_var($data, FILTER_VALIDATE_URL)) {
                   return "xs:anyURI";
                }
             }             
             // CONSERVATIVELY DISABLED: all private callsites enable string.
             // if ($param['string']) return "xs:string";
             return "xs:string";
             
             //$xsi=" ".self::_get_xsi_attr("string");
          }
       } else {
          if (is_array($data)) {
             // CONSERVATIVELY DISABLED: all private callsites keep Array enabled.
             // if ($param['Array']) {
             {
                $i=0;
                foreach($data as $k=>$v) {
                   if ($i>9) break 1;
                   if (!is_int($k)) return "extxs:Hashmap";
                   $i++;
                }
                 return "extxs:Array";
             }
          } else
          if (is_object($data)) {
             // CONSERVATIVELY DISABLED: no private caller disables Object.
             // if ($param['Object']) return "extxs:Object";
             return "extxs:Object";
          } else {
             // CONSERVATIVELY DISABLED: no private caller disables other.
             // if ($param['other']) return "extxs:".str_replace(" ","",ucwords(gettype($data)));
             return "extxs:".str_replace(" ","",ucwords(gettype($data)));
          }
       }
   }
   private static function _get_object_type_attrs($value) {
      if (!is_object($value)) return "";
      $type = get_class($value);
      if ($type=='stdClass') {
         $type = "Generic";
      } else {
         $type = "\\$type";
      }
      //" xsi:type=\"extxs:Object\" extxs:ObjectType=\"".get_class($value)."\"";
      return " xsi:type=\"extxs:Object\" extxs:ObjectType=\"".preg_replace('/[\x00-\x1F\x80-\xFF]/', '',$type)."\"";
   }
   private static function _get_array_type_attrs($value) {
      if (!is_array($value)) return "";
      $all_same_type = true;
      $last_type = null;
      $first_value = true;
      $i=0;
      foreach($value as $k=>$v) {
         if ($i>9) break 1;
         if (!is_int($k)) {
            return " xsi:type=\"extxs:Hashmap\"";
         }
         if (!$first_value && (self::_get_xsi_type($v,['string'=>true])!==$last_type)) {
            $all_same_type = false;
            break 1;
         }
         $first_value = false;
         $last_type = self::_get_xsi_type($v,['string'=>true]);
         $i++;
      }
      if ($all_same_type) {
         return " xsi:type=\"extxs:Array\" extxs:ArrayType=\"".$last_type."[".count($value)."]\"";
      } else {
         return " xsi:type=\"extxs:Array\" extxs:ArrayType=\"extxs:Mixed[".count($value)."]\"";
      }      
   }
    private static function _data_to_xml($data, $default_node, $indent_level=1, $indent_size=3, $dump_ok=true,$checksum=array('md5'),array $options=null) {
        
        $ns = "";
        $nsidattr="";
        if (!empty($options['namespace'])) {
           if (preg_match('/[a-z_0-9]/i', $options['namespace'])) {
              if (!is_numeric(substr($options['namespace'],0,1))) {
                 
           
                 
                 $ns = $options['namespace'].":";

                 if (empty($options['namespace_child'])) {
                    /* CONSERVATIVELY DISABLED: both private namespace-bearing
                     * callsites supply namespace_identifyer explicitly.
                     * if (empty($options['namespace_identifyer'])) {
                     *    $nsid = self::xmlns."-".$options['namespace'];
                     * } else {
                     */
                    $nsid = htmlspecialchars($options['namespace_identifyer'], ENT_QUOTES | ENT_SUBSTITUTE | ENT_XML1 | ENT_DISALLOWED,'UTF-8');
                    // } // original always-taken else
                    $nsidattr= " xmlns:".$options['namespace']."=\"$nsid\"";
                    $options['namespace_child']=true;
                 }
                 
              }
           }
        }
         
        if ($is_arr = is_array($data) || is_object($data)) {
           // if (method_exists( $data, '__toString' )) {
              // return self::_data_to_xml($data->__toString(), $default_node,$indent_level,$indent_size,$dump_ok,$checksum);
           // }
           $i=0;
           $xml="";
            foreach ($data as $key=>$value) {
                $node = $key;
               $index = NULL;
                if (preg_match('/[^a-z_0-9]/i', $node)) {
                   $node = $default_node;
                } else {
                   if (is_numeric(substr($node,0,1))) {
                      $node = $default_node;
                   }
                }
                if (empty($node)) $node = $default_node;
                $node = strtolower($node);
                $xml .= self::_ident($indent_level,$indent_size)."<$ns$node$nsidattr";
                $xml .= ' fx:php-type="'.gettype($value).'"';
                $xml .= ' fx:php-key="'.htmlspecialchars((string) $key, ENT_QUOTES | ENT_SUBSTITUTE | ENT_XML1 | ENT_DISALLOWED, 'UTF-8').'"';
                $xml .= ' fx:php-key-type="'.gettype($key).'"';
                if ($is_arr){
                    if (is_int($key)) {
                       $index = $key;
                       //if ($key!=$i) {
                        $xml .= " extxs:index=\"$key\"";
                       //}
                    }
                       
                }
                if ($key != $node) {
                  
                  
                  if (!$keyval = htmlspecialchars($key, ENT_QUOTES | ENT_SUBSTITUTE | ENT_XML1 | ENT_DISALLOWED,'UTF-8')) {
                     if ($keyval = base64_encode($keyval)) {
                        $keyval = "data:application/octet-stream;base64,$keyval";
                     } else {
                        if($dump_ok) {
                           ob_start();
                           var_dump($key);
                           $dump = ob_get_clean();
                           if ($dump = base64_encode($dump)) {
                              $keyval = "data:application/php-object-dump;base64,$dump";
                           } else {
                              $keyval ="";
                           }
                        } else {
                           $keyval="";
                        }
                     }
                  }
                  if (!empty($keyval)) {
                     if ($keyval!=$index)
                     $xml .= " extxs:key=\"$keyval\"";
                  }
                }
                if (is_array($value) || is_object($value)) {
                   $indent_level++;
                   if (is_array($value)) {
                      $xml .= self::_get_array_type_attrs($value);
                   } else {
                      //$xml .= " xsi:type=\"extxs:Object\" extxs:ObjectType=\"".get_class($value)."\"";
                      $xml .= self::_get_object_type_attrs($value);
                   }
                   $xml .= ">\n".
                     self::_data_to_xml($value, $default_node,$indent_level,$indent_size,$dump_ok,$checksum,$options);
                   $indent_level--;
                   $xml .= self::_ident($indent_level,$indent_size)."</$ns$node>\n";
                   
                } else {
                   if ($value===null) {
                      if (!empty($options['xsi_type']['nil'])) {
                        $xml .=' xsi:nil="true"'." ";
                      }
                      $xml .= "/>\n";
                   } else {
                      if (empty($value) && $value !== '0') {
                         if (is_string($value)) {
                            $xml .= ' xsi:nil="true"';
                         }
                         // ob_start();
                         // var_dump($value);
                         // $empty=" empty=\"".htmlspecialchars(trim(ob_get_clean()),ENT_QUOTES | ENT_SUBSTITUTE)."\"";
                         $xml .= "/>\n";
                      } else {
                         $xsi = "";
                         if (!empty($options['xsi_type'])) {
                            if ($xsitype = self::_get_xsi_type($value,$options['xsi_type'])) {
                              $xsi=" ".self::_get_xsi_attr($xsitype);
                            }
                         }

                        $xml .= "$xsi>".self::_data_to_xml($value, $default_node,$indent_level,$indent_size,$dump_ok,$checksum,$options)."</$ns$node>\n";
                      }
                   }
                }
                
                $i++;
            }
            return $xml;
            
        } else {
           if (empty($data) && $data !== '0') return "<!--empty-->";
           // Only scalars can be escaped; a resource (the one non-scalar that reaches here) used to make
           // htmlspecialchars() warn and return null, and still falls through to the code below (KD-88).
           $xml = is_scalar($data) ? htmlspecialchars($data, ENT_SUBSTITUTE | ENT_XML1 | ENT_DISALLOWED,'UTF-8') : null;
           if ($xml !== null && $xml !== false) return $xml;
            $checksum_attr = "";
            foreach ($checksum as $algo) {
               // The checksum covers empty data: this used the undefined variable $input, which hashes ''. Output kept (Q42, KD-88).
               if ($hash = hash($algo,'')) {
                  if (!hexdec($hash)) continue;
                  $attr = preg_replace("/[^a-zA-Z0-9]+/", "", $algo);
                  if (is_numeric(substr($attr,0,1))) $attr="hash_".$attr;
                  $checksum_attr .= " $attr=\"$hash\"";
               }
            } 
           if (!$dump_ok) {
                     
              return "<$default_node$checksum_attr><!--unserializable--></$default_node>";
           }
            $type = self::_get_xsi_type($data);
            ob_start();
            var_dump($data);
            $dump = ob_get_clean();
            $encoding = "";
            /* CONSERVATIVELY DISABLED: native var_dump yields a nonempty
             * string (including its ASCII resource descriptor). With fixed UTF-8
             * and ENT_SUBSTITUTE, escaping it remains nonempty. Original
             * impossible alternate encodings retained:
            if ($data = htmlspecialchars($dump, ENT_SUBSTITUTE | ENT_XML1 | ENT_DISALLOWED,'UTF-8')) {
               $encoding = " extxs:encoding=\"none\"";
               $dump = $data;
            } else {
               if ($data = base64_encode($dump)) {
                  $dump = $data;
                  $encoding = " extxs:encoding=\"base64\"";
               } else {
                  //$dump = "<!--unserializable dump-->";
                  $dump = "";
                  $encoding = " extxs:encoding=\"unserializable\" /";
               }
            }
             */
            $dump = htmlspecialchars($dump, ENT_SUBSTITUTE | ENT_XML1 | ENT_DISALLOWED,'UTF-8');
            $encoding = " extxs:encoding=\"none\"";
            $indent_level++;
            $xml = "\n".self::_ident($indent_level,$indent_size);
            $xml .= "<extxs:dump extxs:DumpObject=\"$type\"$checksum_attr$encoding>$dump";
            $indent_level--;
            $xml .= "</extxs:dump>\n".self::_ident($indent_level,$indent_size);            
            return $xml;
        }
    }

}

















