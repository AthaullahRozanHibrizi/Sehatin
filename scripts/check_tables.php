<?php
try{
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=sehatin_db','root','', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->query("SHOW TABLES LIKE 'sessions'");
    $res = $stmt->fetchAll(PDO::FETCH_COLUMN);
    if(count($res)){
        echo "SESSIONS_EXISTS\n";
    } else {
        echo "SESSIONS_MISSING\n";
    }
} catch(PDOException $e){
    echo "DB_ERROR:" . $e->getMessage() . "\n";
    exit(1);
}
