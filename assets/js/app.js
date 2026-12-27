/**
 * FAKEGUARD RDC - APP.JS
 * Application principale - gestion globale
 */

// ============================================================
// CONFIG & CONSTANTES
// ============================================================
const APP_CONFIG = {
  name: 'FakeGuard RDC',
  version: '2.0.0',
  storageKey: 'fakeguard_rdc',
  sessionKey: 'fg_session',
  themeKey: 'fg_theme',
  dbKey: 'fg_database'
};

// ============================================================
// BASE DE DONNÉES LOCALE (IndexedDB + LocalStorage)
// ============================================================
class LocalDB {
  constructor() {
    this.key = APP_CONFIG.dbKey;
    this._init();
  }

  _init() {
    if (!localStorage.getItem(this.key)) {
      // Charger depuis database.json via fetch ou utiliser données par défaut
      this._loadDefaultData();
    }
  }

  _loadDefaultData() {
    const defaultData = {
      users: [
        {id:"USR001",name:"Admin Général",email:"admin@fakeguard.cd",password:"admin123",role:"admin",avatar:"AG",color:"#1a237e",status:"active",lastLogin:"",analyses:142,signalements:89},
        {id:"USR002",name:"Marie Mulamba",email:"marie@fakeguard.cd",password:"mod123",role:"moderateur",avatar:"MM",color:"#e53935",status:"active",lastLogin:"",analyses:98,signalements:56},
        {id:"USR003",name:"Jean-Paul Kabila",email:"jean@fakeguard.cd",password:"ana123",role:"analyste",avatar:"JK",color:"#00796b",status:"active",lastLogin:"",analyses:67,signalements:34},
        {id:"USR004",name:"Fatou Diallo",email:"fatou@fakeguard.cd",password:"vis123",role:"visiteur",avatar:"FD",color:"#7b1fa2",status:"inactive",lastLogin:"",analyses:12,signalements:5},
        {id:"USR005",name:"Pierre Tshisekedi",email:"pierre@fakeguard.cd",password:"mod456",role:"moderateur",avatar:"PT",color:"#ff6f00",status:"active",lastLogin:"",analyses:78,signalements:41}
      ],
      publications: [
        {id:"PUB001",titre:"Le gouvernement RDC distribue 500$ à chaque citoyen",auteur:"@InfoRDC_Official",reseau:"Twitter/X",contenu:"Selon des sources bien informées, le gouvernement congolais va distribuer 500 dollars américains à chaque citoyen dès demain matin.",date:"2026-01-14",risque:"critique",statut:"faux",source:"twitter.com",province:"Kinshasa",score:94,created:"2026-01-14"},
        {id:"PUB002",titre:"Médicament miracle guérit le paludisme en 24h",auteur:"Groupe WhatsApp Santé",reseau:"WhatsApp",contenu:"URGENT ! Un médicament révolutionnaire vient d'arriver à Kinshasa. Il guérit le paludisme, le VIH et le diabète en seulement 24 heures.",date:"2026-01-13",risque:"critique",statut:"faux",source:"whatsapp",province:"Kinshasa",score:97,created:"2026-01-13"},
        {id:"PUB003",titre:"Elections 2028 annulées par la Cour Constitutionnelle",auteur:"Page Facebook Congo Info",reseau:"Facebook",contenu:"BREAKING : La Cour Constitutionnelle vient d'annuler les élections présidentielles prévues en 2028.",date:"2026-01-12",risque:"élevé",statut:"suspect",source:"facebook.com",province:"Kinshasa",score:78,created:"2026-01-12"},
        {id:"PUB004",titre:"Découverte d'une nouvelle mine d'or au Katanga",auteur:"Radio Okapi",reseau:"Blog",contenu:"Les experts géologiques ont confirmé la découverte d'un important gisement minier dans la région du Katanga.",date:"2026-01-11",risque:"faible",statut:"fiable",source:"radiookapi.net",province:"Katanga",score:15,created:"2026-01-11"},
        {id:"PUB005",titre:"Virus informatique détruit tous les téléphones Samsung",auteur:"@TechAlertCongo",reseau:"TikTok",contenu:"ATTENTION ! Un dangereux virus circule sur les réseaux et détruit les téléphones Samsung.",date:"2026-01-10",risque:"élevé",statut:"manipulé",source:"tiktok.com",province:"Nord-Kivu",score:85,created:"2026-01-10"},
        {id:"PUB006",titre:"Le dollar américain supprimé en RDC, retour au Zaïre",auteur:"Économie Congo 24",reseau:"Facebook",contenu:"Selon notre source exclusive au Ministère des Finances, le gouvernement prépare en secret le retour de l'ancienne monnaie nationale.",date:"2026-01-09",risque:"critique",statut:"faux",source:"facebook.com",province:"Kinshasa",score:91,created:"2026-01-09"},
        {id:"PUB007",titre:"Ebola de retour à Goma, 50 morts non signalés",auteur:"Groupe WhatsApp Santé Nord",reseau:"WhatsApp",contenu:"Sources sûres confirment retour Ebola à Goma. 50 personnes déjà mortes. Gouvernement cache l'information.",date:"2026-01-08",risque:"critique",statut:"faux",source:"whatsapp",province:"Nord-Kivu",score:98,created:"2026-01-08"},
        {id:"PUB008",titre:"Inauguration du nouveau pont sur le fleuve Congo",auteur:"Présidence RDC",reseau:"Twitter/X",contenu:"Le Président a inauguré aujourd'hui le nouveau pont reliant Kinshasa à Brazzaville.",date:"2026-01-07",risque:"faible",statut:"fiable",source:"presidence.cd",province:"Kinshasa",score:8,created:"2026-01-07"}
      ],
      signalements: [
        {id:"SIG001",titre:"Rumeur coupure d'internet nationale",signalePar:"Anonyme",contact:"08500xxxx",reseau:"WhatsApp",province:"Kinshasa",description:"Un message viral dit que le gouvernement va couper internet pendant 30 jours.",statut:"en_cours",priorite:"urgent",dateSignalement:"2026-01-15",assigneA:"Marie Mulamba"},
        {id:"SIG002",titre:"Fausse liste des gagnants Loterie Nationale",signalePar:"Citoyen Mulumba K.",contact:"0815678901",reseau:"Facebook",province:"Lubumbashi",description:"Une liste circule sur Facebook prétendant être les gagnants de la Loterie Nationale.",statut:"verifie",priorite:"élevé",dateSignalement:"2026-01-14",assigneA:"Jean-Paul Kabila"},
        {id:"SIG003",titre:"Photos de violence fabriquées attribuées au Kasaï",signalePar:"Journaliste J. Mbala",contact:"0997654321",reseau:"Twitter/X",province:"Kasaï",description:"Des photos de violence provenant d'un autre pays sont partagées comme venant du Kasaï.",statut:"confirme_faux",priorite:"critique",dateSignalement:"2026-01-13",assigneA:"Admin Général"},
        {id:"SIG004",titre:"Recrutement frauduleux armée RDC",signalePar:"Inconnu",contact:"N/A",reseau:"TikTok",province:"Sud-Kivu",description:"Une vidéo TikTok annonce un faux recrutement dans l'armée congolaise.",statut:"archive",priorite:"moyen",dateSignalement:"2026-01-12",assigneA:"Marie Mulamba"},
        {id:"SIG005",titre:"Faux décret hausse du salaire minimum",signalePar:"Syndicaliste A. Lumbala",contact:"0810987654",reseau:"Facebook",province:"Kinshasa",description:"Un faux document officiel circule annonçant une hausse immédiate du salaire minimum.",statut:"en_cours",priorite:"élevé",dateSignalement:"2026-01-15",assigneA:"Pierre Tshisekedi"}
      ],
      archives: [],
      analyses_historique: []
    };
    localStorage.setItem(this.key, JSON.stringify(defaultData));
  }

  getData() {
    try {
      return JSON.parse(localStorage.getItem(this.key)) || {};
    } catch { return {}; }
  }

  saveData(data) {
    localStorage.setItem(this.key, JSON.stringify(data));
  }

  getCollection(name) {
    return this.getData()[name] || [];
  }

  saveCollection(name, data) {
    const db = this.getData();
    db[name] = data;
    this.saveData(db);
  }

  generateId(prefix) {
    return prefix + Date.now().toString().slice(-6);
  }
}

// ============================================================
// SESSION MANAGER
// ============================================================
class SessionManager {
  static getUser() {
    try {
      return JSON.parse(sessionStorage.getItem(APP_CONFIG.sessionKey));
    } catch { return null; }
  }

  static setUser(user) {
    sessionStorage.setItem(APP_CONFIG.sessionKey, JSON.stringify(user));
  }

  static clear() {
    sessionStorage.removeItem(APP_CONFIG.sessionKey);
  }

  static isLogged() {
    return !!this.getUser();
  }

  static requireAuth() {
    if (!this.isLogged()) {
      window.location.href = 'index.html';
      return false;
    }
    return true;
  }

  static hasRole(roles) {
    const user = this.getUser();
    if (!user) return false;
    return roles.includes(user.role);
  }
}

// ============================================================
// THEME MANAGER
// ============================================================
class ThemeManager {
  static get() {
    return localStorage.getItem(APP_CONFIG.themeKey) || 'light';
  }

  static set(theme) {
    localStorage.setItem(APP_CONFIG.themeKey, theme);
    document.documentElement.setAttribute('data-theme', theme);
    const btn = document.getElementById('themeToggle');
    if (btn) btn.innerHTML = theme === 'dark' ? '☀️' : '🌙';
  }

  static toggle() {
    const current = this.get();
    this.set(current === 'dark' ? 'light' : 'dark');
  }

  static init() {
    this.set(this.get());
  }
}

// ============================================================
// SIDEBAR MANAGER
// ============================================================
class SidebarManager {
  static init() {
    const toggle = document.getElementById('menuToggle');
    const overlay = document.getElementById('sidebarOverlay');
    const sidebar = document.getElementById('sidebar');

    if (toggle) toggle.addEventListener('click', () => this.toggle());
    if (overlay) overlay.addEventListener('click', () => this.close());

    // Active link
    const currentPage = window.location.pathname.split('/').pop() || 'index.html';
    document.querySelectorAll('.nav-item').forEach(item => {
      const href = item.getAttribute('href') || item.dataset.href;
      if (href && href === currentPage) {
        item.classList.add('active');
      }
    });
  }

  static toggle() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    if (sidebar) sidebar.classList.toggle('open');
    if (overlay) overlay.classList.toggle('active');
  }

  static close() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    if (sidebar) sidebar.classList.remove('open');
    if (overlay) overlay.classList.remove('active');
  }
}

// ============================================================
// UTILS
// ============================================================
const Utils = {
  formatDate(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('fr-FR', {day:'2-digit', month:'2-digit', year:'numeric'});
  },

  formatDateTime(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleString('fr-FR', {day:'2-digit', month:'2-digit', year:'numeric', hour:'2-digit', minute:'2-digit'});
  },

  timeAgo(dateStr) {
    if (!dateStr) return '';
    const now = new Date();
    const d = new Date(dateStr);
    const diff = Math.floor((now - d) / 1000);
    if (diff < 60) return `Il y a ${diff}s`;
    if (diff < 3600) return `Il y a ${Math.floor(diff/60)}min`;
    if (diff < 86400) return `Il y a ${Math.floor(diff/3600)}h`;
    return `Il y a ${Math.floor(diff/86400)}j`;
  },

  getRiskColor(risque) {
    const map = {critique:'var(--danger)',élevé:'var(--accent2)',moyen:'var(--warning)',faible:'var(--success)'};
    return map[risque] || 'var(--text-muted)';
  },

  getRiskBadge(risque) {
    const map = {
      critique: '<span class="badge badge-danger">🔴 Critique</span>',
      élevé: '<span class="badge badge-warning">🟠 Élevé</span>',
      moyen: '<span class="badge badge-info">🟡 Moyen</span>',
      faible: '<span class="badge badge-success">🟢 Faible</span>'
    };
    return map[risque] || `<span class="badge badge-dark">${risque}</span>`;
  },

  getStatusBadge(statut) {
    const map = {
      faux: '<span class="badge badge-danger">❌ Faux</span>',
      suspect: '<span class="badge badge-warning">⚠️ Suspect</span>',
      manipulé: '<span class="badge badge-purple">🔄 Manipulé</span>',
      fiable: '<span class="badge badge-success">✅ Fiable</span>',
      en_cours: '<span class="badge badge-info">🔍 En cours</span>',
      verifie: '<span class="badge badge-primary">✔️ Vérifié</span>',
      confirme_faux: '<span class="badge badge-danger">❌ Confirmé faux</span>',
      archive: '<span class="badge badge-dark">📁 Archivé</span>',
      urgent: '<span class="badge badge-danger">🚨 Urgent</span>',
      élevé: '<span class="badge badge-warning">⚠️ Élevé</span>',
      moyen: '<span class="badge badge-info">📋 Moyen</span>',
      critique: '<span class="badge badge-danger">🔴 Critique</span>'
    };
    return map[statut] || `<span class="badge badge-dark">${statut}</span>`;
  },

  getNetworkIcon(reseau) {
    const map = {
      'Facebook': '🔵', 'Twitter/X': '🐦', 'WhatsApp': '💚',
      'TikTok': '🎵', 'YouTube': '🔴', 'Blog': '📝', 'Blog/Web': '📝',
      'Instagram': '📸', 'Telegram': '✈️'
    };
    return map[reseau] || '🌐';
  },

  sanitize(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
  },

  debounce(fn, delay) {
    let t;
    return function(...args) {
      clearTimeout(t);
      t = setTimeout(() => fn.apply(this, args), delay);
    };
  },

  formatNumber(n) {
    return new Intl.NumberFormat('fr-FR').format(n);
  },

  generateId(prefix = 'ID') {
    return prefix + Date.now().toString().slice(-6) + Math.random().toString(36).slice(-3).toUpperCase();
  },

  today() {
    return new Date().toISOString().split('T')[0];
  },

  now() {
    return new Date().toISOString().slice(0,16).replace('T',' ');
  }
};

// ============================================================
// NAVIGATION HELPER
// ============================================================
function buildSidebar(activePage) {
  const user = SessionManager.getUser();
  const navItems = [
    {href:'dashboard.html', icon:'📊', label:'Dashboard', badge:''},
    {href:'analyse.html', icon:'🔍', label:'Analyser', badge:''},
    {href:'publications.html', icon:'📰', label:'Publications', badge: db ? db.getCollection('publications').length : ''},
    {href:'signalements.html', icon:'📢', label:'Signalements', badge:''},
    {href:'statistiques.html', icon:'📈', label:'Statistiques', badge:''},
    {href:'rapports.html', icon:'📋', label:'Rapports', badge:''},
    {href:'utilisateurs.html', icon:'👥', label:'Utilisateurs', badge:'', roles:['admin']},
    {href:'archives.html', icon:'📁', label:'Archives', badge:''},
    {href:'profil.html', icon:'👤', label:'Mon Profil', badge:''},
    {href:'parametres.html', icon:'⚙️', label:'Paramètres', badge:'', roles:['admin','moderateur']}
  ];

  const navHTML = navItems
    .filter(item => !item.roles || (user && item.roles.includes(user.role)))
    .map(item => `
      <a href="${item.href}" class="nav-item ${activePage === item.href ? 'active' : ''}">
        <span class="nav-icon">${item.icon}</span>
        <span>${item.label}</span>
        ${item.badge ? `<span class="nav-badge">${item.badge}</span>` : ''}
      </a>
    `).join('');

  const userName = user ? user.name : 'Utilisateur';
  const userInitials = user ? user.avatar || userName.split(' ').map(n=>n[0]).join('').slice(0,2) : 'U';
  const userRole = user ? user.role : '';

  return `
    <div class="sidebar-logo">
      <div class="logo-icon">🛡️</div>
      <div class="logo-text">
        <h2>FakeGuard</h2>
        <span>RDC Platform v2.0</span>
      </div>
    </div>
    <div class="sidebar-nav">
      <div class="sidebar-section">Navigation</div>
      ${navHTML}
    </div>
    <div class="sidebar-footer">
      <div class="sidebar-user" onclick="window.location.href='profil.html'">
        <div class="user-avatar" style="background: linear-gradient(135deg, var(--secondary), var(--primary))">${userInitials}</div>
        <div class="user-info">
          <h4>${userName}</h4>
          <span>${userRole}</span>
        </div>
      </div>
    </div>
  `;
}

function buildNavbar(title, activePage) {
  const user = SessionManager.getUser();
  const initials = user ? (user.avatar || user.name.split(' ').map(n=>n[0]).join('').slice(0,2)) : 'U';
  return `
    <div class="navbar-left">
      <button class="menu-toggle" id="menuToggle" onclick="SidebarManager.toggle()">☰</button>
      <span class="navbar-title">${title}</span>
    </div>
    <div class="navbar-search">
      <span class="search-icon">🔍</span>
      <input type="text" placeholder="Rechercher..." id="globalSearch" onkeyup="globalSearchHandler(this.value)">
    </div>
    <div class="navbar-right">
      <button class="nav-btn" id="themeToggle" onclick="ThemeManager.toggle()" data-tooltip="Changer le thème">🌙</button>
      <button class="nav-btn" onclick="toggleNotifPanel()" data-tooltip="Notifications">
        🔔<span class="badge">3</span>
      </button>
      <button class="nav-btn" data-tooltip="Aide">❓</button>
      <div class="user-dropdown" onclick="window.location.href='profil.html'">
        <div class="av">${initials}</div>
        <span>${user ? user.name.split(' ')[0] : 'User'}</span>
        <span>▾</span>
      </div>
    </div>
  `;
}

// ============================================================
// PANEL NOTIFICATIONS
// ============================================================
function toggleNotifPanel() {
  const panel = document.getElementById('notifPanel');
  if (panel) panel.classList.toggle('open');
}

function buildNotifPanel() {
  return `
    <div id="notifPanel" class="notif-panel">
      <div class="notif-panel-header">
        <h3>🔔 Notifications</h3>
        <button onclick="toggleNotifPanel()" class="modal-close">✕</button>
      </div>
      <div class="notif-item unread">
        <div class="notif-icon-wrap" style="background:rgba(211,47,47,0.1)">🚨</div>
        <div class="notif-content">
          <h5>Nouvelle fake news critique</h5>
          <p>Publication Ebola à Goma détectée - Score 98%</p>
          <div class="notif-time">Il y a 5 minutes</div>
        </div>
        <div class="notif-unread-dot"></div>
      </div>
      <div class="notif-item unread">
        <div class="notif-icon-wrap" style="background:rgba(255,171,0,0.1)">⚠️</div>
        <div class="notif-content">
          <h5>Signalement urgent reçu</h5>
          <p>Rumeur coupure internet - Kinshasa</p>
          <div class="notif-time">Il y a 12 minutes</div>
        </div>
        <div class="notif-unread-dot"></div>
      </div>
      <div class="notif-item unread">
        <div class="notif-icon-wrap" style="background:rgba(26,35,126,0.1)">📊</div>
        <div class="notif-content">
          <h5>Rapport mensuel disponible</h5>
          <p>Rapport Janvier 2026 prêt à télécharger</p>
          <div class="notif-time">Il y a 2 heures</div>
        </div>
        <div class="notif-unread-dot"></div>
      </div>
      <div class="notif-item">
        <div class="notif-icon-wrap" style="background:rgba(0,200,83,0.1)">✅</div>
        <div class="notif-content">
          <h5>Analyse terminée</h5>
          <p>Publication Facebook classée Faux (94%)</p>
          <div class="notif-time">Il y a 25 minutes</div>
        </div>
      </div>
      <div class="notif-item">
        <div class="notif-icon-wrap" style="background:rgba(0,188,212,0.1)">👤</div>
        <div class="notif-content">
          <h5>Connexion détectée</h5>
          <p>Nouvel accès depuis Kinshasa</p>
          <div class="notif-time">Il y a 45 minutes</div>
        </div>
      </div>
    </div>
  `;
}

// ============================================================
// TOAST NOTIFICATIONS
// ============================================================
const Toast = {
  container: null,

  init() {
    if (!document.getElementById('toastContainer')) {
      this.container = document.createElement('div');
      this.container.id = 'toastContainer';
      this.container.className = 'toast-container';
      document.body.appendChild(this.container);
    } else {
      this.container = document.getElementById('toastContainer');
    }
  },

  show(type, title, message, duration = 4000) {
    if (!this.container) this.init();
    const icons = {success:'✅', error:'❌', warning:'⚠️', info:'ℹ️'};
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
      <span class="toast-icon">${icons[type] || '📢'}</span>
      <div class="toast-content">
        <h4>${title}</h4>
        ${message ? `<p>${message}</p>` : ''}
      </div>
      <button class="toast-close" onclick="this.parentElement.remove()">✕</button>
    `;
    this.container.appendChild(toast);
    setTimeout(() => {
      toast.classList.add('removing');
      setTimeout(() => toast.remove(), 300);
    }, duration);
  },

  success(title, msg) { this.show('success', title, msg); },
  error(title, msg) { this.show('error', title, msg); },
  warning(title, msg) { this.show('warning', title, msg); },
  info(title, msg) { this.show('info', title, msg); }
};

// ============================================================
// MODAL MANAGER
// ============================================================
const Modal = {
  open(id) {
    const modal = document.getElementById(id);
    if (modal) {
      modal.classList.add('active');
      document.body.style.overflow = 'hidden';
    }
  },
  close(id) {
    const modal = document.getElementById(id);
    if (modal) {
      modal.classList.remove('active');
      document.body.style.overflow = '';
    }
  },
  closeAll() {
    document.querySelectorAll('.modal-overlay.active').forEach(m => {
      m.classList.remove('active');
    });
    document.body.style.overflow = '';
  }
};

// Fermer modal en cliquant overlay
document.addEventListener('click', e => {
  if (e.target.classList.contains('modal-overlay')) {
    Modal.closeAll();
  }
});

// ============================================================
// LOADING
// ============================================================
const Loader = {
  show(msg = 'Chargement...') {
    let overlay = document.getElementById('loadingOverlay');
    if (!overlay) {
      overlay = document.createElement('div');
      overlay.id = 'loadingOverlay';
      overlay.className = 'loading-overlay';
      overlay.innerHTML = `<div class="loading-box"><div class="spinner"></div><p>${msg}</p></div>`;
      document.body.appendChild(overlay);
    }
    overlay.classList.add('active');
  },
  hide() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) overlay.classList.remove('active');
  }
};

// ============================================================
// PAGINATION
// ============================================================
class Pagination {
  constructor(items, perPage = 10) {
    this.items = items;
    this.perPage = perPage;
    this.currentPage = 1;
    this.totalPages = Math.ceil(items.length / perPage);
  }

  getPage(page) {
    this.currentPage = Math.min(Math.max(1, page), this.totalPages);
    const start = (this.currentPage - 1) * this.perPage;
    return this.items.slice(start, start + this.perPage);
  }

  renderControls(onPageChange) {
    if (this.totalPages <= 1) return '';
    const pages = [];
    pages.push(`<button class="page-btn" ${this.currentPage===1?'disabled':''} onclick="(${onPageChange})(${this.currentPage-1})">‹</button>`);
    for (let i = 1; i <= this.totalPages; i++) {
      if (i === 1 || i === this.totalPages || Math.abs(i - this.currentPage) <= 2) {
        pages.push(`<button class="page-btn ${i===this.currentPage?'active':''}" onclick="(${onPageChange})(${i})">${i}</button>`);
      } else if (Math.abs(i - this.currentPage) === 3) {
        pages.push('<span style="padding:0 4px;color:var(--text-muted)">...</span>');
      }
    }
    pages.push(`<button class="page-btn" ${this.currentPage===this.totalPages?'disabled':''} onclick="(${onPageChange})(${this.currentPage+1})">›</button>`);
    return `<div class="pagination">${pages.join('')}</div>`;
  }
}

// ============================================================
// GLOBAL SEARCH
// ============================================================
function globalSearchHandler(query) {
  if (!query || query.length < 2) return;
  // Override in pages for specific search
}

// ============================================================
// DÉCONNEXION
// ============================================================
function logout() {
  SessionManager.clear();
  Toast.success('Déconnexion', 'Vous avez été déconnecté avec succès.');
  setTimeout(() => window.location.href = 'index.html', 800);
}

// ============================================================
// INITIALISATION GLOBALE
// ============================================================
const db = new LocalDB();

document.addEventListener('DOMContentLoaded', () => {
  ThemeManager.init();
  Toast.init();
  SidebarManager.init();

  // Appliquer le thème au bouton
  const themeBtn = document.getElementById('themeToggle');
  if (themeBtn) {
    themeBtn.innerHTML = ThemeManager.get() === 'dark' ? '☀️' : '🌙';
  }

  // Animation des éléments
  document.querySelectorAll('.fade-in').forEach((el, i) => {
    el.style.animationDelay = `${i * 0.1}s`;
  });

  // Animations des compteurs
  animateCounters();
});

// ============================================================
// ANIMATION COMPTEURS
// ============================================================
function animateCounters() {
  document.querySelectorAll('[data-count]').forEach(el => {
    const target = parseInt(el.dataset.count);
    if (isNaN(target)) return;
    let current = 0;
    const step = Math.ceil(target / 50);
    const timer = setInterval(() => {
      current = Math.min(current + step, target);
      el.textContent = Utils.formatNumber(current);
      if (current >= target) clearInterval(timer);
    }, 30);
  });
}

// ============================================================
// CONFIRMATIONS
// ============================================================
function confirmAction(message, onConfirm) {
  const overlay = document.createElement('div');
  overlay.className = 'modal-overlay active';
  overlay.innerHTML = `
    <div class="modal" style="max-width:420px">
      <div class="modal-header">
        <h3>⚠️ Confirmation requise</h3>
        <button class="modal-close" onclick="this.closest('.modal-overlay').remove()">✕</button>
      </div>
      <div class="modal-body">
        <p style="font-size:14px;color:var(--text-dark);line-height:1.6">${message}</p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-secondary" onclick="this.closest('.modal-overlay').remove()">Annuler</button>
        <button class="btn btn-danger" id="confirmBtn">Confirmer</button>
      </div>
    </div>
  `;
  document.body.appendChild(overlay);
  overlay.querySelector('#confirmBtn').addEventListener('click', () => {
    onConfirm();
    overlay.remove();
  });
}

// Export global
window.db = db;
window.Utils = Utils;
window.SessionManager = SessionManager;
window.ThemeManager = ThemeManager;
window.SidebarManager = SidebarManager;
window.Toast = Toast;
window.Modal = Modal;
window.Loader = Loader;
window.Pagination = Pagination;
window.buildSidebar = buildSidebar;
window.buildNavbar = buildNavbar;
window.buildNotifPanel = buildNotifPanel;
window.toggleNotifPanel = toggleNotifPanel;
window.logout = logout;
window.confirmAction = confirmAction;
window.animateCounters = animateCounters;
