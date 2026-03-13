<?php
session_start();
include_once 'data.php';

function getUsersList() {
    global $users;
    return $users;
}

function existsUser($login) {
    return array_key_exists($login, getUsersList());
}

function checkPassword($login, $password) {
    $list = getUsersList();
    if (existsUser($login)) {
        return password_verify($password, $list[$login]);
    }
    return false;
}

function getCurrentUser() {
    return $_SESSION['user'] ?? null;
}

// Расчет времени для акции (24 часа с момента входа)
function getDiscountTime() {
    if (!isset($_SESSION['login_time'])) return "24:00:00";
    
    $seconds_passed = time() - $_SESSION['login_time'];
    $seconds_left = (24 * 3600) - $seconds_passed;

    if ($seconds_left <= 0) return "Срок акции истек";

    return gmdate("H:i:s", $seconds_left);
}

// Расчет дней до дня рождения
function getDaysToBirthday($birthday) {
    $today = new DateTime('today');
    $bday = new DateTime($birthday);
    $bday->setDate($today->format('Y'), $bday->format('m'), $bday->format('d'));

    if ($bday < $today) {
        $bday->modify('+1 year');
    }

    $diff = $today->diff($bday);
    return $diff->days;
}