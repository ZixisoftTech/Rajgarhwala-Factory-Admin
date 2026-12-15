<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['protocol'] = 'smtp';
$config['smtp_host'] = 'smtp.gmail.com'; // Replace with your SMTP server
$config['smtp_user'] = 'aanviinfotec@gmail.com'; // Your email
$config['smtp_pass'] = 'pqykhoaywogdlkum';       // Your email password
$config['smtp_port'] = 587;
$config['smtp_crypto'] = 'tls';              // Encryption type
$config['mailtype'] = 'html';
$config['charset']  = 'utf-8';
$config['wordwrap'] = TRUE;