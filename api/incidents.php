<?php
require_once __DIR__.'/db.php';
$user=require_login(); $pdo=db(); $method=$_SERVER['REQUEST_METHOD'];
if ($method==='GET') {
 $q=clean_string($_GET['q']??'');
 $sql='SELECT i.*,s.student_no,s.first_name,s.last_name,s.section,o.title AS offense_title,o.level AS offense_level,u.name AS recorded_by_name
 FROM incidents i JOIN students s ON s.id=i.student_id JOIN offenses o ON o.id=i.offense_id JOIN users u ON u.id=i.recorded_by WHERE 1=1';
 $params=[];
 if($user['role']==='adviser'){$sql.=' AND s.section=?';$params[]=$user['advisory_class'];}
 if($q!==''){$like="%$q%";$sql.=' AND (s.student_no LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ? OR o.title LIKE ?)';array_push($params,$like,$like,$like,$like);}
 $sql.=' ORDER BY i.incident_date DESC,i.id DESC LIMIT 250';
 $st=$pdo->prepare($sql);$st->execute($params);json_response(['data'=>$st->fetchAll()]);
}
require_officer(); $d=request_data();
if($method==='POST'){
 $student=(int)($d['student_id']??0);$offense=(int)($d['offense_id']??0);
 $st=$pdo->prepare('SELECT level FROM offenses WHERE id=?');$st->execute([$offense]);$off=$st->fetch();
 if(!$off)json_response(['message'=>'Select a valid offense.'],422);
 $st=$pdo->prepare('SELECT COUNT(*) FROM incidents WHERE student_id=? AND offense_id=?');$st->execute([$student,$offense]);$count=(int)$st->fetchColumn()+1;
 // Server-side handbook demo rule: major offenses escalate faster; same offense history is counted per student.
 if($off['level']==='major') $sanction=$count===1?'community service':'suspension';
 else $sanction=$count===1?'warning':($count===2?'community service':'suspension');
 $st=$pdo->prepare('INSERT INTO incidents(student_id,offense_id,incident_date,details,occurrence_count,suggested_sanction,status,recorded_by) VALUES(?,?,?,?,?,?,?,?)');
 $st->execute([$student,$offense,clean_string($d['incident_date']??date('Y-m-d')),clean_string($d['details']??''),$count,$sanction,'Pending',$user['id']]);
 json_response(['message'=>'Incident recorded. Suggested sanction: '.$sanction.'.','suggested_sanction'=>$sanction,'occurrence_count'=>$count],201);
}
if($method==='PUT'){
 $id=(int)($_GET['id']??0);$status=($d['status']??'Pending')==='Resolved'?'Resolved':'Pending';
 $st=$pdo->prepare('UPDATE incidents SET status=?,details=? WHERE id=?');$st->execute([$status,clean_string($d['details']??''),$id]);json_response(['message'=>'Incident updated.']);
}
if($method==='DELETE'){
 $st=$pdo->prepare('DELETE FROM incidents WHERE id=?');$st->execute([(int)($_GET['id']??0)]);json_response(['message'=>'Incident deleted.']);
}
json_response(['message'=>'Method not allowed.'],405);
