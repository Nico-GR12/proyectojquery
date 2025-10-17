<!doctype html>
<html lang="es">
    <!--begin::Head-->
    <?php
        session_start();
        include_once("structure/cabecera.php");
    ?>
    <script type="" src="../assets/js/usuarios.js"></script>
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
                <div class="row justify-content-end">
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="inicio.php">Inicio</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Usuarios</li>
                        </ol>
                    </div>
                </div>
                <table class="table table-bordered" id="tablaUsuarios">
                    <thead class="table">
                    <tr>
                        <th>Acciones</th>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Estado</th>
                        <th>Telefono</th>
                        <th>Fecha Creación</th>
                        <th>Última Conexión</th>
                    </tr>
                    </thead>
                    <tbody></tbody>
                </table>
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
            Derechos Reservados &copy; 2014-2025&nbsp;
            <a href="https://adminlte.io" class="text-decoration-none">AdminLTE.io</a>.
            </strong>
            All rights reserved.
            <!--end::Copyright-->
        </footer>
        <!--end::Footer-->
        </div>

    </body>

    <?php
        include_once("../modals/usuarios.php");
        include_once("structure/foot.php");
    ?>
    <!--end::Body-->
    </html>