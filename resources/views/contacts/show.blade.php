@extends('layouts.app')
@section('title',$contact->name)
@section('content')
<p><a href="/contacts">Retour aux contacts</a></p>
<h1>{{ $contact->name }}</h1>
<div class="split"><section><small>Coordonnées</small>
<h2>{{ $contact->company?:'Société non renseignée' }}</h2>
<p>{{ $contact->email }}</p><p>{{ $contact->phone?:'Téléphone non renseigné' }}</p>
<p>{{ $contact->group?->name??'Sans groupe' }}</p>
@if(!config('mercury.demo'))
<div class="line"><a href="{{ route('contacts.edit',$contact) }}">Modifier</a>
<form method="post" action="{{ route('contacts.favorite',$contact) }}">@csrf<button>{{ $contact->favorite?'Retirer des favoris':'Ajouter aux favoris' }}</button></form></div>
@endif</section>
<section><h2>Historique des échanges</h2>
@if(!config('mercury.demo'))
<form method="post" action="{{ route('notes.store',$contact) }}" class="grid">@csrf
<label>Type<select name="kind"><option>Note</option><option>Appel</option><option>Entretien</option><option>Message</option></select></label>
<label>Compte rendu<textarea required name="body" maxlength="3000"></textarea></label><button>Ajouter à l’historique</button>
</form>
@endif
@forelse($notes as $note)
<article><small>{{ $note->kind }} · {{ \Illuminate\Support\Carbon::parse($note->created_at)->format('d/m/Y') }}</small><p>{{ $note->body }}</p></article>
@empty<p>Aucun échange enregistré.</p>@endforelse
@include('paging',['items'=>$notes])
</section></div>
@endsection
