<?php

require_once 'classes/Tasks.php';
session_start();

if (isset($_GET['action']) && $_GET['action'] == 'add') {

    $tache = new Task($_POST['title']);

    $_SESSION['touteslestaches'][] = $tache;

    header('location: todo.php');
}

if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $index = $_GET['index'];
    unset($_SESSION['touteslestaches'][$index]);
    header('location: todo.php');
}

if (isset($_GET['action']) && $_GET['action'] == 'toggle') {
    $index = $_GET['index'];
    $_SESSION['touteslestaches'][$index]->toggle();
    header('location: todo.php');
}
