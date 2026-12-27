/**
 * FakeChecker RDC - JavaScript Principal
 */

document.addEventListener('DOMContentLoaded', function () {

    // =====================================================
    // BACK TO TOP
    // =====================================================
    const backToTop = document.getElementById('backToTop');
    if (backToTop) {
        window.addEventListener('scroll', () => {
            backToTop.classList.toggle('visible', window.scrollY > 300);
        });
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // =====================================================
    // AUTO-DISMISS ALERTS
    // =====================================================
    const alerts = document.querySelectorAll('.alert-flash');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 5000);
    });

    // =====================================================
    // NAVBAR SCROLL EFFECT
    // =====================================================
    const navbar = document.getElementById('mainNav');
    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });
    }

    // =====================================================
    // FILTRES ACTIFS
    // =====================================================
    const filterBtns = document.querySelectorAll('.filter-btn[data-filter]');
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const group = this.dataset.group || 'default';
            document.querySelectorAll(`.filter-btn[data-group="${group}"]`).forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // =====================================================
    // VOTE WIDGET
    // =====================================================
    const voteBtns = document.querySelectorAll('.vote-btn[data-vote]');
    voteBtns.forEach(btn => {
        btn.addEventListener('click', async function () {
            const infoId  = this.dataset.infoId;
            const voteVal = this.dataset.vote;

            try {
                const response = await fetch(`${SITE_URL}/api/vote.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: JSON.stringify({ information_id: infoId, vote: voteVal })
                });
                const data = await response.json();

                if (data.success) {
                    // Mettre à jour les barres de vote
                    updateVoteBars(data.stats);
                    voteBtns.forEach(b => b.classList.remove('selected'));
                    this.classList.add('selected');
                    showToast(data.message, 'success');
                } else {
                    showToast(data.message, 'danger');
                }
            } catch (err) {
                showToast('Erreur lors du vote', 'danger');
            }
        });
    });

    // =====================================================
    // SIGNALEMENT
    // =====================================================
    const signalerBtn = document.getElementById('signalerBtn');
    if (signalerBtn) {
        signalerBtn.addEventListener('click', async function () {
            const infoId = this.dataset.infoId;
            const raison = document.getElementById('raisonSignalement')?.value || 'desinformation';
            const desc   = document.getElementById('descSignalement')?.value || '';

            try {
                const response = await fetch(`${SITE_URL}/api/signaler.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: JSON.stringify({ information_id: infoId, raison, description: desc })
                });
                const data = await response.json();
                showToast(data.message, data.success ? 'success' : 'danger');
                const modal = bootstrap.Modal.getInstance(document.getElementById('signalerModal'));
                if (modal) modal.hide();
            } catch (err) {
                showToast('Erreur lors du signalement', 'danger');
            }
        });
    }

    // =====================================================
    // SOUMISSION COMMENTAIRE
    // =====================================================
    const commentForm = document.getElementById('commentForm');
    if (commentForm) {
        commentForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = this.querySelector('[type="submit"]');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Envoi...';

            try {
                const formData = new FormData(this);
                const response = await fetch(`${SITE_URL}/api/commentaire.php`, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                });
                const data = await response.json();

                if (data.success) {
                    this.reset();
                    showToast(data.message, 'success');
                    if (data.approved) {
                        // Ajouter le commentaire sans rechargement
                        prependComment(data.comment);
                    }
                } else {
                    showToast(data.message, 'danger');
                }
            } catch (err) {
                showToast('Erreur lors de l\'envoi', 'danger');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        });
    }

    // =====================================================
    // PREVIEW IMAGE UPLOAD
    // =====================================================
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    imagePreview.src = e.target.result;
                    imagePreview.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // =====================================================
    // AUTO-SLUG
    // =====================================================
    const titreInput  = document.getElementById('titre');
    const slugDisplay = document.getElementById('slugDisplay');
    if (titreInput && slugDisplay) {
        titreInput.addEventListener('input', function () {
            slugDisplay.textContent = slugify(this.value) || 'slug-automatique';
        });
    }

    // =====================================================
    // RECHERCHE EN TEMPS RÉEL
    // =====================================================
    const searchInput = document.getElementById('liveSearch');
    if (searchInput) {
        let timeout;
        searchInput.addEventListener('input', function () {
            clearTimeout(timeout);
            const query = this.value.trim();
            if (query.length >= 2) {
                timeout = setTimeout(() => performLiveSearch(query), 350);
            }
        });
    }

    // =====================================================
    // ADMIN: TOGGLE SIDEBAR
    // =====================================================
    const sidebarToggle = document.getElementById('sidebarToggle');
    const adminSidebar  = document.getElementById('adminSidebar');
    if (sidebarToggle && adminSidebar) {
        sidebarToggle.addEventListener('click', () => {
            adminSidebar.classList.toggle('open');
        });
    }

    // =====================================================
    // CONFIRM DELETE
    // =====================================================
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function (e) {
            const msg = this.dataset.confirm || 'Êtes-vous sûr de vouloir supprimer cet élément ?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

    // =====================================================
    // CHARTS (si Chart.js est disponible)
    // =====================================================
    initCharts();

    // =====================================================
    // COUNTER ANIMATION
    // =====================================================
    animateCounters();
});

// =====================================================
// FONCTIONS UTILITAIRES
// =====================================================

function slugify(text) {
    return text.toString().toLowerCase()
        .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '')
        .substring(0, 80);
}

function showToast(message, type = 'info') {
    const container = document.getElementById('toastContainer') || createToastContainer();
    const id = 'toast_' + Date.now();
    const icons = { success: 'check-circle', danger: 'exclamation-triangle', warning: 'exclamation-circle', info: 'info-circle' };
    
    const toastEl = document.createElement('div');
    toastEl.className = `toast align-items-center text-bg-${type} border-0`;
    toastEl.id = id;
    toastEl.setAttribute('role', 'alert');
    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-${icons[type] || 'info-circle'} me-2"></i>${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>`;
    container.appendChild(toastEl);
    
    const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
    toast.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}

function createToastContainer() {
    const div = document.createElement('div');
    div.id = 'toastContainer';
    div.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    div.style.zIndex = '9999';
    document.body.appendChild(div);
    return div;
}

function updateVoteBars(stats) {
    const total = stats.total || 1;
    const bars = { vrai: 'voteBarVrai', faux: 'voteBarFaux', pas_sur: 'voteBarPasSur' };
    Object.entries(bars).forEach(([key, id]) => {
        const bar = document.getElementById(id);
        const pct = document.getElementById(id + 'Pct');
        const cnt = document.getElementById(id + 'Count');
        const val = stats[key] || 0;
        const percent = Math.round((val / total) * 100);
        if (bar) bar.style.width = percent + '%';
        if (pct) pct.textContent = percent + '%';
        if (cnt) cnt.textContent = val;
    });
    const totalEl = document.getElementById('totalVotes');
    if (totalEl) totalEl.textContent = total + ' vote' + (total > 1 ? 's' : '');
}

function prependComment(comment) {
    const list = document.getElementById('commentsList');
    if (!list) return;
    const el = document.createElement('div');
    el.className = 'comment-item border-start border-3 border-success';
    el.innerHTML = `
        <div class="d-flex gap-2 mb-2">
            <div class="comment-avatar">${(comment.nom || 'A').charAt(0).toUpperCase()}</div>
            <div>
                <div class="comment-author">${escHtml(comment.nom || 'Anonyme')}</div>
                <div class="comment-date">À l'instant</div>
            </div>
        </div>
        <div class="comment-text">${escHtml(comment.contenu)}</div>`;
    list.prepend(el);
}

function escHtml(str) {
    const div = document.createElement('div');
    div.appendChild(document.createTextNode(str));
    return div.innerHTML;
}

async function performLiveSearch(query) {
    const results = document.getElementById('liveSearchResults');
    if (!results) return;
    results.innerHTML = '<div class="text-center p-2"><span class="spinner-border spinner-border-sm"></span></div>';

    try {
        const response = await fetch(`${SITE_URL}/api/recherche.php?q=${encodeURIComponent(query)}&limit=5`);
        const data = await response.json();
        if (data.results && data.results.length > 0) {
            results.innerHTML = data.results.map(item => `
                <a href="${SITE_URL}/pages/detail.php?slug=${item.slug}" class="list-group-item list-group-item-action py-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge badge-statut badge-${getStatutClass(item.statut_verification)} flex-shrink-0">${item.statut_label}</span>
                        <small class="text-truncate">${escHtml(item.titre)}</small>
                    </div>
                </a>`).join('');
        } else {
            results.innerHTML = '<div class="list-group-item text-muted small py-2">Aucun résultat trouvé</div>';
        }
        results.classList.remove('d-none');
    } catch {
        results.classList.add('d-none');
    }
}

function getStatutClass(statut) {
    const map = { vrai: 'success', faux: 'danger', trompeur: 'orange', partiellement_vrai: 'info', en_attente: 'warning', non_verifie: 'secondary', satire: 'purple' };
    return map[statut] || 'secondary';
}

function initCharts() {
    // Chart des statuts (camembert)
    const pieCtx = document.getElementById('chartStatuts');
    if (pieCtx && typeof Chart !== 'undefined') {
        const data = pieCtx.dataset;
        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: ['Vrai', 'Faux', 'Trompeur', 'Part. vrai', 'Non vérifié', 'En attente'],
                datasets: [{
                    data: [
                        parseInt(data.vrai || 0), parseInt(data.faux || 0),
                        parseInt(data.trompeur || 0), parseInt(data.partiel || 0),
                        parseInt(data.nonverif || 0), parseInt(data.attente || 0)
                    ],
                    backgroundColor: ['#27ae60','#e74c3c','#fd7e14','#3498db','#6c757d','#f39c12'],
                    borderWidth: 2, borderColor: '#fff'
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: true,
                plugins: { legend: { position: 'bottom', labels: { padding: 12, font: { size: 11 } } } }
            }
        });
    }

    // Chart des catégories (barres)
    const barCtx = document.getElementById('chartCategories');
    if (barCtx && typeof Chart !== 'undefined') {
        const labels = JSON.parse(barCtx.dataset.labels || '[]');
        const values = JSON.parse(barCtx.dataset.values || '[]');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Informations', data: values,
                    backgroundColor: 'rgba(37,99,168,0.7)', borderColor: 'rgba(37,99,168,1)',
                    borderWidth: 1, borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { font: { size: 11 } } }, x: { ticks: { font: { size: 11 } } } }
            }
        });
    }

    // Chart évolution mensuelle
    const lineCtx = document.getElementById('chartEvolution');
    if (lineCtx && typeof Chart !== 'undefined') {
        const labels = JSON.parse(lineCtx.dataset.labels || '[]');
        const values = JSON.parse(lineCtx.dataset.values || '[]');
        new Chart(lineCtx, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Soumissions', data: values, fill: true,
                    backgroundColor: 'rgba(230,57,70,0.1)', borderColor: '#e63946',
                    tension: 0.4, pointBackgroundColor: '#e63946', pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }
}

function animateCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const target = parseInt(el.dataset.counter);
                const duration = 1500;
                const step = target / (duration / 16);
                let current = 0;

                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) { current = target; clearInterval(timer); }
                    el.textContent = Math.floor(current).toLocaleString('fr-FR');
                }, 16);

                observer.unobserve(el);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(el => observer.observe(el));
}
