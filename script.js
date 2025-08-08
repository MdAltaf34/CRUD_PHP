document.getElementById("studentForm").addEventListener("submit", function (event) {
    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let age = parseInt(document.getElementById("age").value);
    let genderMale = document.getElementById("male").checked;
    let genderFemale = document.getElementById("female").checked;
    let genderOther = document.getElementById("other").checked;

    if (
      !name ||
      !email ||
      isNaN(age) ||
      (!genderMale && !genderFemale && !genderOther)
    ) {
      alert("Please fill all required fields correctly.");
      event.preventDefault();
    }
  });
