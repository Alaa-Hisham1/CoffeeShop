var emailInput=document.getElementById('Email');
var nameInput=document.getElementById('Name');

function validation(){
    var regex={
        email:/^\w{5,20}@(gmail|yahoo)\.com$/
    }
    if (nameInput.value.trim()==''){
        return false;
    }
    else if(regex.email.test(emailInput.value.trim())==false){
        return false;
    }
    else{
        return true;
    }
}

