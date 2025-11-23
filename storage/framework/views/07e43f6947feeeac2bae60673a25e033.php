<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<data>
<?php $__currentLoopData = $registros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <animal>
        <nome_comum><?php echo e($item->nome_comum); ?></nome_comum>
        <nome_cientifico><?php echo e($item->nome_cientifico); ?></nome_cientifico>
        <expectativa_vida><?php echo e($item->expectativa_vida); ?></expectativa_vida>
        <peso_medio><?php echo e($item->peso_medio); ?></peso_medio>
        <domestico><?php echo e($item->domestico == 0 ? "false" : "true"); ?></domestico>
    </animal>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</data>
<?php /**PATH D:\gabri\Documents\IFSP\5_semestre\SPOPWEB\projeto\exemploapp\resources\views/data-xml.blade.php ENDPATH**/ ?>