<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<data>
<?php $__currentLoopData = $registro; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <item>
        <id><?php echo e($item->id); ?></id>
        <nome><?php echo e($item->nome); ?></nome>
        <tempo_preparo_minutos><?php echo e($item->tempo_preparo_minutos); ?></tempo_preparo_minutos>
        <ingredientes><?php echo e($item->ingredientes); ?></ingredientes>
        <eh_vegetariana><?php echo e($item->eh_vegetariana ? 'vegerarino' : 'não vegerarino'); ?></eh_vegetariana>
        <custo_estimado><?php echo e($item->custo_estimado); ?></custo_estimado>
        <criado_em><?php echo e($item->created_at); ?></criado_em>
        <atualizado_em><?php echo e($item->updated_at); ?></atualizado_em>
    </item>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</data><?php /**PATH C:\Users\guinh\OneDrive\Área de Trabalho\comidas\resources\views/data-xml.blade.php ENDPATH**/ ?>