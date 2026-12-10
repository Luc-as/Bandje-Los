<header class="navbar">
    <div class="logo">Bandje Los</div>

    <nav class="navbar-links">
        <?php if ($_SESSION["rol"] === "coordinator"): ?>
            <a href="coordinator.php">Dashboard</a>
            <a href="nieuwe_reparatie.php">Nieuwe reparatie</a>
            <a href="monteur_toewijzen.php">Monteur toewijzen</a>
            <a href="coordinator-registreren.php">Coordinator registreren</a>
        <?php elseif ($_SESSION["rol"] === "monteur"): ?>
            <a href="monteur.php">Mijn reparaties</a>
            <a href="voltooide_reparaties.php">Voltooide reparaties</a>
        <?php endif; ?>
    </nav>

    <div class="navbar-gebruiker">
        <span>
            <?php echo htmlspecialchars($_SESSION["naam"]); ?>
            (<?php echo htmlspecialchars($_SESSION["rol"]); ?>)
        </span>
        <a href="loguit.php">Uitloggen</a>
    </div>
</header>