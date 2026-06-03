document.getElementById("registerform").addEventListener("submit", function(event) {
  let pas = document.getElementById("pas");
  let cpas = document.getElementById("cpas");
  let password = document.getElementById("password").value;
  let confirmPassword = document.getElementById("confirm_password").value;

  if (password !== confirmPassword) {
    pas.style.border = "2px solid red";
    cpas.style.border = "2px solid red";
    event.preventDefault(); 
  } 
});