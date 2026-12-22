<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Access denied.');
}
?>
    </div>
</main>

<footer class="bg-white border-top py-3 mt-auto">
    <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center text-muted small">
        <span>&copy; <?= date('Y') ?> Student Academic Review System &mdash; Group 3</span>
        <span>Faculty of Computing &amp; Meta-Technology</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="<?= e(base_url('assets/js/main.js')) ?>"></script>
</body>
</html>
