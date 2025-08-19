var subError=document.getElementById('sub_error');
var topError=document.getElementById('top_error');
var golError=document.getElementById('gol_error');
var matError=document.getElementById('mat_error');
var actError=document.getElementById('act_error');
var evalError=document.getElementById('eval_error');
var submitError=document.getElementById('submit_error');


function validatesub(){
  var sub=document.getElementById('subject').value;
  if(sub.length == 0){
    subError.innerHTML='Subject is required';
    return false;
  }


 
  subError.innerHTML='<i style="color:seagreen" class="fas fa-check-circle"></i>';
  return true;
}
function validatetop(){
  var top=document.getElementById('topic').value;
  if(top.length == 0){
    topError.innerHTML='Topic is required';
    return false;
  }
 
  topError.innerHTML='<i style="color:seagreen" class="fas fa-check-circle"></i>';
  return true;
}
function validategol(){
  var gol=document.getElementById('goal').value;
  if(gol.length == 0){
    golError.innerHTML='Goal is required';
    return false;
  }

  golError.innerHTML='<i style="color:seagreen" class="fas fa-check-circle"></i>';
  return true;
}

function validatemat(){
  var mat=document.getElementById('material').value;
  if(mat.length == 0){
    matError.innerHTML='Material is required';
    return false;
  }

  matError.innerHTML='<i style="color:seagreen" class="fas fa-check-circle"></i>';
  return true;
}

function validateact(){
  var act=document.getElementById('activity').value;
  if(act.length == 0){
    actError.innerHTML='Activity  is required';
    return false;
  }

  actError.innerHTML='<i style="color:seagreen" class="fas fa-check-circle"></i>';
  return true;
}

function validateeval(){
  var eval=document.getElementById('eval').value;
  if(eval.length == 0){
    evalError.innerHTML='Evalivation  is required';
    return false;
  }
  evalError.innerHTML='<i style="color:seagreen" class="fas fa-check-circle"></i>';
  return true;
}


function validateForm(){
  if(!validatesub() || !validatetop() || !validategol() || !validatemat() || !validateact() || !validateeval()){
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


