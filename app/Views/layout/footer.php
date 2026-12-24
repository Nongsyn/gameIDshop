</main>
<?php if ($currentUser === null || !in_array($currentUser['role'], ['admin', 'super_admin'], true)): ?>
    <footer class="site-footer">GameIDShop</footer>
<?php endif; ?>
</body>
</html>
