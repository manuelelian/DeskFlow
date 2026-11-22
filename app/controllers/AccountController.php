<?php

namespace app\controllers;

use app\controllers\UserController; // Del profe
use app\models\UserModel;
use app\models\RecuperacionModel;
require_once __DIR__ . "/../helpers/BrevoHelper.php";
use app\helpers\BrevoHelper;
use \Controller;
use \Response;
use \DataBase;
use app\models\VerificacionModel;

class AccountController extends Controller
{
    public function __construct()
    {
        // Verifica la sesión usando el método del profe
        self::$sessionStatus = SessionController::sessionVerificacion();
    }

    // =========================================================================
    // NUESTRO MÉTODO DE REGISTRO ADAPTADO AL ESTILO DEL PROFESOR
    // =========================================================================
    public function actionRegistro()
    {
        if (self::$sessionStatus === "Online") {
            static::path();
            header("Location: " . self::$path . "home");
            exit;
        }

        static::path();

        $datos = [];
        $error_registro = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre           = trim($_POST['nombre'] ?? '');
            $apellido         = trim($_POST['apellido'] ?? '');
            $email            = trim($_POST['email'] ?? '');
            $password         = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? $_POST['password_confirm'] ?? '';

            $datos = ['nombre' => $nombre, 'apellido' => $apellido, 'email' => $email];

            if (empty($nombre) || empty($apellido) || empty($email) || empty($password)) {
                $error_registro = "Todos los campos son obligatorios.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error_registro = "El formato del correo electrónico no es válido.";
            } elseif (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password) || !preg_match('/[\W_]/', $password)) {
                $error_registro = "La contraseña no cumple con los requisitos de seguridad.";
            } elseif ($password !== $confirm_password) {
                $error_registro = "Las contraseñas no coinciden.";
            } else {
                $userModel = new UserModel();
                if ($userModel->buscarPorEmail($email)) {
                    $error_registro = "El email ya está registrado. Intentá iniciar sesión.";
                } else {
                    // Sincronizamos zona horaria con el -03:00 de MySQL
                    date_default_timezone_set('America/Argentina/Buenos_Aires');

                    // 1. Generamos código legible (8 caracteres) y su hash SHA-256
                    $tokenPlano       = strtoupper(bin2hex(random_bytes(4)));
                    $tokenHash        = hash('sha256', $tokenPlano);
                    $fecha_expiracion = date('Y-m-d H:i:s', strtotime('+30 minutes'));

                    // 2. Guardamos el registro pendiente en la tabla verificacion_registros
                    $verificacionModel = new VerificacionModel();
                    $verificacionModel->eliminarExpirados();
                    $verificacionModel->eliminarPorEmail($email);

                    $guardado = $verificacionModel->guardarRegistroPendiente([
                        'nombre'           => $nombre,
                        'apellido'         => $apellido,
                        'email'            => $email,
                        'password'         => password_hash($password, PASSWORD_DEFAULT),
                        'token'            => $tokenHash,
                        'fecha_expiracion' => $fecha_expiracion
                    ]);

                    if ($guardado) {
                        // 3. Enviamos el código legible al correo vía Brevo/PHPMailer
                        $resultadoBrevo = BrevoHelper::enviarCorreoVerificacion(
                            $email,
                            $nombre . ' ' . $apellido,
                            $tokenPlano
                        );

                        if ($resultadoBrevo['exito']) {
                            $_SESSION['email_verificacion'] = $email;
                            header("Location: /DeskFlow/account/verificar_correo?enviado=1");
                            exit;
                        } else {
                            // Si falla el envío, limpiamos el registro pendiente
                            $verificacionModel->eliminarPorEmail($email);
                            $error_registro = "No se pudo enviar el correo de verificación: " . $resultadoBrevo['mensaje'];
                        }
                    } else {
                        $error_registro = "Hubo un error al iniciar el proceso de registro. Intentá nuevamente.";
                    }
                }
            }
        }

        $parametros_de_vista = [
            "error_registro" => $error_registro,
            "datos"          => $datos
        ];
        Response::render($this->viewDir(__NAMESPACE__), 'registro', $parametros_de_vista);
    }

    public function actionVerificar_correo()
    {
        if (self::$sessionStatus === "Online") {
            header("Location: /DeskFlow/home");
            exit;
        }

        static::path();

        $verificacionModel = new VerificacionModel();
        $verificacionModel->eliminarExpirados();

        $email = trim($_POST['email'] ?? $_SESSION['email_verificacion'] ?? '');
        $error = '';
        $exito = '';

        if (isset($_GET['enviado'])) {
            $exito = "Te enviamos un código de verificación a tu correo. Ingresalo abajo para activar tu cuenta.";
        } elseif (isset($_GET['reenviado'])) {
            $exito = "Te enviamos un nuevo código de verificación a tu correo.";
        } elseif (isset($_GET['error_reenvio'])) {
            $error = "No se pudo reenviar el código. Verificá tu correo o registrate nuevamente.";
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tokenIngresado = strtoupper(trim($_POST['token'] ?? ''));

            if (empty($email) || empty($tokenIngresado)) {
                $error = "Por favor, completá tu correo electrónico y el código de verificación.";
            } else {
                $tokenHash = hash('sha256', $tokenIngresado);
                $registroPendiente = $verificacionModel->obtenerPorEmailYToken($email, $tokenHash);

                if (!$registroPendiente) {
                    $error = "El código de verificación es incorrecto o ha expirado.";
                } else {
                    $userModel = new UserModel();

                    if ($userModel->buscarPorEmail($registroPendiente->email)) {
                        $verificacionModel->eliminarPorEmail($registroPendiente->email);
                        unset($_SESSION['email_verificacion']);
                        $error = "Ese correo electrónico ya se encuentra registrado.";
                    } else {
                        $nuevoUsuario = [
                            'id_rol'   => 1,
                            'nombre'   => $registroPendiente->nombre,
                            'apellido' => $registroPendiente->apellido,
                            'email'    => $registroPendiente->email,
                            'password' => $registroPendiente->password
                        ];

                        if ($userModel->crearUsuario($nuevoUsuario)) {
                            // Limpiamos el registro temporal y redirigimos al login
                            $verificacionModel->eliminarPorEmail($registroPendiente->email);
                            unset($_SESSION['email_verificacion']);

                            header("Location: /DeskFlow/account/login?verificado=1");
                            exit;
                        } else {
                            $error = "Ocurrió un error al activar la cuenta. Intentá nuevamente.";
                        }
                    }
                }
            }
        }

        $parametros_de_vista = [
            "email" => $email,
            "error" => $error,
            "exito" => $exito
        ];

        Response::render($this->viewDir(__NAMESPACE__), 'verificar_correo', $parametros_de_vista);
    }

    public function actionReenviar_token_registro()
    {
        $email = trim($_POST['email'] ?? $_SESSION['email_verificacion'] ?? '');

        if (empty($email)) {
            header("Location: /DeskFlow/account/registro");
            exit;
        }

        $verificacionModel = new VerificacionModel();
        $registroPendiente = $verificacionModel->obtenerPorEmail($email);

        if (!$registroPendiente) {
            header("Location: /DeskFlow/account/verificar_correo?error_reenvio=1");
            exit;
        }

        date_default_timezone_set('America/Argentina/Buenos_Aires');

        $tokenPlano       = strtoupper(bin2hex(random_bytes(4)));
        $tokenHash        = hash('sha256', $tokenPlano);
        $fecha_expiracion = date('Y-m-d H:i:s', strtotime('+30 minutes'));

        $resultadoBrevo = BrevoHelper::enviarCorreoVerificacion(
            $registroPendiente->email,
            $registroPendiente->nombre . ' ' . $registroPendiente->apellido,
            $tokenPlano
        );

        if ($resultadoBrevo['exito']) {
            $verificacionModel->actualizarToken($registroPendiente->email, $tokenHash, $fecha_expiracion);
            $_SESSION['email_verificacion'] = $registroPendiente->email;
            header("Location: /DeskFlow/account/verificar_correo?reenviado=1");
            exit;
        }

        header("Location: /DeskFlow/account/verificar_correo?error_reenvio=1");
        exit;
    }

    // =========================================================================
    // MÉTODOS DEL PROFESOR CONSERVADOS Y ACTUALIZADO EL LOGIN
    // =========================================================================
    
    public function actionLogin()
    {
        // Si ya está logueado, lo mandamos al inicio o a su dashboard correspondiente
        if (self::$sessionStatus === "Online") {
            static::path();
            $rol = SessionController::getRol();
            $ruta = ($rol == 1) ? self::$path . 'cliente' : self::$path . 'home';
            header("Location: $ruta");
            exit;
        }

        static::path();

        $email_ingresado = '';
        $error_login = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            
            // Guardamos el email para repoblar la vista si hay error
            $email_ingresado = $email;

            if (empty($email) || empty($password)) {
                $error_login = "Por favor, completa todos los campos.";
            } else {
                // Buscamos al usuario en la BD usando el modelo de la Fase 2
                $userModel = new UserModel();
                $usuario = $userModel->buscarPorEmail($email);

                // Verificamos: 1. Que el usuario exista | 2. Que la contraseña coincida
                if (!$usuario || !password_verify($password, $usuario->password)) {
                    // Por seguridad, el error es genérico.
                    $error_login = "Credenciales inválidas.";
                } else {
                    // Credenciales correctas: Delegamos la creación de la sesión al SessionController
                    if (SessionController::setSessionData($usuario)) {
                        // Redirección inteligente basada en el rol (RN01)
                        $rol = SessionController::getRol();
                        if ($rol == 1) {
                            $ruta = self::$path . 'cliente'; // Dashboard del Cliente
                        } elseif ($rol == 2) {
                            $ruta = self::$path . 'agente';  // Panel del Agente
                        } elseif ($rol == 3) {
                            $ruta = self::$path . 'admin';   // Panel del Admin
                        } else {
                            $ruta = self::$path . 'home';
                        }
                        
                        header("Location: $ruta");
                        exit;
                    } else {
                        $error_login = "Error interno al iniciar sesión.";
                    }
                }
            }
        }

        // Pasamos a la vista las variables configuradas en login.php
        $parametros_de_vista = [
            "error_login"     => $error_login,
            "email_ingresado" => $email_ingresado
        ];

        Response::render($this->viewDir(__NAMESPACE__), 'login', $parametros_de_vista);
    }
    
    public function actionSalir(){
        session_destroy();
        static::path();
        $ruta = self::$path.'account/login/';
        $_SESSION['SESSION']['STATUS'] = false;
        header("Location: $ruta");
    }

   // =========================================================================
    // FLUJO DE RECUPERACIÓN DE CONTRASEÑA POR CÓDIGO / TOKEN HASHEADO
    // =========================================================================
    public function actionRecuperar_contrasena()
    {
        if (self::$sessionStatus === "Online") {
            header("Location: /DeskFlow/home");
            exit;
        }

        static::path();

        $error = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');

            if (empty($email)) {
                $error = "Por favor, ingresá tu correo electrónico.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "El formato del correo electrónico no es válido.";
            } else {
                $userModel = new UserModel();
                $usuario = $userModel->buscarPorEmail($email);

                if (!$usuario) {
                    $error = "No encontramos ninguna cuenta activa registrada con ese correo.";
                } else {
                    date_default_timezone_set('America/Argentina/Buenos_Aires');

                    // 1. Generamos el código legible para el usuario (8 caracteres en mayúsculas)
                    $tokenPlano = strtoupper(bin2hex(random_bytes(4)));
                    // 2. Hasheamos el código con SHA-256 antes de guardarlo en la base de datos
                    $tokenHash = hash('sha256', $tokenPlano);
                    $fecha_expiracion = date('Y-m-d H:i:s', strtotime('+1 hour'));

                    $recuperacionModel = new RecuperacionModel();
                    // Limpiamos automáticamente cualquier código vencido en la DB
                    $recuperacionModel->eliminarTokensExpirados();
                    // Borramos códigos previos de este mismo usuario y guardamos el nuevo hash
                    $recuperacionModel->eliminarTokensPorUsuario($usuario->id);
                    $recuperacionModel->guardarToken($usuario->id, $tokenHash, $fecha_expiracion);

                    // Enviamos el código LEGIBLE por correo usando Brevo (PHPMailer)
                    $resultadoBrevo = BrevoHelper::enviarCorreoRecuperacion(
                        $usuario->email, 
                        $usuario->nombre . ' ' . $usuario->apellido, 
                        $tokenPlano
                    );

                    if ($resultadoBrevo['exito']) {
                        header("Location: /DeskFlow/account/restablecer_contrasena?enviado=1");
                        exit;
                    } else {
                        $error = $resultadoBrevo['mensaje'];
                    }
                }
            }
        }

        $parametros_de_vista = [
            "error" => $error,
            "email" => $email
        ];

        Response::render($this->viewDir(__NAMESPACE__), 'recuperar_contrasena', $parametros_de_vista);
    }

    public function actionRestablecer_contrasena()
    {
        if (self::$sessionStatus === "Online") {
            header("Location: /DeskFlow/home");
            exit;
        }

        static::path();

        $token = strtoupper(trim($_POST['token'] ?? ''));
        $error = '';
        $exito_envio = isset($_GET['enviado']) ? "Te enviamos un código de verificación a tu correo. Ingresalo aquí abajo junto con tu nueva clave." : "";

        // Limpiamos tokens vencidos cada vez que se accede a esta pantalla
        $recuperacionModel = new RecuperacionModel();
        $recuperacionModel->eliminarTokensExpirados();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password         = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if (empty($token) || empty($password) || empty($confirm_password)) {
                $error = "Por favor, completá el código Token y ambos campos de contraseña.";
            } else {
                // Hasheamos el código que tipeó el usuario para buscar su coincidencia en la DB
                $tokenHash = hash('sha256', $token);
                $registroToken = $recuperacionModel->obtenerPorToken($tokenHash);

                if (!$registroToken) {
                    $error = "El código Token ingresado es incorrecto o ha expirado.";
                } elseif (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password) || !preg_match('/[\W_]/', $password)) {
                    $error = "La contraseña debe tener al menos 8 caracteres, una mayúscula, un número y un símbolo.";
                } elseif ($password !== $confirm_password) {
                    $error = "Las contraseñas no coinciden.";
                } else {
                    $userModel = new UserModel();
                    $passwordHasheada = password_hash($password, PASSWORD_DEFAULT);

                    if ($userModel->actualizarPassword($registroToken->id_usuario, $passwordHasheada)) {
                        // Borramos el token usado y mandamos al login
                        $recuperacionModel->eliminarTokensPorUsuario($registroToken->id_usuario);
                        header("Location: /DeskFlow/account/login");
                        exit;
                    } else {
                        $error = "Ocurrió un error al actualizar la contraseña. Intentá nuevamente.";
                    }
                }
            }
        }

        $parametros_de_vista = [
            "token"       => $token,
            "error"       => $error,
            "exito_envio" => $exito_envio
        ];

        Response::render($this->viewDir(__NAMESPACE__), 'restablecer_contrasena', $parametros_de_vista);
    }

    // =========================================================================
    // MÓDULO MI PERFIL (ACCESIBLE PARA CLIENTE, AGENTE Y ADMIN)
    // =========================================================================
    public function actionPerfil()
    {
        SessionController::onlyLogin();
        static::path();

        $id_usuario = $_SESSION['USER']['id_usuario'];
        $userModel  = new UserModel();
        $usuario    = $userModel->obtenerPorId($id_usuario);

        $error_datos    = '';
        $exito_datos    = '';
        $error_password = '';
        $exito_password = '';
        $error_eliminar = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $accion = $_POST['accion'] ?? '';

            // --- FORMULARIO 1: ACTUALIZAR NOMBRE, APELLIDO Y EMAIL ---
            if ($accion === 'actualizar_datos') {
                $nombre   = trim($_POST['nombre'] ?? '');
                $apellido = trim($_POST['apellido'] ?? '');
                $email    = trim($_POST['email'] ?? '');

                if (empty($nombre) || empty($apellido) || empty($email)) {
                    $error_datos = "El nombre, apellido y correo electrónico son obligatorios.";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error_datos = "El formato del correo electrónico no es válido.";
                } else {
                    // Verificamos que el nuevo email no pertenezca a otro usuario activo
                    $usuarioConMismoEmail = $userModel->buscarPorEmail($email);
                    if ($usuarioConMismoEmail && $usuarioConMismoEmail->id != $id_usuario) {
                        $error_datos = "Ese correo electrónico ya está registrado por otro usuario.";
                    } else {
                        $datosActualizar = [
                            'nombre'   => $nombre,
                            'apellido' => $apellido,
                            'email'    => $email
                        ];

                        if ($userModel->actualizarPerfil($id_usuario, $datosActualizar)) {
                            $_SESSION['USER']['name']     = $nombre;
                            $_SESSION['USER']['lastName'] = $apellido;
                            $_SESSION['USER']['mail']     = $email;
                            $usuario = $userModel->obtenerPorId($id_usuario);
                            $exito_datos = "Tus datos personales y correo fueron actualizados correctamente.";
                        } else {
                            $error_datos = "Hubo un error al actualizar los datos.";
                        }
                    }
                }
            }

            // --- FORMULARIO 2: CAMBIAR CONTRASEÑA ---
            elseif ($accion === 'cambiar_password') {
                $password_actual  = $_POST['password_actual'] ?? '';
                $password_nueva   = $_POST['password_nueva'] ?? '';
                $password_confirm = $_POST['password_confirm'] ?? '';

                if (empty($password_actual) || empty($password_nueva) || empty($password_confirm)) {
                    $error_password = "Todos los campos de contraseña son obligatorios.";
                } elseif (!password_verify($password_actual, $usuario->password)) {
                    $error_password = "La contraseña actual ingresada es incorrecta.";
                } elseif (strlen($password_nueva) < 8 || !preg_match('/[A-Z]/', $password_nueva) || !preg_match('/[0-9]/', $password_nueva) || !preg_match('/[\W_]/', $password_nueva)) {
                    $error_password = "La nueva contraseña debe tener al menos 8 caracteres, una mayúscula, un número y un símbolo.";
                } elseif ($password_nueva !== $password_confirm) {
                    $error_password = "Las contraseñas nuevas no coinciden.";
                } else {
                    $passwordHasheada = password_hash($password_nueva, PASSWORD_DEFAULT);

                    if ($userModel->actualizarPassword($id_usuario, $passwordHasheada)) {
                        $usuario = $userModel->obtenerPorId($id_usuario);
                        $exito_password = "Tu contraseña ha sido actualizada con éxito.";
                    } else {
                        $error_password = "Hubo un error al guardar la nueva contraseña.";
                    }
                }
            }

            // --- FORMULARIO 3: ELIMINAR PROPIA CUENTA (BORRADO LÓGICO) ---
            elseif ($accion === 'eliminar_cuenta') {
                $password_confirmar = $_POST['password_eliminar'] ?? '';

                if (empty($password_confirmar)) {
                    $error_eliminar = "Debés ingresar tu contraseña actual para confirmar la baja de la cuenta.";
                } elseif (!password_verify($password_confirmar, $usuario->password)) {
                    $error_eliminar = "La contraseña ingresada es incorrecta. No se eliminó la cuenta.";
                } else {
                    if ($userModel->eliminarLogico($id_usuario, $id_usuario)) {
                        // Cerramos la sesión por completo y redirigimos al login
                        session_unset();
                        session_destroy();
                        header("Location: /DeskFlow/account/login");
                        exit;
                    } else {
                        $error_eliminar = "Hubo un error al procesar la baja de tu cuenta.";
                    }
                }
            }
        }

        // Definimos a qué portal debe apuntar el botón "Volver" según el rol (RN01)
        $rol = SessionController::getRol();
        if ($rol == 1) {
            $url_volver = self::$path . 'cliente';
        } elseif ($rol == 2) {
            $url_volver = self::$path . 'agente';
        } elseif ($rol == 3) {
            $url_volver = self::$path . 'admin';
        } else {
            $url_volver = self::$path . 'home';
        }

        $parametros_de_vista = [
            "usuario"        => $usuario,
            "url_volver"     => $url_volver,
            "error_datos"    => $error_datos,
            "exito_datos"    => $exito_datos,
            "error_password" => $error_password,
            "exito_password" => $exito_password,
            "error_eliminar" => $error_eliminar
        ];

        Response::render($this->viewDir(__NAMESPACE__), 'perfil', $parametros_de_vista);
    }
}