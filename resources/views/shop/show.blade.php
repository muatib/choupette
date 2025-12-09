@extends('layout.app')

@section('title', $product->name)

@section('content')
    <section class="product-details">
        <div class="product-details-container">
            <div class="product-image-container">
                <p class="zoom-hint">cliquer sur l'image pour agrandir</p>
                <img id="main-product-image" src="{{ asset($product->image_path) }}" alt="{{ $product->name }}"
                    class="product-main-image">

                <div class="model-selection-hint">
                    Choisissez votre modèle :
                </div>
                <div class="product-gallery">
                    <!-- Image principale comme première vignette -->
                    <div class="gallery-item">
                        <img src="{{ asset($product->image_path) }}" onclick="updateMainImage(this.src, 'principal', this)"
                            class="gallery-thumbnail active" alt="{{ $product->name }}">
                        <span class="model-name">Modèle 1</span>
                    </div>

                    <!-- Images supplémentaires -->
                    @foreach ($product->images as $image)
                        <div class="gallery-item">
                            <img src="{{ asset($image->image_path) }}"
                                onclick="updateMainImage(this.src, '{{ $image->model_name }}', this)"
                                class="gallery-thumbnail" alt="{{ $product->name }}">
                            <span class="model-name">
                                @php
                                    $modelName = strtolower(trim($image->model_name));
                                    if ($modelName === 'modele1') {
                                        echo 'Modèle 1';
                                    } elseif ($modelName) {
                                        echo 'Modèle ' . substr($modelName, -1);
                                    } else {
                                        echo 'Sans nom';
                                    }
                                @endphp
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="product-info">
                <h1 class="product-title">{{ $product->name }}</h1>

                <p class="product-price" id="product-price">
                    @if($product->isOnSale())
                        <span class="original-price" style="text-decoration: line-through; color: #999; margin-right: 10px;">
                            {{ number_format($product->original_price, 2, ',', ' ') }} €
                        </span>
                        <span class="sale-price">
                            {{ number_format($product->price, 2, ',', ' ') }} €
                        </span>
                        <span class="discount-badge" style="display: inline-block; background-color: #e63946; color: white; padding: 3px 8px; border-radius: 4px; font-size: 0.8em; margin-left: 10px;">
                            {{ $product->discount_text }}
                        </span>
                    @else
                        {{ number_format($product->price, 2, ',', ' ') }} €
                    @endif
                </p>

                <p class="stock-status in-stock" id="stock-status">
                    En stock
                </p>

                <div class="product-description">
                    {!! nl2br(e($product->description)) !!}
                </div>

                <div class="product-actions">
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="model_name" id="selected-model" value="principal">
                        <button type="submit" class="btn-cart">
                            Ajouter au panier
                        </button>
                    </form>
                    <a href="{{ route('shop.index') }}" class="btn-back">
                        Retour à la boutique
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection
