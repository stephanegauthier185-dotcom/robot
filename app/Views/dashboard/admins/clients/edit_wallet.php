<?php
// File: /app/Views/dashboard/admins/clients/edit_wallet.php

// Extract client data from the passed data array
$client = $data['client'];
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Modifier le solde de <?= htmlspecialchars($client['first_name']) ?> <?= htmlspecialchars($client['last_name']) ?></h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Client #<?= $client['id'] ?></h6>
        </div>
        <div class="card-body">
            <form action="/admins/clients/update-wallet" method="POST">
                <input type="hidden" name="client_id" value="<?= $client['id'] ?>">

                <div class="form-group">
                    <label for="wallet">Nouveau Solde (Wallet)</label>
                    <input type="number" step="0.01" class="form-control" id="wallet" name="wallet" value="<?= htmlspecialchars($client['wallet']) ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">Mettre à jour le solde</button>
                <a href="/admins/clients" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
