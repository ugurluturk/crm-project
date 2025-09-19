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
    <title>Vergi Kodu</title>
    <link rel="apple-touch-icon" href="/app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="/app-assets/images/ico/favicon.ico">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="/app-assets/vendors/css/vendors.min.css">
     <link rel="stylesheet" type="text/css" href="/app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="/app-assets/vendors/css/file-uploaders/dropzone.min.css">
    <link rel="stylesheet" type="text/css" href="/app-assets/vendors/css/tables/datatable/extensions/dataTables.checkboxes.css">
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
    <link rel="stylesheet" type="text/css" href="/app-assets/css/plugins/file-uploaders/dropzone.css">
    <link rel="stylesheet" type="text/css" href="/app-assets/css/pages/data-list-view.css">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="/assets/css/style.css">
    <!-- END: Custom CSS-->
</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">

    <!-- BEGIN: Header-->
    @include('/dashboard/theme/header')
    <!-- END: Header-->
    <!-- BEGIN: Sidebar-->
    @include('/dashboard/theme/sidebar')
    <!-- END: Sidebar-->
    <style>.data-list-view-header .table-responsive .dataTables_wrapper .dataTables_paginate ul.pagination, .data-thumb-view-header .table-responsive .dataTables_wrapper .dataTables_paginate ul.pagination {
    -webkit-box-pack: center;
    -webkit-justify-content: center;
    -ms-flex-pack: center;
    justify-content: center;
    display: none;
}</style>

    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-left mb-0">Kayıtlar Listeleme</h2>
                            <div class="breadcrumb-wrapper col-12">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="#">Kayıtlar</a>
                                    </li>
                                    <li class="breadcrumb-item active">Kayıtlar Listeleme
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="content-body">
                <!-- Data list view starts -->
                <section id="data-list-view" class="data-list-view-header">
                    
               

                    <!-- DataTable starts -->
                    <div class="table-responsive">
                                                @if(session()->has('success'))
                                                <div class="alert alert-success" role="alert">
                                                    {{session()->get('success')}}
                                                </div>
                                                @endif
                        <table class="table data-list-view">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Vergi Kodu</th>
                                    <th>Açıklama</th>
                                    <th>Eklenme Tarihi</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($data as $datas)
                                <tr>
                                <td></td>
                                <td> {{$datas->vergi_kodu}}</td>
                                <td>{{$datas->description}} </td>
                                <td>{{$datas->created_at}} </td>
                                <td class="btn-group">
                                  <a href="#" data-id="{{$datas->id}}" data-vergi_kodu="{{$datas->vergi_kodu}}"
                                data-description="{{$datas->description}}"
                                 class="editInfo btn btn-icon btn-outline-primary mr-1 mb-1 waves-effect waves-light" > 
                                    <span ><i class="feather icon-edit" ></i></span>
                                </a>
                                
                                <form method="POST" action="/dashboard/vergi_kodu/sil">
                                @csrf
                                <input type="hidden" name="id"  value="{{$datas->id}}" />

                                <button type="submit" class="btn btn-icon btn-outline-danger mr-1 mb-1 waves-effect waves-light">
                                    <span><i class="feather icon-trash"></i></span>
                                </button>
                                </form>
                                   
                                </td>
                                
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- DataTable ends -->

                    <!-- add new sidebar starts -->
                    <div class="add-new-data-sidebar">
                        <div class="overlay-bg"></div>
                        <div class="add-new-data">
                            <div class="div mt-2 px-2 d-flex new-data-title justify-content-between">
                                <div>
                                    <h4 class="text-uppercase">Kayıt Bilgileri</h4>
                                </div>
                                <div class="hide-data-sidebar">
                                    <i class="feather icon-x"></i>
                                </div>
                            </div>
                            <div class="data-items pb-3">
                                <div class="data-fields px-2 mt-3">
                                    <div class="row">
                                        <div class="col-sm-12 data-field-col data-list-upload">
                                            <form action="/dashboard/vergi_kodu" method='post'  id="vergikodu">
                                            @csrf
                                            <input type="hidden" name="id" id="id" value="" />
                                            <label for="data-name">Vergi Kodu</label>
                                            <input type="text" class="form-control" name="vergi_kodu" placeholder="Vergi Kodu'nu Giriniz." id="vergi_kodu" required>
                                            <label for="w3review">Açıklama</label>
                                            <textarea id="description" class="form-control" name="description" placeholder="Açıklama Giriniz." rows="4" cols="50" required></textarea>

                                            <div class="add-data-footer d-flex justify-content-around px-3 mt-2">
                                                <div class="add-data-btn">
                                                 <button class="btn btn-primary" type="submit">Ekle & Düzenle</button>
                                                    </div>
                                            <div class="cancel-data-btn">
                                                <button type="button" class="btn btn-outline-danger">İptal</button>
                                             </div>
                                             </div>
                                            </form>
                                        </div>
                                        
                                       
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    <!-- add new sidebar ends -->
                </section>
                <!-- Data list view end -->
            </div>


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
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="/app-assets/js/core/app-menu.js"></script>
    <script src="/app-assets/js/core/app.js"></script>
    <script src="/app-assets/js/scripts/components.js"></script>
    <!-- END: Theme JS-->

      <!-- BEGIN: Vendor JS-->
      <script src="/app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <script src="/app-assets/vendors/js/extensions/dropzone.min.js"></script>
    <script src="/app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="/app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
    <script src="/app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>
    <script src="/app-assets/vendors/js/tables/datatable/buttons.bootstrap.min.js"></script>
    <script src="/app-assets/vendors/js/tables/datatable/dataTables.select.min.js"></script>
    <script src="/app-assets/vendors/js/tables/datatable/datatables.checkboxes.min.js"></script>
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="/app-assets/js/core/app-menu.js"></script>
    <script src="/app-assets/js/core/app.js"></script>
    <script src="/app-assets/js/scripts/components.js"></script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
    <script src="/app-assets/js/scripts/ui/data-list-view.js"></script>
    <!-- END: Page JS-->
<script>
function empty(){
    $("#vergi_kodu").val("");
    $("#description").val("");
    $("#id").val("");
}

$('a.editInfo').click(function(){

    var id = $(this).attr("data-id");
    var vergi_kodu = $(this).attr("data-vergi_kodu");
    var description = $(this).attr("data-description");
    $(".overlay-bg").addClass("show");
    $(".add-new-data").addClass("show");
    $("#vergi_kodu").val(vergi_kodu);
    $("#description").val(description);
    $("#id").val(id);
}); 
</script>


</body>
<!-- END: Body-->

</html>