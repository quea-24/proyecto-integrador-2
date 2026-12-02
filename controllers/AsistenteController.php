<?php
// controllers/AsistenteController.php
// Controlador del Asistente de IA Operativo y Predictivo ("Q Díaz IA")

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/AsistenteIA.php';

class AsistenteController extends Controller {
    private AsistenteIA $model;

    public function __construct() {
        $this->model = new AsistenteIA();
    }

    /**
     * Centro de Inteligencia y Análisis Predictivo
     */
    public function index(): void {
        $this->requireLogin();
        $analisis = $this->model->getAnalisisFuturo();
        $this->view('asistente/index', compact('analisis'));
    }

    /**
     * Endpoint JSON para responder consultas en lenguaje natural del chat IA
     */
    public function preguntar(): void {
        if (empty($_SESSION['usuario_id'])) {
            header('Content-Type: application/json');
            http_response_code(401);
            echo json_encode(['respuesta_html' => 'Sesión expirada. Inicie sesión nuevamente.']);
            return;
        }

        $pregunta = trim($_POST['pregunta'] ?? ($_GET['pregunta'] ?? ''));
        $res = $this->model->responderPregunta($pregunta);

        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
    }
}
