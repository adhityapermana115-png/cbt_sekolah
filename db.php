<?php
$C = is_file(__DIR__.'/config.php') ? require __DIR__.'/config.php' : require __DIR__.'/config.example.php';
$AMAN = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off';
date_default_timezone_set($C['zona']);
session_set_cookie_params(['httponly'=>true,'samesite'=>'Strict','secure'=>$AMAN]);
$dir=__DIR__.'/sesi'; if(!is_dir($dir)) { @mkdir($dir); @file_put_contents($dir.'/.htaccess',"Require all denied\n"); }
ini_set('session.gc_maxlifetime','2592000'); session_save_path($dir);
session_start();
function ingat($on){ global $AMAN; if($on) setcookie(session_name(),session_id(),['expires'=>time()+2592000,'path'=>'/','httponly'=>true,'samesite'=>'Strict','secure'=>$AMAN]); }
function out($a){ echo json_encode($a); exit; }
function mulaiApi(){ header('Content-Type: application/json'); if($_SERVER['REQUEST_METHOD']!=='POST'||empty($_SERVER['HTTP_X_CBT'])) out(['error'=>'Permintaan ditolak']); }
function masuk(){ return json_decode(file_get_contents('php://input'),true) ?: []; }
function db(){
  global $C;
  $opt=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION];
  try { $db=new PDO("mysql:host={$C['host']};dbname={$C['nama']};charset=utf8mb4",$C['user'],$C['pass'],$opt); }
  catch (PDOException $e) {
    $db=new PDO("mysql:host={$C['host']};charset=utf8mb4",$C['user'],$C['pass'],$opt);
    $db->exec("CREATE DATABASE IF NOT EXISTS `{$C['nama']}` CHARACTER SET utf8mb4"); $db->exec("USE `{$C['nama']}`");
  }
  $db->exec("CREATE TABLE IF NOT EXISTS admin(username VARCHAR(50) PRIMARY KEY, pass VARCHAR(255) NOT NULL)");
  $db->exec("CREATE TABLE IF NOT EXISTS state(id INT PRIMARY KEY, data LONGTEXT NOT NULL)");
  $db->exec("CREATE TABLE IF NOT EXISTS siswa(nisn VARCHAR(30) PRIMARY KEY, pass VARCHAR(255) NOT NULL)");
  $db->exec("CREATE TABLE IF NOT EXISTS sesi(nisn VARCHAR(30), ujian BIGINT, status VARCHAR(20), pel INT, mulai VARCHAR(10), waktu VARCHAR(10), ubah TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, PRIMARY KEY(nisn,ujian))");
  $db->exec("CREATE TABLE IF NOT EXISTS rilis(ujian BIGINT PRIMARY KEY, tk TINYINT NOT NULL DEFAULT 0, pin TINYINT NOT NULL DEFAULT 0)");
  foreach ([["admin","role","VARCHAR(20) NOT NULL DEFAULT 'Admin'"],["siswa","dev","VARCHAR(64) NULL"],["siswa","hp","VARCHAR(80) NULL"],["sesi","alasan","VARCHAR(100) NULL"],["rilis","kode","VARCHAR(8) NULL"]] as $k) { try { $db->exec("ALTER TABLE $k[0] ADD COLUMN $k[1] $k[2]"); } catch (PDOException $e) {} }
  return $db;
}
