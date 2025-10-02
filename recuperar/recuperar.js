document.getElementById("formRecuperar").addEventListener("submit", function(e) {
    e.preventDefault();
  
    const login = document.getElementById("login").value;
    const nueva = document.getElementById("nueva_password").value;
    const confirmar = document.getElementById("confirmar_password").value;
    const resultado = document.getElementById("resultado");
  
    if (nueva !== confirmar) {
      resultado.innerHTML = "<p style='color: red;'>❌ Las contraseñas no coinciden.</p>";
      return;
    }
  
    fetch("recuperar.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: `login=${encodeURIComponent(login)}&nueva_password=${encodeURIComponent(nueva)}&confirmar_password=${encodeURIComponent(confirmar)}`
    })
    .then(response => response.text())
    .then(data => {
      resultado.innerHTML = data;
      if (data.includes("exitosamente")) {
        setTimeout(() => {
          window.location.href = "../login/prueba.html";
        }, 3000);
      }
    })
    .catch(error => {
      resultado.innerHTML = "<p style='color: red;'>❌ Error de conexión con el servidor.</p>";
      console.error("Error:", error);
    });
  });
  