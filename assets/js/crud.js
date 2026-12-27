/**
 * FAKEGUARD RDC - CRUD.JS
 * Opérations CRUD pour publications et signalements
 */

// ============================================================
// CRUD PUBLICATIONS
// ============================================================
const PublicationsManager = {
  collection: 'publications',

  getAll() {
    return db.getCollection(this.collection);
  },

  getById(id) {
    return this.getAll().find(p => p.id === id);
  },

  add(data) {
    const pubs = this.getAll();
    const newPub = {
      id: Utils.generateId('PUB'),
      created: Utils.now(),
      ...data
    };
    pubs.unshift(newPub);
    db.saveCollection(this.collection, pubs);
    Toast.success('Publication ajoutée', `"${newPub.titre}" a été ajoutée avec succès.`);
    return newPub;
  },

  update(id, data) {
    const pubs = this.getAll();
    const idx = pubs.findIndex(p => p.id === id);
    if (idx === -1) { Toast.error('Erreur', 'Publication introuvable.'); return null; }
    pubs[idx] = { ...pubs[idx], ...data, updatedAt: Utils.now() };
    db.saveCollection(this.collection, pubs);
    Toast.success('Publication mise à jour', 'Les modifications ont été sauvegardées.');
    return pubs[idx];
  },

  delete(id) {
    const pubs = this.getAll();
    const idx = pubs.findIndex(p => p.id === id);
    if (idx === -1) { Toast.error('Erreur', 'Publication introuvable.'); return; }
    const name = pubs[idx].titre;
    pubs.splice(idx, 1);
    db.saveCollection(this.collection, pubs);
    Toast.success('Supprimé', `"${name}" a été supprimée.`);
  },

  archive(id) {
    const pub = this.getById(id);
    if (!pub) return;
    const archives = db.getCollection('archives');
    archives.unshift({ ...pub, archivedAt: Utils.now(), type: 'publication' });
    db.saveCollection('archives', archives);
    this.delete(id);
    Toast.success('Archivé', 'Publication archivée avec succès.');
  },

  search(query, filters = {}) {
    let results = this.getAll();
    if (query) {
      const q = query.toLowerCase();
      results = results.filter(p =>
        (p.titre && p.titre.toLowerCase().includes(q)) ||
        (p.auteur && p.auteur.toLowerCase().includes(q)) ||
        (p.contenu && p.contenu.toLowerCase().includes(q)) ||
        (p.source && p.source.toLowerCase().includes(q)) ||
        (p.province && p.province.toLowerCase().includes(q))
      );
    }
    if (filters.reseau && filters.reseau !== 'tous') {
      results = results.filter(p => p.reseau === filters.reseau);
    }
    if (filters.statut && filters.statut !== 'tous') {
      results = results.filter(p => p.statut === filters.statut);
    }
    if (filters.risque && filters.risque !== 'tous') {
      results = results.filter(p => p.risque === filters.risque);
    }
    if (filters.province && filters.province !== 'toutes') {
      results = results.filter(p => p.province === filters.province);
    }
    if (filters.dateFrom) {
      results = results.filter(p => p.date >= filters.dateFrom);
    }
    if (filters.dateTo) {
      results = results.filter(p => p.date <= filters.dateTo);
    }
    return results;
  }
};

// ============================================================
// CRUD SIGNALEMENTS
// ============================================================
const SignalementsManager = {
  collection: 'signalements',

  getAll() {
    return db.getCollection(this.collection);
  },

  getById(id) {
    return this.getAll().find(s => s.id === id);
  },

  add(data) {
    const sigs = this.getAll();
    const newSig = {
      id: Utils.generateId('SIG'),
      dateSignalement: Utils.today(),
      statut: 'en_cours',
      created: Utils.now(),
      ...data
    };
    sigs.unshift(newSig);
    db.saveCollection(this.collection, sigs);
    Toast.success('Signalement ajouté', 'Votre signalement a été enregistré.');
    return newSig;
  },

  update(id, data) {
    const sigs = this.getAll();
    const idx = sigs.findIndex(s => s.id === id);
    if (idx === -1) { Toast.error('Erreur', 'Signalement introuvable.'); return null; }
    sigs[idx] = { ...sigs[idx], ...data, updatedAt: Utils.now() };
    db.saveCollection(this.collection, sigs);
    Toast.success('Signalement mis à jour', 'Les modifications ont été sauvegardées.');
    return sigs[idx];
  },

  delete(id) {
    const sigs = this.getAll();
    const idx = sigs.findIndex(s => s.id === id);
    if (idx === -1) return;
    sigs.splice(idx, 1);
    db.saveCollection(this.collection, sigs);
    Toast.success('Supprimé', 'Signalement supprimé.');
  },

  archive(id) {
    const sig = this.getById(id);
    if (!sig) return;
    const archives = db.getCollection('archives');
    archives.unshift({ ...sig, archivedAt: Utils.now(), type: 'signalement' });
    db.saveCollection('archives', archives);
    this.update(id, { statut: 'archive' });
    Toast.success('Archivé', 'Signalement archivé avec succès.');
  },

  search(query, filters = {}) {
    let results = this.getAll();
    if (query) {
      const q = query.toLowerCase();
      results = results.filter(s =>
        (s.titre && s.titre.toLowerCase().includes(q)) ||
        (s.signalePar && s.signalePar.toLowerCase().includes(q)) ||
        (s.description && s.description.toLowerCase().includes(q)) ||
        (s.province && s.province.toLowerCase().includes(q))
      );
    }
    if (filters.statut && filters.statut !== 'tous') {
      results = results.filter(s => s.statut === filters.statut);
    }
    if (filters.priorite && filters.priorite !== 'toutes') {
      results = results.filter(s => s.priorite === filters.priorite);
    }
    if (filters.reseau && filters.reseau !== 'tous') {
      results = results.filter(s => s.reseau === filters.reseau);
    }
    return results;
  }
};

// ============================================================
// CRUD UTILISATEURS
// ============================================================
const UsersManager = {
  collection: 'users',

  getAll() {
    return db.getCollection(this.collection);
  },

  getById(id) {
    return this.getAll().find(u => u.id === id);
  },

  getByEmail(email) {
    return this.getAll().find(u => u.email === email);
  },

  add(data) {
    const users = this.getAll();
    if (users.find(u => u.email === data.email)) {
      Toast.error('Email existant', 'Un utilisateur avec cet email existe déjà.');
      return null;
    }
    const newUser = {
      id: Utils.generateId('USR'),
      created: Utils.now(),
      status: 'active',
      analyses: 0,
      signalements: 0,
      ...data
    };
    users.push(newUser);
    db.saveCollection(this.collection, users);
    Toast.success('Utilisateur créé', `${newUser.name} a été ajouté.`);
    return newUser;
  },

  update(id, data) {
    const users = this.getAll();
    const idx = users.findIndex(u => u.id === id);
    if (idx === -1) return null;
    users[idx] = { ...users[idx], ...data };
    db.saveCollection(this.collection, users);
    Toast.success('Utilisateur mis à jour', 'Les modifications ont été sauvegardées.');
    return users[idx];
  },

  delete(id) {
    const users = this.getAll();
    const idx = users.findIndex(u => u.id === id);
    if (idx === -1) return;
    users.splice(idx, 1);
    db.saveCollection(this.collection, users);
    Toast.success('Supprimé', 'Utilisateur supprimé.');
  },

  toggleStatus(id) {
    const user = this.getById(id);
    if (!user) return;
    const newStatus = user.status === 'active' ? 'inactive' : 'active';
    this.update(id, { status: newStatus });
    Toast.info('Statut changé', `Utilisateur ${newStatus === 'active' ? 'activé' : 'désactivé'}.`);
  },

  authenticate(email, password) {
    const user = this.getAll().find(u => u.email === email && u.password === password);
    if (user) {
      this.update(user.id, { lastLogin: Utils.now() });
      return user;
    }
    return null;
  }
};

// ============================================================
// FORM BUILDERS - Publications
// ============================================================
function buildPublicationForm(pub = null) {
  const isEdit = pub !== null;
  const provinces = ['Kinshasa','Kongo-Central','Kwango','Nord-Kivu','Sud-Kivu','Katanga','Kasaï','Équateur','Maniema','Tanganyika','Haut-Katanga','Lualaba','Ituri','Tshopo','Bas-Uélé','Haut-Uélé','Nord-Ubangi','Sud-Ubangi','Mongala','Tshuapa','Mai-Ndombe','Kwilu','Sankuru','Kasaï-Central','Kasaï-Oriental','Lomami'];
  const reseaux = ['Facebook','Twitter/X','WhatsApp','TikTok','YouTube','Blog/Web','Instagram','Telegram'];
  const risques = ['critique','élevé','moyen','faible'];
  const statuts = ['faux','suspect','manipulé','fiable','en_cours'];

  return `
    <form id="pubForm" onsubmit="submitPublicationForm(event, ${isEdit ? `'${pub.id}'` : 'null'})">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Titre <span>*</span></label>
          <input type="text" class="form-control" name="titre" required placeholder="Titre de la publication" value="${pub ? Utils.sanitize(pub.titre) : ''}">
        </div>
        <div class="form-group">
          <label class="form-label">Auteur <span>*</span></label>
          <input type="text" class="form-control" name="auteur" required placeholder="Nom ou compte" value="${pub ? Utils.sanitize(pub.auteur) : ''}">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Réseau Social <span>*</span></label>
          <select class="form-control" name="reseau" required>
            <option value="">-- Choisir --</option>
            ${reseaux.map(r => `<option value="${r}" ${pub && pub.reseau===r?'selected':''}>${r}</option>`).join('')}
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Province <span>*</span></label>
          <select class="form-control" name="province" required>
            <option value="">-- Choisir --</option>
            ${provinces.map(p => `<option value="${p}" ${pub && pub.province===p?'selected':''}>${p}</option>`).join('')}
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Contenu <span>*</span></label>
        <textarea class="form-control" name="contenu" rows="4" required placeholder="Collez le contenu de la publication ici...">${pub ? Utils.sanitize(pub.contenu) : ''}</textarea>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Source / URL</label>
          <input type="text" class="form-control" name="source" placeholder="URL ou nom de la source" value="${pub ? Utils.sanitize(pub.source||'') : ''}">
        </div>
        <div class="form-group">
          <label class="form-label">Date <span>*</span></label>
          <input type="date" class="form-control" name="date" required value="${pub ? pub.date : Utils.today()}">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Niveau de Risque <span>*</span></label>
          <select class="form-control" name="risque" required>
            <option value="">-- Choisir --</option>
            ${risques.map(r => `<option value="${r}" ${pub && pub.risque===r?'selected':''}>${r}</option>`).join('')}
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Statut <span>*</span></label>
          <select class="form-control" name="statut" required>
            <option value="">-- Choisir --</option>
            ${statuts.map(s => `<option value="${s}" ${pub && pub.statut===s?'selected':''}>${s}</option>`).join('')}
          </select>
        </div>
      </div>
      <div class="modal-footer" style="padding:16px 0 0">
        <button type="button" class="btn btn-outline-secondary" onclick="Modal.closeAll()">Annuler</button>
        <button type="submit" class="btn btn-primary">${isEdit ? '✏️ Modifier' : '➕ Ajouter'}</button>
      </div>
    </form>
  `;
}

function submitPublicationForm(e, editId) {
  e.preventDefault();
  const form = e.target;
  const data = Object.fromEntries(new FormData(form).entries());

  if (editId) {
    PublicationsManager.update(editId, data);
  } else {
    const user = SessionManager.getUser();
    data.analysePar = user ? user.name : 'Anonyme';
    data.score = Math.floor(Math.random() * 40) + 60;
    PublicationsManager.add(data);
  }

  Modal.closeAll();
  if (typeof loadPublications === 'function') loadPublications();
}

// ============================================================
// FORM BUILDERS - Signalements
// ============================================================
function buildSignalementForm(sig = null) {
  const isEdit = sig !== null;
  const provinces = ['Kinshasa','Kongo-Central','Nord-Kivu','Sud-Kivu','Katanga','Kasaï','Équateur','Maniema','Ituri','Tanganyika','Haut-Katanga','Lualaba','Tshopo','Bas-Uélé','Haut-Uélé','Nord-Ubangi','Sud-Ubangi','Kwango','Kwilu','Lomami','Sankuru','Kasaï-Central','Kasaï-Oriental','Mai-Ndombe','Tshuapa','Mongala'];
  const reseaux = ['Facebook','Twitter/X','WhatsApp','TikTok','YouTube','Blog/Web','Inconnu'];
  const priorites = ['critique','urgent','élevé','moyen','faible'];

  return `
    <form id="sigForm" onsubmit="submitSignalementForm(event, ${isEdit ? `'${sig.id}'` : 'null'})">
      <div class="form-group">
        <label class="form-label">Titre du signalement <span>*</span></label>
        <input type="text" class="form-control" name="titre" required placeholder="Titre bref du signalement" value="${sig ? Utils.sanitize(sig.titre) : ''}">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Signalé par <span>*</span></label>
          <input type="text" class="form-control" name="signalePar" required placeholder="Nom ou anonyme" value="${sig ? Utils.sanitize(sig.signalePar) : ''}">
        </div>
        <div class="form-group">
          <label class="form-label">Contact</label>
          <input type="text" class="form-control" name="contact" placeholder="Téléphone ou email" value="${sig ? Utils.sanitize(sig.contact||'') : ''}">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Réseau Social <span>*</span></label>
          <select class="form-control" name="reseau" required>
            <option value="">-- Choisir --</option>
            ${reseaux.map(r => `<option value="${r}" ${sig && sig.reseau===r?'selected':''}>${r}</option>`).join('')}
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Province <span>*</span></label>
          <select class="form-control" name="province" required>
            <option value="">-- Choisir --</option>
            ${provinces.map(p => `<option value="${p}" ${sig && sig.province===p?'selected':''}>${p}</option>`).join('')}
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Description <span>*</span></label>
        <textarea class="form-control" name="description" rows="4" required placeholder="Décrivez la fausse information signalée...">${sig ? Utils.sanitize(sig.description) : ''}</textarea>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Priorité <span>*</span></label>
          <select class="form-control" name="priorite" required>
            <option value="">-- Choisir --</option>
            ${priorites.map(p => `<option value="${p}" ${sig && sig.priorite===p?'selected':''}>${p}</option>`).join('')}
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Date</label>
          <input type="date" class="form-control" name="dateSignalement" value="${sig ? sig.dateSignalement : Utils.today()}">
        </div>
      </div>
      <div class="modal-footer" style="padding:16px 0 0">
        <button type="button" class="btn btn-outline-secondary" onclick="Modal.closeAll()">Annuler</button>
        <button type="submit" class="btn btn-primary">${isEdit ? '✏️ Modifier' : '📢 Signaler'}</button>
      </div>
    </form>
  `;
}

function submitSignalementForm(e, editId) {
  e.preventDefault();
  const form = e.target;
  const data = Object.fromEntries(new FormData(form).entries());

  if (editId) {
    SignalementsManager.update(editId, data);
  } else {
    const user = SessionManager.getUser();
    data.assigneA = user ? user.name : 'Non assigné';
    SignalementsManager.add(data);
  }

  Modal.closeAll();
  if (typeof loadSignalements === 'function') loadSignalements();
}

// ============================================================
// FORM BUILDERS - Utilisateurs
// ============================================================
function buildUserForm(user = null) {
  const isEdit = user !== null;
  const roles = ['admin','moderateur','analyste','visiteur'];

  return `
    <form id="userForm" onsubmit="submitUserForm(event, ${isEdit ? `'${user.id}'` : 'null'})">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Nom complet <span>*</span></label>
          <input type="text" class="form-control" name="name" required placeholder="Prénom Nom" value="${user ? Utils.sanitize(user.name) : ''}">
        </div>
        <div class="form-group">
          <label class="form-label">Email <span>*</span></label>
          <input type="email" class="form-control" name="email" required placeholder="email@fakeguard.cd" value="${user ? Utils.sanitize(user.email) : ''}">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Mot de passe ${isEdit ? '' : '<span>*</span>'}</label>
          <input type="password" class="form-control" name="password" ${isEdit ? '' : 'required'} placeholder="${isEdit ? 'Laisser vide pour ne pas changer' : 'Mot de passe'}">
        </div>
        <div class="form-group">
          <label class="form-label">Rôle <span>*</span></label>
          <select class="form-control" name="role" required>
            ${roles.map(r => `<option value="${r}" ${user && user.role===r?'selected':''}>${r.charAt(0).toUpperCase()+r.slice(1)}</option>`).join('')}
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Initiales (avatar)</label>
          <input type="text" class="form-control" name="avatar" maxlength="2" placeholder="Ex: AG" value="${user ? user.avatar : ''}">
        </div>
        <div class="form-group">
          <label class="form-label">Statut</label>
          <select class="form-control" name="status">
            <option value="active" ${!user||user.status==='active'?'selected':''}>Actif</option>
            <option value="inactive" ${user&&user.status==='inactive'?'selected':''}>Inactif</option>
          </select>
        </div>
      </div>
      <div class="modal-footer" style="padding:16px 0 0">
        <button type="button" class="btn btn-outline-secondary" onclick="Modal.closeAll()">Annuler</button>
        <button type="submit" class="btn btn-primary">${isEdit ? '✏️ Modifier' : '➕ Créer'}</button>
      </div>
    </form>
  `;
}

function submitUserForm(e, editId) {
  e.preventDefault();
  const form = e.target;
  const data = Object.fromEntries(new FormData(form).entries());
  if (!data.avatar) data.avatar = data.name.split(' ').map(n=>n[0]).join('').slice(0,2).toUpperCase();

  if (editId) {
    if (!data.password) delete data.password;
    UsersManager.update(editId, data);
  } else {
    UsersManager.add(data);
  }

  Modal.closeAll();
  if (typeof loadUsers === 'function') loadUsers();
}

// ============================================================
// UPLOAD FILES
// ============================================================
const FileUploader = {
  init(zoneId, previewId, accept = '*') {
    const zone = document.getElementById(zoneId);
    if (!zone) return;

    zone.addEventListener('dragover', e => {
      e.preventDefault();
      zone.classList.add('drag-over');
    });
    zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
    zone.addEventListener('drop', e => {
      e.preventDefault();
      zone.classList.remove('drag-over');
      const files = e.dataTransfer.files;
      if (files.length) this.handleFile(files[0], previewId);
    });
    zone.addEventListener('click', () => {
      const input = document.createElement('input');
      input.type = 'file';
      input.accept = accept;
      input.onchange = e => {
        if (e.target.files[0]) this.handleFile(e.target.files[0], previewId);
      };
      input.click();
    });
  },

  handleFile(file, previewId) {
    const preview = document.getElementById(previewId);
    if (!preview) return;

    const isImage = file.type.startsWith('image/');
    const icons = {
      'application/pdf': '📄',
      'application/msword': '📝',
      'application/vnd.openxmlformats-officedocument.wordprocessingml.document': '📝',
      'application/vnd.ms-excel': '📊',
      'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet': '📊',
      'image/png': '🖼️', 'image/jpeg': '🖼️', 'image/gif': '🖼️', 'image/webp': '🖼️'
    };
    const icon = icons[file.type] || '📎';
    const size = (file.size / 1024).toFixed(1) + ' KB';

    let imgPreview = '';
    if (isImage) {
      const url = URL.createObjectURL(file);
      imgPreview = `<img src="${url}" style="width:100%;max-height:200px;object-fit:cover;border-radius:8px;margin-bottom:10px">`;
    }

    preview.innerHTML = `
      ${imgPreview}
      <div class="file-preview">
        <span class="file-icon">${icon}</span>
        <div class="file-info">
          <h5>${file.name}</h5>
          <span>${size} • ${file.type || 'Type inconnu'}</span>
        </div>
        <button class="file-remove" onclick="document.getElementById('${previewId}').innerHTML=''">🗑️</button>
      </div>
    `;
    Toast.success('Fichier importé', `${file.name} (${size}) importé avec succès.`);
  }
};

// Export global
window.PublicationsManager = PublicationsManager;
window.SignalementsManager = SignalementsManager;
window.UsersManager = UsersManager;
window.FileUploader = FileUploader;
window.buildPublicationForm = buildPublicationForm;
window.buildSignalementForm = buildSignalementForm;
window.buildUserForm = buildUserForm;
window.submitPublicationForm = submitPublicationForm;
window.submitSignalementForm = submitSignalementForm;
window.submitUserForm = submitUserForm;
