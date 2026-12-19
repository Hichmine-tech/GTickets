function SidebarHide() {
  let sidebar = document.querySelector(".sidebar");
  let container = document.querySelector(".container");
  let iconSidebarContainer = document.getElementById("icon-sidebar-container");

  if (sidebar.classList.contains("show")) {
    sidebar.classList.remove("show");
    sidebar.classList.add("hide");

    // sidebar.style.width = "50px"; // Réduit la sidebar au lieu de la cacher complètement
    container.style.marginLeft = "90px"; // Ajuste le contenu

    // setTimeout(() => {
    sidebar.style.visibility = "hidden";
    iconSidebarContainer.style.display = "block";
    // }, 20); // Attend la fin de la transition avant de masquer complètement
  } else {
    sidebar.classList.remove("hide");
    sidebar.classList.add("show");

    sidebar.style.visibility = "visible";
    sidebar.style.width = "200px"; // Restaure la largeur normale
    container.style.marginLeft = "200px";
    iconSidebarContainer.style.display = "none";
  }
}

// ➜ Quand la souris passe sur l'icône, la sidebar réapparaît
document
  .getElementById("icon-sidebar-container")
  .addEventListener("mouseover", function () {
    let sidebar = document.querySelector(".sidebar");
    let container = document.querySelector(".container");

    sidebar.style.visibility = "visible";
    sidebar.style.width = "200px"; // Agrandir la sidebar
    container.style.marginLeft = "200px";
    document.getElementById("icon-sidebar-container").style.display = "none";
  });

// ➜ Quand la souris quitte la sidebar, elle se réduit
document
  .getElementById("sidebar-container")
  .addEventListener("mouseleave", function () {
    let sidebar = document.querySelector(".sidebar");
    let container = document.querySelector(".container");
    let iconSidebarContainer = document.getElementById(
      "icon-sidebar-container"
    );

    if (sidebar.classList.contains("hide")) {
      // sidebar.style.width = "50px"; // Réduire la sidebar au lieu de cacher
      sidebar.style.visibility = "hidden";
      container.style.marginLeft = "90px";
      iconSidebarContainer.style.display = "block";
    }
  });

// ➜ Gestion responsive : cacher automatiquement la sidebar sur petits écrans
function checkScreenSize() {
  if (window.innerWidth < 768) {
    document.getElementById("sidebar-container").style.visibility = "hidden";
    document.getElementById("icon-sidebar-container").style.display = "block";
    document.querySelector(".container").style.marginLeft = "90px";
  } else {
    document.getElementById("sidebar-container").style.visibility = "visible";
    document.getElementById("icon-sidebar-container").style.display = "none";

    document.getElementById("sidebar-container").style.width = "200px"; // Agrandir la sidebar
    document.querySelector(".container").style.marginLeft = "200px";
    document.getElementById("icon-sidebar-container").style.display = "none";
  }
}

window.addEventListener("load", checkScreenSize);
window.addEventListener("resize", checkScreenSize);
