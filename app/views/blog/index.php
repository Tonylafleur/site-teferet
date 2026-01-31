<?php
// app/views/blog/index.php
?>

<div class="bg-light py-5 mb-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold" style="font-family: 'Playfair Display', serif;">Le Journal</h1>
        <p class="lead text-muted">Conseils beauté, ingrédients naturels et vie de l'atelier.</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-5">
        <!-- Liste des articles -->
        <div class="col-lg-8">
            <!-- Article 1 (Exemple statique si pas de BDD Blog, sinon bouclez sur $posts) -->
            <?php if (!empty($posts)): ?>
                <?php foreach ($posts as $post): ?>
                    <article class="card border-0 shadow-sm mb-5 overflow-hidden">
                        <?php if (!empty($post['image'])): ?>
                            <img src="/assets/uploads/blog/<?= htmlspecialchars($post['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($post['title']) ?>" style="height: 350px; object-fit: cover;">
                        <?php endif; ?>
                        <div class="card-body p-4">
                            <div class="mb-2 text-muted small text-uppercase">
                                <span class="text-primary fw-bold"><?= htmlspecialchars($post['category'] ?? 'Actualité') ?></span>
                                <span class="mx-2">•</span>
                                <?= date('d M Y', strtotime($post['created_at'])) ?>
                            </div>
                            <h2 class="card-title h3 mb-3">
                                <a href="/blog/<?= htmlspecialchars($post['slug']) ?>" class="text-decoration-none text-dark"><?= htmlspecialchars($post['title']) ?></a>
                            </h2>
                            <p class="card-text text-muted">
                                <?= substr(htmlspecialchars($post['content']), 0, 150) ?>...
                            </p>
                            <a href="/blog/<?= htmlspecialchars($post['slug']) ?>" class="btn btn-link text-dark fw-bold px-0">Lire la suite <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Article Exemple si vide -->
                <article class="card border-0 shadow-sm mb-5">
                    <img src="/assets/images/blog-1.jpg" class="card-img-top" alt="Bienfaits du Karité" style="height: 350px; object-fit: cover; background-color: #eee;">
                    <div class="card-body p-4">
                        <div class="mb-2 text-muted small">CONSEILS • 12 DEC 2024</div>
                        <h2 class="card-title h3">Les bienfaits insoupçonnés du beurre de Karité</h2>
                        <p class="card-text text-muted">Découvrez pourquoi cet ingrédient est le roi des cosmétiques naturels africains et comment l'utiliser au quotidien.</p>
                        <a href="#" class="btn btn-link text-dark fw-bold px-0">Lire la suite <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </article>
            <?php endif; ?>
            
            <!-- Pagination -->
            <nav>
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled"><a class="page-link" href="#">&laquo;</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
                </ul>
            </nav>
        </div>

        <!-- Sidebar Blog -->
        <div class="col-lg-4">
            <div class="sticky-top" style="top: 100px;">
                <!-- Widget Recherche -->
                <div class="mb-4">
                    <form>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Rechercher un article...">
                            <button class="btn btn-dark" type="button"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>

                <!-- Widget A propos -->
                <div class="card border-0 bg-light p-4 mb-4">
                    <h5 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif;">À propos</h5>
                    <p class="text-muted small mb-0">Teferet Cosmétiques partage ici sa passion pour la nature, les ingrédients bruts et le savoir-faire artisanal.</p>
                </div>

                <!-- Widget Thèmes -->
                <div class="mb-4">
                    <h5 class="fw-bold mb-3">Thématiques</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Soins du Visage <span class="text-muted small">(4)</span></a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Ingrédients <span class="text-muted small">(8)</span></a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Routine Beauté <span class="text-muted small">(3)</span></a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Zéro Déchet <span class="text-muted small">(5)</span></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>