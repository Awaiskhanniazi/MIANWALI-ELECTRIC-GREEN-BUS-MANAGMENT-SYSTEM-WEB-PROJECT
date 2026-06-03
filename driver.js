document.addEventListener("DOMContentLoaded", function () {
const toggleBtn = document.getElementById("addbutton");
const myDiv = document.getElementById("addcontentbox");
toggleBtn.addEventListener("click", () => {
  if (myDiv.style.display === "none" || myDiv.style.display === "") {
    myDiv.style.display = "block";   
  } else {
    myDiv.style.display = "none";
  }
});
});
function deletedriver(id) {
    if (confirm("Are you sure you want to delete this driver?")) {
        window.location.href = "delete_driver.php?id=" + id;
    }
}
function changestatus(id) {
     window.location.href = "driver_status.php?id=" + id;
}