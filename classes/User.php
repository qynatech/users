<?php 
include("DB.php");

class User extends DB 
{
    public function __construct($hostname, $username, $password, $database){
        parent ::__construct($hostname, $username, $password, $database);
        $this->connect();
    }

    public function getAll()
    {
        return $this->connect->query("SELECT * FROM users")->fetch_all(MYSQLI_ASSOC);
    }
    public function getUSerById($id)
    {
        return $this->connect->query("SELECT * FROM users WHERE id='$id'")->fetch_all(MYSQLI_ASSOC);
    }
    public function create($name, $username, $password)
    {
        return $this->connect->query("INSER INTO users (name, username, password) VALUES ('$name', '$username', '$password')");
    }
    public function update($id, $name, $username, $password)
    {
        return $this->connect->query("UPDATE users SET name = '$name', username = '$username, password = 'password' WHERE id='$id'");
    }
    public function delete($id)
    {
        return $this->connect->query("DELETE FROM users WHERE id = '$id'");
    }
}
?>