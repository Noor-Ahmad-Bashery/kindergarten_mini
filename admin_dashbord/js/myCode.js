$(document).ready(function(){
    var count = 1;
    $("#show-password").click(function(){
        document.getElementById("exampleInputPassword1").type = "text";
        if(count % 2 == 1){
            document.getElementById("exampleInputPassword1").type = "text";
            count++;
        }else{
            document.getElementById("exampleInputPassword1").type = "password";
            count++;
        }

    });

    
  
});