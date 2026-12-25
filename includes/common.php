<?php
/* PulseGym — الإعداد المشترك: الجلسة, الأدوار, القوائم, ودوال مساعدة صغيرة */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,   // الجلسة not مقروءة from JavaScript
        'samesite' => 'Lax',  // الكوكي لا يُرسل with طلبات POST from موقع recent
        'secure'   => false,  // اجعليها true عند التشغيل على HTTPS
        'path'     => '/',
    ]);
    session_start();
}

const BRAND = 'PulseGym';

/* page التي يفتحها all دور in Log in */
const HOME = [
    'Member'  => 'member-dashboard.php',
    'Trainer' => 'trainer-dashboard.php',
    'Manager' => 'manager-dashboard.php',
];

const ROLE_LABEL = [
    'Member' => 'Member',
    'Trainer' => 'Trainer',
    'Manager' => 'Manager',
];

const NAV = [
    'Member' => [['Dashboard','member-dashboard.php','fa-house'],['Membership & Payments','plans.php','fa-id-card'],['Book a Session','book-session.php','fa-calendar-plus'],['My Sessions','my-sessions.php','fa-dumbbell'],['My Payments','my-payments.php','fa-receipt']],
    'Trainer' => [['My Schedule','trainer-dashboard.php','fa-calendar-days']],
    'Manager' => [['Dashboard','manager-dashboard.php','fa-house'],['Plans','manage-plans.php','fa-tags'],['Members','manage-members.php','fa-users'],['Trainers','manage-trainers.php','fa-user-tie'],['Reports','reports.php','fa-chart-simple']],
];

const SESSION_STATUSES = ['Booked', 'Completed', 'Cancelled'];

/* status in English للعرض فقط, والقيمة in قاعدة البيانات تبقى إنجليزي */
const EN_STATUS = ['Booked'=>'Booked','Completed'=>'Completed','Cancelled'=>'Cancelled','Active'=>'Active','Expired'=>'Expired','Paid'=>'Paid','Failed'=>'Failed','Membership'=>'Membership','Session'=>'Session','Card'=>'Card','Cash'=>'Cash','Wallet'=>'Wallet'];

const EN_MONTHS = ['January','February','March','April','May','June','July','August','September','October','November','December'];
const EN_DAYS = ['Sunday'=>'Sunday','Monday'=>'Monday','Tuesday'=>'Tuesday','Wednesday'=>'Wednesday','Thursday'=>'Thursday','Friday'=>'Friday','Saturday'=>'Saturday'];

/* all value تخرج للصفحة تُهرب as of لا تُنفذ كـ HTML (منع XSS) */
function h($s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

/* 1250 -> 1,250.00 EGP */
function money($n): string {
    return number_format((float)$n, 2) . ' EGP';
}

/* "Completed" -> "completed" كلاس للحالة */
function slug(string $s): string {
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-');
}

/* Status in English */
function ar(string $key): string {
    return EN_STATUS[$key] ?? $key;
}

function fmt_date(?string $d): string {
    if (!$d) return '—';
    $t = strtotime($d);
    return EN_DAYS[date('l', $t)] . ' ' . date('j', $t) . ' ' . EN_MONTHS[(int)date('n', $t) - 1] . ' ' . date('Y', $t);
}

function fmt_date_short(?string $d): string {
    if (!$d) return '—';
    $t = strtotime($d);
    return date('j', $t) . ' ' . EN_MONTHS[(int)date('n', $t) - 1] . ' ' . date('Y', $t);
}

function fmt_time(?string $d): string {
    if (!$d) return '—';
    return date('g:i', strtotime($d)) . ' ' . (date('A', strtotime($d)) === 'AM' ? 'AM' : 'PM');
}

function fmt_datetime(?string $d): string {
    return $d ? fmt_date($d) . ', ' . fmt_time($d) : '—';
}

/* "22 December 10:00 AM" -> "in two days" */
function relative(string $when): string {
    $diff = strtotime($when) - time();
    $mins = (int)round($diff / 60);
    if (abs($mins) < 60) return $mins >= 0 ? 'Soon' : 'A moment ago';
    $hours = (int)round($diff / 3600);
    if (abs($hours) < 24) return $hours > 0 ? "in {$hours} hours" : abs($hours) . ' hours ago';
    $days = (int)round($diff / 86400);
    return $days > 0 ? "in {$days} days" : abs($days) . ' days ago';
}
