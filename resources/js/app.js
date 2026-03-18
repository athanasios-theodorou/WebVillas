async function checkUsernameAvailability() {
  const usernameInput = document.getElementById("username");
  const resultElement = document.getElementById("username-availability");

  if (!usernameInput || !resultElement) {
    return;
  }

  const username = usernameInput.value.trim();

  if (username.length === 0) {
    resultElement.textContent = "";
    resultElement.className = "form-helper";
    return;
  }

  try {
    const response = await fetch(
      `/webvillas/public/check_username_availability.php?username=${encodeURIComponent(username)}`,
    );

    const data = await response.json();

    resultElement.textContent = data.message;
    resultElement.className = data.available
      ? "form-helper form-helper-success"
      : "form-helper form-helper-error";
  } catch (error) {
    resultElement.textContent =
      "Unable to check username availability right now.";
    resultElement.className = "form-helper form-helper-error";
  }
}
