<?php
/**
 * \flat\db\driver\mongo class 
 *
 * PHP version >=8.0
 * 
 * Copyright (c) 2012-2017 Doug Bird. 
 *    All Rights Reserved. 
 * 

 * 
 * @license see /flat/LICENSE.txt
 */
namespace flat\db\driver;

/**
 * The default connection and CRUD methods use the optional legacy adapter.
 * Its BSON converter constructs MongoId, including when reading existing data.
 * Composer loads the conditional patches in shim/ before the adapter can
 * autoload its originals, even if a session restores an ID before we connect.
 *
 * getMongoDBClient() and getMongoDBCollection() use mongodb/mongodb directly.
 * A driver using only these helpers must override connect() because the base
 * database constructor invokes it and the default connection uses MongoClient.
 * 
 * @package    flat\db\mongo
 * @author     D. Bird <retran@gmail.com>
 * @copyright  Copyright (c) 2012-2014 Doug Bird. All Rights Reserved.
 * @version    0.1.0-alpha
 * @abstract 
 * @link http://php.net/manual/en/mongo.tutorial.connecting.php
 * 
 * @todo mongo::command()
 * 
 */
abstract class mongo extends \flat\db implements \flat\db\driver {
   
   /**
    * retrieves a mongo collection object based on given namespace.
    * 
    * @param string $ns (optional) if given, appends a "." and string value of $ns to derived collection name
    *  
    * @return \MongoCollection
    * @see mongo::get_collection() for possible exception
    * @see mongo::get_ns_collection_name()
    */
   public function get_ns_collection($ns=null) {
      return $this->get_collection($this->get_ns_collection_name($ns));
   }
   /**
    * derives a namespaced mongo collection name
    * 
    * @param string $ns (optional) if given, appends a "." and string value of $ns to derived collection name
    * 
    * @see mongo::get_collection_name() for possible exceptions and how collection name is derived
    */
   public function get_ns_collection_name($ns=null) {
      $name = $this->get_collection_name();
      if (is_string($ns) && !empty($ns)) {
         $name = $name.".$ns";
      }
      return $name;
   }
   /**
    * retrieves a mongo collection object. if $name not specified, attempts to 
    *    use contextually determined name from interface.
    * 
    * @param string $name (optional) collection name
    * 
    * @return \MongoCollection
    * @throws \flat\db\driver\mongo\collection\not_found
    * @throws \flat\db\driver\mongo\collection\missing name not specified and 
    *    could not be determined from interface.
    * @throws \flat\db\driver\mongo\collection\bad_param specified name fails sanity check.
    * 
    * @see \flat\db\driver\mongo\collection\explicit interface to specify collection name explicitly.
    * @see \flat\db\driver\mongo\collection\shortname interface that indicates collection name is namespace shortname.
    */
   public function get_collection($name="") {
      if (empty($name)) {
         $name = $this->get_collection_name();
      } else {
         $this->_check_collection_name($name);         
      }
      
      $col = $this->get_db()->selectCollection($name);
      if (!is_a($col,"\\MongoCollection")) throw new mongo\collection\not_found(
         "could not get mongo collection object"
      );
      return $col;
   }
   private $_col_name;
   
   /**
    * retrieve current collection name in context
    * 
    * @return string
    * 
    * @see \flat\db\driver\mongo\collection\shortname
    *    if child class has this interface, it is implied the 
    *    namespace shortname is the collection name. This overrides 
    *    any other method of defining collection name in context.
    * 
    * @see \flat\db\driver\mongo\collection\explicit
    *    if child class has this interface, it will be used to define
    *    the collection name in context.
    * 
    * @see \flat\db\driver\mongo::set_collection_name() can be used to set 
    *    collection name into context when not provided by interface.
    * 
    * @throws \flat\db\driver\mongo\collection\missing name cannot be 
    *    determined from interface and set_collection_name() method 
    *    never called successfully.
    */
   public function get_collection_name() {
      if ($this instanceof mongo\collection\shortname ) {
         $r = new \ReflectionClass($this);
         return $r->getShortname();
      } else
      if ($this instanceof mongo\collection\explicit ) {
         return $this->get_mongo_collection();
      }
      if (empty($this->_col_name)) throw new mongo\collection\missing();
      return $this->_col_name;
   }
   /**
    * sanity check collection name
    * @return void
    * @param mixed $name collection name
    * @throws \flat\db\driver\mongo\collection\bad_param if name fails sanity check
    */
   private function _check_collection_name($name) {
      if (empty($name)) throw new mongo\collection\bad_param(
         "name","cannot be empty"
      );
      if (!is_string($name)) throw new mongo\collection\bad_param(
         "name","must be string"
      );
   }
   /**
    * set collection name into context when not provided by interface.
    * 
    * @return void
    * 
    * @param string $name collection name
    * 
    * @throws \flat\db\driver\mongo\collection\illegal if child is interface of
    *    \flat\db\driver\mongo\collection\shortname or 
    *    \flat\db\driver\mongo\collection\explicit
    * 
    * @throws \flat\db\driver\mongo\collection\bad_param if name fails sanity check
    * 
    */
   public function set_collection_name($name) {

      if ($this instanceof mongo\collection\shortname ) {
         throw new mongo\collection\illegal(
            "cannot set collection name while having interface ".
            "\\flat\\db\\driver\\mongo\\collection\\shortname"
         );
      } else
      if ($this instanceof mongo\collection\explicit ) {
         throw new mongo\collection\illegal(
            "cannot set collection name while having interface ".
            "\\flat\\db\\driver\\mongo\\collection\\explicit"
         );
      }
      $this->_check_collection_name($name);
      $this->_col_name = $name;
   }
   /**
    * @var array|null the acknowledged result of the previous update made through this driver
    */
   protected $_last_update_result = null;
   /**
    * @param mixed $result what \MongoCollection::update() returned; anything but an array
    *    (an unacknowledged write answers true) is not kept
    * @return void
    */
   protected function _set_last_update_result($result) {
      $this->_last_update_result = is_array($result) ? $result : null;
   }
   /**
    * retrieve number of affected records from previous mongo collection update
    * 
    * @return int
    * @throws \flat\db\driver\mongo\record\not_modified
    * @param array $options (optional) options as defined:
    *    bool $options['count_only'] if set true, will return 0 instead of 
    *       throwing exceptions
    */
   public function get_affected_records(array $options=NULL) {
      if (is_array($this->_last_update_result)) {
         /*
          * The update's own acknowledged result carries what getLastError used to: "n" is the number
          * of matched records, and an existing record was updated when any matched (even if the update
          * changed nothing). Asking the server no longer works since MongoDB 5.1 removed getLastError.
          */
         $doc = array();
         if (isset($this->_last_update_result['n'])) {
            $doc = array(
               'n' => $this->_last_update_result['n'],
               'updatedExisting' => $this->_last_update_result['n'] > 0,
            );
         }
      } else {
         // no update was made through this driver: ask the server (MongoDB before 5.1)
         $doc = $this->command(array('data'=>array('getLastError'=>1)));
      }

      if (!isset($doc['updatedExisting'])) {
         throw new \flat\db\driver\mongo\record\not_modified(
            "no update data found"
         );
      }
      if (!$doc['updatedExisting']) {
         throw new \flat\db\driver\mongo\record\not_modified(
            "not updatedExisting"
         );
      }
      if (!isset($doc['n'])) {
         throw new \flat\db\driver\mongo\record\not_modified(
            "missing 'n' record count"
         );
      }
      if (!($doc['n'])) {
         throw new \flat\db\driver\mongo\record\not_modified(
            "no records updated"
         );
      }
      return (int) $doc['n'];
   }
   /**
    * perform command on mongo client
    * part of the \flat\db\driver interface
    * 
    * @see \flat\db\driver
    * 
    * @param array $param command parameters
    *    array $param['data'] (required) command data
    *    array $param['options'] (optional) command options 
    *       (as of time of writing, only for index creation)
    * @return mixed
    * @throws \flat\db\driver\mongo\db\exception\bad_param
    * 
    * @see \MongoDB::command()
    */
   public function command(array $param=NULL) {
      if (empty($param['data'])) {
         throw new \flat\db\driver\mongo\db\exception\bad_param(
            "data","cannot be missing or empty"
         );
      }
      $data = $param['data'];
      if (!is_array($data)) {
         throw new \flat\db\driver\mongo\db\exception\bad_param(
            "data","must be array"
         );
      }
      if (empty($param['options'])) {
         return $this->get_db()->command($data);
      }
      $opt = $param['options'];
      if (!is_array($opt)) {
         throw new \flat\db\driver\mongo\db\exception\bad_param(
            "options","must be array, if given"
         );
      }
      return $this->get_db()->command($data,$opt);
   }
   /**
    * @uses \flat\db\driver\mongo::load_client()
    *    minimum interval between mongo ping commands
    */
   const client_ping_expire = 60;
   /**
    * @uses \flat\db\driver\mongo::load_client()
    *    default timezone offset in seconds between this system 
    *       and mongo db server.
    */
   const default_ping_offset = 0;
   
   /**
    * collection to run test commands on
    */
   const test_collection = "test";
   
   /**
    * @var \MongoClient[] $_client mongo clients. indexed by connection string.
    * @uses \flat\db\driver\mongo::load_client()
    * @static
    */   
   private static $_client;
   
   /**
    * @var int[] $_client_ping timestamp of last successful command 
    *    to mongo client. indexed by connection string.
    * @uses \flat\db\driver\mongo::load_client()
    * @uses \flat\db\driver\mongo::$_client
    * @static
    */   
   private static $_client_ping;
   
   /**
    * Retrieve a cached client, verifying new/stale eager connections by ping.
    * A successful ping remains fresh for client_ping_expire seconds; missing
    * timestamps also trigger verification. Failed verification evicts the
    * cached client before reconnection attempts.
    *
    * @param string $server MongoDB connection URI
    * @param array $options optional client_options and driver_options arrays;
    *    client_options['connect'] defaults to true (actively verify); false
    *    keeps construction lazy and does not record a verified timestamp.
    *    connect_attempts is a positive numeric retry count (default 5).
    *    ping_offset adjusts the clock used for cached verification timestamps.
    * @return \MongoClient
    * @throws mongo\db\exception\connect_failure after retry exhaustion
    * @static
    * @final
    */
   final public static function load_client($server,array $options=NULL) {
      if (!class_exists(\MongoClient::class)) {
         throw new \LogicException('Legacy MongoDB requires ext-mongodb ^1.21.15. '.
            'Run composer require alcaeus/mongo-php-adapter:^1.2.5 mongodb/mongodb:^1.21.6');
      }

      $param = array(
         'ping_offset'=>0,
      );
      if ($options === NULL) $options = [];
      foreach ($options as $key=>$val) {
         if (isset($param[$key])) {
            $param[$key] = $val;
         }
      }
      /**
       * prepare client and server options for \MongoClient
       * 
       * @uses array $param['client_options'] (optional)
       *    $options arg for \MongoClient::__construct
       * 
       * @uses array $param['server_options'] (optional)
       *    $driver_options arg for \MongoClient::__construct
       */
      foreach (array(
         'client_options' => array(),
         'driver_options' => array(),      
      ) as $key=>$val) {
         $param[$key] = $val;
         if (!empty($options[$key])) {
            if (is_array($options[$key])) {
               $param[$key] = $options[$key];
            }
         }
      }
      
      /**
       * @var int $ping_offset determine / sanitize ping_offset value
       */
      $ping_offset=self::default_ping_offset;
      if (!empty($param['ping_offset'])) {
         if (is_numeric($param['ping_offset'])) {
            $ping_offset = (int) $param['ping_offset'];
         }
      }
      
      /**
       * @var string $hash client hash
       */
      $hash = array('server'=>$server);
      foreach (
         array('client_options','driver_options') 
         as $key
      ) if (!empty($param[$key])) $hash[$key] = $param[$key];
      $hash = md5(json_encode($hash));
//       var_dump($param);
//       die('mongo driver die');
      ////\flat\core\debug::dump($hash,"client hash");
      // connect=false is explicitly lazy; otherwise verify actual server I/O.
      $verify = !isset($param['client_options']['connect']) || (bool) $param['client_options']['connect'];
      if (isset(self::$_client[$hash])) {
         if (!$verify) return self::$_client[$hash];
         $ping = self::$_client_ping[$hash] ?? null;
         if ($ping !== null && time() + $ping_offset - $ping <= self::client_ping_expire) {
            return self::$_client[$hash];
         }
         try {
            self::_verify_client(self::$_client[$hash]);
            self::$_client_ping[$hash] = time() + $ping_offset;
            return self::$_client[$hash];
         } catch (\MongoConnectionException) {
            // A failed cached verification must not leave a usable cache entry.
            unset(self::$_client[$hash], self::$_client_ping[$hash]);
         }
      }
      $attempts = self::connect_attempts;
      if (isset($options['connect_attempts']) && is_numeric($options['connect_attempts']) && (int) $options['connect_attempts'] > 0) {
         $attempts = (int) $options['connect_attempts'];
      }
      $first_ex = null;
      for ($i = 0; $i < $attempts; $i++) {
         try {
            $client = new \MongoClient($server, $param['client_options'], $param['driver_options']);
            if ($verify) {
               self::_verify_client($client);
               self::$_client_ping[$hash] = time() + $ping_offset;
            }
            return self::$_client[$hash] = $client;
         } catch (\MongoConnectionException $e) {
            if ($first_ex === null) $first_ex = $e;
         }
      }
      // A positive attempt count either returns a client or records a failure.
      throw new mongo\db\exception\connect_failure(
         "failed after $attempts attempts (msg='".$first_ex->getMessage()."'), opt=".json_encode($param['client_options'])
      );
   }

   private static function _verify_client(\MongoClient $client) {
      $reply = $client->selectDB(self::test_collection)->command(['ping' => 1]);
      if (empty($reply['ok'])) {
         throw new \MongoConnectionException(json_encode($reply));
      }
   }

   // RETIRED by owner decision: legacy getConnections inspection and lazy
   // constructor-only retries. Active ping verification above replaces them.
   //       /**
   //        * @var bool $new determine if need to create a new \MongoClient
   //        *    (establish new connection(s))
   //        */
   //       $new = false;
   //       if (isset(self::$_client[$hash])) {
   //          ////\flat\core\debug::msg("client exists... checking if need reconnect");
   //          $client = self::$_client[$hash];
   //
   //          $ping = null;
   //          if (!empty(self::$_client_ping[$hash])) {
   //             $ping = self::$_client_ping[$hash];
   //          } else {
   //             $conn = self::$_client[$hash]->getConnections();
   //             if (empty($conn)) {
   //                //\flat\core\debug::msg("no array returned from \\MongoClient->getConnections()");
   //                $new = true;
   //             } else {
   //                $most_recent_ping = 0;
   //                foreach ($conn as $c) {
   //                   if (isset($conn['connection'])) {
   //                      if (isset($conn['last_ping'])) {
   //                         if (
   //                            empty($most_recent_ping) ||
   //                            ($conn['last_ping']>$most_recent_ping)
   //                         ) {
   //                            $most_recent_ping = $conn['last_ping'];
   //                         }
   //                      } else {
   //                         //\flat\core\debug::dump($c,"no mongo last_ping");
   //
   //                      }
   //                   } else {
   //                      //\flat\core\debug::dump($c,"no 'connection' assoc key array returned from \\MongoClient->getConnections()");
   //                   }
   //                }
   //                if (!empty($most_recent_ping)) $ping = $most_recent_ping;
   //             }
   //          }
   //          $new_ping = false;
   //          if (empty($ping)) {
   //             $new_ping = true;
   //             //\flat\core\debug::msg("no last ping determined, must try ping command");
   //          } else
   //          if (((time()+$ping_offset) - ($ping)) > self::client_ping_expire) {
   //             $new_ping = true;
   //             ////\flat\core\debug::msg("ping expired, must try ping command");
   //          }
   //          if ($new_ping) {
   //             ////\flat\core\debug::msg("doing ping command...");
   //             try {
   //                $doc = $client->selectDB(self::test_collection)->command(array("ping"=>1));
   //                if (empty($doc)) {
   //                   ////\flat\core\debug::msg("empty response for mongo ping command");
   //                   $new = true;
   //                } else {
   //                   ////\flat\core\debug::dump($doc,"mongo ping response");
   //                   if (isset($doc['ok'])) {
   //                      if ($doc['ok']!=1) {
   //                         //\flat\core\debug::dump($doc['ok'],"'ok' field not '1' in response");
   //                         $new = true;
   //                      }
   //                   } else {
   //                      ////\flat\core\debug::msg("missing 'ok' field in response");
   //                      $new = true;
   //                   }
   //                }
   //             } catch (\Exception $e) {
   //                ////\flat\core\debug::dump($e,"ping failed");
   //                $new = true;
   //             }
   //          }
   //       } else {
   //          $new = true;
   //       }
   //
   //       /**
   //        * @var \MongoClient[] \flat\db\driver\mongo::$_client
   //        *    establish new connection(s) as determined above
   //        */
   //       if ($new) {
   //          /**
   //           * @uses int $param['connect_attempts'] (optional) number of reconnection attempts.
   //           * @uses \flat\db\driver\mongo::connect_attempts default
   //           */
   //          ////\flat\core\debug::msg("reconnecting");
   //          $attempts=self::connect_attempts;
   //          /* CONSERVATIVELY DISABLED unreachable override. The local param
   //           * whitelist above only populates ping_offset, client_options and
   //           * driver_options, so connect_attempts cannot be present here.
   //           * Original code:
   //           * if (!empty($param['connect_attempts'])) {
   //           *    if (is_numeric($param['connect_attempts'])) {
   //           *       $attempts = (int) $param['connect_attempts'];
   //           *    }
   //           * }
   //           */
   //          $success = false;
   //          $last_ex = null;
   //          $first_ex = null;
   //          for ($i=0;$i<$attempts;$i++) {
   //             try {
   //                self::$_client[$hash] = new \MongoClient(
   //                   $server,
   //                   $param['client_options'],
   //                   $param['driver_options']
   //                );
   //                $success = true;
   //                break 1;
   //             } catch (\MongoConnectionException $e) {
   //                ////\flat\core\debug::dump($e,"connection error: $i");
   //                //throw $e;
   //                if (!$first_ex) $first_ex = $e;
   //                $last_ex = $e;
   //             }
   //          }
   //          if (!$success) {
   //             $msg = "failed after $attempts attempts";
   //             if ($first_ex!==null) {
   //                $msg .= " (msg='".$first_ex->getMessage()."'), opt=".json_encode($param['client_options']);
   //             }
   //             throw new mongo\db\exception\connect_failure($msg);
   //          }
   //       } else {
   //          ////\flat\core\debug::dump($ping,"existing connection ok");
   //       }
   //
   //       self::$_client_ping[$hash] = time()+$ping_offset;
   //       return self::$_client[$hash];
   //
   //    } /*end function mongo::load_client()*/
   //

   const connect_attempts = 5;
   /**
    * @return \MongoDB
    * @param string $name (optional) database name
    * @param \MongoClient $client (optional) specify MongoClient client. 
    *    by default use client is mongo::get_client() without any args.
    * 
    * @uses \flat\db\driver\mongo\db\explicit::get_client_db()
    *    if $name empty, uses this interface if child class has it 
    * 
    * @see \flat\db\driver\mongo::get_client() uses \MongoClient as cached
    * 
    * @throws \flat\db\driver\mongo\db\exception\bad_interface if 
    *    \flat\db\driver\mongo\db\explicit interface does not return
    *    non-empty string
    * 
    * @throws \flat\db\driver\mongo\db\exception\bad_param if given 
    *    non-empty string
    * 
    * 
    */
   public function get_db($name="",\MongoClient $client=NULL) {
      if (empty($name)) {
         if ($this instanceof \flat\db\driver\mongo\db\explicit) {
            $name = $this->get_client_db();
            if (empty($name) || (!is_string($name))) {
               throw new \flat\db\driver\mongo\db\exception\bad_interface(
                  '\flat\db\driver\mongo\db\explicit',
                  get_called_class(),                  
                  "get_client_db",
                  "must return non empty string"
               );
            }   
         } else {
            throw new \flat\db\driver\mongo\db\exception\bad_param(
               "name",
               "cannot be empty unless child class has ".
               '\flat\db\driver\mongo\db\explicit interface'   
            );
         }
      }
      if (empty($client)) $client =$this->get_client();
      return $client->selectDB($name);
   }
   
   /**
    * Provide database name in-use according to current configuration.
    * 
    * @return string
    * @see \flat\db\driver\mongo\db\explicit 
    */
   public function get_database_name(string $fallback_name="") : string {
      if ($this instanceof \flat\db\driver\mongo\db\explicit) {
         $name = $this->get_client_db();
         if (empty($name) || (!is_string($name))) {
            throw new \flat\db\driver\mongo\db\exception\bad_interface(
               '\flat\db\driver\mongo\db\explicit',
               get_called_class(),
               "get_client_db",
               "must return non empty string"
               );
         }
         return $name;
      }
      
      if (empty($fallback_name)) {
         throw new \flat\db\driver\mongo\db\exception\bad_param(
            "fallback_name",
            "cannot be empty unless child class has ".
            '\flat\db\driver\mongo\db\explicit interface'
            );
      }
      
      return $fallback_name;
   }

   /**
    * Provides the mongo connection server string uri in-use according to current configuration.
    * 
    * @return string mongo connection server string uri
    * 
    * @see \flat\db\driver\mongo\client\trivial_connection
    * @see \flat\db\driver\mongo\client\server_string
    */
   public function get_uri() : string {
      if ($this instanceof \flat\db\driver\mongo\client\trivial_connection) {
         return "mongodb://".$this->get_client_host() .
         ":".$this->get_client_port();
      } else {
         if ($this instanceof \flat\db\driver\mongo\client\server_string) {
            return $this->get_client_server_string();
         }
      }
      return "";
   }
   
   /**
    * Provides any URI options in-use according to current configuration.
    * 
    * @return array client options
    * 
    * @see \flat\db\driver\mongo\client\options
    * 
    */
   public function get_uri_options(array $options=null,array $default_client_options=['connect'=>TRUE]) : array {
      if ($options===null) $options=[];
      $client_options = $default_client_options;
      
      if (isset($options['client_options'])) {
         $client_options = $options['client_options'];
      } else {
         if ($this instanceof \flat\db\driver\mongo\client\options) {
            
            if (is_array($arr = $this->get_client_options())) {
               //$client_options = $arr;
               foreach ($arr as $key=>$val) {
                  $client_options[$key] = $val;
               }
               unset($key);
               unset($val);
            }
         }
      }
      
      return $client_options;
      
   }
   
   /**
    * Provides any driver-specific options in-use according to configuration.
    * 
    * @return array driver options
    * @see \flat\db\driver\mongo\client\driver_options
    */
   public function get_driver_options(array $options=null) : array {
      if ($options===null) $options=[];
      $driver_options = [];
      
      if (isset($options['driver_options'])) {
         $driver_options = $options['driver_options'];
      } else {
         if ($this instanceof \flat\db\driver\mongo\client\driver_options) {
            if (is_array($arr = $this->get_client_driver_options())) $driver_options = $arr;
         }
      }
      
      return $driver_options;
   }
   
   /**
    * Provides a MongoDB Collection object.
    * 
    * @param string $collection_name collection name
    * @param array $collection_options identical to <i>$options</i> parameter of <b>MongoDB\Client::selectCollection()</b>
    * @param array $driver_client_options identical to <i>$options</i> parameter of <b>\flat\db\driver\mongo::getMongoDBClient()</b>
    * 
    * @return \MongoDB\Collection
    */
   public function getMongoDBCollection(string $collection_name=null,array $collection_options=[],array $driver_client_options=null) : \MongoDB\Collection {
      if ($collection_name===null) $collection_name = $this->get_collection_name();
      return $this->getMongoDBClient($driver_client_options)->selectCollection($this->get_database_name(),$collection_name,$collection_options);
   }
   
   /**
    * Provides a MongoDB Client object.
    * 
    * @param array $options assoc array of options <ul>
    *    <li><b>array 'uri'</b> identical to <i>$uriOptions</i> paramter of <i>\MongoDB\Client::__construct()</i></li>
    *    <li><b>array 'uriOptions'</b> identical to <i>$uriOptions</i> paramter of <i>\MongoDB\Client::__construct()</i></li>
    *    <li><b>array 'driverOptions'</b> identical to <i>$uriOptions</i> paramter of <i>\MongoDB\Client::__construct()</i></li>
    *    
    *    <li><b>array 'server_string'</b> alias of <i><b>'uri'</b></i></li>
    *    <li><b>array 'client_options'</b> alias of <i><b>'uriOptions'</b></i></li>
    *    <li><b>array 'driver_options'</b> alias of <i><b>'driverOptions'</b></i></li>
    * </ul>
    * 
    * @return \MongoDB\Client
    * 
    * @see \MongoDB\Client::__construct()
    * @link https://docs.mongodb.com/php-library/v1.2/reference/method/MongoDBClient__construct/
    */
   public function getMongoDBClient(array $options=null) : \MongoDB\Client {
      if (!class_exists(\MongoDB\Client::class)) {
         throw new \LogicException('MongoDB requires ext-mongodb. Run composer require mongodb/mongodb');
      }
      if ($options===null) $options = [];
      
      if (isset($options['uri'])) {
         $uri = $options['uri'];
      } else if (isset($options['server_string'])) {
         $uri = $options['server_string'];
      } else {
         $uri = $this->get_uri();
      }
      
      if (isset($options['uriOptions'])) {
         $uriOptions = $options['uriOptions'];
      } else if (isset($options['client_options'])) {
         $uriOptions = $options['client_options'];
      } else {
         $uriOptions = $this->get_uri_options();
      } 
      
      if (isset($options['driverOptions'])) {
         $driverOptions = $options['driverOptions'];
      } else if (isset($options['driver_options'])) {
         $driverOptions = $options['driver_options'];
      } else {
         $driverOptions = $this->get_driver_options();
      }
      
      return new \MongoDB\Client($uri,$uriOptions,$driverOptions);
   }
   /**
    * retrieve \MongoClient object
    * 
    * @param string $server (optional) mongo server connection string
    * 
    * @see \flat\db\driver\mongo::load_client()
    * 
    * @return \MongoClient
    * 
    */
   public function get_client($server="",array $options=NULL) {
      if ($options===null) $options=[];
      /**
       * @var string $server 
       *    sanitize and determine server connection string as appropriate
       * @uses \flat\db\driver\mongo\client\trivial_connection
       *    if $this class has trivial_connection interface, server string
       *    is just hostname:port 
       */
      if (!is_string($server)) $server = "";
      if (empty($server)) {
         $server = $this->get_uri();
      }
      
      $load_client['client_options'] = $this->get_uri_options($options);

      
      $load_client['driver_options'] = $this->get_driver_options($options);

      return self::load_client($server,$load_client);
      
   }

   /**
    * connect to database
    * 
    * @param array $param (optional) set connection paramters
    * 
    * @return \MongoClient
    * 
    * @throws \MongoConnectionException on connection failure
    * 
    * @see \flat\db\driver
    *    part of driver interface
    * 
    * @see \flat\db\driver\mongo::get_client()
    *    abstraction to get_client(). establishes connection
    */
   public function connect(array $param=NULL) {
      /**
       * prepare server string and options
       * @uses string $param['server'] server connection string
       * @uses array $param['client_options'] \MongoClient options 
       *    (same as 2nd argument to \MongoClient::__construct())
       * @uses array $param['driver_options'] \MongoClient driver options 
       *    (same as 3rd argument to \MongoClient::__construct())
       */
      $server = "";
      if (isset($param['server'])) $server = $param['server'];
      $options = array();
      foreach (array(
         'driver_options',
         'client_options',
      ) as $key) if (isset($param[$key])) $options[$key]=$param[$key];
      return $this->get_client($server,$options);
   }

}











