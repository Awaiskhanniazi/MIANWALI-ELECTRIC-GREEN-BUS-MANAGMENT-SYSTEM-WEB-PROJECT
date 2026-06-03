const toggleBtn = document.getElementById("profilebtn");
const myDiv = document.getElementById("profilecont");

toggleBtn.addEventListener("click", () => {
  if (myDiv.style.display === "none" || myDiv.style.display === "") {
    myDiv.style.display = "block";   
  } else {
    myDiv.style.display = "none";
  }
});

document.addEventListener("DOMContentLoaded", function () {
const toggleBtn = document.getElementById("newbooking");
const myDiv = document.getElementById("new_booking_box");
toggleBtn.addEventListener("click", () => {
  if (myDiv.style.display === "none" || myDiv.style.display === "") {
    myDiv.style.display = "flex";   
  } else {
    myDiv.style.display = "none";
  }
});
});

function deletebooking(id) {
    if (confirm("Are you sure you want to delete this booking?")) {
        window.location.href = "delete_booking.php?id=" + id;
    }
}