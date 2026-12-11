<?php defined('CPG') or exit; ?>
<?php if (current_user()): ?>
    </div><!-- /.admin-content -->
  </div><!-- /.admin-main -->
</div><!-- /.admin-shell -->
<?php else: ?>
</div><!-- /.auth-shell -->
<?php endif; ?>
<script src="<?= asset('vendor/jquery.min.js') ?>"></script>
<script src="<?= asset('vendor/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('js/admin.js') ?>"></script>
</body>
</html>
