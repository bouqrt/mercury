@extends('layouts.app')
@section('title','Contacts')
@section('content')
<div class="line"><h1>Contacts</h1>
@if(!config('mercury.demo'))<a class="btn" href="/contacts/create">+ Nouveau contact</a>@endif
</div>
<div class="stats"><div><small>Répertoire</small><strong>{{ $total }}</strong></div><div><small>Favoris</small><strong>{{ $favorites }}</strong></div><div><small>Groupes</small><strong>{{ $groups->count() }}</strong></div></div>
<section>
<form class="filters">
<label>Recherche<input name="search" type="search" placeholder="Nom, société, téléphone…" value="{{ request('search') }}"></label>
<label>Groupe<select name="group_id"><option value="">Tous</option>
@foreach($groups as $group)<option value="{{ $group->id }}" @selected(request('group_id')==$group->id)>{{ $group->name }}</option>@endforeach
</select></label>
<label>Tri<select name="sort">
@foreach(['recent'=>'Ajout récent','name'=>'Nom','company'=>'Société'] as $sort=>$label)<option value="{{ $sort }}" @selected(request('sort')===$sort)>{{ $label }}</option>@endforeach
</select></label>
@if(request()->boolean('favorite'))<input type="hidden" name="favorite" value="1">@endif
<button>Rechercher</button><a href="/contacts">Effacer</a>
</form>
<div class="tablehead"><span>Nom</span><span>Adresse e-mail</span><span>Société</span><span>Groupe</span></div>
@forelse($contacts as $contact)
<article class="contact"><a href="{{ route('contacts.show',$contact) }}">@if($contact->favorite)<span aria-label="Favori">★</span> @endif{{ $contact->name }}</a>
<span>{{ $contact->email }}</span><span>{{ $contact->company?:'—' }}</span><span><b class="chip">{{ $contact->group?->name??'Sans groupe' }}</b></span></article>
@empty<p>Aucun contact à afficher. <a href="/contacts">Voir le répertoire</a></p>@endforelse
@include('paging',['items'=>$contacts])
</section>
<section><details><summary>Importer ou exporter des contacts</summary>
<p>Fichier CSV au format name;email;phone;company;group. Les notes restent privées.</p><a href="/export">Exporter au format CSV</a>
@if(!config('mercury.demo'))
<form class="filters" method="post" action="/import" enctype="multipart/form-data">@csrf<label>Fichier CSV · 500 lignes maximum<input type="file" accept=".csv" required name="file"></label><button>Importer</button></form>
@endif
</details></section>
@endsection
