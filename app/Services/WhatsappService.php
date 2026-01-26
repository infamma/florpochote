<?php

namespace App\Services;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    protected $twilio;
    protected $from;

    public function __construct()
    {
        try {
            $sid = config('services.twilio.sid');
            $token = config('services.twilio.token');
            $this->from = config('services.twilio.from');

            if (!empty($sid) && !empty($token)) {
                $this->twilio = new Client($sid, $token);
            }
        } catch (\Exception $e) {
            Log::error('Error inicializando Twilio: ' . $e->getMessage());
            $this->twilio = null;
        }
    }

    public function sendTemplate($to, array $variables, $contentSid = null)
    {
        if (!$this->twilio) {
            Log::warning('Intento de enviar WhatsApp sin cliente Twilio configurado.');
            return false;
        }

        // CORRECCIÓN PRINCIPAL:
        // Si no se recibe un ID de plantilla (null), usar el del archivo de configuración (.env)
        if (empty($contentSid)) {
            $contentSid = config('services.twilio.content_sid');
        }

        try {
            // Asegurar prefijo whatsapp: en destinatario
            $to = preg_replace('/^whatsapp:/', '', $to); // Limpiar por si acaso
            $to = 'whatsapp:' . $to;

            // Asegurar prefijo whatsapp: en remitente
            $from = $this->from;
            $from = preg_replace('/^whatsapp:/', '', $from); // Limpiar por si acaso
            $from = 'whatsapp:' . $from;

            $params = [
                "from" => $from
            ];

            if (!empty($contentSid)) {
                // AQUI ESTA LA MAGIA: Usamos la API de Contenido con el ID de la plantilla
                $params["contentSid"] = $contentSid;
                $params["contentVariables"] = json_encode($variables);
                
                Log::info("Enviando Template WhatsApp [{$contentSid}] Para: {$to}");
                // AGREGADO: Ver el JSON exacto que enviamos
                Log::info("Payload Variables JSON: " . $params["contentVariables"]);

            } else {
                // Este bloque solo se ejecuta si NO hay ID de plantilla en el .env
                // Esto fallará (Error 63016) si es una notificación fuera de la ventana de 24h
                $body = "Nueva Reserva de {$variables['1']}.\nFecha: {$variables['2']}";
                $params["body"] = $body;
                
                Log::warning("ALERTA: Enviando mensaje de texto libre. Esto fallará si no es respuesta directa al usuario.");
            }
            
            $this->twilio->messages->create($to, $params);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Error Twilio: ' . $e->getMessage());
            return false;
        }
    }
}