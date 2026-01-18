</div>
</div>
<div class="footbootom">
  <footer class="bg-light text-center py-3 mt-5 border-top">
  <small class="text-muted">
    © <?= date('Y') ?> Library From Team 2 — Projet PHP
  </small>
</footer>
</div>
<div class="modal fade" id="logoutModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirmation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Voulez-vous vraiment vous déconnecter ?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <a href="<?= BASE_URL ?>/auth/logout.php" class="btn btn-danger">Se déconnecter</a>
      </div>
    </div>
  </div>
</div>

<script src="<?= BASE_URL ?>/partials/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
