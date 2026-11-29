<?php
function conn (){
    $conn = new mysqli('localhost', 'root', '', 'db_kantin');
    return $conn;
}
?>