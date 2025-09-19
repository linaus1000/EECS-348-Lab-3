function validate(){
    var pass1 = document.getElementById("pass1").value;
    var pass2 = document.getElementById("pass2").value;
    if (pass1.length < 8){
        alert("The length of the new password is less than 8 letters.")
    }
    else if (pass2.length < 8){
        alert("The length of the re-entered password is less than 8 letters.")
    }
    else if (pass1 != pass2){
        alert("Passwords don't match.")
    }
    else{
        alert("Password verification successful.")
    }
}