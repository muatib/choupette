@extends('layout.app')

@section('content')
<div class="couture-container">
    <h1 class="couture-title section-title">Cours de Couture</h1>

    <!-- Section introduction -->
    <section class="couture-intro">
        <div class="intro-header">
            <h2>Découvrez l'Art de la Couture</h2>
            <div class="intro-text">
                <p>Bienvenue dans nos cours de couture personnalisés où vous apprendrez les techniques essentielles
                pour créer vos propres créations. Que vous soyez débutant ou déjà initié, nos cours s'adaptent
                à votre niveau.</p>
            </div>
        </div>

        <div class="gallery-section">
            <h2 class="gallery-title section-title">Le cours en images</h2>
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="../img/couture 1.jpg" alt="Réalisation couture 1" class="gallery-img" loading="lazy">
                    <div class="gallery-overlay">
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="../img/couture 2.jpg" alt="Réalisation couture 2" class="gallery-img" loading="lazy">
                    <div class="gallery-overlay">
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="../img/couture 3.jpg" alt="Réalisation couture 3" class="gallery-img" loading="lazy">
                    <div class="gallery-overlay">
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="../img/couture 4.jpg" alt="Réalisation couture 4" class="gallery-img" loading="lazy">
                    <div class="gallery-overlay">
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="../img/couture 5.jpg" alt="Réalisation couture 5" class="gallery-img" loading="lazy">
                    <div class="gallery-overlay">
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="../img/couture 6.jpg" alt="Réalisation couture 6" class="gallery-img" loading="lazy">
                    <div class="gallery-overlay">
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal pour l'agrandissement -->
        <div class="gallery-modal" id="imageModal">
            <span class="modal-close">&times;</span>
            <img class="modal-content" id="modalImage">
        </div>
    </section>
<section class="video-section">
    <h2 class="video-title section-title">Le cours en vidéo</h2>
    <div class="video-container">
        <div class="video-description">
            <p>Plongez dans l'ambiance de nos cours de couture et découvrez comment nous vous accompagnons dans la réalisation de vos projets.</p>
        </div>
        <video controls poster="../img/poster couture.png" class="main-video">
            <source src="../video/couture.mov" type="video/mp4">
            Votre navigateur ne supporte pas la lecture de vidéos.
        </video>

    </div>
</section>
    <!-- Section détails des cours -->
    <section class="couture-details">
        <h2 class="details-title section-title">Ce que les cours incluent</h2>
        <div class="details-grid">
            <div class="detail-card">
                <i class="fa-solid fa-scissors"></i>
                <h3>Matériel Fourni</h3>
                <p>Tout le matériel nécessaire est inclus : tissus, fils, accessoires et utilisation des machines à coudre professionnelles.</p>
            </div>
            <div class="detail-card">
                <i class="fa-solid fa-graduation-cap"></i>
                <h3>Apprentissage Progressif</h3>
                <p>Des exercices adaptés à votre niveau pour une progression constante et motivante.</p>
            </div>
            <div class="detail-card">
                <i class="fa-solid fa-book"></i>
                <h3>Projets Personnalisés</h3>
                <p>Réalisez des projets qui vous ressemblent, avec un accompagnement personnalisé.</p>
            </div>
            <div class="detail-card">
                <i class="fa-solid fa-users"></i>
                <h3>Petits Groupes</h3>
                <p>Cours en petits groupes pour une attention personnalisée.</p>
            </div>
        </div>
    </section>

    <!-- Section programme -->
    <section class="couture-program">
        <h2 class="program-title section-title">Programme des Cours</h2>
        <div class="program-timeline">
            <div class="timeline-item">
                <div class="timeline-content">
                    <h3>Niveau Débutant</h3>
                    <ul>
                        <li>Découverte de la machine à coudre</li>
                        <li>Techniques de base</li>
                        <li>Premier projet simple</li>
                    </ul>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <h3>Niveau Intermédiaire</h3>
                    <ul>
                        <li>Techniques avancées</li>
                        <li>Création de vêtements simples</li>
                        <li>Travail des finitions</li>
                    </ul>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <h3>Niveau Avancé</h3>
                    <ul>
                        <li>Projets complexes</li>
                        <li>Techniques spéciales</li>
                        <li>Création personnalisée</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Section tarifs et réservation -->
    <section class="couture-pricing">
        <h2 class="pricing-title section-title">Tarifs et Réservation</h2>
        <div class="pricing-info">
            <div class="price-box">
                <h3>15€ / Heure</h3>
                <ul>
                    <li>Matériel inclus</li>
                    <li>Tissus fournis</li>
                    <li>Support pédagogique</li>
                    <li>Projet personnel</li>
                </ul>
                <a href="{{ route('contact') }}" class="booking-btn">Réserver un cours</a>
            </div>
        </div>
    </section>
</div>
<script>

    </script>
@endsection
