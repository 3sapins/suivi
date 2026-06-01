<?php
// ═══════════════════════════════════════════════════════════
// PSPS — API REST
// ═══════════════════════════════════════════════════════════
require_once 'config.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$user = requireAuth();
$role = $user['role'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$db = getDB();

// Router
try {
    match($action) {
        // Lecture
        'get_situations'  => getSituations($db, $role, $user),
        'get_situation'   => getSituation($db, $role, $user),
        'get_journal'     => getJournal($db, $role, $user),
        'get_tasks'       => getTasks($db, $role, $user),
        'get_planning'    => getPlanning($db),
        'get_seances'     => getSeances($db),
        'get_users'       => getUsers($db),
        // Écriture
        'create_situation'=> createSituation($db, $role, $user),
        'update_situation'=> updateSituation($db, $role, $user),
        'add_journal'     => addJournal($db, $role, $user),
        'create_rdv'      => createRdv($db, $role, $user),
        'update_rdv_note' => updateRdvNote($db, $role, $user),
        'save_seance'     => saveSeance($db, $role, $user),
        'done_task'       => doneTask($db, $role, $user),
        'add_planning'    => addPlanning($db, $role),
        'remove_planning' => removePlanning($db, $role),
        // Auth
        'me'              => jsonOk($user),
        default           => jsonError('Action inconnue: '.$action)
    };
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}

// ─── GET SITUATIONS ───────────────────────────────────────
function getSituations(PDO $db, string $role, array $user): void {
    $where = '1=1';
    $params = [];
    if ($role === 'enseignant') {
        $where = 's.visible_enseignant = 1';
    }
    $sql = "SELECT s.id, s.code, s.prenom, s.classe, s.nature, s.statut,
                   s.prochain_pas, s.date_prochain_pas, s.visible_enseignant,
                   s.visible_direction, s.date_ouverture, s.resume,
                   CONCAT(u.prenom,' ',u.nom) AS porteur_nom, u.id AS porteur_id
            FROM situations s
            LEFT JOIN utilisateurs u ON s.porteur_id = u.id
            WHERE $where AND (s.date_fermeture IS NULL OR s.statut != 'Fermé' OR s.date_ouverture >= DATE_SUB(NOW(), INTERVAL 30 DAY))
            ORDER BY FIELD(s.statut,'Urgent','Ouvert','En cours','Veille','Fermé'), s.date_ouverture DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
    // Masquer les notes selon le rôle
    foreach ($rows as &$r) {
        if (!canSeeNote('psy',   $role)) unset($r['note_psy']);
        if (!canSeeNote('inf',   $role)) unset($r['note_infirmiere']);
        if (!canSeeNote('doyen', $role)) unset($r['note_doyen']);
    }
    jsonOk($rows);
}

function getSituation(PDO $db, string $role, array $user): void {
    $id = intval($_GET['id'] ?? 0);
    $stmt = $db->prepare("SELECT s.*, CONCAT(u.prenom,' ',u.nom) AS porteur_nom
                          FROM situations s
                          LEFT JOIN utilisateurs u ON s.porteur_id = u.id
                          WHERE s.id = ?");
    $stmt->execute([$id]);
    $sit = $stmt->fetch();
    if (!$sit) jsonError('Situation introuvable', 404);
    if (!canSeeNote('psy',   $role)) $sit['note_psy'] = null;
    if (!canSeeNote('inf',   $role)) $sit['note_infirmiere'] = null;
    if (!canSeeNote('doyen', $role)) $sit['note_doyen'] = null;
    jsonOk($sit);
}

// ─── GET JOURNAL ──────────────────────────────────────────
function getJournal(PDO $db, string $role, array $user): void {
    $sitId = intval($_GET['situation_id'] ?? 0);
    $stmt = $db->prepare("SELECT j.*, CONCAT(u.prenom,' ',u.nom) AS auteur_nom
                          FROM journal j
                          JOIN utilisateurs u ON j.auteur_id = u.id
                          WHERE j.situation_id = ?
                          ORDER BY j.date_entree DESC");
    $stmt->execute([$sitId]);
    $entries = $stmt->fetchAll();
    $filtered = array_filter($entries, fn($e) => canSeeJournalEntry($e, $role));
    jsonOk(array_values($filtered));
}

// ─── GET TASKS ────────────────────────────────────────────
function getTasks(PDO $db, string $role, array $user): void {
    $where = 't.faite = 0';
    $params = [];
    if (!in_array($role, ['doyen','mediateur'])) {
        $where .= ' AND t.qui_id = ?';
        $params[] = $user['id'];
    }
    $stmt = $db->prepare("SELECT t.*, s.code, s.prenom
                          FROM taches t
                          LEFT JOIN situations s ON t.situation_id = s.id
                          WHERE $where
                          ORDER BY t.echeance ASC");
    $stmt->execute($params);
    jsonOk($stmt->fetchAll());
}

// ─── GET PLANNING ─────────────────────────────────────────
function getPlanning(PDO $db): void {
    $stmt = $db->query("SELECT * FROM planification WHERE annulee = 0 ORDER BY date_prevue ASC");
    jsonOk($stmt->fetchAll());
}

// ─── GET SÉANCES ──────────────────────────────────────────
function getSeances(PDO $db): void {
    $stmt = $db->query("SELECT s.*, CONCAT(u.prenom,' ',u.nom) AS animateur_nom
                        FROM seances s
                        LEFT JOIN utilisateurs u ON s.animateur_id = u.id
                        ORDER BY s.date_seance DESC LIMIT 20");
    jsonOk($stmt->fetchAll());
}

// ─── GET USERS ────────────────────────────────────────────
function getUsers(PDO $db): void {
    $stmt = $db->query("SELECT id, nom, prenom, role, CONCAT(prenom,' ',nom) AS nom_complet FROM utilisateurs WHERE actif=1 ORDER BY prenom");
    jsonOk($stmt->fetchAll());
}

// ─── CREATE SITUATION ─────────────────────────────────────
function createSituation(PDO $db, string $role, array $user): void {
    if (!in_array($role, ['mediateur','doyen','psy','infirmiere'])) jsonError('Accès refusé', 403);
    $d = json_decode(file_get_contents('php://input'), true);
    // Générer le code
    $year = date('Y');
    $stmt = $db->query("SELECT COUNT(*) FROM situations WHERE code LIKE 'MED-{$year}-%'");
    $count = $stmt->fetchColumn() + 1;
    $code = "MED-{$year}-" . str_pad($count, 3, '0', STR_PAD_LEFT);
    $stmt = $db->prepare("INSERT INTO situations
        (code, prenom, classe, nature, statut, porteur_id, resume, prochain_pas,
         date_prochain_pas, visible_enseignant, visible_direction, date_ouverture)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,CURDATE())");
    $stmt->execute([
        $code, $d['prenom'], $d['classe'], $d['nature'],
        $d['statut'] ?? 'Ouvert', $d['porteur_id'] ?: $user['id'],
        $d['resume'] ?? '', $d['prochain_pas'] ?? '',
        $d['date_prochain_pas'] ?: null,
        intval($d['visible_enseignant'] ?? 0),
        intval($d['visible_direction'] ?? 0),
    ]);
    $sitId = $db->lastInsertId();
    // Entrée journal initiale
    if (!empty($d['resume'])) {
        $stmt2 = $db->prepare("INSERT INTO journal (situation_id,auteur_id,type,texte) VALUES (?,?,'action',?)");
        $stmt2->execute([$sitId, $user['id'], 'Ouverture de situation : '.$d['resume']]);
    }
    jsonOk(['code' => $code, 'id' => $sitId]);
}

// ─── UPDATE SITUATION ─────────────────────────────────────
function updateSituation(PDO $db, string $role, array $user): void {
    $d = json_decode(file_get_contents('php://input'), true);
    $id = intval($d['id'] ?? 0);
    $field = $d['field'] ?? '';
    $value = $d['value'] ?? '';
    $allowed = ['statut','prochain_pas','date_prochain_pas','resume','visible_enseignant','visible_direction','note_psy','note_infirmiere','note_doyen','porteur_id'];
    if (!in_array($field, $allowed)) jsonError('Champ non autorisé');
    // Vérifications de rôle
    if ($field === 'note_psy'        && $role !== 'psy')        jsonError('Accès refusé', 403);
    if ($field === 'note_infirmiere' && $role !== 'infirmiere') jsonError('Accès refusé', 403);
    if ($field === 'note_doyen'      && $role !== 'doyen')      jsonError('Accès refusé', 403);
    $stmt = $db->prepare("UPDATE situations SET $field = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$value, $id]);
    // Journal automatique pour changement de statut
    if ($field === 'statut') {
        $stmt2 = $db->prepare("INSERT INTO journal (situation_id,auteur_id,type,texte) VALUES (?,?,'statut',?)");
        $stmt2->execute([$id, $user['id'], 'Statut → '.$value]);
    }
    jsonOk();
}

// ─── ADD JOURNAL ──────────────────────────────────────────
function addJournal(PDO $db, string $role, array $user): void {
    $d = json_decode(file_get_contents('php://input'), true);
    $stmt = $db->prepare("INSERT INTO journal
        (situation_id, auteur_id, type, texte, confidentiel_psy, confidentiel_inf,
         confidentiel_doy, cache_enseignant)
        VALUES (?,?,?,?,?,?,?,?)");
    $stmt->execute([
        intval($d['situation_id']),
        $user['id'],
        $d['type'],
        $d['texte'],
        intval($d['confidentiel_psy'] ?? 0),
        intval($d['confidentiel_inf'] ?? 0),
        intval($d['confidentiel_doy'] ?? 0),
        intval($d['cache_enseignant'] ?? 0),
    ]);
    jsonOk(['id' => $db->lastInsertId(), 'date' => date('d.m.Y H:i')]);
}

// ─── CREATE RDV ───────────────────────────────────────────
function createRdv(PDO $db, string $role, array $user): void {
    $d = json_decode(file_get_contents('php://input'), true);
    // 1. Créer l'entrée journal
    $texte = '📅 '.($d['titre'] ?? 'RDV').' — '.$d['date_rdv'].' à '.$d['heure'];
    if (!empty($d['lieu'])) $texte .= ' · '.$d['lieu'];
    if (!empty($d['participants'])) $texte .= ' | Participants: '.$d['participants'];
    $stmtJ = $db->prepare("INSERT INTO journal (situation_id,auteur_id,type,texte) VALUES (?,?,'rdv',?)");
    $stmtJ->execute([intval($d['situation_id']), $user['id'], $texte]);
    $journalId = $db->lastInsertId();
    // 2. Créer le RDV
    $stmt = $db->prepare("INSERT INTO rdv
        (situation_id,auteur_id,journal_id,titre,date_rdv,heure,duree,lieu,participants)
        VALUES (?,?,?,?,?,?,?,?,?)");
    $stmt->execute([
        intval($d['situation_id']), $user['id'], $journalId,
        $d['titre'] ?? 'RDV', $d['date_rdv'], $d['heure'],
        $d['duree'] ?? '1 heure', $d['lieu'] ?? '', $d['participants'] ?? ''
    ]);
    jsonOk(['rdv_id' => $db->lastInsertId(), 'journal_id' => $journalId, 'texte' => $texte]);
}

// ─── UPDATE RDV NOTE ──────────────────────────────────────
function updateRdvNote(PDO $db, string $role, array $user): void {
    $d = json_decode(file_get_contents('php://input'), true);
    $jId = intval($d['journal_id'] ?? 0);
    // Ajouter une note de suivi liée au RDV
    $stmt = $db->prepare("INSERT INTO journal (situation_id,auteur_id,type,texte) VALUES (?,?,'note',?)");
    $stmt->execute([intval($d['situation_id']), $user['id'], '📝 Compte-rendu RDV : '.$d['notes']]);
    jsonOk(['id' => $db->lastInsertId()]);
}

// ─── SAVE SÉANCE ──────────────────────────────────────────
function saveSeance(PDO $db, string $role, array $user): void {
    if (!in_array($role, ['mediateur','doyen','psy','infirmiere'])) jsonError('Accès refusé', 403);
    $d = json_decode(file_get_contents('php://input'), true);
    $db->beginTransaction();
    try {
        // 1. Créer la séance
        $stmt = $db->prepare("INSERT INTO seances
            (type_seance,date_seance,heure_debut,heure_fin,lieu,animateur_id,redacteur_id,statut,prochaine_date,prochaine_heure,prochain_lieu)
            VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([
            $d['type'], $d['date'], $d['heure_debut'], $d['heure_fin'],
            $d['lieu'], $user['id'], $user['id'], 'enregistree',
            $d['prochaine_date'] ?: null, $d['prochaine_heure'] ?: null, $d['prochain_lieu'] ?? ''
        ]);
        $seanceId = $db->lastInsertId();
        // 2. Présences
        foreach (($d['presences'] ?? []) as $pres) {
            $stmt2 = $db->prepare("INSERT INTO seance_presences (seance_id,user_id,statut) VALUES (?,?,?)");
            $stmt2->execute([$seanceId, intval($pres['user_id']), $pres['statut']]);
        }
        // 3. Situations abordées + notes journal
        foreach (($d['situations'] ?? []) as $ss) {
            $stmt3 = $db->prepare("INSERT INTO seance_situations (seance_id,situation_id,discussion) VALUES (?,?,?)");
            $stmt3->execute([$seanceId, intval($ss['situation_id']), $ss['discussion'] ?? '']);
            if (!empty($ss['discussion'])) {
                $stmt4 = $db->prepare("INSERT INTO journal (situation_id,auteur_id,type,texte) VALUES (?,?,'seance',?)");
                $stmt4->execute([intval($ss['situation_id']), $user['id'], '[Séance '.$d['date'].'] '.$ss['discussion']]);
            }
        }
        // 4. Points de discussion
        foreach (($d['points'] ?? []) as $i => $pt) {
            $stmt5 = $db->prepare("INSERT INTO seance_points (seance_id,ordre,titre,notes) VALUES (?,?,?,?)");
            $stmt5->execute([$seanceId, $i+1, $pt['titre'], $pt['notes'] ?? '']);
        }
        // 5. Tâches → Solution C
        foreach (($d['taches'] ?? []) as $t) {
            $stmt6 = $db->prepare("INSERT INTO taches (quoi,qui_id,qui_nom,echeance,seance_id,source) VALUES (?,?,?,?,?,?)");
            $stmt6->execute([$t['quoi'], $t['qui_id'] ?? null, $t['qui_nom'] ?? '', $t['echeance'] ?: null, $seanceId, 'séance']);
        }
        $db->commit();
        jsonOk(['seance_id' => $seanceId]);
    } catch (Exception $e) {
        $db->rollBack();
        throw $e;
    }
}

// ─── DONE TASK ────────────────────────────────────────────
function doneTask(PDO $db, string $role, array $user): void {
    $d = json_decode(file_get_contents('php://input'), true);
    $stmt = $db->prepare("UPDATE taches SET faite=1, date_faite=CURDATE() WHERE id=?");
    $stmt->execute([intval($d['id'])]);
    jsonOk();
}

// ─── ADD PLANNING ─────────────────────────────────────────
function addPlanning(PDO $db, string $role): void {
    if (!in_array($role, ['mediateur','doyen'])) jsonError('Accès refusé', 403);
    $d = json_decode(file_get_contents('php://input'), true);
    $stmt = $db->prepare("INSERT INTO planification (type_seance,date_prevue,heure_debut,heure_fin,lieu,participants,note_odj,invitation_envoyee) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->execute([$d['type'], $d['date'], $d['heure_debut'], $d['heure_fin'], $d['lieu'] ?? '', $d['participants'] ?? '', $d['note'] ?? '', intval($d['envoye'] ?? 0)]);
    jsonOk(['id' => $db->lastInsertId()]);
}

// ─── REMOVE PLANNING ──────────────────────────────────────
function removePlanning(PDO $db, string $role): void {
    if (!in_array($role, ['mediateur','doyen'])) jsonError('Accès refusé', 403);
    $d = json_decode(file_get_contents('php://input'), true);
    $stmt = $db->prepare("UPDATE planification SET annulee=1 WHERE id=?");
    $stmt->execute([intval($d['id'])]);
    jsonOk();
}
