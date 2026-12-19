// document.addEventListener("DOMContentLoaded", function () {
//   document.querySelectorAll(".has-dropdown > a").forEach((link) => {
//     link.addEventListener("click", (event) => {
//       event.preventDefault();
//       let parent = link.parentElement;
//       parent.classList.toggle("active");
//     });
//   });
// });
document.addEventListener("DOMContentLoaded", function () {
  // Dérouler uniquement la liste "Vos Tickets" par défaut
  let vosTicketsDropdown = document.querySelector(".has-dropdown a[href='#']");
  if (
    vosTicketsDropdown &&
    vosTicketsDropdown.textContent.includes("Vos Tickets")
  ) {
    vosTicketsDropdown.parentElement.classList.add("active");
  }

  // Permettre l'ouverture/fermeture en cliquant sur le lien
  document.querySelectorAll(".has-dropdown > a").forEach((link) => {
    link.addEventListener("click", (event) => {
      event.preventDefault();
      let parent = link.parentElement;
      parent.classList.toggle("active");
    });
  });
});
