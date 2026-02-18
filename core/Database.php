<?php
class Database {
    protected $host = 'student.management.system' ; 
    protected $dbname = 'student_management_system' ; 
    protected $user = 'root';
    protected $password = '';
    private $connection ;
    public function __construct()
    {
        try {
            $dsn = "mysql:host=$this->host;dbname=$this->dbname;charset=utf8mb4";
            $this->connection = new PDO($dsn, $this->user, $this->password);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }catch(PDOException $e) {
            echo $e->getMessage() ;
            die('Something error') ;
        }
    }

    public function getConnection() {
        return $this->connection ;
    }

    public function fetchAll($sql , $params = []) {
        $stmt = $this->connection->prepare($sql) ; 
        $stmt->execute($params) ;
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ;
    }
    
    public function fetch($sql , $params = []) {
        $stmt = $this->connection->prepare($sql) ; 
        $stmt->execute($params) ;
        return $stmt->fetch(PDO::FETCH_ASSOC) ;
    }
}

?>