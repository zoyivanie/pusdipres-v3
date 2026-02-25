<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        document.getElementsByTagName("html")[0].className += " js";
    </script>
    <link rel="stylesheet" href="<?php echo e(asset('timeline')); ?>/assets/css/style.css">
</head>

<body>
    <section class="cd-h-timeline js-cd-h-timeline margin-bottom-md">
        <div class="cd-h-timeline__container container" style="width: 100%">
            <div class="cd-h-timeline__dates">
                <div class="cd-h-timeline__line">
                    <ol>
                        <?php $__currentLoopData = $timeline; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($key == 0): ?>
                                <li><a href="#0" data-date="<?php echo e(date('d/m/Y', strtotime($item->tanggal))); ?>"
                                        class="cd-h-timeline__date cd-h-timeline__date--selected">

                                        <?php if($item->format_tampilan == 'HH_BB_TTTT'): ?>
                                            <?php echo e(dateIndo($item->tanggal)); ?>

                                        <?php elseif($item->format_tampilan == 'BB_TTTT'): ?>
                                            <?php echo e(monthYearIndo($item->tanggal)); ?>

                                        <?php else: ?>
                                            <?php echo e(yearIndo($item->tanggal)); ?>

                                        <?php endif; ?>

                                    </a>
                                </li>
                            <?php else: ?>
                                <li><a href="#0" data-date="<?php echo e(date('d/m/Y', strtotime($item->tanggal))); ?>"
                                        class="cd-h-timeline__date">
                                        <?php if($item->format_tampilan == 'HH_BB_TTTT'): ?>
                                            <?php echo e(dateIndo($item->tanggal)); ?>

                                        <?php elseif($item->format_tampilan == 'BB_TTTT'): ?>
                                            <?php echo e(monthYearIndo($item->tanggal)); ?>

                                        <?php else: ?>
                                            <?php echo e(yearIndo($item->tanggal)); ?>

                                        <?php endif; ?>
                                    </a></li>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                    </ol>

                    <span class="cd-h-timeline__filling-line" aria-hidden="true"></span>
                </div> <!-- .cd-h-timeline__line -->
            </div> <!-- .cd-h-timeline__dates -->

            <ul>
                <li><a href="#0"
                        class="text-replace cd-h-timeline__navigation cd-h-timeline__navigation--prev cd-h-timeline__navigation--inactive">Prev</a>
                </li>
                <li><a href="#0"
                        class="text-replace cd-h-timeline__navigation cd-h-timeline__navigation--next">Next</a></li>
            </ul>
        </div> <!-- .cd-h-timeline__container -->

        <div class="cd-h-timeline__events">
            <ol>
                <?php $__currentLoopData = $timeline; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($key == 0): ?>
                        <li class="cd-h-timeline__event cd-h-timeline__event--selected text-component">
                            <div class="cd-h-timeline__event-content container">
                                <h2 class="cd-h-timeline__event-title"><?php echo e($item->judul); ?></h2>
                                <em class="cd-h-timeline__event-date">
                                    <?php if($item->format_tampilan == 'HH_BB_TTTT'): ?>
                                        <?php echo e(dateIndo($item->tanggal)); ?>

                                    <?php elseif($item->format_tampilan == 'BB_TTTT'): ?>
                                        <?php echo e(monthYearIndo($item->tanggal)); ?>

                                    <?php else: ?>
                                        <?php echo e(yearIndo($item->tanggal)); ?>

                                    <?php endif; ?>
                                </em>
                                <p class="cd-h-timeline__event-description color-contrast-medium">
                                    <?php echo $item->content; ?>

                                </p>
                            </div>
                        </li>
                    <?php else: ?>
                        <li class="cd-h-timeline__event text-component">
                            <div class="cd-h-timeline__event-content container">
                                <h2 class="cd-h-timeline__event-title"><?php echo e($item->judul); ?></h2>
                                <em class="cd-h-timeline__event-date">
                                    <?php if($item->format_tampilan == 'HH_BB_TTTT'): ?>
                                        <?php echo e(dateIndo($item->tanggal)); ?>

                                    <?php elseif($item->format_tampilan == 'BB_TTTT'): ?>
                                        <?php echo e(monthYearIndo($item->tanggal)); ?>

                                    <?php else: ?>
                                        <?php echo e(yearIndo($item->tanggal)); ?>

                                    <?php endif; ?>
                                </em>
                                <p class="cd-h-timeline__event-description color-contrast-medium">
                                    <?php echo $item->content; ?>

                                </p>
                            </div>
                        </li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </ol>
        </div> <!-- .cd-h-timeline__events -->
    </section>
    <script src="<?php echo e(asset('timeline')); ?>/assets/js/util.js"></script> <!-- util functions included in the CodyHouse framework -->
    <script src="<?php echo e(asset('timeline')); ?>/assets/js/swipe-content.js"></script> <!-- A Vanilla JavaScript plugin to detect touch interactions -->
    <script src="<?php echo e(asset('timeline')); ?>/assets/js/main.js"></script>
</body>

</html>
<?php /**PATH /var/www/resources/views/fe/page_timeline.blade.php ENDPATH**/ ?>