<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/seed_check.php';

auth_logout();
redirect('admin/login.php');
