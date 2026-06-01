<?php
require_once 'config.php';
$user = requireAuth();
$role = $user['role'];
$R_LABELS = ['mediateur'=>'Médiateur','doyen'=>'Doyenne','psy'=>'Psychologue','infirmiere'=>'Infirmière','enseignant'=>'Enseignant'];
$R_COLORS = ['mediateur'=>'#2d5a3d','doyen'=>'#1a4a6b','psy'=>'#5a2d7c','infirmiere'=>'#7c2d2d','enseignant'=>'#4a4a48'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>PSPS Réseau Santé — <?= htmlspecialchars(APP_SCHOOL) ?></title>
<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=DM+Mono:wght@400;500&display=swap');
:root{--bg:#f4f3ef;--sur:#fff;--sur2:#f9f8f5;--brd:#e2e0d8;--tx:#1a1916;--tx2:#6b6860;--tx3:#9c9a92;--ac:#2d5a3d;--acl:#e8f0eb;--acm:#c8dccf;--sw:222px;--so:#2d5a3d;--so-bg:#e8f0eb;--sw2:#7c5a1a;--sw2-bg:#fdf0d8;--sv:#1a4a6b;--sv-bg:#ddeef8;--su:#8b1a1a;--su-bg:#fde8e8;--sf:#4a4a48;--sf-bg:#eeede9;}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--tx);font-size:14px;line-height:1.5;min-height:100vh}
/* TOPBAR */
.topbar{position:fixed;top:0;left:0;right:0;z-index:100;background:#1a1916;height:42px;display:flex;align-items:center;gap:10px;padding:0 16px;font-size:12px;color:#e8e6df}
.tb-role{padding:2px 10px;border-radius:20px;font-size:11px;font-weight:600}
.tb-name{font-weight:500}
.tb-site{color:#6b6860;font-size:11px}
.tb-logout{margin-left:auto;padding:4px 12px;border-radius:6px;border:1px solid #3a3a36;background:transparent;color:#c2c0b6;cursor:pointer;font-size:11px;font-family:'DM Sans',sans-serif}
.tb-logout:hover{background:#2a2a26}
/* APP */
.app{display:flex;min-height:100vh;padding-top:42px}
/* SIDEBAR */
.sidebar{width:var(--sw);position:fixed;top:42px;left:0;bottom:0;background:var(--sur);border-right:1px solid var(--brd);display:flex;flex-direction:column;padding:16px 0;overflow-y:auto}
.slogo{padding:0 16px 14px;border-bottom:1px solid var(--brd);margin-bottom:10px}
.slogo .sch{font-size:10px;color:var(--tx3);font-weight:600;letter-spacing:.05em;text-transform:uppercase}
.slogo .an{font-size:15px;font-weight:600;line-height:1.2;margin-top:2px}
.slogo .as{font-size:11px;color:var(--tx3)}
.nsec{padding:0 8px 4px}
.nlbl{font-size:10px;color:var(--tx3);text-transform:uppercase;letter-spacing:.06em;padding:8px 8px 4px;font-weight:600}
.ni{display:flex;align-items:center;gap:8px;padding:7px 10px;border-radius:7px;cursor:pointer;color:var(--tx2);font-size:13px;transition:all .15s;border:1px solid transparent;margin-bottom:2px}
.ni:hover{background:var(--sur2);color:var(--tx)}.ni.on{background:var(--acl);color:var(--ac);border-color:var(--acm);font-weight:500}
.ni .ico{width:16px;text-align:center;font-size:13px}
.nbadge{margin-left:auto;background:#fde8e8;color:var(--su);font-size:10px;font-weight:700;padding:1px 6px;border-radius:10px}
.suser{margin-top:auto;padding:12px 16px;border-top:1px solid var(--brd);display:flex;align-items:center;gap:10px}
.uav{width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;flex-shrink:0;color:#fff}
.un{font-size:12px;font-weight:500}.ut{font-size:10px;color:var(--tx3)}
/* MAIN */
.main{margin-left:var(--sw);flex:1;padding:24px 26px;max-width:calc(100% - var(--sw))}
.screen{display:none}.screen.on{display:block}
.ph{margin-bottom:20px}.ph h1{font-size:20px;font-weight:600}.ph p{color:var(--tx2);font-size:13px;margin-top:2px}
.phrow{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}
/* STATS */
.sgrid{display:grid;grid-template-columns:repeat(5,1fr);gap:10px;margin-bottom:20px}
.scard{background:var(--sur);border:1px solid var(--brd);border-radius:10px;padding:13px 15px;cursor:pointer}
.scard:hover{border-color:var(--ac)}
.slbl{font-size:10px;color:var(--tx3);text-transform:uppercase;letter-spacing:.05em;font-weight:600}
.snum{font-size:26px;font-weight:600;margin-top:4px;line-height:1}.ssub{font-size:11px;color:var(--tx3);margin-top:3px}
/* BADGE */
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 8px;border-radius:20px;font-size:11px;font-weight:600;white-space:nowrap}
.badge::before{content:'';width:5px;height:5px;border-radius:50%}
.ouvert{background:var(--so-bg);color:var(--so)}.ouvert::before{background:var(--so)}
.en-cours{background:var(--sw2-bg);color:var(--sw2)}.en-cours::before{background:var(--sw2)}
.veille{background:var(--sv-bg);color:var(--sv)}.veille::before{background:var(--sv)}
.urgent{background:var(--su-bg);color:var(--su)}.urgent::before{background:var(--su)}
.ferme{background:var(--sf-bg);color:var(--sf)}.ferme::before{background:var(--sf)}
/* BUTTONS */
.btn{padding:7px 14px;border-radius:7px;font-size:13px;font-weight:500;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all .15s;border:1px solid var(--brd);background:var(--sur);color:var(--tx)}
.btn:hover{background:var(--sur2)}.btn.pri{background:var(--ac);color:#fff;border-color:var(--ac)}.btn.pri:hover{background:#234d33}
.btn.blu{background:#ddeef8;color:#1a4a6b;border-color:#b0cfe0}.btn.red{background:var(--su-bg);color:var(--su);border-color:#f0b0b0}
.btn.sm{padding:4px 10px;font-size:12px}.btn.ghost{background:transparent;border-color:transparent;color:var(--tx2)}.btn.ghost:hover{background:var(--sur2)}
/* TABLE */
.fbar{display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap;align-items:center}
.fsel,.fsearch{padding:6px 10px;border:1px solid var(--brd);border-radius:7px;background:var(--sur);color:var(--tx);font-size:12px;font-family:'DM Sans',sans-serif;outline:none}
.fsel:focus,.fsearch:focus{border-color:var(--ac)}.fsel{cursor:pointer}.fsearch{flex:1;min-width:160px;font-size:13px;padding:6px 12px}
.stbl{width:100%;border-collapse:collapse}
.stbl th{text-align:left;font-size:11px;font-weight:600;color:var(--tx3);text-transform:uppercase;letter-spacing:.04em;padding:8px 12px;border-bottom:1px solid var(--brd);background:var(--sur2)}
.stbl td{padding:10px 12px;border-bottom:1px solid var(--brd);vertical-align:middle;font-size:13px}
.stbl tbody tr{background:var(--sur);cursor:pointer;transition:background .1s}.stbl tbody tr:hover{background:var(--acl)}
.cod{font-family:'DM Mono',monospace;font-size:11px;color:var(--tx2)}.elv{font-weight:500}
.urg-row td{background:#fff8f8!important}
/* FICHE */
.back{display:flex;align-items:center;gap:6px;color:var(--tx2);font-size:13px;cursor:pointer;margin-bottom:16px;background:none;border:none;font-family:'DM Sans',sans-serif}.back:hover{color:var(--ac)}
.fhdr{background:var(--sur);border:1px solid var(--brd);border-radius:12px;padding:18px 22px;margin-bottom:14px}
.fhdr-top{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:10px}
.fcode{font-family:'DM Mono',monospace;font-size:11px;color:var(--tx3);margin-bottom:3px}
.ftitle{font-size:19px;font-weight:600;margin-bottom:6px}
.fmeta{display:flex;gap:10px;flex-wrap:wrap}.mc{font-size:12px;color:var(--tx2);display:flex;align-items:center;gap:4px}
.factions{display:flex;gap:8px;flex-wrap:wrap}
.fhdr-bot{border-top:1px solid var(--brd);padding-top:10px;margin-top:4px;display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.vistgl{display:flex;align-items:center;gap:8px;font-size:12px;color:var(--tx2);cursor:pointer;padding:5px 10px;border-radius:7px;border:1px solid var(--brd);background:var(--sur2);transition:all .15s}
.vistgl:hover{border-color:var(--ac);background:var(--acl)}.vistgl.on{border-color:var(--ac);background:var(--acl);color:var(--ac)}
.fgrid{display:grid;grid-template-columns:1fr 340px;gap:14px}
.fcol{display:flex;flex-direction:column;gap:12px}
.fsec{background:var(--sur);border:1px solid var(--brd);border-radius:10px;overflow:hidden}
.shdr{padding:10px 16px;border-bottom:1px solid var(--brd);display:flex;align-items:center;justify-content:space-between;background:var(--sur2)}
.shdr h3{font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--tx2)}
.sbody{padding:14px 16px}
.restr{display:flex;align-items:center;gap:8px;background:#fdf8f0;border:1px solid #e8d8b0;border-radius:7px;padding:9px 12px;font-size:12px;color:#7c5a1a}
.flbl{font-size:10px;color:var(--tx3);font-weight:600;text-transform:uppercase;letter-spacing:.04em;margin-bottom:2px}
.fval{font-size:13px;color:var(--tx)}.frow{margin-bottom:10px}
/* JOURNAL */
.je{padding:9px 0;border-bottom:1px solid var(--brd)}.je:last-child{border-bottom:none;padding-bottom:0}
.jm{display:flex;align-items:center;gap:5px;margin-bottom:3px;flex-wrap:wrap}
.jau{font-size:11px;font-weight:600}.jdt{font-size:11px;color:var(--tx3)}
.jty{font-size:10px;padding:1px 6px;border-radius:10px;font-weight:600}
.jhlbl{font-size:10px;color:#7c5a1a;background:#fdf0d8;padding:1px 6px;border-radius:10px;font-weight:600}
.jtxt{font-size:12px;color:var(--tx2);line-height:1.6}
.jadd{margin-top:12px;border-top:1px solid var(--brd);padding-top:12px}
.jtabs{display:flex;gap:4px;margin-bottom:10px}
.jtab{padding:5px 11px;border-radius:20px;border:1px solid var(--brd);background:var(--sur2);color:var(--tx2);font-size:12px;font-weight:500;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all .15s}
.jtab[data-t="action"].on{background:#e8f0eb;color:#2d5a3d;border-color:#c8dccf}
.jtab[data-t="note"].on{background:#f3eeff;color:#5a2d7c;border-color:#d4b8f0}
.jtab[data-t="rdv"].on{background:#ddeef8;color:#1a4a6b;border-color:#b0cfe0}
.jtab[data-t="statut"].on{background:#fff8e6;color:#7c5a1a;border-color:#e8d0a0}
.jpanel{display:none}.jpanel.on{display:block}
.jinput,.jsel,.jfi{padding:7px 10px;border:1px solid var(--brd);border-radius:7px;font-size:13px;font-family:'DM Sans',sans-serif;background:var(--sur);color:var(--tx);outline:none}
.jinput{width:100%;resize:vertical}.jsel,.jfi{cursor:pointer}.jinput:focus,.jsel:focus,.jfi:focus{border-color:var(--ac)}
.jrow{display:flex;gap:8px;margin-bottom:8px}
.jlbl{font-size:11px;color:var(--tx3);font-weight:600;text-transform:uppercase;letter-spacing:.04em;margin-bottom:4px}
.jhopt{display:flex;align-items:center;gap:6px;font-size:12px;color:var(--tx2);cursor:pointer;margin-top:8px}
.srads{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px}
.srad{display:none}.sradl{cursor:pointer;opacity:.5;transition:all .15s;display:inline-block;border-radius:20px}.sradl:hover{opacity:.8}.srad:checked+.sradl{opacity:1;box-shadow:0 0 0 2.5px currentColor}
/* FORM */
.fcard{background:var(--sur);border:1px solid var(--brd);border-radius:10px;padding:18px;margin-bottom:14px}
.fcard h3{font-size:12px;font-weight:600;color:var(--tx2);text-transform:uppercase;letter-spacing:.04em;margin-bottom:12px;padding-bottom:10px;border-bottom:1px solid var(--brd)}
.fgr2{display:grid;grid-template-columns:1fr 1fr;gap:12px}.fg{}.fg.full{grid-column:1/-1}
.flabel{display:block;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.04em;color:var(--tx2);margin-bottom:4px}
.fi{width:100%;padding:7px 10px;border:1px solid var(--brd);border-radius:7px;font-size:13px;font-family:'DM Sans',sans-serif;color:var(--tx);background:var(--sur);outline:none}.fi:focus{border-color:var(--ac)}
.adeny{display:flex;flex-direction:column;align-items:center;justify-content:center;padding:50px 20px;text-align:center;color:var(--tx3);background:var(--sur);border:1px solid var(--brd);border-radius:10px;margin-top:16px}
/* SÉANCE */
.pvlayout{display:grid;grid-template-columns:1fr 400px;gap:14px;align-items:start}
.pvcol{display:flex;flex-direction:column;gap:12px}
.pvsec{background:var(--sur);border:1px solid var(--brd);border-radius:10px;overflow:hidden}
.pvshdr{padding:10px 16px;border-bottom:1px solid var(--brd);background:var(--sur2);display:flex;align-items:center;justify-content:space-between}
.pvshdr h3{font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--tx2)}
.pvbody{padding:14px 16px}
.pgrid{display:flex;flex-wrap:wrap;gap:6px}
.pchip{display:flex;align-items:center;gap:6px;padding:5px 10px;border-radius:20px;border:1.5px solid var(--brd);background:var(--sur);cursor:pointer;font-size:12px;font-weight:500;color:var(--tx2);transition:all .15s;user-select:none}
.pchip.present{border-color:var(--ac);background:var(--acl);color:var(--ac)}.pchip.excuse{border-color:#e8d8b0;background:#fdf8f0;color:#7c5a1a}
.acc-item{border:1px solid var(--brd);border-radius:8px;overflow:hidden;margin-bottom:8px}
.acc-hdr{display:flex;align-items:center;gap:8px;padding:9px 12px;cursor:pointer;background:var(--sur2);user-select:none}.acc-hdr:hover{background:#f0efe8}
.acc-num{width:20px;height:20px;border-radius:50%;background:var(--acl);color:var(--ac);font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.acc-title{flex:1;font-size:13px;font-weight:500}.acc-arr{font-size:11px;color:var(--tx3);transition:transform .2s}.acc-arr.open{transform:rotate(180deg)}
.acc-body{padding:10px 12px;border-top:1px solid var(--brd);display:none}.acc-body.open{display:block}
.pnotes{width:100%;padding:7px 10px;border:1px solid var(--brd);border-radius:6px;font-size:12px;font-family:'DM Sans',sans-serif;resize:vertical;min-height:60px;outline:none;color:var(--tx);background:var(--sur);margin-bottom:8px}.pnotes:focus{border-color:var(--ac)}
.pti{display:flex;align-items:flex-start;gap:8px;padding:8px 0;border-bottom:1px solid var(--brd)}.pti:last-child{border-bottom:none;padding-bottom:0}
.ptwho{min-width:100px;font-size:12px;font-weight:600;flex-shrink:0}.ptwhat{flex:1;font-size:12px}.ptwhen{font-size:11px;color:var(--tx3);white-space:nowrap;margin-left:4px}
.ptdel{color:var(--tx3);cursor:pointer;font-size:12px;background:none;border:none;padding:0 2px}.ptdel:hover{color:var(--su)}
.tadd-grid{display:grid;grid-template-columns:1fr 130px 110px 32px;gap:5px;padding-top:10px;border-top:1px solid var(--brd);align-items:end}
/* TÂCHES DASHBOARD */
.task-row{display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid var(--brd)}.task-row:last-child{border-bottom:none}
.task-chk{width:18px;height:18px;border-radius:5px;border:1.5px solid var(--brd);cursor:pointer;flex-shrink:0;display:flex;align-items:center;justify-content:center;background:none;transition:all .15s}.task-chk:hover{border-color:var(--ac)}.task-chk.done{background:var(--ac);border-color:var(--ac);color:#fff;font-size:10px}
.task-who{font-weight:600;font-size:12px;min-width:90px;flex-shrink:0}.task-what{flex:1;font-size:13px}.task-what.done{text-decoration:line-through;color:var(--tx3)}.task-when{font-size:11px;color:var(--tx3)}.task-when.ov{color:var(--su);font-weight:600}
/* PLANNING */
.plan-row{display:flex;align-items:center;gap:10px;padding:9px 14px;border-bottom:1px solid var(--brd);transition:background .1s}.plan-row:last-child{border-bottom:none}.plan-row:hover{background:var(--sur2)}
.plan-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0}
/* RDV */
.rdv-card{background:var(--sv-bg);border:1px solid #b0cfe0;border-radius:8px;padding:10px 14px;margin-bottom:6px;display:flex;align-items:center;gap:12px}
.rdv-date{font-weight:600;font-size:13px;color:var(--sv)}.rdv-info{flex:1;font-size:12px;color:var(--tx2)}
.rdv-btn-outlook{padding:4px 10px;border-radius:6px;border:1px solid #b0cfe0;background:#fff;color:#1a4a6b;font-size:11px;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;text-decoration:none;display:inline-block}
.rdv-btn-outlook:hover{background:var(--sv-bg)}
/* MODAL */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:500;display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:opacity .2s}
.modal-overlay.show{opacity:1;pointer-events:all}
.modal{background:var(--sur);border-radius:14px;padding:24px;width:500px;max-width:92vw;border:1px solid var(--brd);transform:translateY(8px);transition:transform .2s}
.modal-overlay.show .modal{transform:translateY(0)}
.modal h2{font-size:16px;font-weight:600;margin-bottom:4px}.modal .msub{font-size:13px;color:var(--tx2);margin-bottom:16px}
.modal .mgr{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px}.modal .mfull{grid-column:1/-1}
.mfoot{display:flex;gap:8px;justify-content:flex-end;margin-top:16px;padding-top:14px;border-top:1px solid var(--brd)}
/* TOAST */
.toast{position:fixed;bottom:22px;right:22px;background:#1a1916;color:#fff;padding:10px 16px;border-radius:8px;font-size:13px;z-index:999;opacity:0;transition:opacity .2s;pointer-events:none;max-width:320px}.toast.show{opacity:1}
/* PDOT */
.pdot{width:20px;height:20px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:700;flex-shrink:0}
.pdot2{width:7px;height:7px;border-radius:50%;flex-shrink:0}
.vchip{display:inline-flex;align-items:center;gap:4px;background:var(--acl);color:var(--ac);font-size:11px;padding:2px 8px;border-radius:20px;font-weight:600}
.vchipno{background:var(--bg);color:var(--tx3);font-size:11px;padding:2px 8px;border-radius:20px}
</style>
</head>
<body>

<div class="topbar">
  <div class="pdot2" style="width:8px;height:8px;border-radius:50%;background:<?= $R_COLORS[$role] ?? '#4a4a48' ?>"></div>
  <span class="tb-name"><?= htmlspecialchars($user['nom_complet']) ?></span>
  <span class="tb-role" style="background:<?= $R_COLORS[$role] ?>22;color:<?= $R_COLORS[$role] ?>"><?= $R_LABELS[$role] ?? $role ?></span>
  <span class="tb-site"><?= htmlspecialchars(APP_SCHOOL) ?> — PSPS Réseau Santé</span>
  <form method="POST" action="auth.php" style="margin-left:auto"><input type="hidden" name="action" value="logout"><button type="submit" class="tb-logout">Déconnexion</button></form>
</div>

<div class="app">
<nav class="sidebar">
  <div class="slogo">
    <div class="sch"><?= htmlspecialchars(APP_SCHOOL) ?></div>
    <div class="an">Suivi PSPS</div>
    <div class="as">Réseau Santé</div>
  </div>
  <div class="nsec">
    <div class="nlbl">Navigation</div>
    <div class="ni on" id="ni-dash" onclick="nav('dashboard')"><span class="ico">⊞</span>Tableau de bord</div>
    <div class="ni" id="ni-list" onclick="nav('list')"><span class="ico">≡</span>Situations<span class="nbadge" id="ubadge" style="display:none"></span></div>
    <div class="ni" id="ni-seance" onclick="nav('seance')"><span class="ico">📋</span>Séances / PV</div>
    <div class="ni" id="ni-planning" onclick="nav('planning')"><span class="ico">📅</span>Planification</div>
    <?php if (in_array($role, ['mediateur','doyen','psy','infirmiere'])): ?>
    <div class="ni" id="ni-new" onclick="nav('new')"><span class="ico">＋</span>Nouveau cas</div>
    <?php endif; ?>
  </div>
  <div class="suser">
    <div class="uav" style="background:<?= $R_COLORS[$role] ?>"><?= mb_substr($user['prenom'],0,1).mb_substr($user['nom'],0,1) ?></div>
    <div><div class="un"><?= htmlspecialchars($user['prenom'].' '.$user['nom']) ?></div><div class="ut"><?= $R_LABELS[$role] ?? $role ?></div></div>
  </div>
</nav>

<main class="main">

<!-- DASHBOARD -->
<div class="screen on" id="screen-dashboard">
  <div class="ph"><div class="phrow">
    <div><h1 id="dtitle">Bonjour, <?= htmlspecialchars($user['prenom']) ?> 👋</h1><p id="dsub"></p></div>
    <?php if (in_array($role, ['mediateur','doyen','psy','infirmiere'])): ?>
    <button class="btn pri" onclick="nav('new')">+ Nouveau cas</button>
    <?php endif; ?>
  </div></div>
  <div class="sgrid">
    <div class="scard" onclick="filterStatus('Ouvert')"><div class="slbl">Ouvert</div><div class="snum" id="st-ouvert" style="color:var(--so)">—</div><div class="ssub">nouvelles</div></div>
    <div class="scard" onclick="filterStatus('En cours')"><div class="slbl">En cours</div><div class="snum" id="st-encours" style="color:var(--sw2)">—</div><div class="ssub">actifs</div></div>
    <div class="scard" onclick="filterStatus('Veille')"><div class="slbl">Veille</div><div class="snum" id="st-veille" style="color:var(--sv)">—</div><div class="ssub">monitorer</div></div>
    <div class="scard" onclick="filterStatus('Urgent')"><div class="slbl">Urgent</div><div class="snum" id="st-urgent" style="color:var(--su)">—</div><div class="ssub">immédiat</div></div>
    <div class="scard" onclick="filterStatus('')"><div class="slbl">Total actives</div><div class="snum" id="st-total" style="color:var(--tx)">—</div><div class="ssub">en cours</div></div>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px">
    <div class="fsec">
      <div class="shdr"><h3 id="msitlbl">Mes situations actives</h3><button class="btn sm ghost" onclick="loadSituations()">🔄</button></div>
      <div style="padding:0"><table class="stbl" style="border:none"><tbody id="mysits"></tbody></table></div>
    </div>
    <div class="fsec">
      <div class="shdr"><h3>Tâches assignées</h3><span id="task-count" style="font-size:11px;color:var(--tx3)"></span></div>
      <div style="padding:8px 14px" id="dash-tasks"></div>
    </div>
    <div class="fsec">
      <div class="shdr"><h3>Prochaines séances</h3></div>
      <div style="padding:0" id="dash-planning"></div>
    </div>
  </div>
</div>

<!-- LIST -->
<div class="screen" id="screen-list">
  <div class="ph"><div class="phrow">
    <div><h1>Situations élèves</h1><p id="lsub"></p></div>
    <?php if (in_array($role, ['mediateur','doyen','psy','infirmiere'])): ?>
    <button class="btn pri" onclick="nav('new')">+ Nouveau cas</button>
    <?php endif; ?>
  </div></div>
  <div class="fbar">
    <select class="fsel" id="f-s" onchange="renderList()"><option value="">Tous statuts</option><option>Ouvert</option><option>En cours</option><option>Veille</option><option>Urgent</option><option>Fermé</option></select>
    <select class="fsel" id="f-c" onchange="renderList()"><option value="">Toutes classes</option><option>8VG</option><option>9VP</option><option>9VG</option><option>10VP</option><option>10VG</option><option>11VP</option></select>
    <input class="fsearch" type="text" placeholder="🔍 Prénom, code, classe..." id="f-q" oninput="renderList()">
    <button class="btn sm" onclick="loadSituations()">🔄 Actualiser</button>
  </div>
  <div style="background:var(--sur);border:1px solid var(--brd);border-radius:10px;overflow:hidden">
    <table class="stbl"><thead><tr><th>Code</th><th>Élève</th><th>Classe</th><th>Nature</th><th>Statut</th><th>Porteur</th><th>Prochain pas</th><th>Ens.</th><th></th></tr></thead>
    <tbody id="lbody"></tbody></table>
  </div>
  <div style="margin-top:8px;font-size:12px;color:var(--tx3)" id="lcnt"></div>
</div>

<!-- FICHE -->
<div class="screen" id="screen-fiche">
  <button class="back" onclick="nav('list')">← Retour à la liste</button>
  <div class="fhdr">
    <div class="fhdr-top">
      <div><div class="fcode" id="fcode"></div><div class="ftitle" id="ftitle"></div><div class="fmeta" id="fmeta"></div></div>
      <div class="factions" id="factions"></div>
    </div>
    <div class="fhdr-bot" id="fhdr-bot"></div>
  </div>
  <div class="fgrid">
    <div class="fcol">
      <div class="fsec"><div class="shdr"><h3>Informations générales</h3></div><div class="sbody" id="gen-body"></div></div>
      <div class="fsec" id="sec-resume"><div class="shdr"><h3>Résumé &amp; prise en charge</h3><button class="btn sm ghost" id="eb-resume" onclick="editField('resume')">Modifier</button></div><div class="sbody" id="resume-body"></div></div>
      <div class="fsec" id="sec-psy"><div class="shdr"><h3>Note psychologique <span style="font-size:10px;color:#5a2d7c">🔒 Confidentiel</span></h3><button class="btn sm ghost" id="eb-psy" onclick="editField('note_psy')">Modifier</button></div><div class="sbody" id="psy-body"></div></div>
      <div class="fsec" id="sec-inf"><div class="shdr"><h3>Note infirmière <span style="font-size:10px;color:#7c2d2d">🔒 Confidentiel</span></h3><button class="btn sm ghost" id="eb-inf" onclick="editField('note_infirmiere')">Modifier</button></div><div class="sbody" id="inf-body"></div></div>
      <div class="fsec" id="sec-doy"><div class="shdr"><h3>Note de direction <span style="font-size:10px;color:#1a4a6b">🔒 Confidentiel</span></h3><button class="btn sm ghost" id="eb-doy" onclick="editField('note_doyen')">Modifier</button></div><div class="sbody" id="doy-body"></div></div>
      <div class="fsec" id="sec-rdv"><div class="shdr"><h3>RDV planifiés</h3></div><div class="sbody" id="rdv-body"></div></div>
    </div>
    <div class="fcol">
      <div class="fsec"><div class="shdr"><h3>Journal chronologique</h3></div><div class="sbody" id="jrn-body" style="padding:8px 14px"></div></div>
    </div>
  </div>
</div>

<!-- SÉANCE -->
<div class="screen" id="screen-seance">
  <div class="ph"><div class="phrow">
    <div><h1>Séances &amp; PV</h1><p id="seance-lbl">Nouvelle séance</p></div>
    <div style="display:flex;gap:8px">
      <button class="btn" onclick="genPVPreview()">🔄 Aperçu PV</button>
      <button class="btn blu" onclick="saveSeance()">💾 Enregistrer</button>
    </div>
  </div></div>
  <div class="pvlayout">
    <div class="pvcol">
      <div class="pvsec"><div class="pvshdr"><h3>Informations séance</h3></div>
        <div class="pvbody"><div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px">
          <div><div class="jlbl">Type</div><select class="jsel" id="pv-type" style="width:100%"><option>Équipe PSPS</option><option>Réseau Santé</option><option>Médiation</option><option>Réseau externe</option></select></div>
          <div><div class="jlbl">Date *</div><input class="jfi" type="date" id="pv-date" style="width:100%"></div>
          <div><div class="jlbl">Horaires</div>
            <div style="display:flex;gap:3px;align-items:center">
              <input class="jfi" type="time" id="pv-hd" value="12:15" style="flex:1">
              <span style="color:var(--tx3);font-size:11px">→</span>
              <input class="jfi" type="time" id="pv-hf" value="13:00" style="flex:1">
            </div>
          </div>
          <div><div class="jlbl">Lieu</div><input class="jfi" type="text" id="pv-lieu" placeholder="Salle des maîtres" style="width:100%"></div>
          <div><div class="jlbl">Animateur·trice</div><select class="jfi" id="pv-anim" style="width:100%" id="pv-anim"></select></div>
          <div><div class="jlbl">CR rédigé par</div><select class="jfi" id="pv-red" style="width:100%"></select></div>
        </div></div>
      </div>
      <div class="pvsec"><div class="pvshdr"><h3>Présences</h3><span style="font-size:11px;color:var(--tx3)">clic = présent · 2× = excusé</span></div>
        <div class="pvbody"><div class="pgrid" id="pgrid"></div></div>
      </div>
      <div class="pvsec"><div class="pvshdr"><h3>Situations abordées</h3><button class="btn sm ghost" onclick="pvAddAll()">+ Toutes actives</button></div>
        <div style="padding:8px 12px">
          <div id="pv-sits" style="margin-bottom:8px"></div>
          <div style="display:flex;gap:6px;padding-top:8px;border-top:1px solid var(--brd)">
            <select class="jsel" id="pv-sit-sel" style="flex:1"><option value="">— choisir —</option></select>
            <button class="btn sm" onclick="pvAddSit()">+ Ajouter</button>
          </div>
        </div>
      </div>
      <div class="pvsec"><div class="pvshdr"><h3>Points de discussion</h3></div>
        <div style="padding:8px 12px">
          <div id="pv-pts" style="margin-bottom:8px"></div>
          <div style="display:flex;gap:6px;padding-top:8px;border-top:1px solid var(--brd)">
            <input class="jfi" type="text" id="pv-pt-inp" placeholder="Titre du point (Entrée)..." style="flex:1" onkeydown="if(event.key==='Enter')pvAddPt()">
            <button class="btn sm" onclick="pvAddPt()">+ Ajouter</button>
          </div>
        </div>
      </div>
      <div class="pvsec"><div class="pvshdr"><h3>Prochaine séance</h3></div>
        <div class="pvbody"><div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px">
          <div><div class="jlbl">Date</div><input class="jfi" type="date" id="pv-nd" style="width:100%"></div>
          <div><div class="jlbl">Heure</div><input class="jfi" type="time" id="pv-nh" value="12:15" style="width:100%"></div>
          <div><div class="jlbl">Lieu</div><input class="jfi" type="text" id="pv-nl" placeholder="idem" style="width:100%"></div>
        </div></div>
      </div>
    </div>
    <div class="pvcol">
      <div class="pvsec"><div class="pvshdr"><h3>Tâches décidées</h3><span id="task-pv-count" style="font-size:11px;color:var(--tx3)"></span></div>
        <div style="padding:8px 12px">
          <div id="pv-tasks"></div>
          <div class="tadd-grid">
            <div><div class="jlbl">Quoi</div><input class="jfi" type="text" id="t-quoi" placeholder="Tâche..." style="width:100%"></div>
            <div><div class="jlbl">Qui</div><select class="jfi" id="t-qui" style="width:100%"></select></div>
            <div><div class="jlbl">Pour le</div><input class="jfi" type="date" id="t-when" style="width:100%"></div>
            <button class="btn sm pri" onclick="pvAddTask()" style="padding:7px 0">+</button>
          </div>
        </div>
      </div>
      <div class="pvsec"><div class="pvshdr"><h3>Séances enregistrées</h3></div><div id="pv-archives" style="min-height:40px"></div></div>
    </div>
  </div>
</div>

<!-- PLANNING -->
<div class="screen" id="screen-planning">
  <div class="ph"><div class="phrow">
    <div><h1>Planification des séances</h1><p>Année scolaire — export .ics compatible Outlook</p></div>
    <button class="btn pri" onclick="openPlanModal()">+ Nouvelle séance</button>
  </div></div>
  <div style="background:var(--sur);border:1px solid var(--brd);border-radius:10px;overflow:hidden">
    <table class="stbl"><thead><tr><th>Date</th><th>Heure</th><th>Type</th><th>Lieu</th><th>Participants</th><th>Invitation</th><th></th></tr></thead>
    <tbody id="plan-tbody"></tbody></table>
  </div>
</div>

<!-- NOUVEAU CAS -->
<div class="screen" id="screen-new">
  <div class="ph"><div class="phrow">
    <div><h1>Nouveau cas</h1><p>Code généré automatiquement</p></div>
    <button class="btn" onclick="nav('list')">Annuler</button>
  </div></div>
  <div class="fcard"><h3>Identification de l'élève</h3><div class="fgr2">
    <div class="fg"><label class="flabel">Prénom *</label><input class="fi" type="text" id="new-prenom" placeholder="Lucas"></div>
    <div class="fg"><label class="flabel">Classe *</label><select class="fi" id="new-classe"><option value="">Choisir...</option><option>8VG1</option><option>8VG2</option><option>9VP1</option><option>9VP2</option><option>9VP3</option><option>9VG1</option><option>9VG2</option><option>10VP1</option><option>10VP2</option><option>10VG1</option><option>10VG2</option><option>11VP1</option><option>11VP2</option></select></div>
    <div class="fg"><label class="flabel">Nature *</label><select class="fi" id="new-nature"><option value="">Choisir...</option><option>Conflit relationnel</option><option>Difficulté scolaire</option><option>Situation familiale</option><option>Santé / bien-être</option><option>Comportement</option><option>Harcèlement</option><option>Absentéisme</option><option>Autre</option></select></div>
    <div class="fg"><label class="flabel">Porteur *</label><select class="fi" id="new-porteur"></select></div>
    <div class="fg"><label class="flabel">Visible direction</label><select class="fi" id="new-visdir"><option value="0">Non — interne PSPS</option><option value="1">Oui — informer doyenne</option></select></div>
    <div class="fg"><label class="flabel">Visible enseignant</label><select class="fi" id="new-visens"><option value="0">Non (par défaut)</option><option value="1">Oui — partage limité</option></select></div>
    <div class="fg"><label class="flabel">Prochain pas</label><input class="fi" type="text" id="new-prochain" placeholder="RDV élève..."></div>
    <div class="fg full"><label class="flabel">Résumé initial *</label><textarea class="fi" id="new-resume" rows="3" placeholder="Décrire brièvement..."></textarea></div>
  </div></div>
  <div style="display:flex;gap:10px;justify-content:flex-end">
    <button class="btn" onclick="nav('list')">Annuler</button>
    <button class="btn pri" id="save-new-btn" onclick="saveNew()">Créer la situation</button>
  </div>
</div>

</main>
</div>

<!-- MODAL RDV -->
<div class="modal-overlay" id="rdv-modal">
  <div class="modal">
    <h2>📅 Fixer un rendez-vous</h2>
    <div class="msub" id="rdv-ctx"></div>
    <div class="mgr">
      <div class="fg mfull"><label class="flabel">Titre / Objet *</label><input class="fi" type="text" id="rdv-titre" placeholder="RDV parents, Entretien élève..."></div>
      <div class="fg"><label class="flabel">Date *</label><input class="fi" type="date" id="rdv-date"></div>
      <div class="fg"><label class="flabel">Heure *</label><input class="fi" type="time" id="rdv-heure" value="14:00"></div>
      <div class="fg"><label class="flabel">Durée</label><select class="fi" id="rdv-duree"><option>30 min</option><option>45 min</option><option selected>1 heure</option><option>1h30</option><option>2 heures</option></select></div>
      <div class="fg"><label class="flabel">Lieu</label><input class="fi" type="text" id="rdv-lieu" placeholder="Salle médiation..."></div>
      <div class="fg mfull"><label class="flabel">Participants</label><input class="fi" type="text" id="rdv-participants" placeholder="Parents, élève, réseau..."></div>
    </div>
    <div class="mfoot">
      <button class="btn" onclick="closeModal('rdv-modal')">Annuler</button>
      <button class="btn blu" onclick="saveRDV(true)">📅 Enregistrer + ajouter à Outlook</button>
      <button class="btn pri" onclick="saveRDV(false)">Enregistrer</button>
    </div>
  </div>
</div>

<!-- MODAL PLAN -->
<div class="modal-overlay" id="plan-modal">
  <div class="modal">
    <h2>📅 Planifier une séance</h2>
    <div class="msub">Ajout au calendrier de l'équipe</div>
    <div class="mgr">
      <div class="fg"><label class="flabel">Type</label><select class="fi" id="pm-type"><option>Équipe PSPS</option><option>Réseau Santé</option><option>Médiation</option><option>Réseau externe</option></select></div>
      <div class="fg"><label class="flabel">Date *</label><input class="fi" type="date" id="pm-date"></div>
      <div class="fg"><label class="flabel">Heure début</label><input class="fi" type="time" id="pm-hd" value="12:15"></div>
      <div class="fg"><label class="flabel">Heure fin</label><input class="fi" type="time" id="pm-hf" value="13:00"></div>
      <div class="fg mfull"><label class="flabel">Lieu</label><input class="fi" type="text" id="pm-lieu" placeholder="Salle des maîtres"></div>
      <div class="fg mfull"><label class="flabel">Participants</label><input class="fi" type="text" id="pm-participants" placeholder="Noms des participants..."></div>
      <div class="fg mfull"><label class="flabel">Ordre du jour / Note</label><input class="fi" type="text" id="pm-note" placeholder="Points prévus..."></div>
    </div>
    <div class="mfoot">
      <button class="btn" onclick="closeModal('plan-modal')">Annuler</button>
      <button class="btn blu" onclick="addPlanned(true)">📅 Créer + .ics Outlook</button>
      <button class="btn pri" onclick="addPlanned(false)">Créer</button>
    </div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
// ═══════ CONFIG & STATE ═══════════════════════════════════════════
var ROLE = '<?= $role ?>';
var USER_ID = <?= $user['id'] ?>;
var USER_NOM = '<?= addslashes($user['nom_complet']) ?>';
var ROLE_CONFIG = {
  mediateur:  {canCreate:true, full:true, seePsy:false, seeInf:false, seeDoy:false, isEns:false},
  doyen:      {canCreate:true, full:true, seePsy:false, seeInf:false, seeDoy:true,  isEns:false},
  psy:        {canCreate:true, full:true, seePsy:true,  seeInf:false, seeDoy:false, isEns:false},
  infirmiere: {canCreate:true, full:true, seePsy:false, seeInf:true,  seeDoy:false, isEns:false},
  enseignant: {canCreate:false,full:false,seePsy:false,  seeInf:false, seeDoy:false, isEns:true}
};
var RC = ROLE_CONFIG[ROLE] || ROLE_CONFIG.enseignant;
var SITS = [], TASKS = [], PLANNING = [], USERS = [], SEANCES = [];
var curSit = null;
// Séance en cours
var pvPresence = {}, pvSits = [], pvPts = [], pvTasks = [], pvPtId = 0, pvTkId = 0;

// ═══════ API ══════════════════════════════════════════════════════
async function api(action, data, method) {
  method = method || (data ? 'POST' : 'GET');
  var url = 'api.php?action=' + action;
  var opts = {headers:{'Accept':'application/json','Content-Type':'application/json'}};
  if (method === 'POST' && data) { opts.method = 'POST'; opts.body = JSON.stringify(data); }
  var r = await fetch(url, opts);
  var j = await r.json();
  if (!j.ok) throw new Error(j.error || 'Erreur API');
  return j.data;
}

// ═══════ UTILITAIRES ══════════════════════════════════════════════
function sc(s){return s==='Ouvert'?'ouvert':s==='En cours'?'en-cours':s==='Veille'?'veille':s==='Urgent'?'urgent':'ferme';}
function fmtDate(iso){if(!iso)return '—';var p=iso.split('-');return p[2]+'.'+p[1]+'.'+p[0];}
function fmtDateTime(iso){if(!iso)return '';var d=new Date(iso);return ('0'+d.getDate()).slice(-2)+'.'+('0'+(d.getMonth()+1)).slice(-2)+' '+('0'+d.getHours()).slice(-2)+'h'+('0'+d.getMinutes()).slice(-2);}
function toast(msg,dur){var t=document.getElementById('toast');t.textContent=msg;t.classList.add('show');setTimeout(function(){t.classList.remove('show');},dur||2400);}
function closeModal(id){document.getElementById(id).classList.remove('show');}
function colFor(nom){var cm={};USERS.forEach(function(u){cm[u.nom_complet]='#2d5a3d';});return cm[nom]||'#4a4a48';}

// ═══════ INIT ═════════════════════════════════════════════════════
async function init() {
  document.getElementById('dsub').textContent = new Date().toLocaleDateString('fr-CH',{weekday:'long',year:'numeric',month:'long',day:'numeric'});
  try {
    await Promise.all([loadSituations(), loadTasks(), loadPlanning(), loadUsers(), loadSeances()]);
    populateUserSelects();
    renderDash();
  } catch(e) { toast('Erreur chargement : '+e.message); }
}

async function loadSituations() {
  SITS = await api('get_situations');
  updateStats(); renderList(); renderDash();
}
async function loadTasks() {
  TASKS = await api('get_tasks');
  renderDashTasks();
}
async function loadPlanning() {
  PLANNING = await api('get_planning');
  renderPlanning();
}
async function loadUsers() {
  USERS = await api('get_users');
}
async function loadSeances() {
  SEANCES = await api('get_seances');
  renderPVArchives();
}

function populateUserSelects() {
  var opts = USERS.map(function(u){return '<option value="'+u.id+'" data-nom="'+u.nom_complet+'">'+u.nom_complet+'</option>';}).join('');
  ['pv-anim','pv-red','new-porteur'].forEach(function(id){var el=document.getElementById(id);if(el)el.innerHTML=opts;});
  // t-qui avec data-id
  var el=document.getElementById('t-qui');
  if(el)el.innerHTML=USERS.map(function(u){return '<option value="'+u.id+'" data-nom="'+u.nom_complet+'">'+u.nom_complet+'</option>';}).join('');
  // pgrid présences
  buildPresenceGrid();
  // sit picker séance
  buildSitPicker();
}

// ═══════ NAVIGATION ═══════════════════════════════════════════════
function nav(s) {
  document.querySelectorAll('.screen').forEach(function(x){x.classList.remove('on');});
  document.querySelectorAll('.ni').forEach(function(x){x.classList.remove('on');});
  var scr = document.getElementById('screen-'+s);
  if(scr) scr.classList.add('on');
  var map={dashboard:'ni-dash',list:'ni-list',seance:'ni-seance',planning:'ni-planning',new:'ni-new'};
  if(map[s]&&document.getElementById(map[s]))document.getElementById(map[s]).classList.add('on');
  if(s==='seance') initSeanceForm();
  if(s==='planning') renderPlanning();
}
async function goFiche(id) {
  curSit = SITS.find(function(s){return s.id==id;});
  if(!curSit)return;
  document.querySelectorAll('.screen').forEach(function(x){x.classList.remove('on');});
  document.querySelectorAll('.ni').forEach(function(x){x.classList.remove('on');});
  document.getElementById('screen-fiche').classList.add('on');
  renderFiche(curSit);
  // Charger le journal
  try{
    var j=await api('get_journal&situation_id='+id);
    renderJournal(j);
    renderRDV(j);
  }catch(e){toast('Erreur journal');}
}

// ═══════ DASHBOARD ════════════════════════════════════════════════
function updateStats() {
  var cnt={'Ouvert':0,'En cours':0,'Veille':0,'Urgent':0};
  SITS.forEach(function(s){if(cnt[s.statut]!==undefined)cnt[s.statut]++;});
  document.getElementById('st-ouvert').textContent=cnt['Ouvert'];
  document.getElementById('st-encours').textContent=cnt['En cours'];
  document.getElementById('st-veille').textContent=cnt['Veille'];
  document.getElementById('st-urgent').textContent=cnt['Urgent'];
  document.getElementById('st-total').textContent=SITS.filter(function(s){return s.statut!=='Fermé';}).length;
  var urg=cnt['Urgent'];
  var b=document.getElementById('ubadge');
  b.textContent=urg||'';b.style.display=urg?'inline-block':'none';
}
function filterStatus(s){document.getElementById('f-s').value=s;nav('list');}
function renderDash(){
  var me=USER_NOM;
  var sits=SITS.filter(function(s){return s.statut!=='Fermé'&&(RC.isEns?s.visible_enseignant:(!RC.isDir?s.porteur_nom===me:true));});
  document.getElementById('msitlbl').textContent=RC.isEns?'Situations partagées':'Mes situations actives';
  document.getElementById('mysits').innerHTML=sits.slice(0,6).map(function(s){
    return '<tr onclick="goFiche('+s.id+')" style="cursor:pointer"><td class="cod">'+s.code+'</td><td class="elv">'+s.prenom+'</td><td>'+s.classe+'</td><td><span class="badge '+sc(s.statut)+'">'+s.statut+'</span></td><td><button class="btn sm">→</button></td></tr>';
  }).join('')||'<tr><td colspan="5" style="padding:20px;text-align:center;color:var(--tx3)">Aucune situation active</td></tr>';
  renderDashTasks();
  var today=new Date().toISOString().split('T')[0];
  var upcoming=PLANNING.filter(function(p){return p.date_prevue>=today;}).slice(0,4);
  var tc={'Équipe PSPS':'#1a4a6b','Réseau Santé':'#7c5a1a','Médiation':'#2d5a3d','Réseau externe':'#4a4a48'};
  document.getElementById('dash-planning').innerHTML=upcoming.map(function(p){
    return '<div class="plan-row"><div class="plan-dot" style="background:'+(tc[p.type_seance]||'#4a4a48')+'"></div><div><div style="font-weight:600;font-size:13px">'+fmtDate(p.date_prevue)+'</div><div style="font-size:11px;color:var(--tx3)">'+p.type_seance+(p.lieu?' · '+p.lieu:'')+'</div></div>'+(p.invitation_envoyee?'<span style="font-size:10px;color:var(--ac);font-weight:600">✓</span>':'')+'</div>';
  }).join('')||'<div style="padding:14px;text-align:center;color:var(--tx3);font-size:12px">Aucune séance planifiée.</div>';
}
function renderDashTasks(){
  var me=USER_NOM;
  var myTasks=RC.isDir?TASKS:TASKS.filter(function(t){return t.qui_nom===me;});
  document.getElementById('task-count').textContent=myTasks.length+' en attente';
  document.getElementById('dash-tasks').innerHTML=myTasks.slice(0,5).map(function(t){
    var ov=t.echeance&&t.echeance<new Date().toISOString().split('T')[0];
    return '<div class="task-row"><button class="task-chk" onclick="doneTask('+t.id+')"></button>'
      +'<div class="task-who">'+t.qui_nom+'</div>'
      +'<div class="task-what">'+t.quoi+(t.code?' <span style="font-size:10px;color:var(--tx3);font-family:monospace">'+t.code+'</span>':'')+'</div>'
      +'<div class="task-when'+(ov?' ov':'')+'">'+fmtDate(t.echeance)+'</div></div>';
  }).join('')||'<div style="color:var(--tx3);font-size:12px;font-style:italic;padding:4px">Aucune tâche en attente.</div>';
}
async function doneTask(id){
  try{await api('done_task',{id:id});TASKS=TASKS.filter(function(t){return t.id!==id;});renderDashTasks();toast('✓ Tâche réalisée');}
  catch(e){toast('Erreur : '+e.message);}
}

// ═══════ LIST ═════════════════════════════════════════════════════
function renderList(){
  var fs=document.getElementById('f-s').value,fc=document.getElementById('f-c').value,fq=document.getElementById('f-q').value.toLowerCase();
  document.getElementById('lsub').textContent='Vue '+ROLE+(RC.isEns?' — situations partagées':'');
  var sits=[].concat(SITS);
  if(RC.isEns)sits=sits.filter(function(s){return s.visible_enseignant;});
  if(fs)sits=sits.filter(function(s){return s.statut===fs;});
  if(fc)sits=sits.filter(function(s){return s.classe&&s.classe.indexOf(fc)===0;});
  if(fq)sits=sits.filter(function(s){return (s.code+s.prenom+s.classe+s.nature).toLowerCase().indexOf(fq)>=0;});
  var tb=document.getElementById('lbody');
  tb.innerHTML=sits.map(function(s){
    return '<tr class="'+(s.statut==='Urgent'?'urg-row':'')+'" onclick="goFiche('+s.id+')">'
      +'<td class="cod">'+s.code+'</td><td class="elv">'+s.prenom+'</td><td>'+s.classe+'</td><td>'+s.nature+'</td>'
      +'<td><span class="badge '+sc(s.statut)+'">'+s.statut+'</span></td>'
      +'<td>'+s.porteur_nom+'</td>'
      +'<td style="color:'+(s.prochain_pas?'inherit':'var(--tx3)')+'">'+( s.prochain_pas||'—')+'</td>'
      +'<td>'+(s.visible_enseignant?'<span class="vchip">👁</span>':'<span class="vchipno">—</span>')+'</td>'
      +'<td><button class="btn sm">→</button></td></tr>';
  }).join('')||'<tr><td colspan="9" style="padding:20px;text-align:center;color:var(--tx3)">Aucune situation.</td></tr>';
  document.getElementById('lcnt').textContent=sits.length+' situation(s) · '+sits.filter(function(s){return s.statut!=='Fermé';}).length+' active(s)';
}

// ═══════ FICHE ════════════════════════════════════════════════════
function renderFiche(sit){
  document.getElementById('fcode').textContent=sit.code;
  document.getElementById('ftitle').textContent=sit.prenom+' · '+sit.classe+' — '+sit.nature;
  document.getElementById('fmeta').innerHTML='<span class="mc"><span class="badge '+sc(sit.statut)+'">'+sit.statut+'</span></span><span class="mc">📅 '+fmtDate(sit.date_ouverture)+'</span><span class="mc">👤 <b>'+sit.porteur_nom+'</b></span>'+(sit.visible_direction?'<span class="mc" style="color:#1a4a6b">🏫 Direction</span>':'');
  // Actions
  var acts='';
  if(!RC.isEns){
    acts+='<button class="btn blu" onclick="openRDVModal()">📅 Fixer un RDV</button>';
    acts+='<select class="fsel" id="chg-statut" onchange="changeStatut(this.value)" style="font-size:12px;padding:5px 8px"><option value="">Changer statut...</option><option>Ouvert</option><option>En cours</option><option>Veille</option><option>Urgent</option><option>Fermé</option></select>';
  }
  document.getElementById('factions').innerHTML=acts;
  // Vis ens
  var bot=document.getElementById('fhdr-bot');
  if(!RC.isEns){
    bot.innerHTML='<label class="vistgl'+(sit.visible_enseignant?' on':'')+'" onclick="toggleVisEns()">'
      +'<input type="checkbox"'+(sit.visible_enseignant?' checked':'')+' style="accent-color:var(--ac);pointer-events:none">'
      +'<span>Visible par l\'enseignant titulaire</span>'
      +(sit.visible_enseignant?'<span class="vchip">👁 activé</span>':'')+'</label>';
  } else bot.innerHTML='';
  // Général
  document.getElementById('gen-body').innerHTML='<div class="frow"><div class="flbl">Prénom</div><div class="fval">'+sit.prenom+'</div></div><div class="frow"><div class="flbl">Classe</div><div class="fval">'+sit.classe+'</div></div><div class="frow"><div class="flbl">Nature</div><div class="fval">'+sit.nature+'</div></div><div class="frow"><div class="flbl">Prochain pas</div><div class="fval">'+(sit.prochain_pas||'—')+(sit.date_prochain_pas?' · '+fmtDate(sit.date_prochain_pas):'')+'</div></div>';
  // Résumé
  var sr=document.getElementById('sec-resume');
  if(RC.full||RC.isEns){
    sr.style.display='block';
    document.getElementById('resume-body').innerHTML='<div class="fval">'+(sit.resume||'<em style="color:var(--tx3)">Aucun résumé.</em>')+'</div>';
    document.getElementById('eb-resume').style.display=RC.full?'block':'none';
  } else sr.style.display='none';
  // Note psy
  var sp=document.getElementById('sec-psy');
  if(RC.seePsy){sp.style.display='block';document.getElementById('psy-body').innerHTML='<div class="fval">'+(sit.note_psy||'<em style="color:var(--tx3)">Aucune note.</em>')+'</div>';document.getElementById('eb-psy').style.display='block';}
  else if(RC.full&&!RC.isEns){sp.style.display='block';document.getElementById('psy-body').innerHTML='<div class="restr">🔒 Note confidentielle — psychologue uniquement</div>';document.getElementById('eb-psy').style.display='none';}
  else sp.style.display='none';
  // Note infirmière
  var si=document.getElementById('sec-inf');
  if(RC.seeInf){si.style.display='block';document.getElementById('inf-body').innerHTML='<div class="fval">'+(sit.note_infirmiere||'<em style="color:var(--tx3)">Aucune note.</em>')+'</div>';document.getElementById('eb-inf').style.display='block';}
  else if(RC.full&&!RC.isEns){si.style.display='block';document.getElementById('inf-body').innerHTML='<div class="restr">🔒 Note confidentielle — infirmière uniquement</div>';document.getElementById('eb-inf').style.display='none';}
  else si.style.display='none';
  // Note doyen
  var sd=document.getElementById('sec-doy');
  if(RC.seeDoy){sd.style.display='block';document.getElementById('doy-body').innerHTML='<div class="fval">'+(sit.note_doyen||'<em style="color:var(--tx3)">Aucune note.</em>')+'</div>';document.getElementById('eb-doy').style.display='block';}
  else if(RC.full&&!RC.isEns){sd.style.display='block';document.getElementById('doy-body').innerHTML='<div class="restr">🔒 Note confidentielle — direction uniquement</div>';document.getElementById('eb-doy').style.display='none';}
  else sd.style.display='none';
}

function renderJournal(entries){
  var tC={action:'background:#e8f0eb;color:#2d5a3d',note:'background:#f3eeff;color:#5a2d7c',statut:'background:#fff8e6;color:#7c5a1a',rdv:'background:#ddeef8;color:#1a4a6b',seance:'background:#fff0f8;color:#7c2d7c'};
  var html=entries.map(function(j){
    return '<div class="je"><div class="jm"><span class="jau">'+j.auteur_nom+'</span><span class="jdt">'+fmtDateTime(j.date_entree)+'</span><span class="jty" style="'+(tC[j.type]||'')+'">'+j.type+'</span>'+(j.cache_enseignant?'<span class="jhlbl">👁 caché ens.</span>':'')+(j.confidentiel_psy?'<span class="jhlbl" style="background:#f3eeff;color:#5a2d7c">🔒 psy</span>':'')+(j.confidentiel_inf?'<span class="jhlbl" style="background:#fde8e8;color:#7c2d2d">🔒 infirm.</span>':'')+(j.confidentiel_doy?'<span class="jhlbl" style="background:#ddeef8;color:#1a4a6b">🔒 doy.</span>':'')+'</div><div class="jtxt">'+j.texte+'</div></div>';
  }).join('')||'<div style="color:var(--tx3);font-size:12px;font-style:italic">Aucune entrée.</div>';
  if(!RC.isEns){
    html+='<div class="jadd"><div class="jtabs">'
      +'<button class="jtab on" data-t="action" onclick="jswitch(\'action\',this)">⚡ Action</button>'
      +'<button class="jtab" data-t="note" onclick="jswitch(\'note\',this)">📝 Note</button>'
      +'<button class="jtab" data-t="statut" onclick="jswitch(\'statut\',this)">🔄 Statut</button>'
      +'</div>'
      +'<div class="jpanel on" id="jp-action">'
      +'<div class="jlbl">Action réalisée</div>'
      +'<select class="jsel" id="ja-sel" style="width:100%;margin-bottom:8px">'
      +'<option value="">— choisir —</option>'
      +'<optgroup label="Interventions"><option>Convocation élève</option><option>Entretien individuel élève</option><option>Entretien de médiation</option></optgroup>'
      +'<optgroup label="Famille"><option>Téléphone aux parents</option><option>Convocation des parents</option><option>Entretien conjoint élève + parents</option><option>Email envoyé aux parents</option></optgroup>'
      +'<optgroup label="Sanctions &amp; mesures"><option>Sanction disciplinaire</option><option>Mise à l\'essai</option><option>Exclusion temporaire</option><option>Contrat de comportement</option></optgroup>'
      +'<optgroup label="Réseau &amp; signalements"><option>Réunion de réseau</option><option>Signalement DGEJ</option><option>Signalement SESAME</option><option>Signalement MPP</option><option>Contact médecin traitant</option><option>Contact service social</option></optgroup>'
      +'<optgroup label="Suivi"><option>Bilan intermédiaire</option><option>Transmission au psychologue</option><option>Transmission à l\'infirmière</option><option>Accord / engagement signé</option><option>Clôture préparée</option></optgroup>'
      +'<option value="__autre__">Autre (préciser)...</option>'
      +'</select>'
      +'<div id="ja-other-row" style="display:none;margin-bottom:8px"><input class="jinput" type="text" id="ja-other" placeholder="Préciser..."></div>'
      +'<div style="display:flex;align-items:center;justify-content:space-between"><label class="jhopt"><input type="checkbox" id="ja-hid" style="accent-color:var(--ac)"> Cacher à l\'enseignant</label><button class="btn sm pri" onclick="addJAction()">Ajouter</button></div>'
      +'</div>'
      +'<div class="jpanel" id="jp-note">'
      +'<div class="jlbl">Note</div>'
      +'<textarea class="jinput" id="jn-txt" rows="3" placeholder="Observations, informations..."></textarea>'
      +'<div style="display:flex;align-items:center;flex-wrap:wrap;gap:12px;justify-content:space-between;margin-top:6px">'
      +'<div style="display:flex;gap:10px;flex-wrap:wrap">'
      +(ROLE==='psy'?'<label class="jhopt"><input type="checkbox" id="jn-psy" style="accent-color:#5a2d7c" checked> Confidentiel (psy)</label>':'')
      +(ROLE==='infirmiere'?'<label class="jhopt"><input type="checkbox" id="jn-inf" style="accent-color:#7c2d2d" checked> Confidentiel (infirm.)</label>':'')
      +(ROLE==='doyen'?'<label class="jhopt"><input type="checkbox" id="jn-doy" style="accent-color:#1a4a6b" checked> Confidentiel (direction)</label>':'')
      +'<label class="jhopt"><input type="checkbox" id="jn-hid" style="accent-color:var(--ac)"> Cacher ens.</label>'
      +'</div><button class="btn sm pri" onclick="addJNote()">Ajouter</button></div>'
      +'</div>'
      +'<div class="jpanel" id="jp-statut">'
      +'<div class="jlbl">Nouveau statut</div>'
      +'<div class="srads">'
      +'<input type="radio" name="ns" id="ns-o" class="srad" value="Ouvert"><label for="ns-o" class="sradl badge ouvert">Ouvert</label>'
      +'<input type="radio" name="ns" id="ns-e" class="srad" value="En cours" checked><label for="ns-e" class="sradl badge en-cours">En cours</label>'
      +'<input type="radio" name="ns" id="ns-v" class="srad" value="Veille"><label for="ns-v" class="sradl badge veille">Veille</label>'
      +'<input type="radio" name="ns" id="ns-u" class="srad" value="Urgent"><label for="ns-u" class="sradl badge urgent">Urgent</label>'
      +'<input type="radio" name="ns" id="ns-f" class="srad" value="Fermé"><label for="ns-f" class="sradl badge ferme">Fermé</label>'
      +'</div>'
      +'<input class="jinput" type="text" id="js-note" placeholder="Motif (optionnel)..." style="margin-bottom:8px">'
      +'<div style="display:flex;justify-content:flex-end"><button class="btn sm pri" onclick="addJStatut()">Enregistrer</button></div>'
      +'</div></div>';
  }
  document.getElementById('jrn-body').innerHTML=html;
  // Sélect action change
  var sel=document.getElementById('ja-sel');
  if(sel)sel.onchange=function(){document.getElementById('ja-other-row').style.display=this.value==='__autre__'?'flex':'none';};
}

function renderRDV(entries){
  var rdvs=entries.filter(function(j){return j.type==='rdv';});
  var rdvHtml=rdvs.map(function(j){
    // Extraire la date du texte
    var match=j.texte.match(/—\s*(\d{2}\.\d{2}\.\d{4})\s+à\s+(\d{2}:\d{2})/);
    var outlookLink='';
    if(match){
      var parts=match[1].split('.');
      var d=parts[2]+'-'+parts[1]+'-'+parts[0];
      var h=match[2];
      var title=encodeURIComponent(j.texte.replace(/📅\s*/,'').split('—')[0].trim());
      outlookLink='https://outlook.office365.com/calendar/action/compose?subject='+title+'&startdt='+d+'T'+h+':00&enddt='+d+'T'+h+':00';
    }
    return '<div class="rdv-card"><div>📅</div><div class="rdv-info" style="flex:1"><div class="rdv-date">'+j.texte.replace('📅 ','')+'</div><div style="font-size:11px;color:var(--tx3)">Créé par '+j.auteur_nom+'</div></div>'
      +(outlookLink?'<a href="'+outlookLink+'" target="_blank" class="rdv-btn-outlook">Ajouter à Outlook →</a>':'')
      +'</div>';
  }).join('')||'<div style="color:var(--tx3);font-size:12px;font-style:italic">Aucun RDV planifié.</div>';
  document.getElementById('rdv-body').innerHTML=rdvHtml;
}

function jswitch(t,btn){document.querySelectorAll('.jtab').forEach(function(b){b.classList.remove('on');});document.querySelectorAll('.jpanel').forEach(function(p){p.classList.remove('on');});btn.classList.add('on');document.getElementById('jp-'+t).classList.add('on');}

async function addJAction(){
  var sel=document.getElementById('ja-sel');if(!sel)return;
  var val=sel.value;if(!val){toast('Sélectionnez une action');return;}
  var texte=val==='__autre__'?(document.getElementById('ja-other').value.trim()||null):val;
  if(!texte){toast('Précisez l\'action');return;}
  var hidden=document.getElementById('ja-hid').checked;
  try{
    var r=await api('add_journal',{situation_id:curSit.id,type:'action',texte:texte,cache_enseignant:hidden,confidentiel_psy:0,confidentiel_inf:0,confidentiel_doy:0});
    await refreshJournal();sel.value='';toast('✓ Action enregistrée');
  }catch(e){toast('Erreur : '+e.message);}
}
async function addJNote(){
  var txt=document.getElementById('jn-txt').value.trim();if(!txt){toast('Entrez une note');return;}
  var psy=document.getElementById('jn-psy')?document.getElementById('jn-psy').checked:false;
  var inf=document.getElementById('jn-inf')?document.getElementById('jn-inf').checked:false;
  var doy=document.getElementById('jn-doy')?document.getElementById('jn-doy').checked:false;
  var hid=document.getElementById('jn-hid').checked;
  try{await api('add_journal',{situation_id:curSit.id,type:'note',texte:txt,confidentiel_psy:psy,confidentiel_inf:inf,confidentiel_doy:doy,cache_enseignant:hid});await refreshJournal();document.getElementById('jn-txt').value='';toast('✓ Note enregistrée');}
  catch(e){toast('Erreur : '+e.message);}
}
async function addJStatut(){
  var chk=document.querySelector('input[name="ns"]:checked');if(!chk){toast('Sélectionnez un statut');return;}
  var ns=chk.value,note=document.getElementById('js-note').value.trim();
  var texte='Statut : '+curSit.statut+' → '+ns+(note?' — '+note:'');
  try{
    await api('update_situation',{id:curSit.id,field:'statut',value:ns});
    await api('add_journal',{situation_id:curSit.id,type:'statut',texte:texte,confidentiel_psy:0,confidentiel_inf:0,confidentiel_doy:0,cache_enseignant:0});
    curSit.statut=ns;renderFiche(curSit);await refreshJournal();
    await loadSituations();toast('Statut mis à jour');
  }catch(e){toast('Erreur : '+e.message);}
}
async function changeStatut(ns){
  if(!ns)return;
  var texte='Statut : '+curSit.statut+' → '+ns;
  try{
    await api('update_situation',{id:curSit.id,field:'statut',value:ns});
    await api('add_journal',{situation_id:curSit.id,type:'statut',texte:texte,confidentiel_psy:0,confidentiel_inf:0,confidentiel_doy:0,cache_enseignant:0});
    curSit.statut=ns;renderFiche(curSit);await refreshJournal();await loadSituations();toast('Statut : '+ns);
  }catch(e){toast('Erreur : '+e.message);}
}
async function refreshJournal(){
  var j=await api('get_journal&situation_id='+curSit.id);renderJournal(j);renderRDV(j);
}
async function editField(field){
  var labels={resume:'Résumé',note_psy:'Note psychologique',note_infirmiere:'Note infirmière',note_doyen:'Note direction'};
  var cur=curSit[field]||'';
  var val=window.prompt(labels[field]||field,cur);if(val===null)return;
  try{await api('update_situation',{id:curSit.id,field:field,value:val});curSit[field]=val;renderFiche(curSit);toast('Mis à jour');}
  catch(e){toast('Erreur : '+e.message);}
}
async function toggleVisEns(){
  var nv=!curSit.visible_enseignant;
  try{await api('update_situation',{id:curSit.id,field:'visible_enseignant',value:nv?1:0});curSit.visible_enseignant=nv;renderFiche(curSit);toast(nv?'👁 Partagé avec l\'enseignant':'Partage désactivé');}
  catch(e){toast('Erreur');}
}

// ═══════ RDV MODAL ════════════════════════════════════════════════
function openRDVModal(){
  document.getElementById('rdv-ctx').textContent=curSit.code+' · '+curSit.prenom+', '+curSit.classe;
  document.getElementById('rdv-date').value=new Date().toISOString().split('T')[0];
  document.getElementById('rdv-modal').classList.add('show');
}
document.getElementById('rdv-modal').addEventListener('click',function(e){if(e.target===this)closeModal('rdv-modal');});
async function saveRDV(withOutlook){
  var titre=document.getElementById('rdv-titre').value.trim();if(!titre){toast('Titre requis');return;}
  var date=document.getElementById('rdv-date').value;if(!date){toast('Date requise');return;}
  var heure=document.getElementById('rdv-heure').value;
  var duree=document.getElementById('rdv-duree').value;
  var lieu=document.getElementById('rdv-lieu').value;
  var parts=document.getElementById('rdv-participants').value;
  closeModal('rdv-modal');
  try{
    var r=await api('create_rdv',{situation_id:curSit.id,titre:titre,date_rdv:date,heure:heure,duree:duree,lieu:lieu,participants:parts});
    await refreshJournal();
    if(withOutlook){
      var durMin={'30 min':30,'45 min':45,'1 heure':60,'1h30':90,'2 heures':120}[duree]||60;
      var endD=new Date(date+'T'+heure+':00');endD.setMinutes(endD.getMinutes()+durMin);
      var endStr=endD.toISOString().replace(/[-:]/g,'').split('.')[0];
      var startStr=date.replace(/-/g,'')+'T'+heure.replace(':','')+'00';
      var body='PSPS Réseau Santé — '+curSit.code+' ('+curSit.prenom+', '+curSit.classe+')'+(parts?' | Participants: '+parts:'');
      var url='https://outlook.office365.com/calendar/action/compose?subject='+encodeURIComponent(titre)+'&startdt='+date+'T'+heure+':00&enddt='+endD.toISOString().split('.')[0]+'&location='+encodeURIComponent(lieu||'')+'&body='+encodeURIComponent(body);
      window.open(url,'_blank');
      toast('📅 RDV enregistré — Outlook ouvert',3000);
    } else toast('📅 RDV enregistré');
  }catch(e){toast('Erreur : '+e.message);}
}

// ═══════ NOUVEAU CAS ══════════════════════════════════════════════
async function saveNew(){
  var p=document.getElementById('new-prenom').value.trim();
  var c=document.getElementById('new-classe').value;
  var n=document.getElementById('new-nature').value;
  var r=document.getElementById('new-resume').value.trim();
  if(!p||!c||!n||!r){toast('Remplissez les champs *');return;}
  var portEl=document.getElementById('new-porteur');
  var portId=portEl.value,portNom=portEl.options[portEl.selectedIndex]?.getAttribute('data-nom')||'';
  var btn=document.getElementById('save-new-btn');btn.textContent='Création...';btn.disabled=true;
  try{
    var res=await api('create_situation',{prenom:p,classe:c,nature:n,porteur_id:portId,resume:r,prochain_pas:document.getElementById('new-prochain').value,statut:'Ouvert',visible_enseignant:parseInt(document.getElementById('new-visens').value),visible_direction:parseInt(document.getElementById('new-visdir').value)});
    await loadSituations();toast('✓ Situation '+res.code+' créée');setTimeout(function(){nav('list');},700);
  }catch(e){toast('Erreur : '+e.message);}
  finally{btn.textContent='Créer la situation';btn.disabled=false;}
}

// ═══════ SÉANCE MODULE ════════════════════════════════════════════
function initSeanceForm(){
  var el=document.getElementById('pv-date');if(el&&!el.value)el.value=new Date().toISOString().split('T')[0];
  buildPresenceGrid();buildSitPicker();pvRenderSits();pvRenderPts();pvRenderTasks();
}
function buildPresenceGrid(){
  var g=document.getElementById('pgrid');if(!g)return;
  g.innerHTML=USERS.map(function(u){
    var st=pvPresence[u.id]||'absent';
    var cls='pchip'+(st==='present'?' present':st==='excuse'?' excuse':'');
    var lbl=st==='present'?' ✓':st==='excuse'?' ~':' ○';
    return '<div class="'+cls+'" onclick="pvCycleP('+u.id+')" style="margin-bottom:4px"><div class="pdot2" style="background:#2d5a3d"></div><span>'+u.nom_complet+'</span><span style="font-size:10px;opacity:.7">'+lbl+'</span></div>';
  }).join('');
}
function pvCycleP(id){var c=pvPresence[id]||'absent';pvPresence[id]=c==='absent'?'present':c==='present'?'excuse':'absent';buildPresenceGrid();}
function buildSitPicker(){var sel=document.getElementById('pv-sit-sel');if(!sel)return;var inc=pvSits.map(function(s){return s.id;});var act=SITS.filter(function(s){return s.statut!=='Fermé'&&inc.indexOf(s.id)===-1;});sel.innerHTML='<option value="">— choisir —</option>'+act.map(function(s){return '<option value="'+s.id+'">'+s.code+' · '+s.prenom+' ('+s.classe+') ['+s.statut+']</option>';}).join('');}
function pvAddSit(){var sel=document.getElementById('pv-sit-sel');if(!sel||!sel.value)return;var sit=SITS.find(function(s){return s.id==sel.value;});if(!sit)return;pvSits.push({id:sit.id,code:sit.code,prenom:sit.prenom,classe:sit.classe,statut:sit.statut,porteur_nom:sit.porteur_nom,note:'',open:false});buildSitPicker();pvRenderSits();}
function pvAddAll(){var inc=pvSits.map(function(s){return s.id;});SITS.filter(function(s){return s.statut!=='Fermé'&&inc.indexOf(s.id)===-1;}).forEach(function(s){pvSits.push({id:s.id,code:s.code,prenom:s.prenom,classe:s.classe,statut:s.statut,porteur_nom:s.porteur_nom,note:'',open:false});});buildSitPicker();pvRenderSits();}
function pvRemSit(id){pvSits=pvSits.filter(function(s){return s.id!==id;});buildSitPicker();pvRenderSits();}
function pvTogSit(id){var s=pvSits.find(function(x){return x.id===id;});if(s)s.open=!s.open;pvRenderSits();}
function pvUpdateSitNote(id,val){var s=pvSits.find(function(x){return x.id===id;});if(s)s.note=val;}
function pvRenderSits(){var el=document.getElementById('pv-sits');if(!el)return;if(!pvSits.length){el.innerHTML='<div style="color:var(--tx3);font-size:12px;font-style:italic;padding:4px 0">Aucune situation.</div>';return;}el.innerHTML=pvSits.map(function(ps){return '<div class="acc-item" style="margin-bottom:6px"><div class="acc-hdr" onclick="pvTogSit('+ps.id+')"><span class="badge '+sc(ps.statut)+'" style="font-size:10px">'+ps.statut+'</span><span class="acc-title">'+ps.code+' · <b>'+ps.prenom+'</b>, '+ps.classe+'</span><span style="font-size:11px;color:var(--tx3)">'+ps.porteur_nom+'</span><button class="btn sm ghost" style="color:var(--su);padding:2px 6px" onclick="event.stopPropagation();pvRemSit('+ps.id+')">✕</button><span class="acc-arr'+(ps.open?' open':'')+'">▼</span></div><div class="acc-body'+(ps.open?' open':'')+'"><textarea class="pnotes" placeholder="Discussion, décisions, suite..." oninput="pvUpdateSitNote('+ps.id+',this.value)">'+(ps.note||'')+'</textarea></div></div>';}).join('');}
function pvAddPt(){var inp=document.getElementById('pv-pt-inp');if(!inp)return;var t=inp.value.trim();if(!t){toast('Entrez un titre');return;}pvPtId++;pvPts.push({id:pvPtId,title:t,notes:'',open:true});inp.value='';pvRenderPts();}
function pvRemPt(id){pvPts=pvPts.filter(function(p){return p.id!==id;});pvRenderPts();}
function pvTogPt(id){var p=pvPts.find(function(p){return p.id===id;});if(p)p.open=!p.open;pvRenderPts();}
function pvUpdatePt(id,val){var p=pvPts.find(function(p){return p.id===id;});if(p)p.notes=val;}
function pvRenderPts(){var el=document.getElementById('pv-pts');if(!el)return;if(!pvPts.length){el.innerHTML='<div style="color:var(--tx3);font-size:12px;font-style:italic;padding:4px 0">Aucun point.</div>';return;}el.innerHTML=pvPts.map(function(p,i){return '<div class="acc-item" style="margin-bottom:6px"><div class="acc-hdr" onclick="pvTogPt('+p.id+')"><span class="acc-num">'+(i+1)+'</span><span class="acc-title">'+p.title+'</span><button class="btn sm ghost" style="color:var(--su);padding:2px 6px" onclick="event.stopPropagation();pvRemPt('+p.id+')">✕</button><span class="acc-arr'+(p.open?' open':'')+'">▼</span></div><div class="acc-body'+(p.open?' open':'')+'"><textarea class="pnotes" placeholder="Notes, décisions..." oninput="pvUpdatePt('+p.id+',this.value)">'+(p.notes||'')+'</textarea></div></div>';}).join('');}
function pvAddTask(){var quoi=document.getElementById('t-quoi').value.trim();if(!quoi){toast('Décrivez la tâche');return;}var quiEl=document.getElementById('t-qui');var quiId=quiEl.value;var quiNom=quiEl.options[quiEl.selectedIndex]?.getAttribute('data-nom')||quiEl.options[quiEl.selectedIndex]?.text||'';pvTkId++;pvTasks.push({id:pvTkId,quoi:quoi,qui_id:quiId,qui_nom:quiNom,quand:document.getElementById('t-when').value});document.getElementById('t-quoi').value='';pvRenderTasks();}
function pvRemTask(id){pvTasks=pvTasks.filter(function(t){return t.id!==id;});pvRenderTasks();}
function pvRenderTasks(){var el=document.getElementById('pv-tasks');if(!el)return;var c2=document.getElementById('task-pv-count');if(c2)c2.textContent=pvTasks.length+' tâche(s)';if(!pvTasks.length){el.innerHTML='<div style="color:var(--tx3);font-size:12px;font-style:italic;padding:4px 0 6px">Aucune tâche.</div>';return;}el.innerHTML=pvTasks.map(function(t){return '<div class="pti"><div class="ptwho">'+t.qui_nom+'</div><div class="ptwhat">'+t.quoi+'</div><div class="ptwhen">'+(t.quand?fmtDate(t.quand):'—')+'</div><button class="ptdel" onclick="pvRemTask('+t.id+')">✕</button></div>';}).join('');}

async function saveSeance(){
  var date=document.getElementById('pv-date').value;if(!date){toast('Date requise');return;}
  var presArr=USERS.filter(function(u){return pvPresence[u.id]&&pvPresence[u.id]!=='absent';}).map(function(u){return {user_id:u.id,statut:pvPresence[u.id]};});
  var sitArr=pvSits.map(function(s){return {situation_id:s.id,discussion:s.note};});
  var ptArr=pvPts.map(function(p){return {titre:p.title,notes:p.notes};});
  var tkArr=pvTasks.map(function(t){return {quoi:t.quoi,qui_id:t.qui_id,qui_nom:t.qui_nom,echeance:t.quand||null};});
  var animEl=document.getElementById('pv-anim');
  try{
    var r=await api('save_seance',{type:document.getElementById('pv-type').value,date:date,heure_debut:document.getElementById('pv-hd').value,heure_fin:document.getElementById('pv-hf').value,lieu:document.getElementById('pv-lieu').value,animateur_id:animEl.value,presences:presArr,situations:sitArr,points:ptArr,taches:tkArr,prochaine_date:document.getElementById('pv-nd').value||null,prochaine_heure:document.getElementById('pv-nh').value||null,prochain_lieu:document.getElementById('pv-nl').value||null});
    document.getElementById('seance-lbl').textContent='Séance enregistrée · '+pvTasks.length+' tâche(s) ajoutée(s)';
    document.getElementById('seance-lbl').style.color='var(--ac)';
    await loadTasks();await loadSeances();renderDash();
    toast('💾 Séance enregistrée — voir PV →',3000);
    // Lien vers PV
    setTimeout(function(){if(r&&r.seance_id)window.open('pv.php?id='+r.seance_id,'_blank');},1000);
  }catch(e){toast('Erreur : '+e.message);}
}

function genPVPreview(){if(curSeanceId)window.open('pv.php?id='+curSeanceId,'_blank');else toast('Enregistrez d\'abord la séance');}
var curSeanceId=null;

function renderPVArchives(){
  var el=document.getElementById('pv-archives');if(!el)return;
  if(!SEANCES.length){el.innerHTML='<div style="padding:14px;color:var(--tx3);font-size:12px;font-style:italic">Aucune séance enregistrée.</div>';return;}
  el.innerHTML=SEANCES.map(function(s){
    return '<div class="plan-row" style="padding:9px 14px">'
      +'<div style="font-family:\'DM Mono\',monospace;font-size:11px;color:var(--tx3);width:80px;flex-shrink:0">'+fmtDate(s.date_seance)+'</div>'
      +'<div style="flex:1"><div style="font-size:12px;font-weight:500">'+s.type_seance+'</div><div style="font-size:11px;color:var(--tx3)">'+s.nb_taches+' tâches · '+s.animateur_nom+'</div></div>'
      +'<a href="pv.php?id='+s.id+'" target="_blank" class="btn sm">Voir PV →</a>'
      +'</div>';
  }).join('');
}

// ═══════ PLANNING ═════════════════════════════════════════════════
function renderPlanning(){
  var tb=document.getElementById('plan-tbody');if(!tb)return;
  var tc={'Équipe PSPS':'#1a4a6b','Réseau Santé':'#7c5a1a','Médiation':'#2d5a3d','Réseau externe':'#4a4a48'};
  tb.innerHTML=PLANNING.map(function(p){
    var c=tc[p.type_seance]||'#4a4a48';
    var hd=p.heure_debut?p.heure_debut.substring(0,5):'—';
    var hf=p.heure_fin?p.heure_fin.substring(0,5):'';
    return '<tr><td><b>'+fmtDate(p.date_prevue)+'</b></td><td>'+hd+(hf?' → '+hf:'')+'</td>'
      +'<td><span style="font-weight:600;color:'+c+'">'+p.type_seance+'</span></td>'
      +'<td>'+(p.lieu||'—')+'</td>'
      +'<td style="font-size:11px">'+(p.participants?p.participants.substring(0,50)+(p.participants.length>50?'…':''):'—')+'</td>'
      +'<td>'+(p.invitation_envoyee?'<span class="vchip">✓ Envoyé</span>':'<span class="vchipno">Non envoyé</span>')+'</td>'
      +'<td style="display:flex;gap:5px">'
      +'<button class="btn sm blu" onclick="sendICSPlan('+p.id+',\''+p.type_seance.replace(/'/g,'\\\'')+'\')" title=".ics Outlook">📅</button>'
      +'<button class="btn sm ghost" style="color:var(--su)" onclick="removePlan('+p.id+')">✕</button>'
      +'</td></tr>';
  }).join('')||'<tr><td colspan="7" style="padding:20px;text-align:center;color:var(--tx3)">Aucune séance planifiée.</td></tr>';
}
function openPlanModal(){document.getElementById('pm-date').value=new Date().toISOString().split('T')[0];document.getElementById('plan-modal').classList.add('show');}
document.getElementById('plan-modal').addEventListener('click',function(e){if(e.target===this)closeModal('plan-modal');});
async function addPlanned(withICS){
  var date=document.getElementById('pm-date').value;if(!date){toast('Date requise');return;}
  var type=document.getElementById('pm-type').value,hd=document.getElementById('pm-hd').value,hf=document.getElementById('pm-hf').value;
  var lieu=document.getElementById('pm-lieu').value,parts=document.getElementById('pm-participants').value,note=document.getElementById('pm-note').value;
  try{
    var r=await api('add_planning',{type:type,date:date,heure_debut:hd,heure_fin:hf,lieu:lieu,participants:parts,note:note,envoye:withICS?1:0});
    if(withICS) openOutlookCompose(type+' PSPS',date,hd,hf,lieu,note,parts);
    await loadPlanning();closeModal('plan-modal');toast(withICS?'📅 Séance créée — Outlook ouvert':'Séance planifiée');
  }catch(e){toast('Erreur : '+e.message);}
}
async function removePlan(id){
  try{await api('remove_planning',{id:id});PLANNING=PLANNING.filter(function(p){return p.id!==id;});renderPlanning();toast('Supprimé');}
  catch(e){toast('Erreur');}
}
function sendICSPlan(id,type){
  var p=PLANNING.find(function(x){return x.id==id;});if(!p)return;
  openOutlookCompose(type+' PSPS',p.date_prevue,p.heure_debut,p.heure_fin,p.lieu,'',p.participants);
  toast('📅 Outlook ouvert — invitations');
}
function openOutlookCompose(title,date,hdStart,hdEnd,lieu,note,parts){
  var url='https://outlook.office365.com/calendar/action/compose?subject='+encodeURIComponent(title)+'&startdt='+date+'T'+(hdStart||'12:00')+':00&enddt='+date+'T'+(hdEnd||'13:00')+':00&location='+encodeURIComponent(lieu||'')+'&body='+encodeURIComponent((note?note+'\n':'')+APP_SCHOOL_JS+(parts?'\nParticipants: '+parts:''));
  window.open(url,'_blank');
}
var APP_SCHOOL_JS='<?= addslashes(APP_SCHOOL) ?> — PSPS Réseau Santé';

// Démarrage
init();
</script>
</body>
</html>
