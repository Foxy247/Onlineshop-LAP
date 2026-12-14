<?php

namespace Model;

use PDO;

class DB
{
    private static $host = "127.0.0.1";
    private static $port = "3310";
    private static $dbName = "onlineshop-lap";
    private static $user = "root";
    private static $pass = '';
    protected $conn;

    public function __construct()
    {
        $this->conn = new PDO("mysql:host=" . self::$host .";port=". self::$port . ";dbname=" . self::$dbName, self::$user, self::$pass);
        // set the PDO error mode to exception
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } 
}
