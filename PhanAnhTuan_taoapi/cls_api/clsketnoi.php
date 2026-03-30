<?php
class connect{
    public function connect(){
        $conn = mysql_connect("localhost","hung","123456");
        if(!$conn){
            echo 'khong ket noi';
        }
        else{
            mysql_select_db("dbcnmoi1");
            mysql_query("SET NAMES UTF-8");
            return $conn;
        }
    }
    public function xuatdulieu($sql){
        $link = $this->connect();
        $ketqua = mysql_query($sql,$link);
        $i = mysql_num_rows($ketqua);
        if($i>0){
            $dulieu= array();
            while($row = mysql_fetch_array($ketqua)){
                $idgv=$row['idgv'];
                $mans=$row['mans'];
                $hodem=$row['hodem'];
                $ten=$row['ten'];
                $ngaysinh=$row['ngaysinh'];
                $tenkhoa=$row['tenkhoa'];
                $dulieu[] = array('idgv'=>$idgv,'mans'=>$mans,'hodem'=>$hodem,'ten'=>$ten,'ngaysinh'=>$ngaysinh,'tenkhoa'=>$tenkhoa);

            }
            header("content-Type:application/json; charset=UTF-8");
            echo json_encode($dulieu);
        }
    }
    public function themxoasua($sql){
        $link = $this->connect();
        if(mysql_query($sql,$link)){
            return 1;
        }
        else{
            return 0;
        }
    }
}



?>