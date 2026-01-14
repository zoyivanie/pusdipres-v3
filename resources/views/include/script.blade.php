<!-- BEGIN: Vendor JS-->
<script src="{{ asset('assets') }}/app-assets/vendors/js/vendors.min.js"></script>
<!-- BEGIN Vendor JS-->

<!-- BEGIN: Page Vendor JS-->
{{-- <script src="{{ asset('assets') }}/app-assets/vendors/js/charts/apexcharts.min.js"></script> --}}
<script src="{{ asset('assets') }}/app-assets/vendors/js/extensions/toastr.min.js"></script>
<!-- END: Page Vendor JS-->



<!-- BEGIN: Page JS-->
{{-- <script src="{{ asset('assets') }}/app-assets/js/scripts/pages/dashboard-ecommerce.js"></script> --}}
<!-- END: Page JS-->
{{-- 
<script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/dataTables.bootstrap5.min.js"></script>
<script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/dataTables.responsive.min.js"></script>
<script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/responsive.bootstrap5.js"></script>
<script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/buttons.bootstrap5.min.js"></script>
<script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/datatables.checkboxes.min.js"></script>
<script src="{{ asset('assets') }}/app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script> --}}


<script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/jquery.dataTables.min.js"></script>
<script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/dataTables.bootstrap5.min.js"></script>
<script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/dataTables.responsive.min.js"></script>
<script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/responsive.bootstrap5.js"></script>
{{-- <script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/buttons.bootstrap5.min.js"></script> --}}
<script src="{{ asset('assets') }}/app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/additional-methods.min.js"></script>
<script src="{{ asset('assets') }}/app-assets/vendors/js/pickers/flatpickr/flatpickr.min.js"></script>
<script src="{{ asset('assets') }}/app-assets/vendors/js/extensions/sweetalert2.all.min.js"></script>
<script src="{{ asset('assets') }}/app-assets/vendors/js/extensions/toastr.min.js"></script>
<script src="{{ asset('assets') }}/app-assets/vendors/js/forms/select/select2.full.min.js"></script>



<!-- BEGIN: Theme JS-->
<script src="{{ asset('assets') }}/app-assets/js/core/app-menu.js"></script>
<script src="{{ asset('assets') }}/app-assets/js/core/app.js"></script>
<!-- END: Theme JS-->

{{-- <script src="{{ asset('assets') }}/app-assets/js/scripts/extensions/ext-component-blockui.js"></script> --}}


<script>
    function pageBlocking() {
        $.blockUI({
            message: '<div class="spinner-border text-white" role="status"></div>',
            css: {
                backgroundColor: 'transparent',
                border: '0'
            },
            overlayCSS: {
                opacity: 0.5
            }
        });
    }

    $(window).on('load', function() {
        if (feather) {
            feather.replace({
                width: 14,
                height: 14
            });
        }

        $('#tags').select2({
                tags: true,
                placeholder: "Input Tag",
                allowClear: true,
            

            });
    })
</script>
