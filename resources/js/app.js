// Catalogue : sélecteur de quantité et lien WhatsApp mis à jour (même message que le serveur).
const prix = n => Number(n).toLocaleString('fr-FR').replace(/[  ]/g, ' ') + ' FCFA';

document.querySelectorAll('.card[data-prix]').forEach(carte => {
  const { nom, wa } = carte.dataset;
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
    const message = `Bonjour, je souhaite commander ${q} × « ${nom} » (${prix(unite)} l'unité). Total : ${prix(unite * q)}.`;
    carte.querySelector('.wa').href = `https://wa.me/${wa}?text=${encodeURIComponent(message)}`;
  });
});
