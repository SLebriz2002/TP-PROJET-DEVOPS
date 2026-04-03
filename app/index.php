<?php
require 'db.php';

// Fetch all tasks
$tasks = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$total = count($tasks);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Task Manager — Application de gestion de tâches. TP DevOps S8 SIIA.">
  <title>Task Manager | TP DevOps</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="container">

    <!-- ── Header ───────────────────────────────────────── -->
    <header class="app-header">
      <div class="badge">TP DevOps · S8 SIIA</div>
      <h1>Task Manager</h1>
      <p>Gérez vos tâches de développement avec élégance</p>
    </header>

    <!-- ── Stats Bar ─────────────────────────────────── -->
    <div class="stats-bar">
      <div class="stat-card">
        <div class="stat-number"><?= $total ?></div>
        <div class="stat-label">Tâches au total</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?= $total > 0 ? date('d/m') : '—' ?></div>
        <div class="stat-label">Aujourd'hui</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">PHP</div>
        <div class="stat-label">Stack utilisée</div>
      </div>
    </div>

    <!-- ── Add Task Form ──────────────────────────────── -->
    <div class="add-form-card">
      <h2>Nouvelle tâche</h2>
      <form action="add_task.php" method="POST" id="add-form">
        <div class="form-row">
          <input
            id="task-title"
            class="task-input"
            type="text"
            name="title"
            placeholder="Ex : Configurer le pipeline CI/CD…"
            required
            autocomplete="off"
            maxlength="255"
          >
          <button class="btn-add" type="submit" id="btn-add-task">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Ajouter
          </button>
        </div>
      </form>
    </div>

    <!-- ── Task List ──────────────────────────────────── -->
    <section class="tasks-section">
      <h2>
        Liste des tâches
        <?php if ($total > 0): ?>
          <span><?= $total ?></span>
        <?php endif; ?>
      </h2>

      <?php if ($total === 0): ?>
        <!-- Empty State -->
        <div class="empty-state" id="empty-state">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
               stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="18" height="18" rx="3"/>
            <line x1="9" y1="12" x2="15" y2="12"/>
          </svg>
          <p>Aucune tâche pour l'instant.<br>Ajoutez votre première tâche ci-dessus !</p>
        </div>
      <?php else: ?>
        <ul class="task-list" id="task-list">
          <?php foreach ($tasks as $task): ?>
          <li class="task-item">
            <span class="task-dot"></span>

            <span class="task-title">
              <?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?>
            </span>

            <?php if (!empty($task['created_at'])): ?>
              <span class="task-date">
                <?= date('d/m/Y H:i', strtotime($task['created_at'])) ?>
              </span>
            <?php endif; ?>

            <a
              class="btn-delete"
              href="delete_task.php?id=<?= (int)$task['id'] ?>"
              title="Supprimer cette tâche"
              id="delete-task-<?= (int)$task['id'] ?>"
              onclick="return confirm('Supprimer cette tâche ?')"
            >
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                   stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                <path d="M10 11v6M14 11v6"/>
                <path d="M9 6V4h6v2"/>
              </svg>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>

    <!-- ── Footer ─────────────────────────────────────── -->
    <footer class="app-footer">
      <p>TP DevOps · S8 SIIA — Réalisé avec <span>PHP + MySQL + CSS</span></p>
    </footer>

  </div><!-- /container -->

</body>
</html>
