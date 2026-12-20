@extends('layouts.app')
@section('title','Groupes')
@section('content')
<div class="line"><h1>Groupes</h1>@if(!config('mercury.demo'))<a href="/groups/create" class="btn">Nouveau groupe</a>@endif</div>
<section>
@forelse($groups as $item)
<article class="line"><a href="{{ route('contacts.index',['group_id'=>$item->id]) }}">{{ $item->name }} · {{ $item->contacts_count }}</a>
@if(!config('mercury.demo'))<a href="{{ route('groups.edit',$item) }}">Modifier</a>@endif</article>
@empty<p>Créez un groupe pour organiser vos contacts.</p>@endforelse
@include('paging',['items'=>$groups])
</section>
@endsection
