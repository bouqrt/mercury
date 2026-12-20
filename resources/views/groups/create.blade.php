@extends('layouts.app')
@section('title',$group->exists?'Modifier le groupe':'Nouveau groupe')
@section('content')
<div class="narrow"><h1>@yield('title')</h1><section><form class="grid" method="post" action="{{ $group->exists?route('groups.update',$group):route('groups.store') }}">@csrf
@if($group->exists) @method('PUT') @endif
<label>Nom<input required name="name" value="{{ old('name',$group->name) }}"></label><button>Enregistrer</button></form></section>
@if($group->exists)
<form method="post" action="{{ route('groups.destroy',$group) }}" onsubmit="return confirm('Supprimer le groupe en conservant les contacts ?')">@csrf @method('DELETE')<button>Supprimer</button></form>
@endif</div>
@endsection
