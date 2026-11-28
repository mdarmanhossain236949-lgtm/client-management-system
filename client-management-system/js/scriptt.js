const passwordInput = document.getElementById('password');
const rulesList = document.querySelectorAll('#password-rules li');

passwordInput.addEventListener('input', () => {
  const value = passwordInput.value;

 
  if (value.length >= 8) {
    rulesList[0].classList.add('valid');
    rulesList[0].classList.remove('invalid');
  } else {
    rulesList[0].classList.add('invalid');
    rulesList[0].classList.remove('valid');
  }

  
  if (/[A-Z]/.test(value)) {
    rulesList[1].classList.add('valid');
    rulesList[1].classList.remove('invalid');
  } else {
    rulesList[1].classList.add('invalid');
    rulesList[1].classList.remove('valid');
  }

 
  if (/\d/.test(value)) {
    rulesList[2].classList.add('valid');
    rulesList[2].classList.remove('invalid');
  } else {
    rulesList[2].classList.add('invalid');
    rulesList[2].classList.remove('valid');
  }
});


function togglePassword(id) {
  const input = document.getElementById(id);
  input.type = input.type === "password" ? "text" : "password";
}
const form = document.getElementById('regForm');

form.addEventListener('submit', function (e) {
  const value = passwordInput.value;

  const validLength = value.length >= 8;
  const validUpper  = /[A-Z]/.test(value);
  const validNumber = /\d/.test(value);

  if (!(validLength && validUpper && validNumber)) {
    e.preventDefault();
    alert('Password rules follow korte hobe!');
  }
});
