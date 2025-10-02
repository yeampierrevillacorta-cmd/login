document.getElementById("formRegistro").addEventListener("submit", function(event) {
    event.preventDefault();
  
    const nombre = document.getElementById("nombre").value.trim();
    const login = document.getElementById("login").value.trim();
    const password = document.getElementById("password").value.trim();
    const resultado = document.getElementById("resultado");
  
    if (!nombre || !login || !password) {
      resultado.innerHTML = "<p style='color: red;'>❌ Todos los campos son obligatorios.</p>";
      return;
    }
  
    fetch('registro.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `nombre=${encodeURIComponent(nombre)}&login=${encodeURIComponent(login)}&password=${encodeURIComponent(password)}`
    })
    .then(response => response.text())
    .then(data => {
      resultado.innerHTML = data;
    })
    .catch(error => {
      resultado.innerHTML = "<p style='color:red;'>❌ Error de conexión con el servidor.</p>";
      console.error("Error:", error);
    });
  });
  