<?php
require_once __DIR__.'/db.php';
$user = require_login(); $pdo = db(); $method = $_SERVER['REQUEST_METHOD'];
if ($method === 'GET') {
    $q = clean_string($_GET['q'] ?? '');
    $sql = 'SELECT s.* FROM students s WHERE 1=1'; $params=[];
    if ($user['role']==='adviser') { $sql.=' AND s.section=?'; $params[]=$user['advisory_class']; }
    if ($q!=='') { $like="%$q%"; $sql.=' AND (s.student_no LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ? OR s.section LIKE ?)'; array_push($params,$like,$like,$like,$like); }
    $sql.=' ORDER BY s.last_name,s.first_name LIMIT 250';
    $st=$pdo->prepare($sql); $st->execute($params); json_response(['data'=>$st->fetchAll()]);
}
require_officer();
$data=request_data();
if ($method==='POST') {
    $st=$pdo->prepare('INSERT INTO students(student_no,first_name,last_name,email,grade_level,section) VALUES(?,?,?,?,?,?)');
    try {$st->execute([clean_string($data['student_no']??''),clean_string($data['first_name']??''),clean_string($data['last_name']??''),clean_string($data['email']??''),clean_string($data['grade_level']??''),clean_string($data['section']??'')]); json_response(['message'=>'Student added.','id'=>$pdo->lastInsertId()],201);}
    catch(PDOException $e){json_response(['message'=>'Could not add student. Check required fields and make sure the student number is unique.'],422);}
}
if ($method==='PUT') {
    $id=(int)($_GET['id']??0);
    $st=$pdo->prepare('UPDATE students SET student_no=?,first_name=?,last_name=?,email=?,grade_level=?,section=? WHERE id=?');
    try {$st->execute([clean_string($data['student_no']??''),clean_string($data['first_name']??''),clean_string($data['last_name']??''),clean_string($data['email']??''),clean_string($data['grade_level']??''),clean_string($data['section']??''),$id]); json_response(['message'=>'Student updated.']);}
    catch(PDOException $e){json_response(['message'=>'Could not update student. Check the student number.'],422);}
}
if ($method==='DELETE') {
    $id=(int)($_GET['id']??0);
    try {$st=$pdo->prepare('DELETE FROM students WHERE id=?');$st->execute([$id]);json_response(['message'=>'Student deleted.']);}
    catch(PDOException $e){json_response(['message'=>'This student has incident history and cannot be deleted.'],409);}
}
json_response(['message'=>'Method not allowed.'],405);
