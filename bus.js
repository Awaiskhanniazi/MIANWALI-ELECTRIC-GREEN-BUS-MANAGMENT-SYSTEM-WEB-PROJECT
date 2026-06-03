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
function deletebus(id) {
    if (confirm("Are you sure you want to delete this Bus?")) {
        window.location.href = "delete_bus.php?id=" + id;
    }
}
function editbus(id) {
    window.location.href = "bus.php?id=" + id;
}
document.addEventListener("DOMContentLoaded", function () {
    const params = new URLSearchParams(window.location.search);
    const id = params.get("id");
    if (id) {
        document.getElementById("editcontentbox").style.display = "block";
    }

});
function hidecontent(){
    window.location.href ="bus.php";
}