@extends('layout.app')

@section('title', 'Contact')

@section('content')
<section class="contact">
    <img class="design2" src="../img/design2.png" alt="">
    <h1 class="contact-ttl section-title">Contactez-moi</h1>

    <form class="contact-form" action="/contact" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Nom</label>
            <input class="form-control" type="text" id="name" name="name" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input class="form-control" type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="phone">Téléphone</label>
            <input class="form-control" type="tel" id="phone" name="phone">
        </div>

        <div class="form-group">
            <label for="subject">Sujet</label>
            <input class="form-control" type="text" id="subject" name="subject" required>
        </div>

        <div class="form-group">
            <label for="message">Message</label>
            <textarea class="form-control" id="message" name="message" required></textarea>
        </div>

        <div class="submit-btn-container">
            <button type="submit" class="submit-btn">Envoyer</button>
        </div>
    </form>
</section>
@endsection
