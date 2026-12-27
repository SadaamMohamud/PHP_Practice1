<?php
$conn=new mysqli("localhost","root","","university");
if($conn -> connect_error)
    {
        die(json_encode([
        "status" => false,
        "message"=> "connection fail"
        ]));
    }
?>