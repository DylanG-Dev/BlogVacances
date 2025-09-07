<?php
session_start();
require_once('connexionMySQL.php');
include(__dir__ .'/../DTO/user.php');
class userDAO extends connexionMySQL {
    public function __construct(){
        parent::__construct();
    }


}