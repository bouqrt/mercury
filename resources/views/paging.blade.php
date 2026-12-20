<div class="line">
@if($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}">Précédente</a>@endif
<p>Page {{ $items->currentPage() }} sur {{ $items->lastPage() }}</p>
@if($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}">Suivante</a>@endif
</div>
