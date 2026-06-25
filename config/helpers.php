<?php

function cleanInput($data) {
    return trim(strip_tags($data));
}

function redirect($page) {
    header('Location: ' . WEBROOT . '?page=' . $page);
    exit();
}
