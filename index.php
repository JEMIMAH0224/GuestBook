<?php

use App\Classes\GuestBook;
use App\Classes\Review;


require __DIR__ . "/vendor/autoload.php";




$review = new Review("jemimah", "yes", "2");
var_dump($review);



$guest = new GuestBook();
