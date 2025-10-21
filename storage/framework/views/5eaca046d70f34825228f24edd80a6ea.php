<?php $__env->startSection('title', 'Transactions'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Mes transactions</h1>
                <button class="btn btn-outline-info" onclick="showStatistics()">
                    <i class="fas fa-chart-bar"></i> Statistiques
                </button>
            </div>

            <!-- Filtres -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="<?php echo e(route('front.transactions.index')); ?>">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="status" class="form-label">Statut</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="">Tous</option>
                                    <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>En attente</option>
                                    <option value="processing" <?php echo e(request('status') == 'processing' ? 'selected' : ''); ?>>En cours</option>
                                    <option value="completed" <?php echo e(request('status') == 'completed' ? 'selected' : ''); ?>>Terminée</option>
                                    <option value="cancelled" <?php echo e(request('status') == 'cancelled' ? 'selected' : ''); ?>>Annulée</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="payment_method" class="form-label">Méthode de paiement</label>
                                <select class="form-select" id="payment_method" name="payment_method">
                                    <option value="">Toutes</option>
                                    <option value="cash" <?php echo e(request('payment_method') == 'cash' ? 'selected' : ''); ?>>Espèces</option>
                                    <option value="bank_transfer" <?php echo e(request('payment_method') == 'bank_transfer' ? 'selected' : ''); ?>>Virement</option>
                                    <option value="paypal" <?php echo e(request('payment_method') == 'paypal' ? 'selected' : ''); ?>>PayPal</option>
                                    <option value="stripe" <?php echo e(request('payment_method') == 'stripe' ? 'selected' : ''); ?>>Stripe</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-outline-primary d-block w-100">
                                    <i class="fas fa-search"></i> Filtrer
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <?php if($transactions->count() > 0): ?>
                <div class="row">
                    <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="card-title"><?php echo e($transaction->offer->title); ?></h5>
                                        <span class="badge bg-<?php echo e($transaction->status == 'completed' ? 'success' : ($transaction->status == 'pending' ? 'warning' : ($transaction->status == 'cancelled' ? 'danger' : 'info'))); ?>">
                                            <?php echo e(ucfirst($transaction->status)); ?>

                                        </span>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <strong>Montant:</strong><br>
                                            <span class="h5 text-primary"><?php echo e($transaction->formatted_amount); ?></span>
                                        </div>
                                        <div class="col-6">
                                            <strong>Paiement:</strong><br>
                                            <?php echo e(ucfirst(str_replace('_', ' ', $transaction->payment_method))); ?>

                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <strong><?php echo e($transaction->buyer_id === auth()->id() ? 'Vendeur' : 'Acheteur'); ?>:</strong><br>
                                            <?php echo e($transaction->buyer_id === auth()->id() ? $transaction->seller->name : $transaction->buyer->name); ?>

                                        </div>
                                        <div class="col-6">
                                            <strong>Code:</strong><br>
                                            <code><?php echo e($transaction->transaction_code); ?></code>
                                        </div>
                                    </div>
                                    
                                    <?php if($transaction->notes): ?>
                                        <div class="mb-3">
                                            <strong>Notes:</strong><br>
                                            <small class="text-muted"><?php echo e($transaction->notes); ?></small>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="d-flex justify-content-between">
                                        <a href="<?php echo e(route('front.transactions.show', $transaction)); ?>" class="btn btn-outline-primary btn-sm">
                                            Voir détails
                                        </a>
                                        
                                       <?php if($transaction->status === 'pending'): ?>
    <button class="btn btn-success btn-sm" onclick="processTransaction(<?php echo e($transaction->id); ?>)">
        Traiter
    </button>
<?php elseif($transaction->status === 'processing'): ?>
    <button class="btn btn-primary btn-sm" onclick="completeTransaction(<?php echo e($transaction->id); ?>)">
        Finaliser
    </button>
<?php endif; ?>

<?php if(in_array($transaction->status, ['pending', 'processing'])): ?>
    <button class="btn btn-danger btn-sm" onclick="cancelTransaction(<?php echo e($transaction->id); ?>)">
        Annuler
    </button>
<?php endif; ?>
</div>
                                </div>
                                
                                <div class="card-footer text-muted small">
                                    <div class="d-flex justify-content-between">
                                        <span>Créée <?php echo e($transaction->created_at->diffForHumans()); ?></span>
                                        <?php if($transaction->completed_at): ?>
                                            <span>Terminée <?php echo e($transaction->completed_at->diffForHumans()); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    <?php echo e($transactions->appends(request()->query())->links()); ?>

                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-handshake fa-3x text-muted mb-3"></i>
                    <h3 class="text-muted">Aucune transaction trouvée</h3>
                    <p class="text-muted">Vous n'avez pas encore de transactions.</p>
                    <a href="<?php echo e(route('front.offers.index')); ?>" class="btn btn-primary">
                        Voir les offres disponibles
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal pour les statistiques -->
<div class="modal fade" id="statisticsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Statistiques des transactions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="statisticsContent">
                <div class="text-center">
                    <i class="fas fa-spinner fa-spin"></i> Chargement...
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function showStatistics() {
    const modal = new bootstrap.Modal(document.getElementById('statisticsModal'));
    modal.show();

    fetch('<?php echo e(route("front.transactions.statistics")); ?>')
        .then(response => response.json())
        .then(data => {
            const content = `
                <div class="row text-center">
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h3 class="text-primary">${data.total_transactions}</h3>
                                <p class="mb-0">Total transactions</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h3 class="text-success">${data.completed_transactions}</h3>
                                <p class="mb-0">Terminées</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h3 class="text-warning">${data.pending_transactions}</h3>
                                <p class="mb-0">En attente</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h3 class="text-info">${data.total_spent}€</h3>
                                <p class="mb-0">Total dépensé</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('statisticsContent').innerHTML = content;
        });
}

function postTransaction(url) {
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if(data.success){
            location.reload();
        } else {
            alert('Erreur: ' + data.message);
        }
    });
}

function processTransaction(id) {
    if(confirm('Voulez-vous marquer cette transaction comme en cours de traitement ?')){
        postTransaction(`/transactions/${id}/process`);
    }
}

function completeTransaction(id) {
    if(confirm('Voulez-vous finaliser cette transaction ?')){
        postTransaction(`/transactions/${id}/complete`);
    }
}

function cancelTransaction(id) {
    if(confirm('Voulez-vous annuler cette transaction ?')){
        postTransaction(`/transactions/${id}/cancel`);
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('front.layouts.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ashre\Desktop\Synapse_Waste2Product\resources\views/front/transactions/index.blade.php ENDPATH**/ ?>