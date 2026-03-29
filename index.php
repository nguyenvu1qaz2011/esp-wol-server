<?php
$SECRET_KEY = "739284615093847";
$CMD_FILE = "cmd.txt";
$LOCK_FILE = "cmd.lock";

function deny() {
  echo "DENY";
  exit;
}

// T1 gửi lệnh
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  if (!isset($_POST["key"], $_POST["cmd"])) deny();
  if ($_POST["key"] !== $SECRET_KEY) deny();

  $lock = fopen($LOCK_FILE, "c");
  if ($lock === false) {
    echo "ERROR";
    exit;
  }
  flock($lock, LOCK_EX);
  file_put_contents($CMD_FILE, $_POST["cmd"]);
  flock($lock, LOCK_UN);
  fclose($lock);
  echo "OK";
  exit;
}

// T2 hỏi lệnh
if (isset($_GET["key"])) {
  if ($_GET["key"] !== $SECRET_KEY) deny();

  $lock = fopen($LOCK_FILE, "c");
  if ($lock === false) {
    echo "ERROR";
    exit;
  }
  flock($lock, LOCK_EX);
  if (file_exists($CMD_FILE)) {
    $cmd = file_get_contents($CMD_FILE);
    unlink($CMD_FILE);
    flock($lock, LOCK_UN);
    fclose($lock);
    echo $cmd;
  } else {
    flock($lock, LOCK_UN);
    fclose($lock);
    echo "NONE";
  }
  exit;
}

deny();
