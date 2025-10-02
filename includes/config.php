<?php
session_start();

// Define URLs (used for links in HTML)
define("BURL", "http://localhost:8080/myProjects/coffee_shop/");
define("BURLI", "http://localhost:8080/myProjects/coffee_shop/includes/");
define("ASSETS", "http://localhost:8080/myProjects/coffee_shop/assets/");
define("PAGES", "http://localhost:8080/myProjects/coffee_shop/pages/");

// Define base physical paths (used for includes/requires)
define("BL", __DIR__.'/');  // moving between files in the same directory


// Connect to database
require_once(__DIR__ . '/../functions/db.php'); // Correct path to db.php

