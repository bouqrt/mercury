@extends('layouts.app')
@section('title','Relations clients')
@section('content')
<div class="hero"><div><small>Gestion de la relation client</small>
<h1>Reprenez le fil de chaque échange.</h1>
<p>Gardez les coordonnées, les notes et les conversations de chaque contact dans une seule fiche.</p>
@auth<a class="btn" href="/contacts">Ouvrir mes contacts</a>
@else
@if(config('mercury.demo'))<form action="/demo" method="post">@csrf<button>Découvrir la démo</button></form>
@else<a class="btn" href="/register">Créer mon espace</a>@endif
@endauth
</div>
<div class="sample"><small>Exemple de fiche</small><h2>Inès Fassi</h2><p>Atlas Conseil · Partenaire</p><article><b>Appel</b><p>Objectifs du trimestre et calendrier de lancement.</p></article><article><b>Message</b><p>Présentation envoyée et dates proposées.</p></article></div></div>
@endsection
