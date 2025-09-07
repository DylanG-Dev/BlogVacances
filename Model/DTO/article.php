<?php

require_once '/user.php';
class article extends User {

    private int $id;

    private string $title;

    private DateTime $published_at;

    private string $picture;

    private string $content;

    private user $user_id;

    public function __construct(int $id = 0, string $title = "", DateTime $published_at, string $picture = "", string $content = "", user $user_id) {
        $this->id = $id;
        $this->title = $title;
        $this->published_at = new DateTime();
        $this->picture = $picture;
        $this->content = $content;
        $this->user_id = $user_id;
    }

    public function __get($attr) {
        switch ($attr) {
            case 'id':
                return id;
                break;
            case 'title':
                return title;
                break;
            case 'published_at':
                return published_at;
                break;
            case 'picture':
                return picture;
                break;
            case 'content':
                return content;
                break;
            case 'user_id':
                return user_id;
                break;
            default:
                return 'ERROR';
                break;
        }
    }

    public function __set($attr, $value) {
        switch ($attr) {
            case 'id':
                $this->id = $value;
                break;
            case 'title':
                $this->title = $value;
                break;
            case 'published_at':
                $this->published_at = $value instanceof DateTime ? $value : new DateTime($value);
                break;
            case 'picture':
                $this->picture = $value;
                break;
            case 'content':
                $this->content = $value;
                break;
            case 'user_id':
                $this->user_id = $value;
                break;
            default:
                return 'ERROR';
                break;
        }
    }

    public function __toString() {
        return "";
    }
}