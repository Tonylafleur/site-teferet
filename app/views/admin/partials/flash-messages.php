<?php if (isset($_SESSION['flash_success'])): ?>
    <div class="flash-message flash-success">
        <div class="flash-content">
            <i class="fas fa-check-circle"></i>
            <span><?= $_SESSION['flash_success']; ?></span>
        </div>
        <button class="flash-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
        <?php unset($_SESSION['flash_success']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['flash_error'])): ?>
    <div class="flash-message flash-error">
        <div class="flash-content">
            <i class="fas fa-exclamation-circle"></i>
            <span><?= $_SESSION['flash_error']; ?></span>
        </div>
        <button class="flash-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
        <?php unset($_SESSION['flash_error']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['flash_warning'])): ?>
    <div class="flash-message flash-warning">
        <div class="flash-content">
            <i class="fas fa-exclamation-triangle"></i>
            <span><?= $_SESSION['flash_warning']; ?></span>
        </div>
        <button class="flash-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
        <?php unset($_SESSION['flash_warning']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['flash_info'])): ?>
    <div class="flash-message flash-info">
        <div class="flash-content">
            <i class="fas fa-info-circle"></i>
            <span><?= $_SESSION['flash_info']; ?></span>
        </div>
        <button class="flash-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
        <?php unset($_SESSION['flash_info']); ?>
    </div>
<?php endif; ?>