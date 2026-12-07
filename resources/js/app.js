// Catalogue : sélecteur de quantité et lien WhatsApp mis à jour (même message que le serveur).
const prix = n => Number(n).toLocaleString('fr-FR').replace(/[  ]/g, ' ') + ' FCFA';

document.querySelectorAll('.card[data-prix]').forEach(carte => {
  const { nom, wa, ref, url } = carte.dataset;
  const unite = Number(carte.dataset.prix);
  const max = Math.min(99, Number(carte.dataset.stock));
  const qEl = carte.querySelector('.q');
  const moins = carte.querySelector('[data-d="-1"]');
  const plus = carte.querySelector('[data-d="1"]');

  carte.querySelector('.stepper').addEventListener('click', e => {
    const b = e.target.closest('button');
    if (!b) return;
    const q = Math.min(max, Math.max(1, Number(qEl.textContent) + Number(b.dataset.d)));
    qEl.textContent = q;
    moins.disabled = q <= 1;
    plus.disabled = q >= max;
    carte.querySelector('.tv').textContent = prix(unite * q);
    const message = `Bonjour, je souhaite commander ${q} × « ${nom} » (${prix(unite)} l'unité). Total : ${prix(unite * q)}.\nRéf. ${ref} : ${url}`;
    carte.querySelector('.wa').href = `https://wa.me/${wa}?text=${encodeURIComponent(message)}`;
  });
});

// Back office : aperçu de la photo et rotation (appliquée par le serveur à l'enregistrement).
document.querySelectorAll('[data-photo]').forEach(zone => {
  const fichier = zone.querySelector('input[type=file]');
  const apercu = zone.querySelector('img.prev');
  const rotation = zone.querySelector('input[name=rotation]');
  const pivots = zone.querySelector('.pivots');
  const appliquer = deg => {
    rotation.value = deg;
    apercu.style.transform = `rotate(${deg}deg)`;
  };

  fichier.addEventListener('change', () => {
    const f = fichier.files[0];
    if (!f) return;
    apercu.src = URL.createObjectURL(f);
    apercu.hidden = false;
    pivots.hidden = false;
    appliquer(0);
  });
  zone.querySelectorAll('[data-pivot]').forEach(b => b.addEventListener('click', () => {
    appliquer((Number(rotation.value) + Number(b.dataset.pivot)) % 360);
  }));
});

// Bandeau de confirmation : visible en haut de l'écran, fermable.
document.querySelectorAll('[data-bandeau]').forEach(b => {
  if (!location.hash) b.scrollIntoView({ block: 'center' });
  b.querySelector('[data-fermer]').addEventListener('click', () => b.remove());
});
