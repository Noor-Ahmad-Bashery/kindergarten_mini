var nameError=document.getElementById('name_error');
var fnameError=document.getElementById('fname_error');
var addnameError=document.getElementById('addname_error');
var dateError=document.getElementById('dname_error');
var pnameError=document.getElementById('pname_error');
var phnameError=document.getElementById('phname_error');
var submitError=document.getElementById('submit-error');
var imgError=document.getElementById('img-error');


function validateName(){
  var name=document.getElementById('name').value;
  if(name.length == 0){
    nameError.innerHTML='Name is required';
    return false;
  }

  if(!name.match(/^[A-Za-z]*\s{1}[A-Za-z]*$/)){
    nameError.innerHTML='Write Full name'
    return false;
  }
 
  nameError.innerHTML='<i style="color:seagreen" class="fas fa-check-circle"></i>';
  return true;
}
function validateFname(){
  var fname=document.getElementById('fname').value;
  if(fname.length == 0){
    fnameError.innerHTML='Fname is required';
    return false;
  }
  if(!fname.match(/^[A-Za-z]*$/)){
    fnameError.innerHTML='No Digit'
    return false;
  }
  fnameError.innerHTML='<i style="color:seagreen" class="fas fa-check-circle"></i>';
  return true;
}
function validateaddname(){
  var addname=document.getElementById('address').value;
  if(addname.length == 0){
    addnameError.innerHTML='Address is required';
    return false;
  }
  if(!addname.match(/^[A-Za-z]*$/)){
    addnameError.innerHTML='No Digit'
    return false;
  }
  addnameError.innerHTML='<i style="color:seagreen" class="fas fa-check-circle"></i>';
  return true;
}

function validatepname(){
  var pname=document.getElementById('province').value;
  if(pname.length == 0){
    pnameError.innerHTML='province is required';
    return false;
  }
  if(!pname.match(/^[A-Za-z]*$/)){
    pnameError.innerHTML='No Digit'
    return false;
  }
  pnameError.innerHTML='<i style="color:seagreen" class="fas fa-check-circle"></i>';
  return true;
}

function validatephname(){
  var pname=document.getElementById('phone').value;
  if(pname.length == 0){
    phnameError.innerHTML='phone no is required';
    return false;
  }
  if(pname.length !== 10){
    phnameError.innerHTML='phone no should be 10 digit ';
    return false;
  }
  if(!pname.match(/^07[0-9]{8}$/)){
    phnameError.innerHTML='only 07xxxxxxxx digit please'
    return false;
  }
  phnameError.innerHTML='<i style="color:seagreen" class="fas fa-check-circle"></i>';
  return true;
}
var img=document.getElementById('image');

function validateImg(){
  if(img.value != ''){
    imgError.innerHTML='<i style="color:seagreen" class="fas fa-check-circle"></i>';
    
  }
  else{
    alert("No Image is selected.....");
    return false;
   
  }
  return true;
}
function validateForm(){
  if(!validateName() || !validateFname() || !validateaddname() || !validatepname() || !validatephname() || !validateImg()){
    submitError.style.display='block';
    submitError.innerHTML='please fix error to submit';
    setTimeout(function(){submitError.style.display='none';},3000);
    return false;
  }
}

var date=new Date();
var year=date.getFullYear();
var month=date.getMonth()+1;
var todayDate=String(date.getDate()).padStart(2,'0');
var datepattern=year+ '-'+ month + '-' + todayDate;
document.getElementById("dob_date").value=datepattern;
document.getElementById("s_date").value=datepattern;


