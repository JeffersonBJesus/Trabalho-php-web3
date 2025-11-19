{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<data>
@foreach($registro as $item)
    <item>
        <id>{{ $item->id }}</id>
        <nome>{{ $item->nome }}</nome>
        <tempo_preparo_minutos>{{ $item->tempo_preparo_minutos }}</tempo_preparo_minutos>
        <ingredientes>{{ $item->ingredientes }}</ingredientes>
        <eh_vegetariana>{{ $item->eh_vegetariana ? 'vegerarino' : 'não vegerarino' }}</eh_vegetariana>
        <custo_estimado>{{ $item->custo_estimado }}</custo_estimado>
        <criado_em>{{ $item->created_at }}</criado_em>
        <atualizado_em>{{ $item->updated_at }}</atualizado_em>
    </item>
@endforeach
</data>