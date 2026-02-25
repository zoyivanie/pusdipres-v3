<?php $__env->startSection('content'); ?>
<section id="main-section" class="main-section">
    <div class="flex items-center mb-8">
        <div class="border-l-4 border-[#FF2400] h-4 mr-2"></div>
        <h1 class="text-lg font-semibold uppercase">Jasa Presiden</h1>
    </div>

    
    <div class="mb-3 w-full px-10 flex justify-end">
        <div class="relative flex items-center border border-gray-400 rounded-full py-3 px-3 w-full lg:w-1/2">
            <input type="text" id="pencarian_jaspres" placeholder="Cari..." class="w-full text-sm focus:outline-none bg-transparent">
        </div>
    </div>

    
    <section id="data-container" class="space-y-8 p-10">
        
    </section>

    <div class="w-full mx-auto mt-4 flex justify-end py-4 sm:px-10 mb-[100px]">
        <div class="box-paging"></div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('custome-scripts'); ?>
<script>
    var keyword = '';

    function fetchData(url = "<?php echo e(route('publikasi.jaspres.data')); ?>") {
        $('#data-container').html('<div class="text-center">Sedang mengambil data...</div>');
        $.ajax({
            url: url,
            type: "GET",
            data: { keyword: keyword },
            success: function(res) {
                $('#data-container').html(res.view_list);
                $('.box-paging').html(res.pagination);
            }
        });
    }

    $(document).ready(function() {
        fetchData();
    });

    // Pagination
    $(document).on('click', '.ajax-pagination-link', function(e) {
        e.preventDefault();
        fetchData($(this).attr('href'));
    });

    // Search
    $('#pencarian_jaspres').on('keyup', function(e) {
        if (e.keyCode === 13) {
            keyword = $(this).val();
            fetchData();
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/publikasi/jasa_presiden.blade.php ENDPATH**/ ?>