// public/js/scripts.js

document.addEventListener("DOMContentLoaded", () => {
  // ------------------------------
  // LOGIN FORM VALIDATION
  // ------------------------------
  const loginForm = document.getElementById("loginForm");
  if (loginForm) {
    loginForm.addEventListener("submit", (e) => {
      const identifier = loginForm.querySelector('input[name="identifier"]').value.trim();
      const password = loginForm.querySelector('input[name="password"]').value.trim();

      if (identifier === "" || password === "") {
        alert("Please fill in all login fields.");
        e.preventDefault();
        return;
      }
    });
  }

  // ------------------------------
  // REGISTER FORM VALIDATION
  // ------------------------------
  const registerForm = document.getElementById("registerForm");
  if (registerForm) {
    registerForm.addEventListener("submit", (e) => {
      const username = registerForm.querySelector('input[name="username"]').value.trim();
      const email = registerForm.querySelector('input[name="email"]').value.trim();
      const password = registerForm.querySelector('input[name="password"]').value;
      const confirmPassword = registerForm.querySelector('input[name="confirm_password"]').value;

      // Check required fields
      if (username === "" || email === "" || password === "" || confirmPassword === "") {
        alert("Please fill in all fields.");
        e.preventDefault();
        return;
      }

      // Email format check (basic)
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        e.preventDefault();
        return;
      }

      // Password length check
      if (password.length < 6) {
        alert("Password must be at least 6 characters long.");
        e.preventDefault();
        return;
      }

      // Password match check
      if (password !== confirmPassword) {
        alert("Passwords do not match.");
        e.preventDefault();
        return;
      }
    });
  }
});
