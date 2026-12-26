<?php
// PDO connection only
$pdo = new PDO('mysql:host=localhost;dbname=school_activities_db;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
