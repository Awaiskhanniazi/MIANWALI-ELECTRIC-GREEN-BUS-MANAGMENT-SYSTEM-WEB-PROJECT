const toggleBtn = document.getElementById("profilebtn");
const myDiv = document.getElementById("profilecont");

toggleBtn.addEventListener("click", () => {
  if (myDiv.style.display === "none" || myDiv.style.display === "") {
    myDiv.style.display = "block";   
  } else {
    myDiv.style.display = "none";
  }
});
