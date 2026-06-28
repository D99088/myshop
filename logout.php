<?php
ob_start();
require_once 'includes/config.php';

session_destroy();
session_start();

redirect('index.php');
