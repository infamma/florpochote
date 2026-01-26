<?php

    namespace App\Http\Controllers\Web;

    use App\Http\Controllers\Controller;
    use App\Mail\NewReservationAdminNotification;
    use App\Models\Reservation;
    use App\Models\Service;
    use App\Models\Setting;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Log;
    use Illuminate\Support\Facades\Mail;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\Validation\Rule;
    use App\Services\WhatsappService;

    class ReservationController extends Controller
    {
        protected $whatsappService;

        public function __construct(WhatsappService $whatsappService)
        {
            $this->whatsappService = $whatsappService;
        }

        public function create()
        {
            $services = Service::where('is_visible', true)->orderBy('order')->get();
            $menuPath = Setting::where('key', 'restaurant_menu')->value('value');
            $menuUrl = $menuPath ? asset('storage/' . $menuPath) : null;

            return view('web.reservations.create', compact('services', 'menuUrl'));
        }

        public function store(Request $request)
        {
            // 1. VALIDACIÓN ACTUALIZADA
            $validator = Validator::make($request->all(), [
                'customer_name' => 'required|string|max:255',
                'customer_phone' => 'required|string|max:20',
                'customer_email' => 'required|email|max:255',
                // Se agregan todos los tipos que maneja el frontend
                'service_type' => 'required|string|in:cabaña,restaurante,tour_guiado,alquiler_local,actividad_naturaleza,actividad_equipo,hotel,evento_privado,catering',
                'reservation_date' => 'required|date|after_or_equal:today',
                'estimated_arrival_time' => 'nullable|string',
                'number_of_people' => 'nullable|integer|min:1',
                // Se permite array para recibir el JSON del frontend
                'details' => 'nullable|array', 
                'customer_comments' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            try {
                // 2. CREAR RESERVA
                $reservation = Reservation::create([
                    'customer_name' => $request->customer_name,
                    'customer_phone' => $request->customer_phone,
                    'customer_email' => $request->customer_email,
                    'service_type' => $request->service_type,
                    'reservation_date' => $request->reservation_date,
                    'estimated_arrival_time' => $request->estimated_arrival_time,
                    'number_of_people' => $request->number_of_people,
                    'customer_comments' => $request->customer_comments,
                    'details' => $request->details, // Guardamos el objeto tal cual
                    'status' => 'pending',
                ]);

                // === NOTIFICACIÓN WHATSAPP (CON DEBUG) ===
                try {
                    $adminPhone = config('services.twilio.admin_phone');
                    
                    Log::info('--- INICIO INTENTO WHATSAPP ---');
                    
                    if ($this->whatsappService && $adminPhone) {
                        
                        // A) Formatear detalles (Array a Texto)
                        $detallesTexto = 'Sin detalles adicionales';
                        if (!empty($reservation->details) && is_array($reservation->details)) {
                            $listaDetalles = [];
                            foreach ($reservation->details as $key => $value) {
                                // Limpiamos claves como "tipo_cama" a "Tipo Cama"
                                $claveLimpia = ucfirst(str_replace('_', ' ', $key));
                                // Si el valor es verdadero (checkbox), ponemos Sí, si no el valor
                                $valorLimpio = ($value === true || $value === 'on') ? 'Sí' : $value;
                                $listaDetalles[] = "$claveLimpia: $valorLimpio";
                            }
                            // FIX: Twilio rechaza \n en variables de encabezado. Usamos ", " para separar.
                            $detallesTexto = implode(", ", $listaDetalles);
                        }

                        // B) Formatear Tipo de Servicio
                        $tipoServicio = ucwords(str_replace('_', ' ', $reservation->service_type));

                        // C) Mapeo EXACTO según tu plantilla (1 al 9)
                        // IMPORTANTE: Todas las variables deben ser cadenas de texto (string)
                        $variablesWhatsapp = [
                            '1' => (string) $reservation->customer_name,
                            '2' => (string) $reservation->customer_phone,
                            '3' => (string) $reservation->customer_email,
                            '4' => (string) $tipoServicio,
                            '5' => (string) $reservation->reservation_date->format('d/m/Y'),
                            '6' => (string) ($reservation->estimated_arrival_time ?? 'No especificada'),
                            '7' => (string) $reservation->number_of_people,
                            '8' => (string) $detallesTexto, // Ahora sin saltos de línea para evitar error 400
                            '9' => (string) ($reservation->customer_comments ?? 'Ninguno')
                        ];

                        $enviado = $this->whatsappService->sendTemplate(
                            $adminPhone,
                            $variablesWhatsapp
                        );
                        
                        if ($enviado) {
                            Log::info('ÉXITO: WhatsApp enviado correctamente.');
                        } else {
                            Log::error('FALLO: El servicio de WhatsApp devolvió false.');
                        }
                    } else {
                         Log::warning('SALTO: Servicio no disponible o teléfono admin vacío.');
                    }
                    Log::info('--- FIN INTENTO WHATSAPP ---');

                } catch (\Exception $e) {
                    Log::error("EXCEPCIÓN WhatsApp Reserva #{$reservation->id}: " . $e->getMessage());
                }

                // === NOTIFICACIÓN EMAIL (Aislada) ===
                try {
                    $adminEmail = env('ADMIN_EMAIL_RECIPIENT');
                    if ($adminEmail) {
                        Mail::to($adminEmail)->send(new NewReservationAdminNotification($reservation));
                    }
                } catch (\Exception $e) {
                    Log::error("Fallo Email Reserva #{$reservation->id}: " . $e->getMessage());
                }

                // 3. RESPUESTA EXITOSA
                return response()->json([
                    'message' => '¡Tu solicitud de reserva ha sido recibida con éxito!',
                    'reservation_id' => $reservation->id
                ], 200);

            } catch (\Exception $e) {
                Log::error('Error crítico guardando reserva: ' . $e->getMessage());
                return response()->json([
                    'message' => 'Ocurrió un error al procesar tu solicitud.',
                    'error' => $e->getMessage()
                ], 500);
            }
        }
    }