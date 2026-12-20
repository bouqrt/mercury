<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') · Mercury</title><link rel="stylesheet" href="/mercury.css"></head>
<body class="{{ auth()->check()?'workspace':'' }}">
<nav><a class="brand" href="/"><svg width="32" height="32" viewBox="0 0 32 32" aria-hidden="true"><path fill="#ff9765" d="M2 28V4h6l8 10 8-10h6v24h-7V15l-7 9-7-9v13Z"/></svg>Mercury</a>
@auth
<a href="/contacts" @if(request()->routeIs('contacts.*')) aria-current="page" @endif>Contacts</a>
<a href="/contacts?favorite=1">Favoris</a>
<a href="/groups" @if(request()->routeIs('groups.*')) aria-current="page" @endif>Groupes</a>
<a href="/profile">Mon compte</a>
<form action="/logout" method="post">@csrf<button>Déconnexion</button></form>
@else
@if(!config('mercury.demo'))<a href="/login">Connexion</a><a href="/register">Inscription</a>@endif
@endauth
</nav>
<main>
@if(config('mercury.demo') && auth()->check())<small>Démo · Contacts fictifs en lecture seule</small>@endif
@if(session('success')||session('status'))<p role="status">{{ session('success')??'Demande enregistrée.' }}</p>@endif
@if($errors->any()||$errors->userDeletion->any()||$errors->updatePassword->any())<p role="alert">{{ $errors->first()?:'Vérifiez votre mot de passe.' }}</p>@endif
@yield('content')
</main></body></html>
