    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php if(isset($custom_js)): ?>
        <script src="<?= ASSETS ?>js/<?= $custom_js ?>"></script>
    <?php endif; ?>
</body>
</html>