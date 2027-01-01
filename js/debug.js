const affichage = document.getElementById("sessions");

affichage.textContent = JSON.stringify(sessions, null, 2);