// small client JS for toggling login/signup
document.addEventListener('DOMContentLoaded', ()=>{
  const showLogin = document.getElementById('showLogin');
  const showSignup = document.getElementById('showSignup');
  const loginForm = document.getElementById('loginForm');
  const signupForm = document.getElementById('signupForm');
  if(showLogin && showSignup){
    showLogin.addEventListener('click', ()=>{ loginForm.style.display='block'; signupForm.style.display='none'; });
    showSignup.addEventListener('click', ()=>{ loginForm.style.display='none'; signupForm.style.display='block'; });
  }
});
