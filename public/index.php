<?php
// index.php

require_once(__DIR__ . '/../views/home/IndexPage.php');


$page = new IndexPage();
$page->render();
?>
