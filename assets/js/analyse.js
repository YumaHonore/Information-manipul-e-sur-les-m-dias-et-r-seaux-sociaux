/**
 * FAKEGUARD RDC - ANALYSE.JS
 * Moteur d'analyse des fake news
 */

// ============================================================
// DICTIONNAIRE DES MOTS SUSPECTS
// ============================================================
const FAKE_NEWS_DICTIONARY = {
  critique: {
    weight: 30,
    words: [
      'sources sûres','source exclusive','révolutionnaire','miracle','distribue argent',
      'distribue dollars','guérit en 24h','cure miracle','mort cachés','morts cachés',
      'gouvernement cache','cache la vérité','vérité cachée','complot','urgence nationale',
      'évacuation immédiate','danger immédiat','mort imminent','ebola confirmé',
      'virus mortel','pandémie cachée','coup d\'état imminent','arrestation secrète',
      'coup d\'état','invasion','attaque imminente','soldats aux portes'
    ]
  },
  élevé: {
    weight: 20,
    words: [
      'urgent','urgente','breaking news','breaking','flash info','alerte rouge',
      'information exclusive','source anonyme','nos sources','selon nos sources',
      'partagez massivement','partagez vite','diffusez','propagez l\'info',
      'avant suppression','avant que ça soit supprimé','ça va être supprimé',
      'le gouvernement veut','ils veulent cacher','on vous cache','on nous cache',
      'officiel confirmé','annulé en secret','décision secrète','réunion secrète'
    ]
  },
  moyen: {
    weight: 10,
    words: [
      'paraît-il','on dit que','j\'ai entendu','il paraît','d\'après une source',
      'selon certains','certains affirment','il semblerait','on nous dit',
      'à confirmer','non confirmé','rumeur','rumeurs','peut-être','soi-disant',
      'supposément','présumément','apparemment non officiel'
    ]
  },
  manipulation: {
    weight: 15,
    words: [
      'photoshop','image modifiée','vidéo truquée','deepfake','hors contexte',
      'fausse vidéo','vieille vidéo','vieille image','image de 2019','image de 2020',
      'pas en rdc','pas du congo','image d\'ailleurs','capturé ailleurs',
      'montage','manipulé','trafiqué','fabriqué','inventé'
    ]
  },
  sensationnel: {
    weight: 8,
    words: [
      '!!!','!!!','incroyable','scandaleux','choquant','révoltant','honteux',
      'jamais vu','historique','sans précédent','vous n\'en reviendrez pas',
      'stupéfiant','bouleversant','effroyable','terrible nouvelle'
    ]
  },
  fiabilite_positive: {
    weight: -10,
    words: [
      'selon l\'oms','selon l\'onu','source officielle','communiqué officiel',
      'radio okapi','rfi','afp','reuters','bbc','rtbf','gouvernement.cd',
      'presidence.cd','radiookapi.net','communiqué de presse officiel',
      'confirmé par','vérifié par','vérification faite','fact check'
    ]
  }
};

// Sources fiables en RDC
const RELIABLE_SOURCES = [
  'radiookapi.net', 'presidence.cd', 'gouv.cd', 'rfi.fr', 'afp.com',
  'reuters.com', 'bbc.com', 'rtbf.be', 'monusco.org', 'who.int',
  'unicef.org', 'actu30.cd', '7sur7.cd', 'digitalcongo.net'
];

// Sources non fiables connues
const UNRELIABLE_SOURCES = [
  'infocongo24.net', 'congoactu247.com', 'alerte-congo.info',
  'congo-breaking.com', 'infokinshasa.net'
];

// ============================================================
// MOTEUR D'ANALYSE PRINCIPAL
// ============================================================
class FakeNewsAnalyser {

  /**
   * Analyser un texte
   * @param {string} text - Le texte à analyser
   * @param {string} source - URL/nom de la source
   * @param {string} reseau - Réseau social
   * @returns {Object} Résultat d'analyse complet
   */
  analyse(text, source = '', reseau = 'Inconnu') {
    if (!text || text.trim().length < 10) {
      return { error: 'Le texte est trop court pour être analysé.' };
    }

    const textLower = text.toLowerCase();
    let score = 0;
    let motsSuspects = [];
    let motsPositifs = [];
    let details = [];
    let categorie = 'fiable';

    // 1. Analyse des mots suspects
    for (const [type, data] of Object.entries(FAKE_NEWS_DICTIONARY)) {
      data.words.forEach(word => {
        if (textLower.includes(word.toLowerCase())) {
          if (data.weight > 0) {
            score += data.weight;
            motsSuspects.push({ mot: word, type, poids: data.weight });
            details.push(`Mot suspect détecté: "${word}" (catégorie: ${type})`);
          } else {
            score += data.weight; // Négatif = bonus fiabilité
            motsPositifs.push({ mot: word, type });
            details.push(`Indicateur fiable: "${word}"`);
          }
        }
      });
    }

    // 2. Analyse de la source
    const sourceScore = this._analyseSource(source);
    score += sourceScore.score;
    details.push(...sourceScore.details);

    // 3. Analyse structurelle
    const structureScore = this._analyseStructure(text);
    score += structureScore.score;
    details.push(...structureScore.details);

    // 4. Analyse réseau social
    const reseauScore = this._analyseReseau(reseau);
    score += reseauScore.score;
    details.push(...reseauScore.details);

    // 5. Normaliser le score (0-100)
    score = Math.min(100, Math.max(0, score));

    // 6. Déterminer la catégorie
    if (score >= 75) categorie = 'faux';
    else if (score >= 55) categorie = 'manipulé';
    else if (score >= 35) categorie = 'suspect';
    else categorie = 'fiable';

    // 7. Niveau de risque
    let risque = 'faible';
    if (score >= 80) risque = 'critique';
    else if (score >= 60) risque = 'élevé';
    else if (score >= 35) risque = 'moyen';

    // 8. Recommandations
    const recommandations = this._generateRecommendations(score, motsSuspects, categorie);

    return {
      score: Math.round(score),
      categorie,
      risque,
      motsSuspects: [...new Map(motsSuspects.map(m => [m.mot, m])).values()].slice(0, 8),
      motsPositifs,
      details,
      recommandations,
      sourceAnalyse: sourceScore,
      structureAnalyse: structureScore,
      timestamp: new Date().toISOString(),
      textLength: text.length,
      wordCount: text.split(/\s+/).filter(w => w).length,
      fiabiliteScore: 100 - Math.round(score)
    };
  }

  _analyseSource(source) {
    if (!source) return { score: 5, details: ['Source non renseignée (+5)'] };
    const src = source.toLowerCase();
    let score = 0;
    let details = [];
    let fiable = false;

    for (const rs of RELIABLE_SOURCES) {
      if (src.includes(rs)) {
        score -= 15;
        fiable = true;
        details.push(`Source reconnue fiable: ${rs} (-15)`);
        break;
      }
    }
    for (const us of UNRELIABLE_SOURCES) {
      if (src.includes(us)) {
        score += 25;
        details.push(`Source non fiable connue: ${us} (+25)`);
        break;
      }
    }
    if (!fiable && score === 0) {
      if (src.includes('whatsapp')) {
        score += 15;
        details.push('Source WhatsApp - Vérification difficile (+15)');
      } else if (src.includes('facebook') || src.includes('fb.com')) {
        score += 8;
        details.push('Source Facebook - Modération limitée (+8)');
      } else if (src.includes('tiktok')) {
        score += 10;
        details.push('Source TikTok - Contenu souvent non vérifié (+10)');
      }
    }
    return { score, fiable, details, source };
  }

  _analyseStructure(text) {
    let score = 0;
    let details = [];
    const upper = (text.match(/[A-Z]/g) || []).length;
    const total = text.length;
    const upperRatio = upper / total;

    // Majuscules excessives
    if (upperRatio > 0.3) {
      score += 12;
      details.push('Majuscules excessives - style alarmiste (+12)');
    }

    // Points d'exclamation multiples
    const exclaims = (text.match(/!/g) || []).length;
    if (exclaims >= 3) {
      score += 10;
      details.push(`${exclaims} points d'exclamation - style sensationnel (+10)`);
    }

    // Texte très court (souvent rumeurs)
    if (text.length < 100) {
      score += 8;
      details.push('Texte très court - contenu insuffisant pour vérification (+8)');
    }

    // URLs manquantes (pas de sources)
    if (!text.includes('http') && !text.includes('www') && text.length > 200) {
      score += 5;
      details.push('Aucun lien source mentionné (+5)');
    }

    // Emoji spam
    const emojiCount = (text.match(/[\u{1F300}-\u{1F9FF}]/gu) || []).length;
    if (emojiCount > 10) {
      score += 6;
      details.push('Nombreux emojis - style click-bait (+6)');
    }

    return { score, details };
  }

  _analyseReseau(reseau) {
    const reseauScores = {
      'WhatsApp': { score: 12, detail: 'WhatsApp: contenu difficile à tracer (+12)' },
      'TikTok': { score: 8, detail: 'TikTok: contenu viral peu vérifié (+8)' },
      'Facebook': { score: 5, detail: 'Facebook: modération partielle (+5)' },
      'Twitter/X': { score: 4, detail: 'Twitter/X: espace de diffusion rapide (+4)' },
      'YouTube': { score: 3, detail: 'YouTube: modération automatique partielle (+3)' },
      'Blog/Web': { score: 2, detail: 'Blog: diffusion limitée (+2)' },
      'Inconnu': { score: 8, detail: 'Réseau inconnu: traçabilité réduite (+8)' }
    };
    const rs = reseauScores[reseau] || reseauScores['Inconnu'];
    return { score: rs.score, details: [rs.detail] };
  }

  _generateRecommendations(score, motsSuspects, categorie) {
    const recs = [];
    if (score >= 75) {
      recs.push('🚨 SIGNALER immédiatement aux modérateurs');
      recs.push('🚫 Ne pas partager ce contenu');
      recs.push('📞 Contacter les autorités si le contenu est dangereux');
      recs.push('🔍 Vérifier auprès des sources officielles RDC');
    } else if (score >= 55) {
      recs.push('⚠️ Signaler ce contenu comme suspect');
      recs.push('🔍 Vérification approfondie requise');
      recs.push('📋 Archiver pour suivi');
      recs.push('🌐 Chercher la source originale');
    } else if (score >= 35) {
      recs.push('👁️ Surveiller ce contenu');
      recs.push('✅ Vérifier les sources citées');
      recs.push('📊 Collecter plus d\'informations');
    } else {
      recs.push('✅ Contenu apparemment fiable');
      recs.push('📖 Vérification basique recommandée');
      recs.push('🔗 Valider les sources mentionnées');
    }
    return recs;
  }

  /**
   * Analyser une URL
   */
  analyseUrl(url) {
    if (!url) return null;
    try {
      const u = new URL(url.startsWith('http') ? url : 'https://' + url);
      const domain = u.hostname.toLowerCase();
      const isReliable = RELIABLE_SOURCES.some(s => domain.includes(s));
      const isUnreliable = UNRELIABLE_SOURCES.some(s => domain.includes(s));
      return {
        domain,
        isReliable,
        isUnreliable,
        isUnknown: !isReliable && !isUnreliable,
        protocol: u.protocol,
        hasHttps: u.protocol === 'https:'
      };
    } catch { return null; }
  }
}

// Instance globale
const analyser = new FakeNewsAnalyser();

// ============================================================
// INTERFACE ANALYSE
// ============================================================
function runAnalyse() {
  const text = document.getElementById('analyseText')?.value || '';
  const source = document.getElementById('analyseSource')?.value || '';
  const reseau = document.getElementById('analyseReseau')?.value || 'Inconnu';

  if (!text.trim()) {
    Toast.warning('Champs manquants', 'Veuillez entrer un texte à analyser.');
    return;
  }

  Loader.show('Analyse en cours...');

  setTimeout(() => {
    const result = analyser.analyse(text, source, reseau);
    Loader.hide();

    if (result.error) {
      Toast.error('Erreur', result.error);
      return;
    }

    displayAnalyseResult(result, text, source, reseau);

    // Sauvegarder dans l'historique
    saveAnalyseHistory(result, text, source, reseau);

    Toast.success('Analyse terminée', `Score de risque: ${result.score}% - ${result.categorie.toUpperCase()}`);
  }, 1800);
}

function displayAnalyseResult(result, text, source, reseau) {
  const container = document.getElementById('analyseResult');
  if (!container) return;

  const catClass = result.categorie;
  const catLabel = { faux: '❌ FAUX', manipulé: '🔄 MANIPULÉ', suspect: '⚠️ SUSPECT', fiable: '✅ FIABLE' };
  const catColor = { faux: 'var(--danger)', manipulé: 'var(--purple)', suspect: 'var(--warning)', fiable: 'var(--success)' };

  const motsList = result.motsSuspects.length > 0
    ? result.motsSuspects.map(m => `<span class="keyword-tag ${m.type === 'critique' ? '' : m.type === 'élevé' ? 'medium' : 'low'}">${m.mot}</span>`).join('')
    : '<span class="badge badge-success">Aucun mot suspect détecté</span>';

  const recsList = result.recommandations.map(r => `<li style="padding:4px 0;font-size:13px">${r}</li>`).join('');

  container.innerHTML = `
    <div class="result-card fade-in">
      <div class="result-header ${catClass}">
        <div>
          <div class="result-score-big ${catClass}">${result.score}%</div>
          <div style="font-size:12px;color:var(--text-muted);margin-top:3px">Score de risque</div>
        </div>
        <div style="flex:1;padding:0 16px">
          <h3 style="font-size:22px;font-weight:800;color:${catColor[result.categorie]}">${catLabel[result.categorie]}</h3>
          <p style="font-size:13px;color:var(--text-muted);margin-top:4px">${Utils.getRiskBadge(result.risque)}</p>
          <p style="font-size:12px;color:var(--text-muted);margin-top:6px">${result.wordCount} mots analysés | ${result.motsSuspects.length} indicateurs suspects détectés</p>
        </div>
        <div>
          <canvas id="scoreChart" width="80" height="80"></canvas>
        </div>
      </div>
      <div class="result-body">
        <div class="form-row">
          <div>
            <h4 style="font-size:14px;font-weight:700;margin-bottom:12px">🔴 Indicateurs suspects</h4>
            <div class="keyword-list">${motsList}</div>
          </div>
          <div>
            <h4 style="font-size:14px;font-weight:700;margin-bottom:12px">📊 Métriques</h4>
            <div style="display:grid;gap:10px">
              <div>
                <div style="display:flex;justify-content:space-between;margin-bottom:4px;font-size:12.5px">
                  <span>Fiabilité</span><span>${result.fiabiliteScore}%</span>
                </div>
                <div class="progress"><div class="progress-bar success" style="width:${result.fiabiliteScore}%"></div></div>
              </div>
              <div>
                <div style="display:flex;justify-content:space-between;margin-bottom:4px;font-size:12.5px">
                  <span>Risque</span><span>${result.score}%</span>
                </div>
                <div class="progress"><div class="progress-bar ${result.score>=70?'danger':result.score>=40?'warning':'success'}" style="width:${result.score}%"></div></div>
              </div>
            </div>
          </div>
        </div>

        <div style="margin-top:20px">
          <h4 style="font-size:14px;font-weight:700;margin-bottom:12px">💡 Recommandations</h4>
          <ul style="list-style:none;padding:0">${recsList}</ul>
        </div>

        <div style="margin-top:20px">
          <h4 style="font-size:14px;font-weight:700;margin-bottom:12px">🔍 Détails de l'analyse</h4>
          <div style="background:var(--body-bg);border-radius:10px;padding:14px;max-height:180px;overflow-y:auto">
            ${result.details.map(d => `<div style="font-size:12.5px;padding:4px 0;border-bottom:1px solid var(--border-color);color:var(--text-muted)">${d}</div>`).join('')}
          </div>
        </div>

        <div style="margin-top:20px;padding:16px;background:var(--body-bg);border-radius:10px;border-left:4px solid ${catColor[result.categorie]}">
          <h4 style="font-size:13px;font-weight:700;margin-bottom:6px">📝 Texte analysé</h4>
          <p style="font-size:12.5px;color:var(--text-muted);line-height:1.7">${Utils.sanitize(text.substring(0, 300))}${text.length > 300 ? '...' : ''}</p>
        </div>

        <div class="btn-group" style="margin-top:20px">
          <button class="btn btn-primary btn-sm" onclick="exportAnalysePDF()">📄 Export PDF</button>
          <button class="btn btn-success btn-sm" onclick="exportAnalyseExcel()">📊 Export Excel</button>
          <button class="btn btn-warning btn-sm" onclick="archiveAnalyse()">📁 Archiver</button>
          <button class="btn btn-secondary btn-sm" onclick="signalerAnalyse()">🚨 Signaler</button>
          <button class="btn btn-outline-secondary btn-sm" onclick="resetAnalyse()">🔄 Réinitialiser</button>
        </div>
      </div>
    </div>
  `;

  container.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

  // Dessiner le graphique score
  setTimeout(() => createAnalyseChart('scoreChart', result.score), 100);

  // Stocker pour export
  window._lastAnalyseResult = { result, text, source, reseau };
}

function resetAnalyse() {
  const fields = ['analyseText', 'analyseSource', 'analyseReseau', 'analyseAuteur'];
  fields.forEach(id => {
    const el = document.getElementById(id);
    if (el) el.value = '';
  });
  const container = document.getElementById('analyseResult');
  if (container) container.innerHTML = '';
}

function saveAnalyseHistory(result, text, source, reseau) {
  const history = JSON.parse(localStorage.getItem('fg_analyse_history') || '[]');
  history.unshift({
    id: Utils.generateId('ANA'),
    date: Utils.now(),
    text: text.substring(0, 100) + '...',
    source,
    reseau,
    score: result.score,
    categorie: result.categorie,
    risque: result.risque
  });
  // Garder les 50 dernières analyses
  localStorage.setItem('fg_analyse_history', JSON.stringify(history.slice(0, 50)));
}

function archiveAnalyse() {
  Toast.success('Archivé', "L'analyse a été archivée avec succès.");
}

function signalerAnalyse() {
  window.location.href = 'signalements.html?from=analyse';
}

function exportAnalysePDF() {
  if (!window._lastAnalyseResult) return;
  const { result, text } = window._lastAnalyseResult;
  import('./export.js').catch(() => {}).finally(() => {
    if (window.ExportManager) {
      ExportManager.exportAnalysePDF(result, text);
    } else {
      // Fallback: générer via window.print ou jsPDF si disponible
      exportAnalysePDFFallback(result, text);
    }
  });
  exportAnalysePDFFallback(result, text);
}

function exportAnalysePDFFallback(result, text) {
  if (typeof jsPDF === 'undefined') {
    Toast.info('Export PDF', 'Génération du rapport en cours...');
    const printWin = window.open('', '_blank');
    printWin.document.write(`
      <!DOCTYPE html><html><head><title>Rapport Analyse - FakeGuard RDC</title>
      <style>body{font-family:Arial,sans-serif;padding:30px;max-width:700px;margin:0 auto}
      h1{color:#1a237e;border-bottom:3px solid #e53935;padding-bottom:10px}
      .score{font-size:48px;font-weight:800;color:${result.score>=70?'#d32f2f':result.score>=40?'#ffab00':'#00c853'}}
      .section{margin:20px 0;padding:15px;background:#f5f5f5;border-radius:8px}
      .tag{display:inline-block;background:#ffebee;color:#d32f2f;padding:3px 10px;border-radius:20px;margin:2px;font-size:12px}
      </style></head><body>
      <h1>🛡️ FakeGuard RDC - Rapport d'Analyse</h1>
      <p><strong>Date:</strong> ${new Date().toLocaleString('fr-FR')}</p>
      <div class="section">
        <h2>Résultat</h2>
        <div class="score">${result.score}%</div>
        <p><strong>Statut:</strong> ${result.categorie.toUpperCase()}</p>
        <p><strong>Niveau de risque:</strong> ${result.risque}</p>
        <p><strong>Mots suspects:</strong> ${result.motsSuspects.length}</p>
      </div>
      <div class="section">
        <h2>Indicateurs suspects</h2>
        ${result.motsSuspects.map(m=>`<span class="tag">${m.mot}</span>`).join('')}
      </div>
      <div class="section">
        <h2>Texte analysé</h2>
        <p style="font-size:13px;line-height:1.7">${text}</p>
      </div>
      <div class="section">
        <h2>Recommandations</h2>
        <ul>${result.recommandations.map(r=>`<li>${r}</li>`).join('')}</ul>
      </div>
      <p style="text-align:center;color:#999;font-size:12px;margin-top:30px">FakeGuard RDC v2.0 - Plateforme de Détection des Fausses Informations</p>
      </body></html>
    `);
    printWin.document.close();
    printWin.print();
    return;
  }
}

function exportAnalyseExcel() {
  if (!window._lastAnalyseResult) {
    Toast.warning('Aucune analyse', 'Veuillez d\'abord effectuer une analyse.');
    return;
  }
  if (window.ExportManager) {
    ExportManager.exportCSV([window._lastAnalyseResult.result], 'analyse_fakeguard');
  } else {
    Toast.info('Export', 'Export déclenché via module export.js');
  }
}

window.analyser = analyser;
window.runAnalyse = runAnalyse;
window.resetAnalyse = resetAnalyse;
window.exportAnalysePDF = exportAnalysePDF;
window.exportAnalyseExcel = exportAnalyseExcel;
window.archiveAnalyse = archiveAnalyse;
window.signalerAnalyse = signalerAnalyse;
