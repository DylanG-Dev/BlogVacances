<?php
//require_once('controller/controller.php');
require_once('Model/DTO/article.php');

$article = new Article();
echo $article->published_at;

// Using list method to display the datetime
list($day, $month, $year, $hour, $min)
    = explode("/", date('j/F/Y/H/i'));

// Display the datetime
echo $month . '/' . $day . '/' . $year . ' '
    . $hour . ':' . $min;