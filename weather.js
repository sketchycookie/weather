document.getElementById("weatherForm").addEventListener("submit", function(event) {
  let email = document.getElementById("email").value;
  let age = document.getElementById("age").value;

  if (!email.includes("@")) {
    alert("Please enter a valid email");
    event.preventDefault();
  }

  if (age < 10 || age > 100) {
    alert("Age must be between 10 and 100");
    event.preventDefault();
  }
});
