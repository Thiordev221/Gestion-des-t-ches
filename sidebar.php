<?php 
if (session_status() === PHP_SESSION_NONE) session_start();
?>

<!-- Modern Bootstrap sidebar -->
<nav id="appSidebar" class="d-flex flex-column bg-white border-end" style="width:260px; min-height:100vh; position:fixed; top:0; left:0; z-index:1030;">
    <div class="p-3 border-bottom">
        <a href="index.php?page=tache" class="d-flex align-items-center text-decoration-none">
            <span class="fs-5 fw-bold">Gestion des tâches</span>
        </a>
    </div>

    <div class="flex-fill p-2">
        <ul class="nav nav-pills flex-column gap-1">
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center" href="index.php?page=dashbord">
                    <span class="me-2">📈</span> Dashbord
                </a>
            </li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center" href="index.php?page=tache">
                    <span class="me-2">🗒️</span> Tâches
                </a>
            </li>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center" href="index.php?page=admin">
                    <span class="me-2">⚙️</span> Utilisateurs
                </a>
            </li>
            <?php endif; ?>

            <li class="nav-item mt-2">
                <a class="nav-link d-flex align-items-center text-danger" href="index.php?page=deconnexion">
                    <span class="me-2">🔒</span> Se déconnecter
                </a>
            </li>
        </ul>
    </div>

    <div class="p-3 border-top small text-muted">
        Connecté en tant que : <strong><?php echo htmlspecialchars($_SESSION['username'] ?? 'Invité'); ?></strong>
    </div>
</nav>

<!-- Optional small toggler for mobile: include this where appropriate in layout -->
<style>
    @media (max-width: 767.98px) {
        #appSidebar { position: fixed; left: -280px; top: 0; z-index: 1045; transition: left .25s ease; }
        #appSidebar.show { left: 0; }
    }
</style>

<!-- Simple sidebar toggle script -->
<script>
    (function(){
        var sidebar = document.getElementById('appSidebar');
        if (!sidebar) return;

        var toggles = Array.prototype.slice.call(document.querySelectorAll('[data-sidebar-toggle]'));
        // If no toggles found, also look for buttons with onclick toggleSidebar() to be compatible
        if (toggles.length === 0) {
            var legacy = document.querySelectorAll('[onclick*="toggleSidebar"]');
            toggles = Array.prototype.slice.call(legacy);
        }

        function setAria(open){
            toggles.forEach(function(b){ try { b.setAttribute('aria-expanded', open ? 'true' : 'false'); } catch(e){} });
        }

        toggles.forEach(function(btn){
            btn.addEventListener('click', function(ev){
                ev.preventDefault();
                var isOpen = sidebar.classList.toggle('show');
                setAria(isOpen);
            });
        });

        document.addEventListener('click', function(ev){
            if (window.innerWidth > 767) return; // only on small screens
            if (!sidebar.classList.contains('show')) return;
            var target = ev.target;
            if (sidebar.contains(target) || (target.closest && target.closest('[data-sidebar-toggle]'))) return;
            sidebar.classList.remove('show');
            setAria(false);
        });
    })();
</script>

