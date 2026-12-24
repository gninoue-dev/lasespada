/* filtrer les alertes */

const buttons = document.querySelectorAll(".filter-btn");
const alerts = document.querySelectorAll(".alert");

buttons.forEach((btn) => {
  btn.addEventListener("click", () => {
    buttons.forEach((b) => b.classList.remove("active"));
    btn.classList.add("active");

    const filter = btn.dataset.filter;

    alerts.forEach((alert) => {
      if (filter === "all") {
        alert.style.display = "flex";
      } else {
        alert.style.display = alert.dataset.type === filter ? "flex" : "none";
      }
    });
  });
});

/* ouvrir le sinistre de l'alerte */

function goSinistre(id) {
  window.location.href = "detail_sinistres.php?id=" + id;
}

/* marquer une alerte comme traitée */

function markDone(btn) {
  let alert = btn.closest(".alert");
  alert.style.opacity = "0.5";
  alert.style.borderLeftColor = "#16a34a";
  alert.querySelector(".alert-text").innerHTML += " ✔ traité";
}

/* ignorer une alerte */

function removeAlert(btn) {
  let alert = btn.closest(".alert");
  alert.remove();
}

/* on fait semblant de recevoir une alerte en direct */

setTimeout(() => {
  let list = document.getElementById("alertList");

  let newAlert = document.createElement("div");
  newAlert.className = "alert warning";
  newAlert.dataset.type = "warning";

  newAlert.innerHTML = `
        <div class="alert-text">
            ⚠ Nouvelle activité suspecte - client3
        </div>
        <div>
            <button class="btn view" onclick="goSinistre(4)">Voir</button>
            <button class="btn done" onclick="markDone(this)">Traiter</button>
            <button class="btn ignore" onclick="removeAlert(this)">Ignorer</button>
        </div>
    `;

  list.prepend(newAlert);
}, 4000);
