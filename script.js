const form = document.getElementById("registerForm");
const emailInput = document.getElementById("email");
const passwordInput = document.getElementById("password");
const msgOk = document.getElementById("msgOk");
const msgErr = document.getElementById("msgErr");
const togglePwd = document.getElementById("togglePwd");


togglePwd.addEventListener("click", () => {
  const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
  passwordInput.setAttribute("type", type);
  togglePwd.textContent = type === "password" ? "👁️" : "🙈";
});


form.addEventListener("submit", async (e) => {
    e.preventDefault();
    msgOk.style.display = "none";
    msgErr.style.display = "none";

    const email = emailInput.value.trim();
    const password = passwordInput.value.trim();

    if (!email.includes("@") || !email.includes(".")) {
        msgErr.textContent = "Por favor ingresa un correo válido.";
        msgErr.style.display = "block";
        return;
    }

    if (password.length < 8) {
        msgErr.textContent = "La contraseña debe tener al menos 8 caracteres.";
        msgErr.style.display = "block";
        return;
    }

    const formData = new FormData();
    formData.append("correo", email);
    formData.append("contrasena", password);

    try {
        const response = await fetch("registro.php", {
            method: "POST",
            body: formData
        });

        const text = await response.text();
        if (response.ok) {
            msgOk.textContent = "✅ Registro exitoso. Redirigiendo...";
            msgOk.style.display = "block";
            setTimeout(() => {
                window.location.href = "indexAcademia.html";
            }, 1500);
        } else {
            msgErr.textContent = text;
            msgErr.style.display = "block";
        }
    } catch (err) {
        msgErr.textContent = "Error al conectar con el servidor.";
        msgErr.style.display = "block";
    }
});

