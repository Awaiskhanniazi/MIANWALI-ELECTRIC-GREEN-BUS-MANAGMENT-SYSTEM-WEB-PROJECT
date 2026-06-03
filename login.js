const params = new URLSearchParams(window.location.search);
if (params.get("error") === "1"){
    document.getElementById("started2").style.display='block';
    let fields = document.getElementsByClassName("input");
    for (let i = 0; i < fields.length; i++) {
    fields[i].style.border = "2px solid red";
    }

}