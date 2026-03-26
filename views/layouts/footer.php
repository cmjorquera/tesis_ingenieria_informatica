            <footer class="footer-system">
                <div class="text-muted small">
                    Sistema base preparado para integracion con APIs de SIAE.
                </div>
            </footer>
        </div>
    </main>
</div>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"
></script>
<script>
    window.APP_BASE_URL = '<?php echo e(BASE_URL); ?>';
</script>
<script src="<?php echo e(BASE_URL); ?>/public/assets/js/app.js"></script>
<?php if (isset($extraScripts) && is_string($extraScripts) && trim($extraScripts) !== ''): ?>
<?php echo $extraScripts; ?>
<?php endif; ?>
</body>
</html>
