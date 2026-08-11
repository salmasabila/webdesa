<?php
include('opendb.php');

$sql = "SELECT * FROM user where id_skpd=26";
 $result =mysql_query($sql);

$array = array();
    
    while($row = mysql_fetch_array($result)) {
        $data = array(
            'id_user' => $row['id_user'],
            'nama_user' => $row['nama'],
            'nip' => $row['nip'],
            
        );
        array_push($array, $data);
    }

echo json_encode($array);
?>