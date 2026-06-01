<?php
// ═══════════════════════════════════════════════════════════
// PSPS — Génération PV en belle mise en page
// ═══════════════════════════════════════════════════════════
require_once 'config.php';
$user = requireAuth();
$db = getDB();
$seanceId = intval($_GET['id'] ?? 0);
if (!$seanceId) { header('Location: app.php'); exit; }

// Charger la séance
$stmt = $db->prepare("SELECT s.*, CONCAT(a.prenom,' ',a.nom) AS animateur_nom, CONCAT(r.prenom,' ',r.nom) AS redacteur_nom
                      FROM seances s
                      LEFT JOIN utilisateurs a ON s.animateur_id = a.id
                      LEFT JOIN utilisateurs r ON s.redacteur_id = r.id
                      WHERE s.id = ?");
$stmt->execute([$seanceId]);
$seance = $stmt->fetch();
if (!$seance) { header('Location: app.php'); exit; }

// Présences
$stmt = $db->prepare("SELECT sp.statut, CONCAT(u.prenom,' ',u.nom) AS nom
                      FROM seance_presences sp
                      JOIN utilisateurs u ON sp.user_id = u.id
                      WHERE sp.seance_id = ? ORDER BY sp.statut, u.prenom");
$stmt->execute([$seanceId]);
$presences = $stmt->fetchAll();

// Situations abordées
$stmt = $db->prepare("SELECT ss.discussion, sit.code, sit.prenom, sit.classe, sit.statut, sit.nature,
                             CONCAT(u.prenom,' ',u.nom) AS porteur_nom
                      FROM seance_situations ss
                      JOIN situations sit ON ss.situation_id = sit.id
                      LEFT JOIN utilisateurs u ON sit.porteur_id = u.id
                      WHERE ss.seance_id = ?");
$stmt->execute([$seanceId]);
$situations = $stmt->fetchAll();

// Points de discussion
$stmt = $db->prepare("SELECT * FROM seance_points WHERE seance_id = ? ORDER BY ordre");
$stmt->execute([$seanceId]);
$points = $stmt->fetchAll();

// Tâches
$stmt = $db->prepare("SELECT t.quoi, t.qui_nom, t.echeance, t.faite
                      FROM taches t WHERE t.seance_id = ? ORDER BY t.echeance");
$stmt->execute([$seanceId]);
$taches = $stmt->fetchAll();

$dateSeance = date('d.m.Y', strtotime($seance['date_seance']));
$mois = ['01'=>'janvier','02'=>'février','03'=>'mars','04'=>'avril','05'=>'mai','06'=>'juin',
         '07'=>'juillet','08'=>'août','09'=>'septembre','10'=>'octobre','11'=>'novembre','12'=>'décembre'];
$dateSeanceLong = ltrim(date('d', strtotime($seance['date_seance'])), '0').' '.
                  $mois[date('m', strtotime($seance['date_seance']))].' '.
                  date('Y', strtotime($seance['date_seance']));

$statusColors = ['Urgent'=>'#8b1a1a','Ouvert'=>'#2d5a3d','En cours'=>'#7c5a1a','Veille'=>'#1a4a6b','Fermé'=>'#4a4a48'];
$statusBg = ['Urgent'=>'#fde8e8','Ouvert'=>'#e8f0eb','En cours'=>'#fdf0d8','Veille'=>'#ddeef8','Fermé'=>'#eeede9'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>PV — <?= htmlspecialchars($seance['type_seance']) ?> — <?= $dateSeance ?></title>
<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap');
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:#f4f3ef;color:#1a1916;font-size:13px;line-height:1.6}
.page{max-width:800px;margin:0 auto;background:#fff;min-height:100vh}
/* EN-TÊTE */
.pv-head{background:linear-gradient(135deg,#1a4a6b 0%,#2d5a3d 100%);color:#fff;padding:32px 40px}
.pv-head-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px}
.pv-school{font-size:10px;opacity:.7;letter-spacing:.12em;text-transform:uppercase;margin-bottom:6px}
.pv-title{font-family:'DM Serif Display',serif;font-size:28px;font-weight:400;margin-bottom:4px;letter-spacing:-.01em}
.pv-type{font-size:15px;opacity:.85;font-weight:500}
.pv-confidential{background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.3);border-radius:6px;padding:5px 10px;font-size:10px;letter-spacing:.06em;text-transform:uppercase;font-weight:600;opacity:.9}
.pv-meta{display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:12px;padding-top:16px;border-top:1px solid rgba(255,255,255,.2)}
.pv-meta-item{font-size:11px}
.pv-meta-label{opacity:.6;text-transform:uppercase;letter-spacing:.06em;font-size:9px;font-weight:600;margin-bottom:2px}
.pv-meta-value{font-weight:500;font-size:12px}
/* CORPS */
.pv-body{padding:32px 40px}
/* SECTIONS */
.section{margin-bottom:28px}
.section-title{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#9c9a92;border-bottom:1px solid #e2e0d8;padding-bottom:8px;margin-bottom:14px;display:flex;align-items:center;gap:8px}
.section-title span{font-size:14px}
/* PRÉSENCES */
.presences{display:flex;flex-wrap:wrap;gap:6px}
.presence-chip{display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:20px;font-size:12px;font-weight:500}
.presence-chip.present{background:#e8f0eb;color:#2d5a3d}
.presence-chip.excuse{background:#fdf8f0;color:#7c5a1a;text-decoration:line-through}
.presence-chip.absent{background:#f4f3ef;color:#9c9a92}
.presence-dot{width:6px;height:6px;border-radius:50%}
/* SITUATIONS */
.sit-card{border:1px solid #e2e0d8;border-radius:10px;overflow:hidden;margin-bottom:10px}
.sit-card:last-child{margin-bottom:0}
.sit-header{padding:10px 16px;display:flex;align-items:center;gap:10px;border-bottom:1px solid #e2e0d8}
.sit-code{font-family:'DM Mono',monospace;font-size:11px;color:#9c9a92;flex-shrink:0}
.sit-name{font-weight:600;font-size:14px;flex:1}
.sit-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:600}
.sit-porteur{font-size:12px;color:#6b6860}
.sit-body{padding:12px 16px;background:#fafaf8}
.sit-discussion{font-size:13px;color:#1a1916;line-height:1.6}
.sit-no-discussion{font-size:12px;color:#9c9a92;font-style:italic}
/* POINTS */
.point-item{margin-bottom:12px;padding:12px 16px;background:#fafaf8;border-radius:8px;border:1px solid #e2e0d8}
.point-item:last-child{margin-bottom:0}
.point-num{display:inline-flex;width:22px;height:22px;background:#1a4a6b;color:#fff;border-radius:50%;font-size:10px;font-weight:700;align-items:center;justify-content:center;margin-right:8px;flex-shrink:0}
.point-title{font-weight:600;font-size:14px;margin-bottom:6px;display:flex;align-items:center}
.point-notes{font-size:13px;color:#6b6860;line-height:1.6;padding-left:30px}
/* TÂCHES */
.task-table{width:100%;border-collapse:collapse;font-size:12px}
.task-table thead tr{background:#f4f3ef}
.task-table th{text-align:left;padding:8px 12px;font-weight:700;font-size:10px;text-transform:uppercase;letter-spacing:.06em;color:#6b6860;border-bottom:2px solid #e2e0d8}
.task-table td{padding:9px 12px;border-bottom:1px solid #e2e0d8;vertical-align:middle}
.task-table tr:last-child td{border-bottom:none}
.task-check{width:16px;height:16px;border:1.5px solid #ccc9be;border-radius:4px;display:inline-block;vertical-align:middle;margin-right:8px}
.task-who{font-weight:600;color:#2d5a3d}
.task-date-late{color:#8b1a1a;font-weight:600}
/* PROCHAINE SÉANCE */
.next-session{background:#e8f0eb;border:1px solid #c8dccf;border-radius:10px;padding:14px 18px;display:flex;align-items:center;gap:14px}
.next-icon{font-size:24px;flex-shrink:0}
.next-date{font-weight:700;font-size:16px;color:#2d5a3d}
.next-meta{font-size:12px;color:#4a7a55}
/* PIED DE PAGE */
.pv-footer{padding:20px 40px;border-top:1px solid #e2e0d8;display:flex;align-items:center;justify-content:space-between;font-size:11px;color:#9c9a92;background:#fafaf8}
/* BOUTONS d'action (cachés à l'impression) */
.actions-bar{position:fixed;bottom:20px;right:20px;display:flex;gap:10px;z-index:100}
.btn{padding:10px 18px;border-radius:8px;border:none;font-size:13px;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all .15s}
.btn-print{background:#2d5a3d;color:#fff}
.btn-print:hover{background:#234d33}
.btn-back{background:#fff;color:#1a1916;border:1px solid #e2e0d8}
.btn-back:hover{background:#f4f3ef}
@media print {
  body{background:#fff}
  .actions-bar{display:none}
  .page{box-shadow:none}
  .pv-head{-webkit-print-color-adjust:exact;print-color-adjust:exact}
  .sit-header,.point-item,.next-session{-webkit-print-color-adjust:exact;print-color-adjust:exact}
}
</style>
</head>
<body>

<div class="actions-bar">
  <button class="btn btn-back" onclick="history.back()">← Retour</button>
  <button class="btn btn-print" onclick="window.print()">🖨 Imprimer / PDF</button>
</div>

<div class="page">

  <!-- EN-TÊTE -->
  <div class="pv-head">
    <div class="pv-head-top">
      <div>
        <div class="pv-school"><?= htmlspecialchars(APP_SCHOOL) ?> — PSPS Réseau Santé</div>
        <div class="pv-title">Procès-verbal</div>
        <div class="pv-type"><?= htmlspecialchars($seance['type_seance']) ?></div>
      </div>
      <div class="pv-confidential">🔒 Confidentiel</div>
    </div>
    <div class="pv-meta">
      <div class="pv-meta-item">
        <div class="pv-meta-label">Date</div>
        <div class="pv-meta-value"><?= $dateSeanceLong ?></div>
      </div>
      <div class="pv-meta-item">
        <div class="pv-meta-label">Horaire</div>
        <div class="pv-meta-value">
          <?= $seance['heure_debut'] ? substr($seance['heure_debut'],0,5) : '—' ?>
          <?= $seance['heure_fin'] ? ' → '.substr($seance['heure_fin'],0,5) : '' ?>
        </div>
      </div>
      <div class="pv-meta-item">
        <div class="pv-meta-label">Lieu</div>
        <div class="pv-meta-value"><?= htmlspecialchars($seance['lieu'] ?? '—') ?></div>
      </div>
      <div class="pv-meta-item">
        <div class="pv-meta-label">Animé par</div>
        <div class="pv-meta-value"><?= htmlspecialchars($seance['animateur_nom'] ?? '—') ?></div>
      </div>
    </div>
  </div>

  <div class="pv-body">

    <!-- PRÉSENCES -->
    <div class="section">
      <div class="section-title"><span>👥</span> Présences</div>
      <div class="presences">
        <?php foreach ($presences as $p): ?>
        <div class="presence-chip <?= $p['statut'] ?>">
          <div class="presence-dot" style="background:<?= $p['statut']==='present'?'#2d5a3d':($p['statut']==='excuse'?'#7c5a1a':'#9c9a92') ?>"></div>
          <?= htmlspecialchars($p['nom']) ?>
        </div>
        <?php endforeach; ?>
        <?php if (!$presences): ?>
        <span style="color:#9c9a92;font-size:12px;font-style:italic">Aucune présence renseignée</span>
        <?php endif; ?>
      </div>
    </div>

    <!-- SITUATIONS ABORDÉES -->
    <?php if ($situations): ?>
    <div class="section">
      <div class="section-title"><span>📁</span> Situations abordées (<?= count($situations) ?>)</div>
      <?php foreach ($situations as $sit):
        $sc = $sit['statut'];
        $col = $statusColors[$sc] ?? '#4a4a48';
        $bg  = $statusBg[$sc]    ?? '#eeede9';
      ?>
      <div class="sit-card">
        <div class="sit-header" style="background:<?= $bg ?>22">
          <span class="sit-code"><?= htmlspecialchars($sit['code']) ?></span>
          <span class="sit-name"><?= htmlspecialchars($sit['prenom']) ?>, <?= htmlspecialchars($sit['classe']) ?></span>
          <span class="sit-badge" style="background:<?= $bg ?>;color:<?= $col ?>"><?= htmlspecialchars($sc) ?></span>
          <span class="sit-porteur">👤 <?= htmlspecialchars($sit['porteur_nom'] ?? '—') ?></span>
        </div>
        <div class="sit-body">
          <?php if (!empty($sit['discussion'])): ?>
          <div class="sit-discussion"><?= nl2br(htmlspecialchars($sit['discussion'])) ?></div>
          <?php else: ?>
          <div class="sit-no-discussion">Aucune discussion particulière renseignée.</div>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- POINTS DE DISCUSSION -->
    <?php if ($points): ?>
    <div class="section">
      <div class="section-title"><span>💬</span> Points traités (<?= count($points) ?>)</div>
      <?php foreach ($points as $i => $pt): ?>
      <div class="point-item">
        <div class="point-title">
          <span class="point-num"><?= $i+1 ?></span>
          <?= htmlspecialchars($pt['titre']) ?>
        </div>
        <?php if (!empty($pt['notes'])): ?>
        <div class="point-notes"><?= nl2br(htmlspecialchars($pt['notes'])) ?></div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- TÂCHES DÉCIDÉES -->
    <div class="section">
      <div class="section-title"><span>✅</span> Tâches décidées (<?= count($taches) ?>)</div>
      <?php if ($taches): ?>
      <table class="task-table">
        <thead><tr>
          <th style="width:30px"></th>
          <th>Responsable</th>
          <th>Tâche</th>
          <th>Pour le</th>
        </tr></thead>
        <tbody>
          <?php foreach ($taches as $t):
            $late = $t['echeance'] && $t['echeance'] < date('Y-m-d') && !$t['faite'];
          ?>
          <tr>
            <td><div class="task-check" style="<?= $t['faite']?'background:#2d5a3d;border-color:#2d5a3d':'' ?>"></div></td>
            <td class="task-who"><?= htmlspecialchars($t['qui_nom'] ?? '—') ?></td>
            <td><?= htmlspecialchars($t['quoi']) ?></td>
            <td class="<?= $late?'task-date-late':'' ?>">
              <?= $t['echeance'] ? date('d.m.Y', strtotime($t['echeance'])) : '—' ?>
              <?= $late ? ' ⚠' : '' ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
      <div style="color:#9c9a92;font-size:12px;font-style:italic">Aucune tâche décidée lors de cette séance.</div>
      <?php endif; ?>
    </div>

    <!-- PROCHAINE SÉANCE -->
    <?php if ($seance['prochaine_date']): ?>
    <div class="section">
      <div class="section-title"><span>📅</span> Prochaine séance</div>
      <div class="next-session">
        <div class="next-icon">📅</div>
        <div>
          <div class="next-date">
            <?php
            $nd = strtotime($seance['prochaine_date']);
            echo ltrim(date('d',$nd),'0').' '.$mois[date('m',$nd)].' '.date('Y',$nd);
            echo $seance['prochaine_heure'] ? ' à '.substr($seance['prochaine_heure'],0,5) : '';
            ?>
          </div>
          <?php if ($seance['prochain_lieu']): ?>
          <div class="next-meta">📍 <?= htmlspecialchars($seance['prochain_lieu']) ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

  </div><!-- /pv-body -->

  <div class="pv-footer">
    <span><?= htmlspecialchars(APP_SCHOOL) ?> — <?= htmlspecialchars(APP_NAME) ?></span>
    <span>CR rédigé par <?= htmlspecialchars($seance['redacteur_nom'] ?? '—') ?> · <?= $dateSeanceLong ?></span>
    <span>Usage interne — Confidentiel</span>
  </div>

</div><!-- /page -->
</body>
</html>
