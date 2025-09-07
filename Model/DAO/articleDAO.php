<?php
require_once('connexionMySQL.php');
include(__dir__ .'/../DTO/article.php');
class articleDAO extends connexionMySQL {
    public function __construct(){
        parent::__construct();
    }
}