@extends('layout.app')

@section('title', 'Boutique')

@section('content')
    <section class="shop">

        <div class="shop-header">
            <h1 class="shop-title section-title">Notre Boutique</h1>
        </div>

        <!-- Nouvelles grandes catégories en haut avec menus déroulants -->
        <div class="main-categories">
            <!-- Articles Faits Main -->
            <div class="main-category-block" id="faits-main-block">
                <h2 class="main-category-title">
                    <a href="{{ route('shop.index', ['section' => 'faits-main']) }}" class="category-title-link">
                        Articles maison Faits Main
                    </a>
                    <span class="toggle-icon">▼</span>
                </h2>
                <div class="categories-dropdown" id="faits-main-dropdown">
                    <ul class="categories-list">
                        <li>
                            <a href="{{ route('shop.index', ['section' => 'faits-main']) }}"
                                class="category-link {{ (!request('section') || request('section') == 'faits-main') && !request('category') && !request('promo') ? 'active' : '' }}">
                                Tous les articles faits main
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('shop.index', ['section' => 'faits-main', 'promo' => 'true']) }}"
                                class="category-link promo-link {{ request('section') == 'faits-main' && request('promo') == 'true' ? 'active' : '' }}">
                                🔥 Articles en promotion 🔥
                            </a>
                        </li>
                        @foreach ($categories->where('type', 'fait-main') as $category)
                            <li>
                                <a href="{{ route('shop.index', ['category' => $category->slug, 'section' => 'faits-main']) }}"
                                    class="category-link {{ request('category') == $category->slug && request('section') != 'accessoires' ? 'active' : '' }}">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Accessoires -->
            <div class="main-category-block" id="accessoires-block">
                <h2 class="main-category-title">
                    <a href="{{ route('shop.index', ['section' => 'accessoires']) }}" class="category-title-link">
                        Accessoires & Bijoux non maison
                    </a>
                    <span class="toggle-icon">▼</span>
                </h2>
                <div class="categories-dropdown" id="accessoires-dropdown">
                    <ul class="categories-list">
                        <li>
                            <a href="{{ route('shop.index', ['section' => 'accessoires']) }}"
                                class="category-link {{ request('section') == 'accessoires' && !request('accessory_category') && !request('promo') ? 'active' : '' }}">
                                Tous les accessoires
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('shop.index', ['section' => 'accessoires', 'promo' => 'true']) }}"
                                class="category-link promo-link {{ request('section') == 'accessoires' && request('promo') == 'true' ? 'active' : '' }}">
                                🔥 Accessoires en promotion 🔥
                            </a>
                        </li>
                        @foreach ($accessoryCategories as $category)
                            <li>
                                <a href="{{ route('shop.index', ['category' => $category->slug, 'section' => 'accessoires']) }}"
                                    class="category-link {{ request('category') == $category->slug && request('section') == 'accessoires' ? 'active' : '' }}">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="shop-container">
            <!-- Grille des produits -->
            <div class="products-container">
                <div class="products-grid">
                    @forelse($products as $product)
                    <div class="product-card">
                        <a href="{{ route('shop.show', ['slug' => $product->slug]) }}">
                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" class="product-image">
                        </a>
                        <div class="product-content">
                            <h2 class="product-title">{{ $product->name }}</h2>
                            <p class="product-description">{{ $product->short_description }}</p>
                            <p class="product-price">
                                @if($product->isOnSale())
                                    <span class="original-price" style="text-decoration: line-through; color: #999; font-size: 0.9em;">
                                        {{ number_format($product->original_price, 2, ',', ' ') }} €
                                    </span>
                                    <span class="sale-price">
                                        {{ number_format($product->price, 2, ',', ' ') }} €
                                    </span>
                                    <span class="discount-badge" style="display: inline-block; background-color: #e63946; color: white; padding: 2px 6px; border-radius: 4px; font-size: 0.7em; margin-left: 5px;">
                                        {{ $product->discount_text }}
                                    </span>
                                @else
                                    {{ number_format($product->price, 2, ',', ' ') }} €
                                @endif
                            </p>
                            @if ($product->images()->where('model_name', '!=', 'principal')->exists())
                                <p class="models-available">Plusieurs modèles disponibles</p>
                            @endif
                            <p class="stock-status {{ $product->stock === 0 ? 'out-of-stock' : 'in-stock' }}">
                                {{ $product->stock_status }}
                            </p>

                            <div class="product-buttons">
                                <a href="{{ route('shop.show', ['slug' => $product->slug]) }}" class="btn-details">En
                                    savoir plus</a>
                                    @if ($product->isInStock())
                                    <form action="{{ route('cart.add') }}" method="POST" class="inline-form">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="model_name" value="principal">
                                        <button type="submit" class="btn-cart">Ajouter au panier</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                    @empty
                        <p class="no-products">Aucun produit trouvé dans cette catégorie.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

@endsection
