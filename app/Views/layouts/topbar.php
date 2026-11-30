<?php
/**
 * Topbar Partial - diinclude via view() dari setiap dashboard view
 */
?>
<div id="topbar">
    <div class="topbar-left">
        <button id="sidebar-toggle"><i class="fas fa-bars"></i></button>
        <?php if (isset($back_url)): ?>
        <a href="<?= esc($back_url, 'attr') ?>" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
        <?php endif; ?>
        <span class="page-title">
            <i class="<?= esc($title_icon ?? 'fas fa-circle', 'attr') ?>" style="color:var(--accent);margin-right:8px;"></i>
            <?= esc($page_title ?? 'SIMPEG') ?>
        </span>
    </div>
    <div class="topbar-right">
        <form method="POST" action="<?= base_url('logout') ?>" style="display:inline;margin:0;">
            <?= csrf_field() ?>
            <button type="submit" class="btn-logout confirm-logout" style="cursor:pointer;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>
</div>

