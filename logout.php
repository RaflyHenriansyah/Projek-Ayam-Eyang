<?php
require_once 'config.php';
clearUserSession();
header('Location: index.php?loggedout=1');
exit;