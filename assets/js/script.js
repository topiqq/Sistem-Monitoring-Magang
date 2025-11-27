document
  .getElementById("login-form")
  .addEventListener("submit", async function (e) {
    e.preventDefault();

    const form = new FormData(this);
    const submitBtn = document.querySelector(".btn-login");

    // Add loading state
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
        // Simpan data sesi
        sessionStorage.setItem("user", JSON.stringify(result));
        window.location.href =
          "process_login.php?data=" +
          encodeURIComponent(JSON.stringify(result));
      } else {
        alert(result.message);
      }
    } catch (error) {
      console.error("Login error:", error);
      alert("Terjadi kesalahan. Silakan coba lagi.");
    } finally {
      // Reset button state
      submitBtn.innerHTML = originalText;
      submitBtn.disabled = false;
    }
  });
