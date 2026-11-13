<?php
// includes/footer.php
$isSubDir = (basename(dirname($_SERVER['SCRIPT_FILENAME'])) === 'student' || basename(dirname($_SERVER['SCRIPT_FILENAME'])) === 'admin');
$baseUrl = $isSubDir ? '../' : './';
?>
    </main>

    <footer class="footer">
        <p><strong>Student Academic Review System (SARS)</strong> &copy; <?php echo date('Y'); ?> UPSI - DES3083 Assignment 1</p>
        <p style="margin-top: 0.35rem; color: #94a3b8; font-size: 0.8rem;">
            Iterative Development Model | Working Version 3.0 (Iteration 3 Final)
        </p>
    </footer>

    <script src="<?php echo $baseUrl; ?>assets/js/app.js"></script>
</body>
</html>
