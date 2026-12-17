@extends('layouts.app')
@section('pageTitle','Actividad y auditoría')
@section('content')
<x-ui.management title="Actividad y auditoría" description="Eventos más recientes del sistema. Las fechas se muestran en UTC.">
    @can('users.view')<nav><a class="ui-button ui-button--secondary" href="{{ route('auth.admin') }}">Volver a seguridad</a></nav>@endcan
    <x-ui.directory :page="$page" :columns="['Fecha UTC','Evento','Responsable','Usuario relacionado','Canal','Resultado']">
        @foreach($page as $row)
            <tr><td>{{ substr($row->occurred_at,0,19) }}</td><td>{{ $row->event_type }}</td><td>{{ $names[$row->actor_id] ?? '—' }}</td><td>{{ $names[$row->subject_id] ?? '—' }}</td><td>{{ $row->client }}</td><td>{{ ['success'=>'Correcto','failure'=>'Fallido','blocked'=>'Bloqueado'][$row->result] ?? '—' }}</td></tr>
        @endforeach
    </x-ui.directory>
</x-ui.management>
@endsection
