document.addEventListener("click", (e) => {
  const btn = e.target.closest('[data-behavior="toggle"]');
  if (btn) btn.classList.toggle("clicked");
});

function confirmSendMessage() {
  var yakin = confirm("Apakah Anda yakin ingin mengirim pesan ini?");
  if (yakin) {
    alert("Pesan Anda telah terkirim! 🍦\nKami akan membalas dalam 1x24 jam.");
    document.querySelector(".contact-form").reset();
  }
}
