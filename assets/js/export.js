/**
 * FAKEGUARD RDC - EXPORT.JS
 * Export PDF, Excel, CSV réels
 */

const ExportManager = {
  // ============================================================
  // EXPORT CSV
  // ============================================================
  exportCSV(data, filename = 'export') {
    if (!data || !data.length) {
      Toast.warning('Export vide', 'Aucune donnée à exporter.');
      return;
    }
    const headers = Object.keys(data[0]);
    const rows = data.map(row =>
      headers.map(h => {
        const val = row[h] !== undefined ? String(row[h]) : '';
        return '"' + val.replace(/"/g, '""') + '"';
      }).join(',')
    );
    const csv = [headers.join(','), ...rows].join('\n');
    const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
    this._download(blob, `${filename}_${this._dateStr()}.csv`);
    Toast.success('Export CSV', `Fichier ${filename}.csv téléchargé.`);
  },

  // ============================================================
  // EXPORT PDF (via impression navigateur ou jsPDF)
  // ============================================================
  exportPDF(title, data, columns, filename = 'rapport') {
    if (typeof jsPDF !== 'undefined') {
      this._exportWithJsPDF(title, data, columns, filename);
    } else {
      this._exportViaPrint(title, data, columns, filename);
    }
  },

  _exportWithJsPDF(title, data, columns, filename) {
    try {
      const { jsPDF } = window.jspdf || window;
      const doc = new jsPDF({ orientation: 'landscape' });

      // En-tête
      doc.setFillColor(26, 35, 126);
      doc.rect(0, 0, 297, 30, 'F');
      doc.setTextColor(255, 255, 255);
      doc.setFontSize(18);
      doc.setFont('helvetica', 'bold');
      doc.text('🛡️ FakeGuard RDC', 14, 14);
      doc.setFontSize(11);
      doc.text(title, 14, 23);
      doc.setFontSize(9);
      doc.text(`Généré le ${new Date().toLocaleString('fr-FR')}`, 200, 23);

      // Tableau
      doc.setTextColor(0, 0, 0);
      let y = 40;
      const colWidths = columns.map(() => Math.floor(270 / columns.length));

      // En-têtes
      doc.setFillColor(26, 35, 126);
      doc.rect(14, y - 5, 270, 10, 'F');
      doc.setTextColor(255, 255, 255);
      doc.setFontSize(9);
      columns.forEach((col, i) => {
        const x = 14 + colWidths.slice(0, i).reduce((a,b)=>a+b, 0);
        doc.text(col.header.substring(0, 18), x, y);
      });
      y += 8;

      // Lignes
      doc.setTextColor(0, 0, 0);
      data.forEach((row, ri) => {
        if (y > 185) {
          doc.addPage();
          y = 20;
        }
        if (ri % 2 === 0) {
          doc.setFillColor(240, 242, 248);
          doc.rect(14, y - 5, 270, 9, 'F');
        }
        doc.setFontSize(8);
        columns.forEach((col, i) => {
          const x = 14 + colWidths.slice(0, i).reduce((a,b)=>a+b, 0);
          const val = String(row[col.key] || '').substring(0, 20);
          doc.text(val, x, y);
        });
        y += 9;
      });

      // Pied de page
      const totalPages = doc.internal.getNumberOfPages();
      for (let i = 1; i <= totalPages; i++) {
        doc.setPage(i);
        doc.setFontSize(8);
        doc.setTextColor(150);
        doc.text(`FakeGuard RDC v2.0 | Page ${i}/${totalPages}`, 14, 200);
        doc.text(`© ${new Date().getFullYear()} FakeGuard RDC - Tous droits réservés`, 160, 200);
      }

      doc.save(`${filename}_${this._dateStr()}.pdf`);
      Toast.success('Export PDF', `Fichier ${filename}.pdf téléchargé.`);
    } catch (err) {
      console.error(err);
      this._exportViaPrint(title, data, columns, filename);
    }
  },

  _exportViaPrint(title, data, columns, filename) {
    const tableRows = data.map(row => `
      <tr>
        ${columns.map(col => `<td>${Utils.sanitize(String(row[col.key] || ''))}</td>`).join('')}
      </tr>
    `).join('');

    const html = `
      <!DOCTYPE html>
      <html lang="fr">
      <head>
        <meta charset="UTF-8">
        <title>${title} - FakeGuard RDC</title>
        <style>
          @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
          * { margin:0; padding:0; box-sizing:border-box; }
          body { font-family: 'Inter', Arial, sans-serif; padding: 30px; color: #1a1a2e; }
          .header { background: linear-gradient(135deg, #1a237e, #e53935); padding: 20px; border-radius: 12px; margin-bottom: 24px; color: #fff; }
          .header h1 { font-size: 22px; font-weight: 800; }
          .header p { font-size: 12px; opacity: 0.75; margin-top: 4px; }
          .meta { display: flex; gap: 30px; margin-bottom: 20px; padding: 14px; background: #f0f2f8; border-radius: 8px; }
          .meta span { font-size: 12.5px; color: #666; }
          table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
          thead th { background: #1a237e; color: #fff; padding: 10px 12px; text-align: left; font-size: 12px; font-weight: 600; }
          tbody tr:nth-child(even) { background: #f8f9ff; }
          tbody td { padding: 9px 12px; font-size: 12px; border-bottom: 1px solid #e0e6ef; }
          .footer { text-align: center; font-size: 11px; color: #999; margin-top: 24px; padding-top: 12px; border-top: 1px solid #eee; }
          @media print { body { padding: 15px; } .no-print { display: none; } }
        </style>
      </head>
      <body>
        <div class="header">
          <h1>🛡️ FakeGuard RDC - ${title}</h1>
          <p>Plateforme de Détection des Fausses Informations en RDC</p>
        </div>
        <div class="meta">
          <span>📅 Généré le: <strong>${new Date().toLocaleString('fr-FR')}</strong></span>
          <span>📊 Total: <strong>${data.length} enregistrement(s)</strong></span>
          <span>🌐 Version: <strong>FakeGuard v2.0</strong></span>
        </div>
        <table>
          <thead>
            <tr>${columns.map(col=>`<th>${col.header}</th>`).join('')}</tr>
          </thead>
          <tbody>${tableRows}</tbody>
        </table>
        <div class="footer">
          FakeGuard RDC v2.0 | Tous droits réservés © ${new Date().getFullYear()} |
          Plateforme de Détection des Fausses Informations - République Démocratique du Congo
        </div>
        <script>
          window.onload = () => { window.print(); }
        </script>
      </body>
      </html>
    `;
    const printWin = window.open('', '_blank', 'width=1200,height=800');
    if (printWin) {
      printWin.document.write(html);
      printWin.document.close();
    }
    Toast.success('Export PDF', 'Fenêtre d\'impression ouverte - Sauvegardez comme PDF.');
  },

  // ============================================================
  // EXPORT EXCEL (via CSV avec extension .xls)
  // ============================================================
  exportExcel(data, filename = 'export', sheetName = 'FakeGuard') {
    if (!data || !data.length) {
      Toast.warning('Export vide', 'Aucune donnée à exporter.');
      return;
    }
    const headers = Object.keys(data[0]);
    let xmlContent = `<?xml version="1.0" encoding="UTF-8"?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
  xmlns:o="urn:schemas-microsoft-com:office:office"
  xmlns:x="urn:schemas-microsoft-com:office:excel"
  xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">
  <Worksheet ss:Name="${sheetName}">
    <Table>
      <Row>
        ${headers.map(h => `<Cell><Data ss:Type="String">${h}</Data></Cell>`).join('')}
      </Row>
      ${data.map(row => `
      <Row>
        ${headers.map(h => {
          const val = String(row[h] || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
          return `<Cell><Data ss:Type="String">${val}</Data></Cell>`;
        }).join('')}
      </Row>`).join('')}
    </Table>
  </Worksheet>
</Workbook>`;
    const blob = new Blob([xmlContent], { type: 'application/vnd.ms-excel;charset=utf-8;' });
    this._download(blob, `${filename}_${this._dateStr()}.xls`);
    Toast.success('Export Excel', `Fichier ${filename}.xls téléchargé.`);
  },

  // ============================================================
  // EXPORT ANALYSE PDF
  // ============================================================
  exportAnalysePDF(result, text) {
    const columns = [
      {key:'score', header:'Score'},
      {key:'categorie', header:'Catégorie'},
      {key:'risque', header:'Risque'},
      {key:'wordCount', header:'Mots'},
      {key:'fiabiliteScore', header:'Fiabilité'}
    ];
    const data = [{
      score: result.score + '%',
      categorie: result.categorie.toUpperCase(),
      risque: result.risque.toUpperCase(),
      wordCount: result.wordCount,
      fiabiliteScore: result.fiabiliteScore + '%'
    }];
    this._exportViaPrint('Rapport d\'Analyse', data, columns, 'analyse_rapport');
  },

  // ============================================================
  // EXPORT RAPPORTS PDF COMPLET
  // ============================================================
  exportRapportComplet(type = 'mensuel') {
    const pubs = db.getCollection('publications');
    const sigs = db.getCollection('signalements');

    const data = pubs.map(p => ({
      'ID': p.id,
      'Titre': p.titre?.substring(0,40) || '',
      'Réseau': p.reseau || '',
      'Province': p.province || '',
      'Statut': p.statut || '',
      'Risque': p.risque || '',
      'Score': (p.score || 0) + '%',
      'Date': p.date || ''
    }));

    const columns = [
      {key:'ID', header:'ID'},
      {key:'Titre', header:'Titre'},
      {key:'Réseau', header:'Réseau'},
      {key:'Province', header:'Province'},
      {key:'Statut', header:'Statut'},
      {key:'Risque', header:'Risque'},
      {key:'Score', header:'Score'},
      {key:'Date', header:'Date'}
    ];

    this._exportViaPrint(`Rapport ${type} - Publications`, data, columns, `rapport_${type}`);
  },

  // ============================================================
  // UTILITAIRES
  // ============================================================
  _download(blob, filename) {
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
  },

  _dateStr() {
    return new Date().toISOString().slice(0, 10).replace(/-/g, '');
  },

  // ============================================================
  // EXPORTS RAPIDES PAR MODULE
  // ============================================================
  exportPublicationsCSV() {
    const data = db.getCollection('publications').map(p => ({
      ID: p.id,
      Titre: p.titre,
      Auteur: p.auteur,
      Réseau: p.reseau,
      Province: p.province,
      Statut: p.statut,
      Risque: p.risque,
      Score: (p.score||0)+'%',
      Date: p.date
    }));
    this.exportCSV(data, 'publications_fakeguard');
  },

  exportPublicationsExcel() {
    const data = db.getCollection('publications').map(p => ({
      ID: p.id,
      Titre: p.titre,
      Auteur: p.auteur,
      Réseau: p.reseau,
      Province: p.province,
      Statut: p.statut,
      Risque: p.risque,
      Score: (p.score||0)+'%',
      Date: p.date
    }));
    this.exportExcel(data, 'publications_fakeguard', 'Publications');
  },

  exportPublicationsPDF() {
    const data = db.getCollection('publications');
    const columns = [
      {key:'id', header:'ID'},
      {key:'titre', header:'Titre'},
      {key:'reseau', header:'Réseau'},
      {key:'province', header:'Province'},
      {key:'statut', header:'Statut'},
      {key:'risque', header:'Risque'},
      {key:'score', header:'Score'}
    ];
    this.exportPDF('Liste des Publications', data, columns, 'publications');
  },

  exportSignalementsCSV() {
    const data = db.getCollection('signalements').map(s => ({
      ID: s.id,
      Titre: s.titre,
      'Signalé par': s.signalePar,
      Réseau: s.reseau,
      Province: s.province,
      Priorité: s.priorite,
      Statut: s.statut,
      Date: s.dateSignalement
    }));
    this.exportCSV(data, 'signalements_fakeguard');
  },

  exportSignalementsPDF() {
    const data = db.getCollection('signalements');
    const columns = [
      {key:'id', header:'ID'},
      {key:'titre', header:'Titre'},
      {key:'signalePar', header:'Signalé par'},
      {key:'reseau', header:'Réseau'},
      {key:'province', header:'Province'},
      {key:'priorite', header:'Priorité'},
      {key:'statut', header:'Statut'}
    ];
    this.exportPDF('Liste des Signalements', data, columns, 'signalements');
  },

  exportUsersCSV() {
    const data = db.getCollection('users').map(u => ({
      ID: u.id,
      Nom: u.name,
      Email: u.email,
      Rôle: u.role,
      Statut: u.status,
      Analyses: u.analyses,
      Signalements: u.signalements
    }));
    this.exportCSV(data, 'utilisateurs_fakeguard');
  },

  exportStatsPDF() {
    const stats = [
      {Indicateur: 'Fake News détectées', Valeur: '837', Tendance: '+27%'},
      {Indicateur: 'Publications analysées', Valeur: '1045', Tendance: '+18%'},
      {Indicateur: 'Signalements reçus', Valeur: '312', Tendance: '+22%'},
      {Indicateur: 'Utilisateurs actifs', Valeur: '5', Tendance: '0%'},
      {Indicateur: 'Alertes critiques', Valeur: '23', Tendance: '+8%'},
      {Indicateur: 'Réseaux surveillés', Valeur: '6', Tendance: '0%'}
    ];
    const columns = [
      {key:'Indicateur', header:'Indicateur'},
      {key:'Valeur', header:'Valeur'},
      {key:'Tendance', header:'Tendance'}
    ];
    this.exportPDF('Rapport Statistiques - Janvier 2026', stats, columns, 'statistiques');
  }
};

// Export global
window.ExportManager = ExportManager;
