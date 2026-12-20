@extends('layouts.app')
@section('title',$contact->exists?'Modifier le contact':'Nouveau contact')
@section('content')
<div class="narrow"><h1>@yield('title')</h1>
<section><form method="post" class="grid" action="{{ $contact->exists?route('contacts.update',$contact):route('contacts.store') }}">@csrf
@if($contact->exists) @method('PUT') @endif
@foreach(['name'=>'Nom complet','email'=>'Adresse e-mail','phone'=>'Téléphone','company'=>'Société'] as $key=>$label)
<label>{{ $label }}<input type="{{ $key==='email'?'email':'text' }}" name="{{ $key }}" value="{{ old($key,$contact->$key) }}" @required(in_array($key,['name','email']))>@error($key)<span>{{ $message }}</span>@enderror</label>
@endforeach
<label>Groupe<select name="group_id"><option value="">Sans groupe</option>
@foreach($groups as $item)<option value="{{ $item->id }}" @selected(old('group_id',$contact->group_id)==$item->id)>{{ $item->name }}</option>@endforeach
</select></label><button>Enregistrer</button></form></section>
@if($contact->exists)
<form method="post" action="{{ route('contacts.destroy',$contact) }}" onsubmit="return confirm('Supprimer cette fiche et ses notes ?')">@csrf @method('DELETE')<button>Supprimer</button></form>
@endif</div>
@endsection
