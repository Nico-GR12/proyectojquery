<!DOCTYPE html>
<html lang="en">
  <?php
    session_start();
    include_once("structure/cabecera.php");
  ?>
  

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    
    <div class="app-wrapper">
      <!--begin::Header-->
      <?php
        include_once("structure/menu.php");
      ?>
      <!--end::Header-->
      <!--begin::Sidebar-->

      <!--end::Sidebar-->
      <!--begin::App Main-->
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
      <!--end::App Main-->
      <!--begin::Footer-->
      <footer class="app-footer">
        <!--begin::To the end-->
        <div class="float-end d-none d-sm-inline">Anything you want</div>
        <!--end::To the end-->
        <!--begin::Copyright-->
        <strong>
          Copyright &copy; 2014-2025&nbsp;
          <a href="https://adminlte.io" class="text-decoration-none">AdminLTE.io</a>.
        </strong>
        All rights reserved.
        <!--end::Copyright-->
      </footer>
      <!--end::Footer-->
    </div>

  </body>

  <?php
    include_once("structure/foot.php");
  ?>
</html>