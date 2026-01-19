function switchLanguage() {
  const lang = document.getElementById("lang").value;

  const mainHeading = document.getElementById("mainHeading");
  const subHeading = document.getElementById("subHeading");
  const loginBtn = document.getElementById("loginBtn");
  const registerBtn = document.getElementById("registerBtn");

  if (lang === "en") {
    mainHeading.textContent = "Join Us To Reap a Fruitful Harvest";
    subHeading.textContent = "සරුසාර අස්වැන්නක් ලබා ගැනීමට අප හා එක්වන්න";
    loginBtn.textContent = "Login";
    registerBtn.textContent = "Register";

    loginBtn.setAttribute("href", "login.html");
    registerBtn.setAttribute("href", "register.html");
  }

  if (lang === "si") {
    mainHeading.textContent = "සරුසාර අස්වැන්නක් ලබා ගැනීමට අප හා එක්වන්න";
    subHeading.textContent = "Join Us To Reap a Fruitful Harvest";
    loginBtn.textContent = "ඇතුල්වන්න";
    registerBtn.textContent = "ලියාපදිංචි වන්න";

    loginBtn.setAttribute("href", "login_si.html");
    registerBtn.setAttribute("href", "register-si.html");
  }
}
