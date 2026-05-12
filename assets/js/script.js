document
  .getElementById("login-form")
  .addEventListener("submit", async function (e) {
    e.preventDefault();

    const form = new FormData(this);

    const submitBtn = document.querySelector(".btn-login");

    const originalText = submitBtn.innerHTML;

    submitBtn.innerHTML = '<span class="btn-text">Loading...</span>';

    submitBtn.disabled = true;

    try {
      const res = await fetch("http://localhost/sister-server/api/login.php", {
        method: "POST",
        body: form,
      });

      const result = await res.json();

      if (result.status === "success") {
        // simpan JWT
        localStorage.setItem("token", result.token);

        localStorage.setItem("role", result.role);

        // kirim session ke PHP
        await fetch("process_login.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify(result),
        });

        // redirect dashboard
        window.location.href = "index.php";
      } else {
        alert(result.message);
      }
    } catch (error) {
      console.error("Login error:", error);

      alert("Terjadi kesalahan. Silakan coba lagi.");
    } finally {
      submitBtn.innerHTML = originalText;

      submitBtn.disabled = false;
    }
  });

const togglePassword = document.getElementById("togglePassword");

const passwordInput = document.getElementById("password");

togglePassword.addEventListener("click", () => {
  const isHidden = passwordInput.type === "password";

  passwordInput.type = isHidden ? "text" : "password";

  togglePassword.textContent = isHidden ? "🙈" : "👁️";
});
