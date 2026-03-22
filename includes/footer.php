    </div>

    <footer class="bg-dark text-light py-4 mt-auto">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h6>&copy; <?php echo date('Y'); ?> <strong><?php echo defined('APP_NAME') ? APP_NAME : 'URS'; ?></strong>. All rights reserved.</h6>
                    <p class="mb-0 small">Improved with modern security, responsive design, and PDO.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="README.md" class="text-light me-3">Docs</a>
                    <a href="#" class="text-light me-3">About</a>
                    <a href="#" class="text-light">Contact</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="js/app.js"></script>
    <?php if (isset($page_extra_js)): echo $page_extra_js; endif; ?>
</body>
</html>

