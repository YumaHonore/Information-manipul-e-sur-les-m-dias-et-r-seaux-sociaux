/**
 * FAKEGUARD RDC - CHARTS.JS
 * Graphiques interactifs avec Chart.js
 */

// Palette de couleurs FakeGuard
const CHART_COLORS = {
  primary: '#1a237e',
  danger: '#d32f2f',
  warning: '#ffab00',
  success: '#00c853',
  info: '#0288d1',
  purple: '#7b1fa2',
  teal: '#00796b',
  orange: '#ff6f00',
  facebook: '#1877f2',
  twitter: '#1da1f2',
  whatsapp: '#25d366',
  tiktok: '#010101',
  youtube: '#ff0000',
  blog: '#7b1fa2'
};

const CHART_ALPHA = (color, alpha = 0.15) => {
  const hex = color.replace('#','');
  const r = parseInt(hex.substr(0,2),16);
  const g = parseInt(hex.substr(2,2),16);
  const b = parseInt(hex.substr(4,2),16);
  return `rgba(${r},${g},${b},${alpha})`;
};

// Defaults globaux Chart.js
function initChartDefaults() {
  if (typeof Chart === 'undefined') return;
  const theme = document.documentElement.getAttribute('data-theme');
  const isDark = theme === 'dark';
  Chart.defaults.color = isDark ? '#9fa8da' : '#6c757d';
  Chart.defaults.borderColor = isDark ? '#283060' : '#e0e6ef';
  Chart.defaults.font.family = "'Segoe UI', Arial, sans-serif";
  Chart.defaults.font.size = 12;
  Chart.defaults.plugins.legend.position = 'bottom';
  Chart.defaults.plugins.legend.labels.padding = 16;
  Chart.defaults.plugins.legend.labels.usePointStyle = true;
  Chart.defaults.plugins.tooltip.backgroundColor = isDark ? '#1a1f3a' : '#fff';
  Chart.defaults.plugins.tooltip.titleColor = isDark ? '#e8eaf6' : '#1a1a2e';
  Chart.defaults.plugins.tooltip.bodyColor = isDark ? '#9fa8da' : '#6c757d';
  Chart.defaults.plugins.tooltip.borderColor = isDark ? '#283060' : '#e0e6ef';
  Chart.defaults.plugins.tooltip.borderWidth = 1;
  Chart.defaults.plugins.tooltip.padding = 12;
  Chart.defaults.plugins.tooltip.cornerRadius = 10;
}

// ============================================================
// GRAPHIQUE ÉVOLUTION MENSUELLE (Dashboard)
// ============================================================
function createMonthlyChart(canvasId) {
  const ctx = document.getElementById(canvasId);
  if (!ctx || typeof Chart === 'undefined') return null;
  initChartDefaults();

  const labels = ['Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc', 'Jan'];
  const fakNews = [34, 45, 38, 67, 72, 58, 89];
  const signalements = [18, 28, 22, 45, 50, 39, 62];
  const analyses = [55, 80, 65, 110, 115, 95, 142];

  return new Chart(ctx, {
    type: 'line',
    data: {
      labels,
      datasets: [
        {
          label: '🚫 Fake News',
          data: fakNews,
          borderColor: CHART_COLORS.danger,
          backgroundColor: CHART_ALPHA(CHART_COLORS.danger, 0.1),
          tension: 0.4,
          fill: true,
          pointBackgroundColor: CHART_COLORS.danger,
          pointRadius: 5,
          pointHoverRadius: 7
        },
        {
          label: '📢 Signalements',
          data: signalements,
          borderColor: CHART_COLORS.warning,
          backgroundColor: CHART_ALPHA(CHART_COLORS.warning, 0.1),
          tension: 0.4,
          fill: true,
          pointBackgroundColor: CHART_COLORS.warning,
          pointRadius: 5,
          pointHoverRadius: 7
        },
        {
          label: '🔍 Analyses',
          data: analyses,
          borderColor: CHART_COLORS.primary,
          backgroundColor: CHART_ALPHA(CHART_COLORS.primary, 0.1),
          tension: 0.4,
          fill: true,
          pointBackgroundColor: CHART_COLORS.primary,
          pointRadius: 5,
          pointHoverRadius: 7
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: { position: 'top' },
        tooltip: {
          callbacks: {
            label: ctx => ` ${ctx.dataset.label}: ${ctx.parsed.y}`
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: { drawBorder: false },
          ticks: { stepSize: 20 }
        },
        x: {
          grid: { display: false }
        }
      }
    }
  });
}

// ============================================================
// GRAPHIQUE RÉSEAUX SOCIAUX (Donut)
// ============================================================
function createSocialChart(canvasId) {
  const ctx = document.getElementById(canvasId);
  if (!ctx || typeof Chart === 'undefined') return null;
  initChartDefaults();

  return new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ['Facebook', 'WhatsApp', 'Twitter/X', 'TikTok', 'YouTube', 'Blog/Web'],
      datasets: [{
        data: [312, 267, 189, 145, 78, 54],
        backgroundColor: [
          CHART_COLORS.facebook,
          CHART_COLORS.whatsapp,
          CHART_COLORS.twitter,
          CHART_COLORS.tiktok,
          CHART_COLORS.youtube,
          CHART_COLORS.blog
        ],
        borderWidth: 3,
        borderColor: 'var(--card-bg)',
        hoverBorderWidth: 4,
        hoverOffset: 8
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '68%',
      plugins: {
        legend: { position: 'right' },
        tooltip: {
          callbacks: {
            label: ctx => {
              const total = ctx.dataset.data.reduce((a,b)=>a+b,0);
              const pct = ((ctx.parsed/total)*100).toFixed(1);
              return ` ${ctx.label}: ${ctx.parsed} (${pct}%)`;
            }
          }
        }
      }
    }
  });
}

// ============================================================
// GRAPHIQUE STATUTS (Bar)
// ============================================================
function createStatusChart(canvasId) {
  const ctx = document.getElementById(canvasId);
  if (!ctx || typeof Chart === 'undefined') return null;
  initChartDefaults();

  return new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Faux', 'Suspect', 'Manipulé', 'Fiable'],
      datasets: [{
        label: 'Publications',
        data: [425, 234, 178, 208],
        backgroundColor: [
          CHART_ALPHA(CHART_COLORS.danger, 0.8),
          CHART_ALPHA(CHART_COLORS.warning, 0.8),
          CHART_ALPHA(CHART_COLORS.purple, 0.8),
          CHART_ALPHA(CHART_COLORS.success, 0.8)
        ],
        borderColor: [
          CHART_COLORS.danger,
          CHART_COLORS.warning,
          CHART_COLORS.purple,
          CHART_COLORS.success
        ],
        borderWidth: 2,
        borderRadius: 8,
        borderSkipped: false
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: ctx => ` ${ctx.parsed.y} publications`
          }
        }
      },
      scales: {
        y: { beginAtZero: true, grid: { drawBorder: false } },
        x: { grid: { display: false } }
      }
    }
  });
}

// ============================================================
// GRAPHIQUE PROVINCES (Horizontal Bar)
// ============================================================
function createProvinceChart(canvasId) {
  const ctx = document.getElementById(canvasId);
  if (!ctx || typeof Chart === 'undefined') return null;
  initChartDefaults();

  const provinces = ['Kinshasa','Nord-Kivu','Katanga','Kasaï','Sud-Kivu','Maniema','Équateur','Autres'];
  const data = [285, 167, 134, 98, 87, 45, 38, 191];

  return new Chart(ctx, {
    type: 'bar',
    data: {
      labels: provinces,
      datasets: [{
        label: 'Fake News',
        data,
        backgroundColor: [
          CHART_COLORS.danger,
          CHART_COLORS.orange,
          CHART_COLORS.warning,
          CHART_COLORS.purple,
          CHART_COLORS.info,
          CHART_COLORS.teal,
          CHART_COLORS.success,
          CHART_COLORS.primary
        ].map(c => CHART_ALPHA(c, 0.8)),
        borderColor: [
          CHART_COLORS.danger,
          CHART_COLORS.orange,
          CHART_COLORS.warning,
          CHART_COLORS.purple,
          CHART_COLORS.info,
          CHART_COLORS.teal,
          CHART_COLORS.success,
          CHART_COLORS.primary
        ],
        borderWidth: 2,
        borderRadius: 6
      }]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false }
      },
      scales: {
        x: { beginAtZero: true, grid: { drawBorder: false } },
        y: { grid: { display: false } }
      }
    }
  });
}

// ============================================================
// GRAPHIQUE ANNUEL (Line comparatif)
// ============================================================
function createYearlyChart(canvasId) {
  const ctx = document.getElementById(canvasId);
  if (!ctx || typeof Chart === 'undefined') return null;
  initChartDefaults();

  return new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['2021', '2023', '2023', '2024', '2025', '2026'],
      datasets: [
        {
          label: 'Fake News détectées',
          data: [120, 210, 345, 480, 620, 837],
          borderColor: CHART_COLORS.danger,
          backgroundColor: CHART_ALPHA(CHART_COLORS.danger, 0.08),
          tension: 0.4,
          fill: true,
          pointRadius: 6,
          pointHoverRadius: 9
        },
        {
          label: 'Signalements',
          data: [80, 145, 230, 310, 420, 312],
          borderColor: CHART_COLORS.info,
          backgroundColor: CHART_ALPHA(CHART_COLORS.info, 0.08),
          tension: 0.4,
          fill: true,
          pointRadius: 6,
          pointHoverRadius: 9
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: { legend: { position: 'top' } },
      scales: {
        y: { beginAtZero: true },
        x: { grid: { display: false } }
      }
    }
  });
}

// ============================================================
// GRAPHIQUE RISQUES (Radar)
// ============================================================
function createRiskRadar(canvasId) {
  const ctx = document.getElementById(canvasId);
  if (!ctx || typeof Chart === 'undefined') return null;
  initChartDefaults();

  return new Chart(ctx, {
    type: 'radar',
    data: {
      labels: ['Politique', 'Santé', 'Économie', 'Sécurité', 'Social', 'Technologie'],
      datasets: [
        {
          label: 'Ce mois',
          data: [85, 72, 68, 90, 55, 45],
          borderColor: CHART_COLORS.danger,
          backgroundColor: CHART_ALPHA(CHART_COLORS.danger, 0.15),
          pointBackgroundColor: CHART_COLORS.danger
        },
        {
          label: 'Mois précédent',
          data: [70, 60, 75, 80, 45, 38],
          borderColor: CHART_COLORS.primary,
          backgroundColor: CHART_ALPHA(CHART_COLORS.primary, 0.1),
          pointBackgroundColor: CHART_COLORS.primary
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        r: {
          beginAtZero: true,
          max: 100,
          grid: { circular: true }
        }
      }
    }
  });
}

// ============================================================
// GRAPHIQUE MINI (Sparkline)
// ============================================================
function createSparkline(canvasId, data, color) {
  const ctx = document.getElementById(canvasId);
  if (!ctx || typeof Chart === 'undefined') return null;

  return new Chart(ctx, {
    type: 'line',
    data: {
      labels: data.map((_,i) => i),
      datasets: [{
        data,
        borderColor: color,
        backgroundColor: CHART_ALPHA(color, 0.1),
        tension: 0.4,
        fill: true,
        pointRadius: 0,
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false }, tooltip: { enabled: false } },
      scales: { x: { display: false }, y: { display: false, beginAtZero: true } }
    }
  });
}

// ============================================================
// GRAPHIQUE ENTONNOIR ANALYSE
// ============================================================
function createAnalyseChart(canvasId, score) {
  const ctx = document.getElementById(canvasId);
  if (!ctx || typeof Chart === 'undefined') return null;
  initChartDefaults();

  const color = score >= 70 ? CHART_COLORS.danger :
                score >= 40 ? CHART_COLORS.warning :
                CHART_COLORS.success;

  return new Chart(ctx, {
    type: 'doughnut',
    data: {
      datasets: [{
        data: [score, 100 - score],
        backgroundColor: [color, CHART_ALPHA(color, 0.1)],
        borderWidth: 0,
        cutout: '75%'
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: true,
      plugins: {
        legend: { display: false },
        tooltip: { enabled: false }
      }
    }
  });
}

// ============================================================
// GRAPHIQUE COMPARAISON (multi-bar groupée)
// ============================================================
function createComparisonChart(canvasId) {
  const ctx = document.getElementById(canvasId);
  if (!ctx || typeof Chart === 'undefined') return null;
  initChartDefaults();

  const months = ['Oct', 'Nov', 'Déc', 'Jan'];
  return new Chart(ctx, {
    type: 'bar',
    data: {
      labels: months,
      datasets: [
        {
          label: 'Fake News',
          data: [67, 72, 58, 89],
          backgroundColor: CHART_ALPHA(CHART_COLORS.danger, 0.85),
          borderColor: CHART_COLORS.danger,
          borderWidth: 1,
          borderRadius: 6
        },
        {
          label: 'Signalements',
          data: [45, 50, 39, 62],
          backgroundColor: CHART_ALPHA(CHART_COLORS.warning, 0.85),
          borderColor: CHART_COLORS.warning,
          borderWidth: 1,
          borderRadius: 6
        },
        {
          label: 'Analyses',
          data: [110, 115, 95, 142],
          backgroundColor: CHART_ALPHA(CHART_COLORS.primary, 0.85),
          borderColor: CHART_COLORS.primary,
          borderWidth: 1,
          borderRadius: 6
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: { legend: { position: 'top' } },
      scales: {
        y: { beginAtZero: true, grid: { drawBorder: false } },
        x: { grid: { display: false } }
      }
    }
  });
}

// ============================================================
// GRAPHIQUE POLAR AREA
// ============================================================
function createPolarChart(canvasId) {
  const ctx = document.getElementById(canvasId);
  if (!ctx || typeof Chart === 'undefined') return null;
  initChartDefaults();

  return new Chart(ctx, {
    type: 'polarArea',
    data: {
      labels: ['Politique', 'Santé', 'Économie', 'Sécurité', 'Technologie', 'Social'],
      datasets: [{
        data: [285, 198, 167, 134, 98, 87],
        backgroundColor: [
          CHART_ALPHA(CHART_COLORS.danger, 0.8),
          CHART_ALPHA(CHART_COLORS.success, 0.8),
          CHART_ALPHA(CHART_COLORS.warning, 0.8),
          CHART_ALPHA(CHART_COLORS.primary, 0.8),
          CHART_ALPHA(CHART_COLORS.info, 0.8),
          CHART_ALPHA(CHART_COLORS.purple, 0.8)
        ],
        borderColor: 'var(--card-bg)',
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { position: 'right' } }
    }
  });
}

// ============================================================
// DESTROY ALL CHARTS (pour refresh theme)
// ============================================================
function destroyAllCharts() {
  Chart.helpers.each(Chart.instances, chart => chart.destroy());
}

// ============================================================
// REFRESH CHARTS THEME
// ============================================================
function refreshChartsTheme() {
  initChartDefaults();
  // Redessiner si possible
}

window.CHART_COLORS = CHART_COLORS;
window.createMonthlyChart = createMonthlyChart;
window.createSocialChart = createSocialChart;
window.createStatusChart = createStatusChart;
window.createProvinceChart = createProvinceChart;
window.createYearlyChart = createYearlyChart;
window.createRiskRadar = createRiskRadar;
window.createSparkline = createSparkline;
window.createAnalyseChart = createAnalyseChart;
window.createComparisonChart = createComparisonChart;
window.createPolarChart = createPolarChart;
window.initChartDefaults = initChartDefaults;
