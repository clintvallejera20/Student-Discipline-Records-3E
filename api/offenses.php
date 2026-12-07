<?php
require_once __DIR__.'/db.php';
$user=require_login(); $pdo=db(); $method=$_SERVER['REQUEST_METHOD'];
if ($method==='GET') {
 $st=$pdo->query('SELECT * FROM offenses ORDER BY created_at DESC'); json_response(['data'=>$st->fetchAll()]);
}
require_officer(); $d=request_data();
if ($method==='POST') {
 $st=$pdo->prepare('INSERT INTO offenses(title,level,description) VALUES(?,?,?)');
 $st->execute([clean_string($d['title']??''),($d['level']??'minor')==='major'?'major':'minor',clean_string($d['description']??'')]);
 json_response(['message'=>'Offense added.'],201);
}
if ($method==='PUT') {
 $id=(int)($_GET['id']??0); $st=$pdo->prepare('UPDATE offenses SET title=?,level=?,description=? WHERE id=?');
 $st->execute([clean_string($d['title']??''),($d['level']??'minor')==='major'?'major':'minor',clean_string($d['description']??''),$id]);
 json_response(['message'=>'Offense updated.']);
}
if ($method==='DELETE') {
 try {$st=$pdo->prepare('DELETE FROM offenses WHERE id=?');$st->execute([(int)($_GET['id']??0)]);json_response(['message'=>'Offense deleted.']);}
 catch(PDOException $e){json_response(['message'=>'This offense is used by an incident and cannot be deleted.'],409);}
}
json_response(['message'=>'Method not allowed.'],405);
