<!DOCTYPE html>
<html lang="en">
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
    <title>Dosya Yükle</title>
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

    <style> 
        
    
    .data-list-view-header .table-responsive .top .action-btns .dt-buttons .btn, .data-thumb-view-header .table-responsive .top .action-btns .dt-buttons .btn {
        display:none
    }   
    button, input {
        border: 5px dashed #0087F7;
    border-radius: 5px;
    padding-right: 160px;
    padding-bottom: 120px;
    padding-left: 150px;
}   

    </style>
    <style>.data-list-view-header .table-responsive .dataTables_wrapper .dataTables_paginate ul.pagination, .data-thumb-view-header .table-responsive .dataTables_wrapper .dataTables_paginate ul.pagination {
    -webkit-box-pack: center;
    -webkit-justify-content: center;
    -ms-flex-pack: center;
    justify-content: center;
    display: none;
}   
</style>
    <style>.nav.nav-tabs {
    border: none;
    margin-bottom: 1rem;
    position: relative;
    border-radius: 0;
    margin-right: 50px;
}</style>

    <style>table.data-list-view.dataTable, table.data-thumb-view.dataTable {
    border-spacing: 0px;
    padding: 0px;
}
</style>
<style>body {
    margin: 0;
    font-family: 'Montserrat', Helvetica, Arial, serif;
    font-size: 11px;
    font-weight: 400;
    line-height: 1.45;
    color: #626262;
    text-align: left;
    background-color: #F8F8F8;
}
</style>
<style>table.data-list-view.dataTable tbody td, table.data-thumb-view.dataTable tbody td {
    padding: 0px;
    border: none;
    vertical-align: middle;
}</style>
    
    <!-- END: Custom CSS-->
</head>
<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">

    <!-- BEGIN: Header-->
    @include('/dashboard/theme/header')
    <!-- END: Header-->
    <!-- BEGIN: Sidebar-->
    @include('/dashboard/theme/sidebar')
    <!-- END: Sidebar-->

    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            
            
            <div class="content-body">
                <!-- Data list view starts -->
                <section id="data-list-view" class="data-list-view-header">
                <div class="container">
                    @if(session()->has('success'))
                        <div class="alert alert-success" role="alert">
                            {{session()->get('success')}}
                        </div>
                    @endif
                    @if(session()->has('error'))
                        <div class="alert alert-danger" role="alert">
                                    {{session()->get('error')}}
                        </div>
                    @endif

                    <div class="jumbotron">
                    <form method="post" action="{{url('/dashboard/uploadPdf')}}" enctype="multipart/form-data" required>
                        @csrf
                        <div class="row">
                            <div class="col-9">
                                <input type="file" name="file[]"  multiple style="    width: 100%;"/>
                            </div>
                            <div class="col-3">
                                <button style="height: 150px; width:100px;" type="submit" class="btn btn-success " required> YÜKLE</button>

                            </div>
                        </div>
                      
                    </form>
                    </div>

                    
                    </div>
                    <form method="POST" action="/sendMailMulti">
                    @csrf
                   
                    <section id="nav-tabs-end">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card overflow-hidden">
                                <div class="card-header">
                                    <h4 class="card-title">Dosyalar</h4>
                                    <div class="row">
                        <div class="col-6" style="">
                        <label>Şablon Seçiniz</label>
                                 <select class="form-control" name="sablon_id">
                                    @foreach($sablonlar as $sablonlars)
                                    <option value="{{$sablonlars->id}}">{{$sablonlars->title}}</option>
                                    @endforeach
                                </select>
                        </div>
                        <div class="col-6">
                         <button type="submit" class="btn btn-primary " style="float:right"> Seçilenleri Gönder</button>       
                            
                        </div>
                    </div>
                                </div>
                                <div class="card-content">
                                    <div class="card-body">
                                        <ul class="nav nav-tabs justify-content-end" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="home-tab-end" data-toggle="tab" href="#home-align-end" aria-controls="home-align-end" role="tab" aria-selected="true">Bekleyen İşlemler</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link " id="service-tab-end" data-toggle="tab" href="#service-align-end" aria-controls="service-align-end" role="tab" aria-selected="false">Gönderilenler</a>
                                            </li>
                                        
                                        </ul>
                                        <div class="tab-content">
                                            <div class="tab-pane active" id="home-align-end" aria-labelledby="home-tab-end" role="tabpanel">
                                            <div class="table-responsive">
                                                    <table class="table data-list-view">
                                                        <thead>
                                                            <tr>
                                                                <th>
                                                                <div class="form-group">
                                                                <input type="checkbox" style="width: 20px;" class="form-control" value="multi" id="selectall" name="selectall">
                                                                </div>
                                                                </th>
                                                                <th>Firma Unvan</th>
                                                                <th>Firma VKN</th>
                                                                <th>Vergi Kodu</th>
                                                                <th>Sicil No</th>
                                                                <th>Dosya İsmi</th>
                                                                <th>Eklenme Tarihi</th>
                                                                <th>İşlemler</th>
                                                                <!--<th>Mail Gönder</th>-->
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($data as $datas)
                                                            <tr>
                                                            <td>
                                                            <div class="form-group">
                                                            <input type="checkbox" id="checkedVal{{$datas->id}}" class="form-control" style="width: 20px;" value="{{$datas->id}}" name="checkedVal[]" />
                                                            </div>
                                                            </td>
                                                            <td>{{$datas->firma_unvan}}</td>
                                                            <td>{{$datas->firma_vkn}}</td>
                                                            <td>{{$datas->vergi_kodu}}</td>
                                                            <td>{{$datas->sicil_no}}</td>
                                                            <td><a href="/pdfs/{{$datas->dosya_path}}" target="_blank">{{$datas->dosya_name}} </a></td>
                                                            <td>{{$datas->created_at}} </td>
                                                            
                                                            <td class="btn-group">
                                                                    
                                                                        
                                                                <form method="POST" action="/dashboard/dosyalar/sil">
                                                                        @csrf
                                                                        <input type="hidden" name="id"  value="{{$datas->id}}" />

                                                                        <button type="submit" class="btn btn-icon btn-outline-danger mr-1 mb-1 waves-effect waves-light">
                                                                            <span><i class="feather icon-trash"></i></span>
                                                                        </button>
                                                                </form>
                                                            </td>
                                                        <!-- <td> 
                                                                    <a href="#" class="btn btn-icon btn-outline-success mr-1 mb-1 waves-effect waves-light" 
                                                                    class="editInfo" > 
                                                                        <span ><i class="feather icon-share"></i></span>
                                                                    </a>
                                                                </td>-->
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="tab-pane " id="service-align-end" aria-labelledby="service-tab-end" role="tabpanel">
                                            <div class="table-responsive">
                                                    <table class="table data-list-view">
                                                        <thead>
                                                            <tr>
                                                                <th>
                                                                <div class="form-group">
                                                                <input type="checkbox" style="width: 17px;" class="form-control" value="multi" id="selectall" name="selectall" />
                                                                </div>
                                                                </th>
                                                                <th>Firma Unvan</th>
                                                                <th>Firma VKN</th>
                                                                <th>Vergi Kodu</th>
                                                                <th>Sicil No</th>
                                                                <th>Dosya İsmi</th>
                                                                <th>Eklenme Tarihi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($datalar as $datalars)
                                                            <tr>
                                                            <td>
                                                            <div class="form-group">
                                                            <input type="checkbox" id="checkedVal{{$datalars->id}}" class="form-control" style="width: 17px;" value="{{$datalars->id}}" name="checkedVal[]" />
                                                            </div>
                                                            </td>
                                                            <td>{{$datalars->firma_unvan}}</td>
                                                            <td>{{$datalars->firma_vkn}}</td>
                                                            <td>{{$datalars->vergi_kodu}}</td>
                                                            <td>{{$datalars->sicil_no}}</td>
                                                            <td><a href="/pdfs/{{$datalars->dosya_path}}" target="_blank">{{$datalars->dosya_name}} </a></td>
                                                            <td>{{$datalars->created_at}} </td>
                                            
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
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
                       
                    </form>
                 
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
    
    
<script type="text/javascript">
$(document).ready(function() {
    $('#selectall').click(function(event) {  //on click
        if(this.checked) { // check select status
            $(":checkbox").attr("checked", true);
        }else{
             $(":checkbox").attr("checked", false);
        }
    });
   
});
</script>
<script>
$('a.sendChecked').click(function(){
    var val = [];
        $(':checkbox:checked').each(function(i){
                val[i] = $(this).val();
    });
    var myCheckboxes = new Array();
        $(":checkbox:checked").each(function() {
           myCheckboxes.push($(this).val());
        });
        $.ajax({
            type: "GET",
            url: "/sendMailMulti",
            dataType: 'json',
            data: 'myCheckboxes='+myCheckboxes,
            success: function(data){
                console.log(data)
            }
        });

});
$('a.editInfo').click(function(){

var id = $(this).attr("data-id");
$(".overlay-bg").addClass("show");
$(".add-new-data").addClass("show");
$("#id").val(id);
}); 
</script>
</body>

</html>