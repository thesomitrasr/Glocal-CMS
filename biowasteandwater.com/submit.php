<?php
   if($_POST){
       $Subject= "New Query from Glocal Bio Waste and Water";
       $message = "Hi Admin <br> New query is send by ".$_POST['name']."<br>";
       $message .= "<strong>Name</strong> ".$_POST['name']."<br>";
       $message .= "<strong>Email</strong> ".$_POST['email']."<br>";
       $message .= "<strong>Phone</strong> ".$_POST['phone']."<br>";
       $message .= "<strong>Message</strong> ".$_POST['message']."<br>";
       $email   = "himanshu@biowasteandwater.com";
       $res = sendEmail($email,$Subject,$message);
       if($res){
           $response = array(
               "success"=>true,
               "message"=>"Your query has been sent, we will contact you soon."
               );
       }else{
           $response = array(
               "success"=>false,
               "message"=>"Unable to send your query please try again."
               );
       }
       
       echo json_encode($response); die;
   }
   
   function sendEmail($email,$subject,$message){
        // $header = "From:webmaster@darjuv9.com \r\n";
         $header = "From:info@biowasteandwater.com \r\n";
         $header .= "MIME-Version: 1.0\r\n";
         $header .= "Content-type: text/html\r\n";
         $retval = mail ($email,$subject,$message,$header);
         return $retval;
    }
?>