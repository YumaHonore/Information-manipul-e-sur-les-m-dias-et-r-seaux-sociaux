/**
 * FAKEGUARD RDC - NOTIFICATIONS.JS
 * Système de notifications temps réel simulées
 */

const NotificationsSystem = {
  queue: [],
  interval: null,
  count: 0,

  // Messages simulés
  fakeNotifications: [
    { type: 'error', title: '🚨 Fake News Critique Détectée', msg: 'Nouvelle publication WhatsApp - Score 96% - Kinshasa' },
    { type: 'warning', title: '⚠️ Publication Suspecte', msg: 'Contenu TikTok classé SUSPECT - Nord-Kivu' },
    { type: 'info', title: '📢 Nouveau Signalement', msg: 'Signalement urgence reçu de Lubumbashi' },
    { type: 'error', title: '🔴 Alerte Désinformation', msg: 'Vague de rumeurs détectée sur Facebook - Kasaï' },
    { type: 'warning', title: '⚠️ Contenu Manipulé', msg: 'Image hors contexte partagée sur Twitter/X' },
    { type: 'info', title: '📊 Rapport Disponible', msg: 'Rapport hebdomadaire généré avec succès' },
    { type: 'success', title: '✅ Analyse Terminée', msg: 'Publication vérifiée - Classée FIABLE' },
    { type: 'error', title: '🚨 Urgence Sanitaire Fake', msg: 'Rumeur médicale dangereuse - Action requise' },
    { type: 'warning', title: '⚠️ Viralité Détectée', msg: 'Contenu suspect partagé 500+ fois en 1h' },
    { type: 'info', title: '👤 Connexion Suspecte', msg: 'Nouvelle connexion détectée - Vérification requise' }
  ],

  // Démarrer les notifications automatiques
  start(intervalMs = 30000) {
    if (this.interval) clearInterval(this.interval);
    // Première notification après 5 secondes
    setTimeout(() => this.showRandom(), 5000);
    // Ensuite toutes les intervalMs
    this.interval = setInterval(() => {
      if (Math.random() > 0.4) this.showRandom();
    }, intervalMs);
  },

  stop() {
    if (this.interval) clearInterval(this.interval);
    this.interval = null;
  },

  showRandom() {
    const notif = this.fakeNotifications[Math.floor(Math.random() * this.fakeNotifications.length)];
    Toast.show(notif.type, notif.title, notif.msg, 5000);
    this.count++;
    this.updateBadge();
    this.addToPanel(notif);
  },

  updateBadge() {
    const badges = document.querySelectorAll('.nav-btn .badge');
    badges.forEach(b => {
      if (b.parentElement.innerHTML.includes('🔔')) {
        b.textContent = Math.min(this.count + 3, 99);
      }
    });
  },

  addToPanel(notif) {
    const panel = document.getElementById('notifPanel');
    if (!panel) return;
    const item = document.createElement('div');
    item.className = 'notif-item unread';
    const icons = { error: '🚨', warning: '⚠️', info: 'ℹ️', success: '✅' };
    const colors = { error: 'rgba(211,47,47,0.1)', warning: 'rgba(255,171,0,0.1)', info: 'rgba(2,136,209,0.1)', success: 'rgba(0,200,83,0.1)' };
    item.innerHTML = `
      <div class="notif-icon-wrap" style="background:${colors[notif.type]}">${icons[notif.type]}</div>
      <div class="notif-content">
        <h5>${notif.title}</h5>
        <p>${notif.msg}</p>
        <div class="notif-time">À l'instant</div>
      </div>
      <div class="notif-unread-dot"></div>
    `;
    const firstItem = panel.querySelector('.notif-item');
    if (firstItem) {
      panel.insertBefore(item, firstItem);
    } else {
      panel.appendChild(item);
    }
  }
};

window.NotificationsSystem = NotificationsSystem;
