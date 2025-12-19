<?php
$SECRET_KEY = "739284615093847";
$CMD_FILE = "cmd.txt";

function deny() {
  echo "DENY";
  exit;
}

// T1 gửi lệnh
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  if (!isset($_POST["key"], $_POST["cmd"])) deny();
  if ($_POST["key"] !== $SECRET_KEY) deny();

  file_put_contents($CMD_FILE, $_POST["cmd"]);
  echo "OK";
  exit;
}

// T2 hỏi lệnh
if (isset($_GET["key"])) {
  if ($_GET["key"] !== $SECRET_KEY) deny();

  if (file_exists($CMD_FILE)) {
    $cmd = file_get_contents($CMD_FILE);
    unlink($CMD_FILE);
    echo $cmd;
  } else {
    echo "NONE";
  }
  exit;
}

deny();
