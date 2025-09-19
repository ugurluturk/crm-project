
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
     <meta name="description" content="Metin Keser">
    <meta name="keywords" content="Metin Keser">
    <meta name="author" content="Pal Teknoloji">
    <title>Şablonlar</title>
    <link rel="apple-touch-icon" href="/app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="/app-assets/images/ico/favicon.ico">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="/app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="/app-assets/vendors/css/editors/quill/katex.min.css">
    <link rel="stylesheet" type="text/css" href="/app-assets/vendors/css/editors/quill/monokai-sublime.min.css">
    <link rel="stylesheet" type="text/css" href="/app-assets/vendors/css/editors/quill/quill.snow.css">
    <link rel="stylesheet" type="text/css" href="/app-assets/vendors/css/editors/quill/quill.bubble.css">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="/app-assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="/app-assets/css/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="/app-assets/css/colors.css">
    <link rel="stylesheet" type="text/css" href="/app-assets/css/components.css">
    <link rel="stylesheet" type="text/css" href="/app-assets/css/themes/dark-layout.css">
    <link rel="stylesheet" type="text/css" href="/app-assets/css/themes/semi-dark-layout.css">

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="/app-assets/css/core/menu/menu-types/vertical-menu.css">
    <link rel="stylesheet" type="text/css" href="/app-assets/css/core/colors/palette-gradient.css">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="/assets/css/style.css">
    <!-- END: Custom CSS-->

</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">

    <!-- BEGIN: Header-->
    @include('dashboard/theme/header')
    <!-- END: Header-->


    <!-- BEGIN: Main Menu-->
    @include('dashboard/theme/sidebar')
    <!-- END: Main Menu-->

    <!-- BEGIN: Content-->
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-left mb-0">Şablonlar</h2>
                            <div class="breadcrumb-wrapper col-12">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="/dashboard">Ana Sayfa</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="#">Uzantılar</a>
                                    </li>
                                    <li class="breadcrumb-item active">Yeni Şablon
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group breadcrum-right">

                <a href="/dashboard/sablonlar/ekle"   <button type="button"  class="btn mb-1 btn-primary btn-lg btn-block waves-effect waves-light">Yeni Şablon Oluştur</button> </a>
                         
                    </div>
            </div>
            <div class="content-body" style="    background: white;">
                <!-- Snow Editor start -->
                <!-- full Editor end -->
                <div class="row match-height">
                  @foreach($sablonlar as $datas)
                        <div class="col-xl-4 col-md-12 col-sm-12">
                            <div class="" style="background: white;">
                                <div class="card-content">
                                    <div class="card-body">
                                        <h4 class="card-title">{{$datas->title}} </h4>
                                    </div>
                                  
                                </div>
                                <div class="card-footer text-muted"  style="background: white;">
                                <span class="float-left">
                                          <a href="/dashboard/sablonlar/show/{{$datas->id}}" <button type="button" class="btn btn-relief-success mr-1 mb-1 waves-effect waves-light">Göster</button>
                                            
                                        </a>
                                    </span>
                                    <span class="float-left" style="margin-left:20px">
                                          <a href="/dashboard/sablonlar/edit/{{$datas->id}}" <button type="button" class="btn btn-relief-info mr-1 mb-1 waves-effect waves-light">Düzenle</button>
                                            
                                        </a>
                                    </span>    
                                  
                                    <span class="float-right">
                                    <form method="POST" action="/dashboard/sablonlar/sil">
                                        @csrf
                                        <input type="hidden" name="id" id="id" value="{{$datas->id}}" />

                                        <button type="submit"  class="btn btn-danger" >
                                            <span><i class="feather icon-trash"></i></span>
                                        </button>
                                    </form>
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    </div>
                    <!-- DataTable ends -->

            </div>
        </div>
    </div>
    <!-- END: Content-->

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    <!-- BEGIN: Footer-->
    @include('/dashboard/theme/footer')
    <!-- END: Footer-->


    <!-- BEGIN: Vendor JS-->
    <script src="/app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <script src="/app-assets/vendors/js/editors/quill/katex.min.js"></script>
    <script src="/app-assets/vendors/js/editors/quill/highlight.min.js"></script>
    <script src="/app-assets/vendors/js/editors/quill/quill.min.js"></script>
    <script src="/app-assets/vendors/js/extensions/jquery.steps.min.js"></script>
    <script src="/app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script>
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="/app-assets/js/core/app-menu.js"></script>
    <script src="/app-assets/js/core/app.js"></script>
    <script src="/app-assets/js/scripts/components.js"></script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
    <script src="/app-assets/js/scripts/editors/editor-quill.js"></script>
    <!-- END: Page JS-->

</body>
<!-- END: Body-->
<script src="//cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $('.ckeditor').ckeditor();
    });
</script>
<script type="text/javascript">
    CKEDITOR.replace('wysiwyg-editor', {
        filebrowserUploadUrl: "{{route('ckeditor.image-upload', ['_token' => csrf_token() ])}}",
        filebrowserUploadMethod: 'form'
    });
</script>

<script>

$('a.editInfo').click(function(){

    var id = $(this).attr("data-id");
    var sablon = $(this).attr("data-sablon");
    var title = $(this).attr("data-title");
    
    $(".overlay-bg").addClass("show");
    $(".add-new-data").addClass("show");
    $("#title").val(title);
    $("#sablon").val(sablon);
    $("#id").val(id);
}); 
</script>

</html>