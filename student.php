<?php

header("Content-Type: application/json");

require 'db.php';

if($_SERVER['REQUEST_METHOD'] !== 'GET'){
http_response_code(405);
echo json_encode(["error"=> "only get request are allowed"]);
exit;
}

try{
    $query ="SELECT * FROM students";
    $stmt=$pdo->query($query); 
    
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode([
        "status" => "success",
        "value" => $students
    ]);
}

catch(Exception $e){
    http_response_code(500);
   echo json_encode(["Error" => $e->getMessage()]);
}


?>