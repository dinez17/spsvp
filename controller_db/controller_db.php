<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Asia/Kolkata');

$developed_comp_name = 'First Idea Infotech';
$developed_by = "<a href='http://fiitech.in' target='_blank' class='text-reset text-decoration-none'>FIRST IDEA INFOTECH</a>";
$copyrights = date('Y');
$meta_keyword = 'First Idea Infotech Madurai, First Idea Infotech Chinnalapatti, First Idea Infotech Dindigul, First Idea Infotech Tumkur, fiitech.in, fii tech, fii, android development in dindigul, website development in dindigul, software development in dindigul, billing software development in dindigul, billing software in dindigul, software company in dindigul, software company dindigul';

$meta_desc = 'First Idea Infotech in Chinnalapatti, Dindigul is one of the leading businesses in the Internet Service Providers with 4 photos. Rated 4.9 based on 23 Ratings and Reviews. Also known for Broadband Internet Service Providers, Wifi Internet Service Providers, Customized Software Solution, Androind Development and much more. Visit fiitech.in for Address, Contact Number, Maps of First Idea Infotech, Chinnalapatti, Dindigul.';

/*
* Mysql database class - only one connection alowed
*/
class Database {
  private $_connection;
  private static $_instance; //The single instance
  private $_host = "172.16.224.202";
  private $_username = "spsgroup";
  private $_password = "Krypton@17";
  private $_database = "sps_vp";

  /*
  Get an instance of the Database
  @return Instance
  */
  public static function getInstance() {
    if(!self::$_instance) { // If no instance then make one
      self::$_instance = new self();
    }
    return self::$_instance;
  }

  // Constructor
  private function __construct() {
    $this->_connection = new mysqli($this->_host, $this->_username, 
      $this->_password, $this->_database);
  
    // Error handling
    if(mysqli_connect_error()) {
      trigger_error("Failed to conencto to MySQL: " . mysql_connect_error(),
         E_USER_ERROR);
    }
  }

  // Magic method clone is empty to prevent duplication of connection
  private function __clone() { }

  // Get mysqli connection
  public function getConnection() {
    return $this->_connection;
  }
}

 $proc_db_conn = Database::getInstance();
 $mysqli = $proc_db_conn->getConnection();

// print_r($mysqli);
?>