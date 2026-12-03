<?php

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helpers.php';

function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

function require_login()
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}


function require_guest()
{
    if (is_logged_in()) {
        redirect('home.php');
    }
}
