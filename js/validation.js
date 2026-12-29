"use strict";

/* ============================
   Reusable validation helpers
   ============================ */
function isNonEmpty(value) {
  return value.trim().length > 0;
}

function validateEmail(email) {
  // Simple, typical email pattern for assignments
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return re.test(email.trim());
}

function validateNickname(nickname) {
  // Letters, digits, underscores only
  const re = /^[A-Za-z0-9_]+$/;
  return re.test(nickname.trim());
}

function validatePasswordNoSpacesMinLen(password, minLen) {
  const pw = password;
  if (pw.length < minLen) return { ok: false, msg: `Must be at least ${minLen} characters.` };
  if (/\s/.test(pw)) return { ok: false, msg: "Must not contain spaces." };
  return { ok: true, msg: "" };
}

function validatePasswordHasNonLetter(password) {
  // Must contain at least one non-letter character (digit or symbol)
  // Non-letter means NOT A-Z/a-z
  return /[^A-Za-z]/.test(password);
}

function looksLikeImagePath(path) {
  // Accept typical image extensions
  return /\.(png|jpg|jpeg|gif)$/i.test(path.trim());
}

function parseISODateYYYYMMDD(value) {
  // Validate format YYYY-MM-DD
  const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value.trim());
  if (!m) return null;

  const year = Number(m[1]);
  const month = Number(m[2]);
  const day = Number(m[3]);

  // Create date and verify it matches (catches invalid dates like 2026-02-31)
  const d = new Date(year, month - 1, day);
  if (
    d.getFullYear() !== year ||
    d.getMonth() !== month - 1 ||
    d.getDate() !== day
  ) {
    return null;
  }
  return d;
}

/* ============================
   DOM feedback helpers
   ============================ */
function clearFieldState(input) {
  input.classList.remove("input-error");
  input.classList.remove("input-valid");

  const form = input.form;
  if (!form) return;

  const err = form.querySelector(`.error-message[data-for="${input.id}"]`);
  if (err) err.remove();
}

function setFieldError(input, message) {
  input.classList.add("input-error");
  input.classList.remove("input-valid");

  const form = input.form;
  if (!form) return;

  // Remove old error (if any)
  const old = form.querySelector(`.error-message[data-for="${input.id}"]`);
  if (old) old.remove();

  // Insert error right after the input
  const p = document.createElement("p");
  p.className = "error-message";
  p.setAttribute("data-for", input.id);
  p.appendChild(document.createTextNode(message));

  input.insertAdjacentElement("afterend", p);
}

function setFieldValid(input) {
  input.classList.remove("input-error");
  input.classList.add("input-valid");

  const form = input.form;
  if (!form) return;

  const err = form.querySelector(`.error-message[data-for="${input.id}"]`);
  if (err) err.remove();
}

/* ============================
   Page-specific submit handlers
   ============================ */
function setupLoginValidation() {
  const form = document.querySelector('form[action="login.php"]');
  if (!form) return;

  const email = document.getElementById("email");
  const password = document.getElementById("password");

  form.addEventListener("submit", function (e) {
    let ok = true;

    // Clear previous states
    clearFieldState(email);
    clearFieldState(password);

    // Email
    if (!isNonEmpty(email.value)) {
      ok = false;
      setFieldError(email, "Email is required.");
    } else if (!validateEmail(email.value)) {
      ok = false;
      setFieldError(email, "Please enter a valid email (e.g., user@example.com).");
    } else {
      setFieldValid(email);
    }

    // Password
    if (!isNonEmpty(password.value)) {
      ok = false;
      setFieldError(password, "Password is required.");
    } else {
      const pwRes = validatePasswordNoSpacesMinLen(password.value, 6);
      if (!pwRes.ok) {
        ok = false;
        setFieldError(password, pwRes.msg);
      } else {
        setFieldValid(password);
      }
    }

    if (!ok) e.preventDefault();
  });
}

function setupSignupValidation() {
  const form = document.querySelector('form[action="signup.php"]');
  if (!form) return;

  const email = document.getElementById("email");
  const nickname = document.getElementById("nickname");
  const password = document.getElementById("password");
  const confirm = document.getElementById("confirm_password");

  form.addEventListener("submit", function (e) {
    let ok = true;

    [email, nickname, password, confirm].forEach(clearFieldState);

    // Email
    if (!isNonEmpty(email.value)) {
      ok = false;
      setFieldError(email, "Email is required.");
    } else if (!validateEmail(email.value)) {
      ok = false;
      setFieldError(email, "Please enter a valid email (e.g., user@example.com).");
    } else {
      setFieldValid(email);
    }

    // Nickname
    if (!isNonEmpty(nickname.value)) {
      ok = false;
      setFieldError(nickname, "Nickname is required.");
    } else if (!validateNickname(nickname.value)) {
      ok = false;
      setFieldError(nickname, "Use only letters, digits, and underscores (no spaces).");
    } else {
      setFieldValid(nickname);
    }

    // Password
    if (!isNonEmpty(password.value)) {
      ok = false;
      setFieldError(password, "Password is required.");
    } else {
      const pwRes = validatePasswordNoSpacesMinLen(password.value, 6);
      if (!pwRes.ok) {
        ok = false;
        setFieldError(password, pwRes.msg);
      } else if (!validatePasswordHasNonLetter(password.value)) {
        ok = false;
        setFieldError(password, "Must include at least one non-letter (digit or symbol).");
      } else {
        setFieldValid(password);
      }
    }

    // Confirm password
    if (!isNonEmpty(confirm.value)) {
      ok = false;
      setFieldError(confirm, "Please confirm your password.");
    } else if (confirm.value !== password.value) {
      ok = false;
      setFieldError(confirm, "Passwords do not match.");
    } else {
      setFieldValid(confirm);
    }

    if (!ok) e.preventDefault();
  });
}

function setupUserInfoValidation() {
  const form = document.getElementById("userInfoForm");
  if (!form) return;

  const nickname = document.getElementById("nickname");
  const dob = document.getElementById("DOB");
  const avatar = document.getElementById("avatar_path");

  form.addEventListener("submit", function (e) {
    let ok = true;

    clearFieldState(nickname);
    clearFieldState(dob);
    if (avatar) clearFieldState(avatar);

    if (!isNonEmpty(nickname.value)) {
      ok = false;
      setFieldError(nickname, "Nickname is required.");
    } else if (!validateNickname(nickname.value)) {
      ok = false;
      setFieldError(nickname, "Use only letters, digits, and underscores (no spaces).");
    } else {
      setFieldValid(nickname);
    }

    if (!avatar) {
      ok = false;
    } else if (!isNonEmpty(avatar.value)) {
      ok = false;
      setFieldError(avatar, "Avatar path is required.");
    } else if (!looksLikeImagePath(avatar.value)) {
      ok = false;
      setFieldError(avatar, "Must end with .png, .jpg, .jpeg, or .gif");
    } else {
      setFieldValid(avatar);
    }

    if (!isNonEmpty(dob.value)) {
      ok = false;
      setFieldError(dob, "Date of birth is required.");
    } else {
      const d = parseISODateYYYYMMDD(dob.value);
      if (!d) {
        ok = false;
        setFieldError(dob, "Use format YYYY-MM-DD (example: 2002-11-05).");
      } else {
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        d.setHours(0, 0, 0, 0);

        if (d > today) {
          ok = false;
          setFieldError(dob, "Date must be today or earlier.");
        } else {
          setFieldValid(dob);
        }
      }
    }

    if (!ok) e.preventDefault();
  });
}

/* ============================
   Bootstrapping
   ============================ */
document.addEventListener("DOMContentLoaded", function () {
  setupLoginValidation();
  setupSignupValidation();
  setupUserInfoValidation();
});