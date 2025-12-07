<?php
/**
 * Unified Footer
 * Displayed on all pages after login
 */
?>
    </main>
    
    <footer class="app-footer">
        <div class="footer-content">
            <p>&copy; <?php echo date('Y'); ?> <?php echo escape(APP_NAME); ?> v<?php echo APP_VERSION; ?></p>
            <p>Database: <strong><?php echo DB_NAME; ?></strong></p>
        </div>
    </footer>
    
    <script src="<?php echo BASE_URL; ?>common/js/unified.js"></script>
