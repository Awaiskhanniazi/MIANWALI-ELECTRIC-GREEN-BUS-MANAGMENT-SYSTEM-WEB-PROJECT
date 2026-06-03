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
document.addEventListener("DOMContentLoaded", function () {
    const params = new URLSearchParams(window.location.search);
    const id = params.get("id");
    if (id) {
        document.getElementById("editcontentbox").style.display = "block";
    }

});
function deleteroute(id) {
    if (confirm("Are you sure you want to delete this route?")) {
        window.location.href = "delete_route.php?id=" + id;
    }
}
function editRoute(id) {
    window.location.href = "routes.php?id=" + id;
}
function hidecontent(){
    window.location.href = "routes.php";
}