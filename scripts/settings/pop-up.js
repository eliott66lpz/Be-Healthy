
const dialog = document.getElementById("pop-up_add_item");
const ouvrir = document.getElementById("open_pop-up");
const fermer = document.getElementById("close_pop-up_add_item");
const valider = document.getElementById("validation");

ouvrir.addEventListener("click", () => dialog.showModal());
fermer.addEventListener("click", () => dialog.close());
valider.addEventListener("click", () => dialog.close());
