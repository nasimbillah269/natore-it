<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @yield('title')
    <link href='{{asset("images/".App\General::site()->favicon)}}' rel='shortcut icon' type='image/x-icon' />
    <link href="{{asset('admin_asset/css/bootstrap.min.css')}}" rel="stylesheet">

    <link href="{{asset('admin_asset/css/bootstrap3-wysihtml5.min.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" type="text/css" />
    
    <link href="{{asset('admin_asset/font-awesome/css/font-awesome.css')}}" rel="stylesheet">
    <link href="{{asset('admin_asset/css/animate.css')}}" rel="stylesheet">
    <link href="{{asset('admin_asset/css/datatables.min.css')}}" rel="stylesheet">
    <link href="{{asset('admin_asset/css/custom.css')}}" rel="stylesheet">
    <link href="{{asset('admin_asset/css/bootstrap-chosen.css')}}" rel="stylesheet">
    <link href="{{asset('admin_asset/css/style.css')}}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{asset('admin_asset/css/admin-theme.css')}}?v={{ @filemtime(public_path('admin_asset/css/admin-theme.css')) }}" rel="stylesheet">
    @stack('css')
</head>

<body>
    <div id="wrapper">

        @include('layouts.adminlayouts.leftsidebar')
        <div id="page-wrapper" class="gray-bg">
        @include('layouts.adminlayouts.header')
        <div class="wrapper wrapper-content">
        @yield('contents')
        </div>
        @include('layouts.adminlayouts.footer')
        </div>

    </div>

    <!-- Mainly scripts -->
    <script src="{{asset('admin_asset/js/jquery-3.1.1.min.js')}}"></script>
    <script src="{{asset('admin_asset/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('admin_asset/js/jquery.metisMenu.js')}}"></script>
    <script src="{{asset('admin_asset/js/jquery.slimscroll.min.js')}}"></script>

    
    <!-- Custom and plugin javascript -->
    <script src="{{asset('admin_asset/js/inspinia.js')}}"></script>
    <script src="{{asset('admin_asset/js/pace.min.js')}}"></script>

    <!-- jQuery UI -->
    <script src="{{asset('admin_asset/js/jquery-ui.min.js')}}"></script>

    <!-- Sparkline -->
    <script src="{{asset('admin_asset/js/jquery.sparkline.min.js')}}"></script>

    <!-- Sparkline demo data  -->
    <script src="{{asset('admin_asset/js/sparkline-demo.js')}}"></script>

    <!-- Data Table Js  -->
    <script src="{{asset('admin_asset/js/datatables.min.js')}}"></script>
    <script src="{{asset('admin_asset/js/icheck.min.js')}}"></script>
    <script src="{{asset('admin_asset/js/chosen.jquery.js')}}"></script>
    
    <!-- Editor Js  -->
    <script src="{{asset('admin_asset/js/ckeditor.js')}}"></script>
    <script src="{{asset('admin_asset/js/bootstrap3-wysihtml5.all.min.js')}}"></script>

    <!-- Toastr js data  -->
    <script src="{{asset('admin_asset/js/toastr.min.js')}}"></script>
@stack('js')
    <script type="text/javascript">
       @if (Session::has('error'))
            toastr.error('{{Session::get('error')}}', 'Error Message', {"closeButton": true,"timeOut":5000});
       @endif
       @if (Session::has('success'))
            toastr.success('{{Session::get('success')}}', 'Success Message', {"closeButton": true,"timeOut":5000});
       @endif
     </script>

  <script>
  $(function () {
    // Replace the <textarea id="editor1"> with a CKEditor
    // instance, using default configuration.
    ClassicEditor
      .create(document.querySelector('#editor1'))
      .then(function (editor) {
        // The editor instance
      })

      .catch(function (error) {
        console.error(error)
      })

    // bootstrap WYSIHTML5 - text editor

    $('.textarea').wysihtml5({
      toolbar: { fa: true }
    })
  });

$(function () {
    // Replace the <textarea id="editor1"> with a CKEditor
    // instance, using default configuration.
    ClassicEditor
      .create(document.querySelector('#editor2'))
      .then(function (editor) {
        // The editor instance
      })

      .catch(function (error) {
        console.error(error)
      })

    // bootstrap WYSIHTML5 - text editor

    $('.textarea').wysihtml5({
      toolbar: { fa: true }
    })
  });

$(function () {
    // Replace the <textarea id="editor1"> with a CKEditor
    // instance, using default configuration.
    ClassicEditor
      .create(document.querySelector('#editor3'))
      .then(function (editor) {
        // The editor instance
      })

      .catch(function (error) {
        console.error(error)
      })

    // bootstrap WYSIHTML5 - text editor

    $('.textarea').wysihtml5({
      toolbar: { fa: true }
    })
  });

</script>

    <script>
        $(document).ready(function(){
            $('.dataTables-example').DataTable({
                pageLength: 25,
                responsive: true,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [
                    { extend: 'copy'},
                    {extend: 'csv'},
                    {extend: 'excel', title: 'ExampleFile'},
                    {extend: 'pdf', title: 'ExampleFile'},

                    {extend: 'print',
                     customize: function (win){
                            $(win.document.body).addClass('white-bg');
                            $(win.document.body).css('font-size', '10px');

                            $(win.document.body).find('table')
                                    .addClass('compact')
                                    .css('font-size', 'inherit');
                    }
                    }
                ]

            });

        });

    </script>
    <script>
            $(document).ready(function () {
                $('.i-checks').iCheck({
                    checkboxClass: 'icheckbox_square-green',
                    radioClass: 'iradio_square-green',
                });
                $('.chosen-select').chosen({width: "100%"});
            });
        </script>

</body>
</html>
