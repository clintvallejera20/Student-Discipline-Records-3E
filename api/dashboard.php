<?php
require_once __DIR__.'/db.php';
$user=require_login();$pdo=db();$where='';$params=[];
if($user['role']==='adviser'){$where=' WHERE s.section=?';$params[]=$user['advisory_class'];}
$st=$pdo->prepare('SELECT COUNT(*) FROM students s'.($where?:''));$st->execute($params);$students=(int)$st->fetchColumn();
$st=$pdo->prepare('SELECT COUNT(*) FROM incidents i JOIN students s ON s.id=i.student_id'.($where?:''));$st->execute($params);$incidents=(int)$st->fetchColumn();
$st=$pdo->prepare("SELECT COUNT(*) FROM incidents i JOIN students s ON s.id=i.student_id".($where? $where.' AND i.status=?':' WHERE i.status=?'));$st->execute(array_merge($params,['Pending']));$pending=(int)$st->fetchColumn();
$st=$pdo->prepare("SELECT COUNT(*) FROM incidents i JOIN students s ON s.id=i.student_id".($where? $where.' AND i.status=?':' WHERE i.status=?'));$st->execute(array_merge($params,['Resolved']));$resolved=(int)$st->fetchColumn();
json_response(['stats'=>['students'=>$students,'incidents'=>$incidents,'pending'=>$pending,'resolved'=>$resolved]]);
