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
    <title>Cariler</title>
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
<style>.table th, .table td {
     padding: 0.75rem; 
     vertical-align: top; 
    border-top: 1px solid #F8F8F8; 
}
</style>
<style>.table th, .table td {
     padding: 0rem; 
    vertical-align: middle;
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
            <form method="POST" class="card overflow-hidden" action="/sendMailcariler">
                    @csrf
                   
                    <div class="row">
                        <div class="col-sm-12">
                            <div class=" overflow-hidden">
                                <div class="card-header">
                                    <h4 class="card-title">Dosyalar</h4>
                                    <div class="row">
                                        <div class="col-6" style="margin-top:40px">
                                            <label>Şablon Seçiniz</label>
                                                <select class="form-control" name="sablon_id">
                                                    @foreach($sablonlar as $sablonlars)
                                                    <option value="{{$sablonlars->id}}">{{$sablonlars->title}}</option>
                                                    @endforeach
                                                </select>
                                        </div>
                                        <div class="col-6">
                                          <button type="submit" class="btn btn-primary " style="margin-top: 30px;float:right"> Seçilenleri Gönder</button>       
                                            
                                        </div>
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
                                                <div class="content-body">

                                                    <section id="data-list-view" class="data-list-view-header">
                                            
                                                            @if(session()->has('success'))
                                                            <div class="alert alert-success" role="alert">
                                                                {{session()->get('success')}}
                                                            </div>
                                                            @endif
                                                            <div class="tab-pane " id="service-align-end" aria-labelledby="service-tab-end" role="tabpanel">
                                                             <div class="table-responsive">
                                                            <table class="table data-list-view2">
                                                            
                                                                <thead>
                                                                    <tr>
                                                                    
                                                                    <th>
                                                                    <div class="form-group">
                                                                                                    <input type="checkbox" style="width: 18px;" class="form-control" value="multi" id="selectall" name="selectall">
                                                                                                    </div>
                                                                    </th>
                                                                    <th>Firma Kodu</th>
                                                                    <th>Firma VKN</th>
                                                                    <th>Sicil No</th>
                                                                    <th>Firma Ünvan</th>
                                                                    <th>Firma Email</th>
                                                                    <th>Firma Tel</th>
                                                                    <th>İşlemler</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                @foreach($data as $datas)
                                                                    <tr>
                                                                    <td>
                                                                    <div class="form-group">
                                                                    <input type="checkbox" id="checkedVal{{$datas->id}}" class="form-control" style="width: 18px;" value="{{$datas->id}}" name="checkedVal[]" />
                                                                    </div>
                                                                    </td>
                                                                    <td>{{$datas->firma_kodu}} </td>
                                                                    <td>{{$datas->firma_vkn}} </td>
                                                                    <td>{{$datas->sicil_no}} </td>
                                                                    <td> <a href="/dashboard/cariler/{{$datas->id}}">{{$datas->firma_unvan}}</a></td>
                                                                    <td>{{$datas->firma_email}} </td>
                                                                    <td>{{$datas->firma_tel}} </td>
                                                                    <td class="btn-group">
                                                                    <a href="#" data-id="{{$datas->id}}" data-sicil_no="{{$datas->sicil_no}}" data-firma_vkn="{{$datas->firma_vkn}}" data-firma_unvan="{{$datas->firma_unvan}}"
                                                                    data-firma_email="{{$datas->firma_email}}"  data-firma_tel="{{$datas->firma_tel}}" data-firma_kodu="{{$datas->firma_kodu}}" 
                                                                    class="editInfo btn btn-icon btn-outline-primary mr-1 mb-1 waves-effect waves-light" > 
                                                                        <span ><i class="feather icon-edit" ></i></span>
                                                                    </a>
                                                                        
                                                                        <form method="POST" action="/dashboard/cariler/sil">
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
                                                            </div>
                                                        </div>
                                                        <!-- DataTable ends -->

                                                        <!-- add new sidebar starts -->
                                                            <div class="add-new-data-sidebar">
                                                                <div class="overlay-bg"></div>
                                                                <div class="add-new-data">
                                                                    <div class="div mt-2 px-2 d-flex new-data-title justify-content-between">
                                                                        <div>
                                                                            <h4 class="text-uppercase">Müşteri Bilgileri</h4>
                                                                        </div>
                                                                        <div class="hide-data-sidebar">
                                                                            <i class="feather icon-x"></i>
                                                                        </div>
                                                                    </div>
                                                                    <div class="data-items pb-3">
                                                                        <div class="data-fields px-2 mt-3">
                                                                            <div class="row">
                                                                                <div class="col-sm-12 data-field-col data-list-upload">
                                                                                    <form action="/dashboard/cariler" method='post'  id="cariler">
                                                                                    @csrf
                                                                                    <input type="hidden" name="id" id="id" value="" />
                                                                                    
                                                                                    <label for="data-name">Firma Kodu</label>
                                                                                    <input type="text" class="form-control" name="firma_kodu" placeholder="Firma kodu Giriniz." id="firma_kodu" >

                                                                                    <label for="data-name">Firma VKN</label>
                                                                                    <input type="text" class="form-control" name="firma_vkn" placeholder="Firma Vergi Kimlik Numarası Giriniz." id="firma_vkn" >

                                                                                    <label for="data-name">Sicil No</label>
                                                                                    <input type="text" class="form-control" name="sicil_no" placeholder="Sicil Numarası Giriniz." id="sicil_no" >

                                                                                    <label for="data-name">Firma Ünvan</label>
                                                                                    <input type="text" class="form-control" name="firma_unvan" placeholder="Firma Ünvanı Giriniz." id="firma_unvan" >

                                                                                    <label for="data-name">Firma Tel</label>
                                                                                    <input type="text" class="form-control" name="firma_tel" placeholder="Firma Tel. Giriniz." id="firma_tel">
                                                                                    
                                                                                    <label for="data-name">Firma Email</label>
                                                                                    <input type="text" class="form-control" name="firma_email" placeholder="Firma Email Giriniz." id="firma_email">
                                                                                    
                                                                                    
                                                                                    
                                                                                    
                                                                                    
                                                                                    
                                                                                    <div class="add-data-footer d-flex justify-content-around px-3 mt-2">
                                                                                        <div class="add-data-btn">
                                                                                        <button class="btn btn-primary" type="submit">Ekle & Güncelle</button>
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
                            </section>
                        </div>
                       
                    </form>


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
                    url: "/sendMailcariler",
                    dataType: 'json',
                    data: 'myCheckboxes='+myCheckboxes,
                    success: function(data){
                        console.log(data)
                    }
                });

        });
    </script>
<script>
       
function empty(){
    $("#firma_vkn").val("");
    $("#firma_unvan").val("");
    $("#firma_email").val("");
    $("#sicil_no").val("");
    $("#firma_tel").val("");
    $("#firma_kodu").val("");
    
    $("#id").val("");
}
$('a.editInfo').click(function(){

    var id = $(this).attr("data-id");
    var firma_vkn = $(this).attr("data-firma_vkn");
    var firma_unvan = $(this).attr("data-firma_unvan");
    var firma_email = $(this).attr("data-firma_email");
    var firma_tel = $(this).attr("data-firma_tel");
    var sicil_no = $(this).attr("data-sicil_no");
    var firma_kodu = $(this).attr("data-firma_kodu");
    
    $(".overlay-bg").addClass("show");
    $(".add-new-data").addClass("show");
    $("#firma_vkn").val(firma_vkn);
    $("#firma_unvan").val(firma_unvan);
    $("#firma_email").val(firma_email);
    $("#sicil_no").val(sicil_no);
    $("#firma_tel").val(firma_tel);
    $("#firma_kodu").val(firma_kodu);
    
    $("#id").val(id);
}); 
</script>

</body>
<!-- END: Body-->

</html>