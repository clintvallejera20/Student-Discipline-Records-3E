<?php
require_once __DIR__.'/db.php';
try { db()->query('SELECT 1'); json_response(['ok'=>true,'message'=>'Disiplina API is connected.']); }
catch (Throwable $e) { json_response(['ok'=>false,'message'=>'API check failed.'],500); }
