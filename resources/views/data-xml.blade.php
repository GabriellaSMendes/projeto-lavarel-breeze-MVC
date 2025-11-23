<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<data>
@foreach($registros as $item)
    <animal>
        <nome_comum>{{ $item->nome_comum }}</nome_comum>
        <nome_cientifico>{{ $item->nome_cientifico }}</nome_cientifico>
        <expectativa_vida>{{ $item->expectativa_vida }}</expectativa_vida>
        <peso_medio>{{ $item->peso_medio }}</peso_medio>
        <domestico>{{ $item->domestico == 0 ? "false" : "true"}}</domestico>
    </animal>
@endforeach
</data>
