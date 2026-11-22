<?php

namespace app\controllers;

use \Controller;
use \Response;
use app\models\UserModel;
use app\models\CategoriasModel;
use app\models\TicketsModel;
use app\models\MensajesModel;
use app\models\HistorialTicketsModel;
use app\models\ArchivosModel;

class AdminController extends Controller
{
    public function __construct()
    {
        // 1. Verificamos que exista una sesión activa (Middleware del profesor)
        self::$sessionStatus = SessionController::sessionVerificacion();
        SessionController::onlyLogin();

        // 2. Seguridad estricta: Si NO es Administrador (Rol 3), lo expulsamos al home
        if (SessionController::getRol() != 3) {
            static::path();
            $ruta = self::$path . 'home';
            header("Location: $ruta");
            exit;
        }
    }

    public function actionIndex($var=null)
    {
        static::path();

        // 3. Preparamos los parámetros base para la vista del Dashboard Admin
        $parametros_de_vista = [
            "head"   => SiteController::head(),
            "header" => SiteController::header(),
            "topbar" => SiteController::topbar(),
            "menu"   => SiteController::menu()
        ];

        // 4. Renderizamos la vista 'index' dentro de la subcarpeta 'admin'
        Response::render($this->viewDir(__NAMESPACE__), 'index', $parametros_de_vista);
    }

    public function actionUsuarios()
    {
        static::path();
        $userModel = new UserModel();
        $usuarios = $userModel->listarClientesYAgentes();

        // Leemos y limpiamos el mensaje flash si existe (error o éxito al crear agente)
        $flash = $_SESSION['flash_usuarios'] ?? null;
        unset($_SESSION['flash_usuarios']);

        $parametros_de_vista = [
            "head"     => SiteController::head(),
            "header"   => SiteController::header(),
            "topbar"   => SiteController::topbar(),
            "menu"     => SiteController::menu(),
            "usuarios" => $usuarios,
            "flash"    => $flash
        ];

        Response::render($this->viewDir(__NAMESPACE__), 'usuarios', $parametros_de_vista);
    }

    public function actionCrearAgente()
    {
        static::path();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre   = trim($_POST['nombre'] ?? '');
            $apellido = trim($_POST['apellido'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            // 1. Validaciones estrictas (idénticas a AccountController::actionRegistro)
            if (empty($nombre) || empty($apellido) || empty($email) || empty($password)) {
                $_SESSION['flash_usuarios'] = [
                    'tipo'    => 'danger',
                    'mensaje' => 'Todos los campos son obligatorios para dar de alta un agente.'
                ];
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['flash_usuarios'] = [
                    'tipo'    => 'danger',
                    'mensaje' => 'El formato del correo electrónico no es válido.'
                ];
            } elseif (
                strlen($password) < 8 ||
                !preg_match('/[A-Z]/', $password) ||
                !preg_match('/[0-9]/', $password) ||
                !preg_match('/[\W_]/', $password)
            ) {
                $_SESSION['flash_usuarios'] = [
                    'tipo'    => 'danger',
                    'mensaje' => 'La contraseña debe tener al menos 8 caracteres, 1 mayúscula, 1 número y 1 carácter especial.'
                ];
            } else {
                $userModel = new UserModel();

                if ($userModel->buscarPorEmail($email)) {
                    $_SESSION['flash_usuarios'] = [
                        'tipo'    => 'danger',
                        'mensaje' => 'Ya existe un usuario registrado con ese correo electrónico.'
                    ];
                } else {
                    $nuevoAgente = [
                        'id_rol'   => 2, // 2 = Agente (Regla RN01)
                        'nombre'   => $nombre,
                        'apellido' => $apellido,
                        'email'    => $email,
                        'password' => password_hash($password, PASSWORD_DEFAULT)
                    ];

                    if ($userModel->crearUsuario($nuevoAgente)) {
                        $_SESSION['flash_usuarios'] = [
                            'tipo'    => 'success',
                            'mensaje' => 'Agente "' . $nombre . ' ' . $apellido . '" dado de alta correctamente.'
                        ];
                    } else {
                        $_SESSION['flash_usuarios'] = [
                            'tipo'    => 'danger',
                            'mensaje' => 'Ocurrió un error al intentar guardar el nuevo agente.'
                        ];
                    }
                }
            }
        }

        header("Location: " . self::$path . "admin/usuarios");
        exit;
    }

    public function actionEliminarUsuario($id = null)
    {
        static::path();

        if ($id) {
            $admin_actual = $_SESSION['USER']['id_usuario'];

            // Evitamos que el administrador se desactive a sí mismo accidentalmente
            if ($id != $admin_actual) {
                $userModel = new UserModel();
                // Ejecutamos el borrado lógico con auditoría RN05
                $userModel->eliminarLogico($id, $admin_actual);
            }
        }

        header("Location: " . self::$path . "admin/usuarios");
        exit;
    }

    public function actionEditarUsuario()
    {
        static::path();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id       = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $nombre   = trim($_POST['nombre'] ?? '');
            $apellido = trim($_POST['apellido'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $id_rol   = filter_input(INPUT_POST, 'id_rol', FILTER_VALIDATE_INT);

            // Validamos que los datos vengan completos y el rol sea válido (1: Cliente, 2: Agente, 3: Admin)
            if ($id && !empty($nombre) && !empty($apellido) && !empty($email) && in_array($id_rol, [1, 2, 3])) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $userModel = new UserModel();

                    // Verificamos si el email ya existe en otro usuario distinto al que estamos editando
                    $usuarioConMismoEmail = $userModel->buscarPorEmail($email);
                    if (!$usuarioConMismoEmail || $usuarioConMismoEmail->id == $id) {
                        
                        $datosActualizar = [
                            'nombre'   => $nombre,
                            'apellido' => $apellido,
                            'email'    => $email,
                            'id_rol'   => $id_rol
                        ];

                        $admin_actual = $_SESSION['USER']['id_usuario'];
                        
                        // Ejecutamos la actualización con auditoría RN05
                        $userModel->actualizarUsuarioAdmin($id, $datosActualizar, $admin_actual);
                    }
                }
            }
        }

        // Redirigimos siempre a la lista de usuarios
        header("Location: " . self::$path . "admin/usuarios");
        exit;
    }

    public function actionCategorias()
    {
        static::path();

        $categoriasModel = new CategoriasModel();
        // Traemos TODAS las categorías (Activas e Inactivas) para el panel del Admin
        $categorias = $categoriasModel->listarTodasLasCategorias();

        $parametros_de_vista = [
            "head"       => SiteController::head(),
            "header"     => SiteController::header(),
            "topbar"     => SiteController::topbar(),
            "menu"       => SiteController::menu(),
            "categorias" => $categorias
        ];

        Response::render($this->viewDir(__NAMESPACE__), 'categorias', $parametros_de_vista);
    }

    public function actionCrearCategoria()
    {
        static::path();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre      = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');

            if (!empty($nombre)) {
                $categoriasModel = new CategoriasModel();
                $nuevaCategoria = [
                    'nombre'      => $nombre,
                    'descripcion' => $descripcion,
                    'creado_por'  => $_SESSION['USER']['id_usuario'] // Auditoría RN05
                ];
                $categoriasModel->agregarCategoria($nuevaCategoria);
            }
        }

        header("Location: " . self::$path . "admin/categorias");
        exit;
    }

    public function actionEditarCategoria()
    {
        static::path();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id          = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $nombre      = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');

            if ($id && !empty($nombre)) {
                $categoriasModel = new CategoriasModel();
                $datos = [
                    'id'             => $id,
                    'nombre'         => $nombre,
                    'descripcion'    => $descripcion,
                    'modificado_por' => $_SESSION['USER']['id_usuario'] // Auditoría RN05
                ];
                $categoriasModel->actualizarCategoria($datos);
            }
        }

        header("Location: " . self::$path . "admin/categorias");
        exit;
    }

    public function actionEliminarCategoria($id = null)
    {
        static::path();

        if ($id) {
            $categoriasModel = new CategoriasModel();
            $admin_actual = $_SESSION['USER']['id_usuario'];
            $categoriasModel->eliminarLogico($id, $admin_actual); // Auditoría RN05
        }

        header("Location: " . self::$path . "admin/categorias");
        exit;
    }

    public function actionReactivarCategoria($id = null)
    {
        static::path();

        if ($id) {
            $categoriasModel = new CategoriasModel();
            $admin_actual = $_SESSION['USER']['id_usuario'];
            
            // Reactivamos la categoría y registramos la auditoría de modificación
            $categoriasModel->reactivarCategoria($id, $admin_actual);
        }

        header("Location: " . self::$path . "admin/categorias");
        exit;
    }

    public function actionTickets()
    {
        static::path();

        $ticketsModel = new TicketsModel();
        // Traemos TODOS los tickets (activos y eliminados) para supervisión total
        $tickets = $ticketsModel->listarTodosLosTicketsAdmin();

        $parametros_de_vista = [
            "head"    => SiteController::head(),
            "header"  => SiteController::header(),
            "topbar"  => SiteController::topbar(),
            "menu"    => SiteController::menu(),
            "tickets" => $tickets
        ];

        Response::render($this->viewDir(__NAMESPACE__), 'tickets', $parametros_de_vista);
    }

    public function actionEliminarTicket($id = null)
    {
        static::path();

        if ($id) {
            $ticketsModel = new \app\models\TicketsModel();
            $admin_actual = $_SESSION['USER']['id_usuario'];
            // Ejecutamos el borrado lógico respetando la auditoría
            $ticketsModel->eliminarLogico($id, $admin_actual);
        }

        header("Location: " . self::$path . "admin/tickets");
        exit;
    }

    public function actionVerTicket($id = null)
    {
        static::path();

        if (!$id) {
            header("Location: " . self::$path . "admin/tickets");
            exit;
        }

        // 1. Buscamos el ticket (incluso si fue eliminado lógicamente)
        $ticketsModel = new TicketsModel();
        $ticket = $ticketsModel->obtenerPorIdAdmin($id);

        if (!$ticket) {
            header("Location: " . self::$path . "admin/tickets");
            exit;
        }

        // 2. Traemos todos los mensajes y archivos adjuntos del ticket
        $mensajesModel = new MensajesModel();
        $mensajes = $mensajesModel->obtenerMensajesPorTicket($id);

        $archivosModel = new ArchivosModel();
        $archivos = $archivosModel->obtenerArchivosPorTicket($id);

        $archivosPorMensaje = [];
        $archivosTicket = [];
        if (is_array($archivos)) {
            foreach ($archivos as $archivo) {
                if (!empty($archivo->id_mensaje)) {
                    $archivosPorMensaje[$archivo->id_mensaje][] = $archivo;
                } else {
                    $archivosTicket[] = $archivo;
                }
            }
        }

        // 3. Traemos los agentes activos para el desplegable de reasignación
        $userModel = new UserModel();
        $agentes = $userModel->listarPorRol(2);

        // 4. Preparamos los parámetros para la vista
        $parametros_de_vista = [
            "head"               => SiteController::head(),
            "header"             => SiteController::header(),
            "topbar"             => SiteController::topbar(),
            "menu"               => SiteController::menu(),
            "ticket"             => $ticket,
            "mensajes"           => $mensajes,
            "archivosPorMensaje" => $archivosPorMensaje,
            "archivosTicket"     => $archivosTicket,
            "agentes"            => $agentes
        ];

        Response::render($this->viewDir(__NAMESPACE__), 'ver_ticket', $parametros_de_vista);
    }

    public function actionCambiarEstadoTicket()
    {
        static::path();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_ticket    = filter_input(INPUT_POST, 'id_ticket', FILTER_VALIDATE_INT);
            $nuevo_estado = $_POST['estado'] ?? '';
            $admin_actual = $_SESSION['USER']['id_usuario'];

            $estados_validos = ['Abierto', 'En Proceso', 'Cerrado'];

            if ($id_ticket && in_array($nuevo_estado, $estados_validos)) {
                $ticketsModel = new TicketsModel();

                if ($ticketsModel->actualizarEstadoAdmin($id_ticket, $nuevo_estado, $admin_actual)) {
                    $historialModel = new HistorialTicketsModel();
                    $historialModel->registrarAccion([
                        'id_ticket'  => $id_ticket,
                        'id_usuario' => $admin_actual,
                        'accion'     => 'Cambio de Estado (Admin)',
                        'detalle'    => 'Un Administrador cambio el estado del ticket a: ' . $nuevo_estado
                    ]);
                }

                header("Location: " . self::$path . "admin/verTicket/" . $id_ticket . "?accion=estado");
                exit;
            }
        }

        header("Location: " . self::$path . "admin/tickets");
        exit;
    }

    public function actionReasignarTicket()
    {
        static::path();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_ticket    = filter_input(INPUT_POST, 'id_ticket', FILTER_VALIDATE_INT);
            $id_agente    = filter_input(INPUT_POST, 'id_agente', FILTER_VALIDATE_INT);
            $admin_actual = $_SESSION['USER']['id_usuario'];

            if ($id_ticket && $id_agente) {
                $ticketsModel = new TicketsModel();

                if ($ticketsModel->reasignarAgente($id_ticket, $id_agente, $admin_actual)) {
                    // Buscamos el nombre del agente asignado para el aviso
                    $userModel      = new UserModel();
                    $objNuevoAgente = $userModel->obtenerPorId($id_agente);
                    $nombreNuevo    = $objNuevoAgente ? trim($objNuevoAgente->nombre . ' ' . $objNuevoAgente->apellido) : ('ID #' . $id_agente);

                    // 1. Dejamos el aviso centrado en el chat (sin emojis de 4 bytes)
                    $mensajesModel = new MensajesModel();
                    $mensajesModel->insertarMensaje([
                        'id_ticket'  => $id_ticket,
                        'id_usuario' => $admin_actual,
                        'contenido'  => "[SISTEMA] Administracion asigno este ticket al agente " . $nombreNuevo . "."
                    ]);

                    // 2. Registramos la auditoría en el historial
                    $historialModel = new HistorialTicketsModel();
                    $historialModel->registrarAccion([
                        'id_ticket'  => $id_ticket,
                        'id_usuario' => $admin_actual,
                        'accion'     => 'Ticket Reasignado (Admin)',
                        'detalle'    => 'Un Administrador asigno el ticket al agente ' . $nombreNuevo . ' (ID: ' . $id_agente . ').'
                    ]);
                }

                header("Location: " . self::$path . "admin/verTicket/" . $id_ticket . "?accion=reasignado");
                exit;
            }
        }

        header("Location: " . self::$path . "admin/tickets");
        exit;
    }

    public function actionRestaurarTicket($id = null)
    {
        static::path();

        if ($id) {
            $ticketsModel = new TicketsModel();
            $admin_actual = $_SESSION['USER']['id_usuario'];

            if ($ticketsModel->restaurarTicket($id, $admin_actual)) {
                $historialModel = new HistorialTicketsModel();
                $historialModel->registrarAccion([
                    'id_ticket'  => $id,
                    'id_usuario' => $admin_actual,
                    'accion'     => 'Ticket Restaurado',
                    'detalle'    => 'Un Administrador restauro el ticket eliminado.'
                ]);
            }
        }

        header("Location: " . self::$path . "admin/tickets?accion=restaurado");
        exit;
    }

    public function actionEliminarMensaje()
    {
        static::path();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_mensaje = filter_input(INPUT_POST, 'id_mensaje', FILTER_VALIDATE_INT);
            $motivo     = trim($_POST['motivo_eliminacion'] ?? '');

            if (empty($motivo)) {
                $motivo = 'Incumplimiento de normas de la plataforma';
            }

            if ($id_mensaje) {
                $mensajesModel = new MensajesModel();
                $mensaje = $mensajesModel->obtenerPorId($id_mensaje);

                if ($mensaje) {
                    $admin_actual = $_SESSION['USER']['id_usuario'];

                    // 1. Aplicamos el borrado lógico guardando quién lo moderó y el motivo
                    $mensajesModel->eliminarLogico($id_mensaje, $admin_actual, $motivo);

                    // 2. Registramos la moderación en el historial del ticket (Auditoría RN05)
                    $historialModel = new HistorialTicketsModel();
                    $historialModel->registrarAccion([
                        'id_ticket'  => $mensaje->id_ticket,
                        'id_usuario' => $admin_actual,
                        'accion'     => 'Mensaje Moderado',
                        'detalle'    => 'Se eliminó el mensaje #' . $id_mensaje . '. Motivo: ' . $motivo
                    ]);

                    // 3. Volvemos al detalle de ese mismo ticket
                    header("Location: " . self::$path . "admin/verTicket/" . $mensaje->id_ticket . "?moderado=exito");
                    exit;
                }
            }
        }

        header("Location: " . self::$path . "admin/tickets");
        exit;
    }

    public function actionReactivarUsuario($id = null)
    {
        static::path();

        if ($id) {
            $userModel = new UserModel();
            $admin_actual = $_SESSION['USER']['id_usuario'];
            
            // Reactivamos el usuario y registramos quién lo hizo
            $userModel->reactivarUsuario($id, $admin_actual);
        }

        header("Location: " . self::$path . "admin/usuarios");
        exit;
    }

    public function actionCambiarPrioridad()
    {
        static::path();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_ticket    = filter_input(INPUT_POST, 'id_ticket', FILTER_VALIDATE_INT);
            $prioridad    = $_POST['prioridad'] ?? '';
            $admin_actual = $_SESSION['USER']['id_usuario'];

            $prioridades_validas = ['Baja', 'Media', 'Alta', 'Critica'];

            if ($id_ticket && in_array($prioridad, $prioridades_validas)) {
                $ticketsModel = new TicketsModel();

                if ($ticketsModel->actualizarPrioridad($id_ticket, $prioridad, $admin_actual)) {
                    $historialModel = new HistorialTicketsModel();
                    $historialModel->registrarAccion([
                        'id_ticket'  => $id_ticket,
                        'id_usuario' => $admin_actual,
                        'accion'     => 'Cambio de Prioridad (Admin)',
                        'detalle'    => 'Un Administrador cambio la prioridad del ticket a: ' . $prioridad
                    ]);
                }

                header("Location: " . self::$path . "admin/verTicket/" . $id_ticket . "?accion=prioridad");
                exit;
            }
        }

        header("Location: " . self::$path . "admin/tickets");
        exit;
    }
}