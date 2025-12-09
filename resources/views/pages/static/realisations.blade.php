@extends('layout.app')

@section('title', 'Réalisations')

@section('content')
<section class="realisations">
    <div class="realisations-header">
        <h1 class="realisations-title">Nos Réalisations</h1>
    </div>

    <div class="realisations-container">
        <!-- Sidebar des catégories -->
        <aside class="categories-sidebar real-categories-sidebar">
            <div class="categories-wrapper real-categories-wrapper">
                <h2 class="categories-title">Catégories</h2>
                <ul class="categories-list">
                    <li><a href="#broderie" class="category-link">Broderie personnalisée</a></li>
                    <li><a href="#custom" class="category-link">Customisation de vêtements</a></li>
                    <li><a href="#lingettes" class="category-link">Lingettes et paniers</a></li>
                    <li><a href="#peluche" class="category-link">Vêtements pour peluche</a></li>
                    <li><a href="#naissance" class="category-link">Cadeaux de naissance</a></li>
                </ul>
            </div>
        </aside>

        <!-- Contenu principal -->
        <div class="realisations-content">
            <!-- Section Broderie -->
            <div id="broderie" class="realisation-section">
                <h2 class="section-title second-real-ttl">Broderie personnalisée</h2>
                <div class="realisations-grid">
                    @foreach($realisations->where('category', 'broderie')->where('active', true) as $realisation)
                        <div class="realisation-card">
                            <img src="{{ asset($realisation->image_path) }}" alt="{{ $realisation->title }}" class="realisation-image">
                            <div class="realisation-content">
                                <h2 class="realisation-title">{{ $realisation->title }}</h2>
                                <p class="realisation-description">{{ $realisation->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Section Customisation -->
            <div id="custom" class="realisation-section">
                <h2 class="section-title second-real-ttl">Customisation de vêtements</h2>
                <div class="realisations-grid">
                    @foreach($realisations->where('category', 'custom')->where('active', true) as $realisation)
                        <div class="realisation-card">
                            <img src="{{ asset($realisation->image_path) }}" alt="{{ $realisation->title }}" class="realisation-image">
                            <div class="realisation-content">
                                <h2 class="realisation-title">{{ $realisation->title }}</h2>
                                <p class="realisation-description">{{ $realisation->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Section Lingettes -->
            <div id="lingettes" class="realisation-section">
                <h2 class="section-title second-real-ttl">Lingettes et paniers</h2>
                <div class="realisations-grid">
                    @foreach($realisations->where('category', 'lingettes')->where('active', true) as $realisation)
                        <div class="realisation-card">
                            <img src="{{ asset($realisation->image_path) }}" alt="{{ $realisation->title }}" class="realisation-image">
                            <div class="realisation-content">
                                <h2 class="realisation-title">{{ $realisation->title }}</h2>
                                <p class="realisation-description">{{ $realisation->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Section Peluche -->
            <div id="peluche" class="realisation-section">
                <h2 class="section-title second-real-ttl">Vêtements pour peluche</h2>
                <div class="realisations-grid">
                    @foreach($realisations->where('category', 'peluche')->where('active', true) as $realisation)
                        <div class="realisation-card">
                            <img src="{{ asset($realisation->image_path) }}" alt="{{ $realisation->title }}" class="realisation-image">
                            <div class="realisation-content">
                                <h2 class="realisation-title">{{ $realisation->title }}</h2>
                                <p class="realisation-description">{{ $realisation->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Section Naissance -->
            <div id="naissance" class="realisation-section">
                <h2 class="section-title second-real-ttl">Cadeaux de naissance</h2>
                <div class="realisations-grid">
                    @foreach($realisations->where('category', 'naissance')->where('active', true) as $realisation)
                        <div class="realisation-card">
                            <img src="{{ asset($realisation->image_path) }}" alt="{{ $realisation->title }}" class="realisation-image">
                            <div class="realisation-content">
                                <h2 class="realisation-title">{{ $realisation->title }}</h2>
                                <p class="realisation-description">{{ $realisation->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour l'agrandissement des images -->
    <div id="imageModal" class="modal">
        <span class="modal-close">&times;</span>
        <img class="modal-content" id="modalImage">
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    const closeBtn = document.getElementsByClassName('modal-close')[0];

    document.querySelectorAll('.realisation-image').forEach(img => {
        img.addEventListener('click', function() {
            modal.style.display = "flex";
            modalImg.src = this.src;
            document.body.style.overflow = 'hidden';
        });
    });

    closeBtn.addEventListener('click', closeModal);

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });

    function closeModal() {
        modal.style.display = "none";
        document.body.style.overflow = 'auto';
    }
});
</script>
@endsection
