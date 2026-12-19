function toggleMenu() {
  var menu = document.getElementById("menuDropdown");
  if (menu.style.display === "block") {
    menu.style.display = "none";
    menu.style.opacity = 0;
    menu.style.transform = "translateY(-10px)";
  } else {
    menu.style.display = "block";
    setTimeout(function () {
      menu.style.opacity = 1;
      menu.style.transform = "translateY(0)";
    }, 10);
  }
}

document.addEventListener("click", function (event) {
  var menu = document.getElementById("menuDropdown");
  var userMenu = document.querySelector(".user-info");
  if (!userMenu.contains(event.target) && !menu.contains(event.target)) {
    menu.style.display = "none";
    menu.style.opacity = 0;
    menu.style.transform = "translateY(-10px)";
  }
});
