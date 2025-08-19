var emailError=document.getElementById('email_error');
var passwordError=document.getElementById('password_error');
var submitError_p=document.getElementById('submit_error_p');

function validateEmail(){
  var email=document.getElementById('email').value;
  if(email.length == 0){
    emailError.innerHTML='Email is required';
    return false;
  }

  if(!email.match(/^[A-Za-z\._\-[0-9]*[@][A-Za-z]*[\.][a-z]{2,4}$/)){
    emailError.innerHTML='Invalid Email'
    return false;
  }
 
  emailError.innerHTML='<i style="color:seagreen" class="fas fa-check-circle"></i>';
  return true;
}

function validatepassword(){
  var password=document.getElementById('password').value;
  if(password.length == 0){
    passwordError.innerHTML='password is required';
    return false;
  }

  if(password.length<8){
    passwordError.innerHTML='password must be at least 8 chercter';
    return false;
  }
 
  passwordError.innerHTML='<i style="color:seagreen" class="fas fa-check-circle"></i>';
  return true;
}


function validateProfile(){
  if(!validateEmail() || !validatepassword()){
    submitError_p.style.display='block';
    submitError_p.innerHTML='please fix error to submit';
    setTimeout(function(){submitError_p.style.display='none';},3000);
    return false;
    
  }

}