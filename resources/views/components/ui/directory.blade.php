@props(['page','columns','default'=>'name'])
<div class="directory" tabindex="0" role="region" aria-label="Resultados">
    <table>
        <thead><tr>
            @foreach($columns as $field=>$label)
                @php($current = request('sort',$default) === $field)
                @php($desc = $current && request('direction') === 'desc')
                @if(is_int($field))
                    <th scope="col">{{ $label }}</th>
                @else
                    <th scope="col" aria-sort="{{ $current ? ($desc ? 'descending':'ascending') : 'none' }}">
                        <a href="{{ request()->fullUrlWithQuery(['sort'=>$field,'direction'=>$desc?'asc':'desc','page'=>1]) }}">{{ $label }} <span aria-hidden="true">{{ $current ? ($desc?'↓':'↑') : '↕' }}</span></a>
                    </th>
                @endif
            @endforeach
        </tr></thead>
        <tbody>
            @if($page->isEmpty())<tr><td colspan="{{ count($columns) }}">Sin resultados para esta consulta.</td></tr>@endif
            {{ $slot }}
        </tbody>
    </table>
</div>
<nav aria-label="Paginación">
    <span>{{ number_format($page->total()) }} registros · Página {{ $page->currentPage() }} de {{ $page->lastPage() }}</span>
    @if($page->previousPageUrl())<a class="ui-button ui-button--secondary" href="{{ $page->previousPageUrl() }}">Anterior</a>@endif
    @if($page->nextPageUrl())<a class="ui-button ui-button--secondary" href="{{ $page->nextPageUrl() }}">Siguiente</a>@endif
</nav>
