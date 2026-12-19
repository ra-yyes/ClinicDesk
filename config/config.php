<?php


date_default_timezone_set('Asia/Gaza');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

const APP_NAME = 'ClinicDesk';
define('BASE_URL', rtrim(getenv('BASE_URL') ?: 'http://localhost/clinicdesk', '/') . '/');
const ITEMS_PER_PAGE = 10;

const MAX_IMAGE_SIZE = 1048576;   
const MAX_PDF_SIZE = 3145728;    

const ROOT_PATH = __DIR__ . '/..';
const PUBLIC_PATH = ROOT_PATH . '/public';
const UPLOAD_AVATAR_PATH = PUBLIC_PATH . '/uploads/avatars/';
const UPLOAD_DOCTOR_PHOTO_PATH = PUBLIC_PATH . '/uploads/doctor_photos/';
const UPLOAD_PRESCRIPTION_PATH = PUBLIC_PATH . '/uploads/prescriptions/';
