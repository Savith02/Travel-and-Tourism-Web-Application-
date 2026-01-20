<?php
class crud{
    public static function conect(){
        try{
        $con=new PDO('mysql:localhost=host; dbname=crud','root','');
        return $con;
        }catch(PDOException $erro1){
            echo'something went wrong'.$erro1->getMessage();

        }catch(Exception $erro2){
            echo 'Generic Error!'.$erro2->getMessage();
        }

}
}
?>