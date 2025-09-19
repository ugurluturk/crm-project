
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
                
            </div>
            <div class="content-body">
                <!-- Snow Editor start -->
                
                <!-- Snow Editor end -->


                <!-- Bubble Editor start -->
                
                <!-- Bubble Editor end -->

                <!-- full Editor start -->
                <section class="full-editor">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title"></h4>
                                </div>
                                <div class="card-content collapse show">
                                    <div class="card-body">
                                        
                                        <div class="row">
                                            <div class="col-9">
                                                <div id="full-wrapper">
                                                    <div id="full-container">
                                                    @if(session()->has('success'))
                                                    <div class="alert alert-success" role="alert">
                                                        {{session()->get('success')}}
                                                    </div>
                                                    @endif
                                                    <form action="/dashboard/sablonlar/update" method='post'  id="sablonlar">
                                                        @csrf
                                                        <input type="hidden" name="id" id="id" value="{{$id}}" />
                                                        <div class="form-group">
                                                             <label for="data-name">Şablon Adı</label>
                                                            <input type="text" class="form-control" name="title"  value="{{$data[0]->title}}" id="sablon">
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="w3review">Açıklama</label>
                                                            <textarea id="title"  value="" class="ckeditor form-control" name="sablon" >{{$data[0]->sablon}}</textarea>
                                                        </div>
                                                            <div class="add-data-footer d-flex ">
                                                                <div class="add-data-btn">
                                                                <button class="btn btn-primary" type="submit">Güncelle</button>
                                                                    </div>
                                                            
                                                        </div>
                                                        </div>
                                                    </form>
                                                    </div>
                                                </div>
                                           
                                            <div class="col-3">
                                                <div class="card">
                                                <div class="card-header">
                                                    </div>
                                                    <div class="card-content">
                                                        <div class="card-body">
                                                            <ul class=" list-unstyled">
                                                            <li>
                                                                      <a onclick="copy('{firma_unvan}')" id="{firma_unvan}">  <span class="font-small-3">{{'{firma_unvan}'}}</span></a>
                                                                </li>
                                                                <li>
                                                                     <a onclick="copy('{tel}')" id="{tel}">  <span class="font-small-3">{{'{tel}'}}</span></a>
                                                                </li>
                                                                <li>
                                                                    <a onclick="copy('{mail}')" id="{mail}">  <span class="font-small-3">{{'{mail}'}}</span></a>

                                                                </li>
                                                                <li>
                                                                     <a onclick="copy('{yetkili_adi}')" id="{yetkili_adi}">  <span class="font-small-3">{{'{yetkili_adi}'}}</span></a>

                                                                </li>
                                                                <li>
                                                                     <a onclick="copy('{toplam_tutar}')" id="{toplam_tutar}">  <span class="font-small-3">{{'{toplam_tutar}'}}</span></a>
                                                                </li>
                                                                <li>
                                                                     <a onclick="copy('{vergi_turu}')" id="{vergi_turu}">  <span class="font-small-3">{{'{vergi_turu}'}}</span></a>
                                                                </li>
                                                               
                                                            
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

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
function copy(val){
    var text = document.getElementById(val).innerText;
    var elem = document.createElement("textarea");
    document.body.appendChild(elem);
    elem.value = text;
    elem.select();
    document.execCommand("copy");
    document.body.removeChild(elem);
}
   
</script>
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