<?php

session_start();
session_destroy();
echo 'You have been logged out. <a href="/bmes/w9.web/session.php">Go back</a>';
