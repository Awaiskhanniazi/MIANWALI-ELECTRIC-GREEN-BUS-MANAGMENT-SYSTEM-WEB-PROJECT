function confirmLogout() {
    let confirmAction = confirm("Do you want to logout?");

    if (confirmAction) {
        window.location.href = "logout.php";
    }
}