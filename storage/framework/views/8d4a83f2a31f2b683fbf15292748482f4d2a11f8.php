<div id="notifModal"
    class="fixed inset-0 z-50 hidden bg-gray-600 bg-opacity-75 flex items-center justify-center transition-opacity duration-300"
    aria-labelledby="modal-title" role="dialog" aria-modal="true">

    <div class="bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full">
        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <div class="sm:flex sm:items-start">

                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10 cursor-pointer"
                    onclick="closeNotifModal()">
                    <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>

                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                        Pemberitahuan
                    </h3>
                    <div class="mt-2">
                        <p id="modal-message" class="text-sm text-gray-500">

                    </div>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
            <?php if(session('error')): ?>
                <a href="/register" id="btnDaftar"
                    class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-black text-base font-medium text-white hover:bg-gray-800 focus:outline-none focus:ring-1 focus:ring-black sm:ml-3 sm:w-auto sm:text-sm">
                    Daftar
                </a>
            <?php endif; ?>
            <button type="button" onclick="closeNotifModal()"
                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-1 focus:ring-black sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                Tutup
            </button>

        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/include/partial/modal_notif.blade.php ENDPATH**/ ?>