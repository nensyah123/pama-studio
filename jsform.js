const contactForm = document.getElementById('hubungi-form');
const loader = document.querySelector('.loader');

loader.style.display = 'none';

contactForm.addEventListener('submit', function (e) {
  e.preventDefault();
  loader.style.display = 'block';
  const url = e.target.action;
  const formData = new FormData(contactForm);

  fetch(url, {
    method: 'POST',
    body: formData,
    mode: 'no-cors',
  })
    .then(() => {
      loader.style.display = 'none';
      window.location.href = 'emailkrm.html';
    })
    .catch((e) => alert('Error occured'));
});
