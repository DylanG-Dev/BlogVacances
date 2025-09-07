<?php

class user {

    private int $id;

    private string $name;

    private string $mail;

    private string $password;

    public function __construct(int $id = 0, string $name = "", string $mail = "", string $password = "") {
        $this->id = $id;
        $this->name = $name;
        $this->mail = $mail;
        $this->password = $password;
    }

    public function __set($attr, $value) {
        switch ($attr) {
            case 'id':
                $this->id = $value;
                break;
            case 'name':
                $this->name = $value;
                break;
            case 'mail':
                $this->mail = $value;
                break;
            case 'password':
                $this->password = $value;
                break;
            default:
                echo 'ERROR';
                break;
        }
    }

    public function __get($attr) {
        switch ($attr) {
            case 'id':
                return id;
                break;
            case 'name':
                return name;
                break;
            case 'mail':
                return mail;
                break;
            case 'password':
                return password;
                break;
            default:
                echo 'ERROR';
                break;
        }
    }
}