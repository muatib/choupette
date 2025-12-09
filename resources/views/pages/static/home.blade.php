@extends('layout.app')

@section('title', 'Accueil')

@section('content')

@section('content')
    @php
        $hasPromotions = App\Models\Product::where('is_on_sale', 1)
            ->where('active', 1)
            ->where('stock', '>', 0)
            ->exists();
    @endphp

    @if($hasPromotions)
    <div class="promo-cta-container">
        <a href="{{ route('shop.index', ['promo' => 'true']) }}" class="promo-cta">
            🔥 PROMOTIONS EN COURS ! Découvrez nos offres spéciales 🔥
        </a>
    </div>
    @endif
    <section class="intro">

        <nav class="section-nav">
            <ul class="section-nav-list">
                <li class="section-nav-item active">
                    <a href="#intro-section" class="section-nav-link" data-section="intro-section">
                        <span class="section-nav-dot"></span>
                        <span class="section-nav-label">Accueil</span>
                    </a>
                </li>
                <li class="section-nav-item">
                    <a href="#why-section" class="section-nav-link" data-section="why-section">
                        <span class="section-nav-dot"></span>
                        <span class="section-nav-label">A propos de Choupette</span>
                    </a>
                </li>
                <li class="section-nav-item">
                    <a href="#workshop-section" class="section-nav-link" data-section="workshop-section">
                        <span class="section-nav-dot"></span>
                        <span class="section-nav-label">L'atelier</span>
                    </a>
                </li>

                <li class="section-nav-item">
                    <a href="#map-section" class="section-nav-link" data-section="map-section">
                        <span class="section-nav-dot"></span>
                        <span class="section-nav-label">Ou me trouver</span>
                    </a>
                </li>
                <li class="section-nav-item">
                    <a href="#news-section" class="section-nav-link" data-section="news-section">
                        <span class="section-nav-dot"></span>
                        <span class="section-nav-label">Actualités</span>
                    </a>
                </li>

            </ul>
        </nav>


        <img class="design2" src="../img/design2.png" alt="">
        <img class="intro-logo" src="../img/choupette.png" alt="">
        <h1 class="intro-ttl section-title">Bienvenue dans mon atelier de couture</h1>
        <div class="news-button-container">
            <a href="#news-section" class="news-button pulse-btn">
                Voir les actualités
                <i class="fa fa-chevron-down"></i>
            </a>
        </div>
        <p class="intro-txt"> Je vous invite à redécouvrir la beauté du <span class="intro-span">fait main</span> , dans une
            démarche respectueuse de
            <span class="intro-span">l’environnement.</span> <br>
            Chaque pièce que je créé est le fruit d'un <span class="intro-span">travail minutieux</span> , alliant
            savoir-faire traditionnel et <span class="intro-span">respect
                de la nature. <br></span> Privilégiant des matériaux <span class="intro-span">durables et éthiques</span> ,
            pour offrir à vos créations une
            touche unique tout en <span class="intro-span">minimisant notre empreinte écologique.</span> <br> Ensemble, nous
            réinventons la mode de manière
            <span class="intro-span">responsable</span> , avec des techniques de couture qui célèbrent la <span
                class="intro-span">qualité et l'authenticité</span> , loin de la consommation
            de masse. <br> Soyez les <span class="intro-span">créateurs de vos propres pièces</span> , et rejoignez-moi dans
            ce mouvement <span class="intro-span">créatif</span> et
            <span class="intro-span">respectueux</span>
            de <span class="intro-span">notre planète !</span>
        </p>
        <section class="about">
            <img class="design2" src="../img/design2.png" alt="">


            <h1 class="about-ttl section-title">À propos de Choupette Créations</h1>




            <section class="about">

                <div class="about-container">
                    <div class="about-left">
                        <div class="about-content">
                            <p class="about-txt"><span class="about-span">Passionnée de couture</span> depuis mon plus jeune âge (il y a fort fort longtemps 🙂 ), j'ai décidé de me reconvertir après une carrière de promoteur dans la grande distribution. Grâce à ma formation de 3 ans dans les domaines de la <span class="about-span">couture et du pressing.</span></p>

                            <p class="about-txt">je suis apte à <span class="about-span">réaliser de nombreux projets.</span> Très réactive, je fournis un travail <span class="about-span">soigné et de qualité,</span> je suis également à l'écoute de vos besoins.</p>

                            <p class="about-txt">Je couds aussi bien à la <span class="about-span">main</span> qu'à la <span class="about-span">machine</span> et je dispose d'une<span class="about-span"> surjeteuse</span> et d'une <span class="about-span">brodeuse</span> pour satisfaire vos demandes.
                            <br> <span class="about-name">Carole – Choupette Créations</span>
                            </p>
                        </div>
                    </div>

                    <div class="about-right">
                        <div class="about-video-wrapper">

                            <video class="about-video" controls>
                                <source src="../video/presentation.mp4" type="video/mp4">
                                Votre navigateur ne supporte pas la lecture vidéo.
                            </video>
                        </div>
                    </div>
                </div>
            </section>

        <section class="patchwork-section">
            <h2 class="section-title">L'atelier</h2>
            <div class="patchwork">
                <div class="image-container">
                    <img src="../img/machine1.jpg" alt="Image 1" class="image">
                    <div class="image-caption">Brodeuse</div>
                </div>
                <div class="image-container">
                    <img src="../img/machine2.jpg" alt="Image 2" class="image">
                    <div class="image-caption">Machine 2</div>
                </div>
                <div class="image-container">
                    <img src="../img/machine3.jpg" alt="Image 3" class="image">
                    <div class="image-caption">Machine 3</div>
                </div>
                <div class="image-container">
                    <img src="../img/machine4.jpg" alt="Image 4" class="image">
                    <div class="image-caption">Machine 4</div>
                </div>
                <div class="image-container">
                    <img src="../img/machine5.jpg" alt="Image 5" class="image">
                    <div class="image-caption">Machine 5</div>
                </div>
            </div>
        </section>





        <h2 class="intro-ttl second-ttl section-title">Pourquoi faire appel à Choupette Creations ?</h2>

        <p class="intro-txt ">
            Adoptez une <span class="intro-span">démarche écologique </span>en réutilisant vos
            vêtements customisés ou en adoptant les lingettes lavables. <br> Prenez soin de l'artisanat <span
                class="intro-span">made in France !</span> Vous aurez le plaisir d'un contact privilégié avec la créatrice.
            <br> Faites-moi confiance pour utiliser les <span class="intro-span">meilleurs matériaux</span>
            pour vous comme les tissus certifiés oeko-tex.
        </p>

        <div class="price-btn-container">
            <a href="{{ route('contact') }}" class="price-btn">Me contacter</a>
        </div>

        <img class="design6" src="../img/design6.png" alt="">

        <div class="map-container">
            <h2 class="section-title">Ou nous trouver</h2>
            <div class="map-txt">
                <p> 320 Boulevard du Val <br> étage 01 <br> 14200 Hérouville St Clair</p>
                <p>06.49.65.62.31</p>
                <p>creations.choupette@gmail.com</p>
            </div>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2606.7788722042937!2d-0.33260582322820986!3d49.204754276269!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8c0cb8e3e1751b9f%3A0x84665c5d6d2b50b0!2sChoupette%20Cr%C3%A9ations!5e0!3m2!1sfr!2sfr!4v1737569930905!5m2!1sfr!2sfr"
                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>
<!-- HTML à ajouter après la div map-container dans paste.txt -->
<div class="news-carousel-section">
    <h2 class="section-title">Actualités</h2>

    <div class="news-carousel">
        <div class="carousel-container">
            <div class="carousel-slides">
                @php
                $newsItems = \App\Models\News::where('active', 1)->latest()->get();
                @endphp

                @foreach($newsItems as $news)
                <div class="carousel-slide">
                    <div class="news-card">
                        <div class="news-image">
                            <img src="{{ asset($news->image_path) }}" alt="{{ $news->title }}">
                        </div>
                        <div class="news-content">
                            <h3 class="news-title">{{ $news->title }}</h3>
                            <p class="news-text">{{ $news->short_content }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Navigation du carrousel -->
            <button class="carousel-btn prev-btn">&lt;</button>
            <button class="carousel-btn next-btn">&gt;</button>

            <!-- Indicateurs -->
            <div class="carousel-indicators">
                @for($i = 0; $i < count($newsItems); $i++)
                    <span class="indicator {{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}"></span>
                @endfor
            </div>
        </div>
    </div>
</div>

<!-- Script JavaScript pour le carrousel -->
<script>

    </script>
@endsection
