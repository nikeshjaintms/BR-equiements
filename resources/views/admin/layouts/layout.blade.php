<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>VERTIS Admin Control Center — B. R. Equipments Pvt. Ltd.</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="VERTIS Industrial Hydraulic Lift Management Dashboard" name="description" />
    
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('img/logo/vertis_logo.png') }}">

    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- FontAwesome 5 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Bootstrap Css -->
    <link href="{{ asset('admin_assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('admin_assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('admin_assets/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />

    <!-- Tinymce Css-->
    <link href="{{ URL::asset('admin_assets/tinymce/js/tinymce/skins/ui/oxide/skin.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('admin_assets/tinymce/js/tinymce/skins/ui/oxide/content.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('admin_assets/tinymce/js/tinymce/skins/content/default/content.min.css') }}" rel="stylesheet" type="text/css" />

    {{-- DataTables CSS --}}
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- Custom Admin Styles -->
    <link href="{{ asset('admin_assets/css/admin-custom.css') }}" rel="stylesheet" type="text/css" />
</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">
        @include('admin.layouts.top_header')
        @include('admin.layouts.sidebar')
        
        <div class="main-content">
            <div class="page-content" style="padding-top: 90px;">
                <div class="container-fluid px-4">
                    @yield('content')
                </div>
            </div>
            @include('admin.layouts.footer')
        </div>
    </div>
    <!-- END layout-wrapper -->

    @include('admin.layouts.footer_script')

    {{-- DataTables JS --}}
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            // Ensure sidebar is expanded by default on desktop
            if ($(window).width() >= 992) {
                $('body').removeClass('vertical-collpsed');
            }

            if ($('.custom-datatable').length) {
                $('.custom-datatable').DataTable({
                    pageLength: 10,
                    responsive: true,
                    language: {
                        search: "Search records:",
                        lengthMenu: "Show _MENU_ entries"
                    }
                });
            }
        });

        if (typeof tinymce !== 'undefined') {
            tinymce.init({
                selector: 'textarea#tinymce',
                height: 500,
                menubar: true,
                plugins: [
                    'advlist autolink lists link image charmap print preview anchor',
                    'searchreplace visualblocks code fullscreen',
                    'insertdatetime media table paste code help wordcount'
                ],
                toolbar: 'undo redo | formatselect | bold italic backcolor | \
                          alignleft aligncenter alignright alignjustify | \
                          bullist numlist outdent indent | removeformat | help'
            });
        }

        $(document).ready(function() {
            $('#category').on('change', function() {
                var categoryId = $('#category').val();
                if (categoryId) {
                    $.ajax({
                        url: '/admin/get-subcategories/' + categoryId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#sub_category').empty().append('<option value="">Select Client Subcategory</option>');
                            $.each(data, function(key, value) {
                                $('#sub_category').append('<option value="' + key + '">' + value + '</option>');
                            });
                        }
                    });
                } else {
                    $('#sub_category').empty().append('<option value="">Select Client Subcategory</option>');
                }
            });
        });
    </script>
</body>
</html>
