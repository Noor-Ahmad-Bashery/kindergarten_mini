<?php 

// Redirecting To Other Pages
function redirect($location){
    return header("location: $location");
}

// Alert Box 
function showAlertBox($color, $shortMessage, $content){
    echo "<div class='alert alert-$color alert-dismissible fade show'>
            <button type='button' class='close' data-dismiss='alert'>&times;</button>
            <strong>$shortMessage</strong> $content
         </div>";
}
// SELECT * query FROM (X)
function selectData($table_name,$connection){
    $query  = "SELECT * FROM $table_name";
    return mysqli_query($connection,$query);
} 
// SELECT * user_info WHERE account_id
function selectDataWhere($table_name,$account_id,$connection){
    $query  = "SELECT * FROM $table_name WHERE account_id = $account_id";
    return mysqli_query($connection,$query);
}    
?>  