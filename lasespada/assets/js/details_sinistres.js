

/* plus tard : envoyer la validation au PHP et mettre la base à jour */

document.querySelector(".btn-validate").addEventListener("click", () => {
    alert("Sinistre validé (à connecter à la BDD)");
});

document.querySelector(".btn-refuse").addEventListener("click", () => {
    alert("Sinistre refusé (à connecter à la BDD)");
});

document.querySelector(".btn-warn").addEventListener("click", () => {
    alert("Sinistre mis en attente");
});

