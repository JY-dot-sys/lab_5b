<?php require 'db.php'; guard(); if ($_SERVER['REQUEST_METHOD']==='POST') { check(); session_destroy(); } header('Location: login.php'); exit;
