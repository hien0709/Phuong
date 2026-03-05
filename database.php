<?php 
class Database{
    private $conn;
    public function __construct(){
        $this->conn = new mysqli('localhost','sinhvien','123456','benhvienp');
    }
    public function query($sql,$param=[]){
        $stmt = $this->conn->prepare($sql);
        if($param){
            $type = str_repeat('s',count($param));
            $stmt->bind_param($type, ...$param);
        }
        $stmt->execute();
        return $stmt->get_result();
    }
    public function execute($sql,$param=[]){
        $stmt = $this->conn->prepare($sql);
        if($param){
            $type = str_repeat('s',count($param));
            $stmt->bind_param($type, ...$param);
        }
        return $stmt ->execut();
    }
}
?>