<x-app-layout>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <header class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-white">Haz tu Reserva</h1>
            <p class="mt-4 text-lg text-gray-400 max-w-3xl mx-auto">
                Completa el siguiente formulario y nuestro equipo confirmará tu solicitud a la brevedad.
            </p>
        </header>

        <div class="max-w-4xl mx-auto bg-gray-900/50 backdrop-blur-sm p-6 sm:p-8 rounded-2xl shadow-2xl border border-gray-700" x-data="reservationForm()">
            
            {{-- BLOQUE DE MENSAJE DE ÉXITO --}}
            <div x-show="successMessage" x-cloak class="text-center py-12">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 mb-6">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">¡Solicitud Enviada!</h3>
                <p class="text-gray-300 text-lg mb-8" x-text="successMessage"></p>
                <div class="text-gray-400 text-sm">
                    Revisa tu correo electrónico para más detalles. Te contactaremos pronto.
                </div>
                <button @click="successMessage = ''; formData.customer_name = '';" class="mt-8 bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                    Hacer otra reserva
                </button>
            </div>

            {{-- FORMULARIO (Se oculta si hay successMessage) --}}
            <div x-show="!successMessage" x-transition>

                {{-- 1. REEMPLAZA EL BLOQUE IF/MODAL ANTIGUO POR ESTE NUEVO BLOQUE --}}
                @if(isset($menuUrl) && $menuUrl)
                    <div x-data="{ menuOpen: false }" class="mb-8 text-center bg-gray-800/50 p-4 rounded-xl border border-gray-600">
                        <p class="text-gray-300 mb-2">¿Quieres consultar los platillos disponibles?</p>
                        <button @click="menuOpen = true" type="button" class="text-teal-400 font-bold hover:text-teal-300 underline uppercase tracking-wide">
                            Ver Menú del Restaurante
                        </button>
                        
                        {{-- Modal Flotante Independiente --}}
                        <div x-show="menuOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black/95 p-0 sm:p-4 backdrop-blur-sm" style="display: none;">
                            <div class="relative w-full h-full sm:h-[90vh] max-w-5xl bg-gray-900 rounded-lg flex flex-col shadow-2xl overflow-hidden border border-gray-700">
                                <div class="bg-gray-800 p-3 flex justify-between items-center border-b border-gray-700">
                                    <span class="text-white font-bold">Menú</span>
                                    <button @click="menuOpen = false" type="button" class="bg-red-600 hover:bg-red-700 text-white text-sm font-bold px-4 py-2 rounded transition-colors">CERRAR ✕</button>
                                </div>
                                <div class="flex-1 bg-gray-800 relative">
                                    <iframe src="{{ $menuUrl }}" class="w-full h-full absolute inset-0 bg-white"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                {{-- FIN DEL NUEVO BLOQUE DE MENÚ --}}

                <form @submit.prevent="submitForm">
                @csrf

                <!-- ================================================== -->
                <!-- SECCIÓN 1: DATOS DEL CLIENTE (OBLIGATORIO) -->
                <!-- ================================================== -->
                <fieldset class="space-y-6">
                    <legend class="form-legend">1. Tus Datos de Contacto</legend>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="customer_name" class="form-label">Nombre Completo</label>
                            <input type="text" id="customer_name" x-model="formData.customer_name" class="form-input" required>
                        </div>
                        <div>
                            <label for="customer_phone" class="form-label">Teléfono de Contacto</label>
                            <input type="tel" id="customer_phone" x-model="formData.customer_phone" class="form-input" required>
                        </div>
                    </div>
                    <div>
                        <label for="customer_email" class="form-label">Correo Electrónico</label>
                        <input type="email" id="customer_email" x-model="formData.customer_email" class="form-input" required>
                    </div>
                    <div>
                        <label for="reservation_date" class="form-label">Fecha de Reservación</label>
                        <input type="date" id="reservation_date" x-model="formData.reservation_date" :min="today" class="form-input" required>
                    </div>
                    <div>
                        <label for="estimated_arrival_time" class="form-label">Hora de llegada / servicio</label>
                        <input type="time" id="estimated_arrival_time" x-model="formData.estimated_arrival_time" class="form-input" required>
                    </div>
                </fieldset>

                <!-- ================================================== -->
                <!-- SECCIÓN 2: TIPO DE SERVICIO A RESERVAR -->
                <!-- ================================================== -->
                <fieldset class="space-y-6">
                    <legend class="form-legend">2. Servicio a Reservar</legend>
                    <div>
                        <label for="service_type" class="form-label">Selecciona el tipo de servicio</label>
                        <select id="service_type" x-model="formData.service_type" class="form-input" required>
                            <option value="" disabled>-- Elige una opción --</option>
                            <option value="cabaña">Servicio de Cabañas</option>
                            <option value="restaurante">Servicio de Restaurante</option>
                            <option value="tour_guiado">Tours Guiados</option>
                            <option value="alquiler_local">Alquiler de todo el Local</option>
                            <option value="actividad_naturaleza">Actividades en la Naturaleza</option>
                            <option value="actividad_equipo">Actividades para Equipos de Trabajo</option>
                        </select>
                    </div>
                </fieldset>

                <!-- ================================================== -->
                <!-- SECCIÓN 3: DETALLE POR TIPO DE SERVICIO (DINÁMICO) -->
                <!-- ================================================== -->
                <div x-show="formData.service_type" x-transition>
                    <fieldset class="space-y-6">
                        <legend class="form-legend">3. Detalles del Servicio</legend>

                        <!-- A) SERVICIO DE CABAÑAS -->
                        <div x-show="formData.service_type === 'cabaña'" class="form-dynamic-section">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="cabin_type" class="form-label">Tipo de Cabaña</label>
                                    <select id="cabin_type" x-model="formData.details.cabin_type" class="form-input">
                                        <option value="">Seleccione...</option>
                                        <option value="con_aire">Con Aire Acondicionado ($100)</option>
                                        <option value="sin_aire">Sin Aire Acondicionado ($60)</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="cabin_quantity" class="form-label">Cantidad de Cabañas</label>
                                    <input type="number" id="cabin_quantity" x-model="formData.details.cabin_quantity" class="form-input" min="1">
                                </div>
                                <div>
                                    <label for="check_in_date" class="form-label">Fecha de Ingreso</label>
                                    <input type="date" id="check_in_date" x-model="formData.details.check_in_date" :min="today" class="form-input">
                                </div>
                                <div>
                                    <label for="check_out_date" class="form-label">Fecha de Salida</label>
                                    <input type="date" id="check_out_date" x-model="formData.details.check_out_date" :min="formData.details.check_in_date || today" class="form-input">
                                </div>
                            </div>
                            <div>
                                <label for="number_of_adults" class="form-label">Número de Personas por Cabaña</label>
                                <input type="number" id="number_of_adults" x-model="formData.details.number_of_adults" class="form-input" min="1">
                            </div>
                            <div>
                                <label for="cabin_obs" class="form-label">Observaciones Especiales</label>
                                <textarea id="cabin_obs" x-model="formData.details.cabin_observations" rows="3" class="form-input"></textarea>
                            </div>
                        </div>

                        <!-- B) SERVICIO DE RESTAURANTE -->
                        <div x-show="formData.service_type === 'restaurante'" class="form-dynamic-section" x-data="{ showMenuModal: false }">
                            
                            {{-- Nuevo Header con Botón de Menú --}}
                            <div class="flex justify-between items-center mb-4">
                                <h4 class="text-lg font-medium text-teal-400">Detalles de Restaurante</h4>
                                @if(isset($menuUrl) && $menuUrl)
                                    <button type="button" @click="showMenuModal = true" class="text-sm bg-teal-600 hover:bg-teal-500 text-white py-1 px-3 rounded shadow transition-colors flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        Ver Menú
                                    </button>
                                    
                                    {{-- Modal inline (usando fixed para salir del flujo) --}}
                                    <template x-teleport="body">
                                        <div x-show="showMenuModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 backdrop-blur-sm p-4">
                                            <div class="bg-white w-full max-w-5xl h-[85vh] rounded-lg shadow-2xl flex flex-col relative" @click.outside="showMenuModal = false">
                                                <button @click="showMenuModal = false" class="absolute -top-4 -right-4 bg-red-600 text-white rounded-full p-2 hover:bg-red-700 shadow-lg z-50">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </button>
                                                <div class="flex-1 bg-gray-100 rounded-lg overflow-hidden">
                                                    <iframe src="{{ $menuUrl }}" class="w-full h-full" frameborder="0"></iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                @endif
                            </div>

                            {{-- Campos existentes --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="resto_people" class="form-label">Número de Personas</label>
                                    <input type="number" id="resto_people" x-model="formData.number_of_people" class="form-input" min="1">
                                </div>
                                <div>
                                    <label for="resto_area" class="form-label">Preferencia de Área</label>
                                    <select id="resto_area" x-model="formData.details.area_preference" class="form-input">
                                        <option value="area_abierta">Área Abierta</option>
                                        <option value="area_techada">Área Techada</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label for="resto_reason" class="form-label">Motivo de la Reserva (Opcional)</label>
                                <select id="resto_reason" x-model="formData.details.reservation_reason" class="form-input">
                                    <option value="">Ninguno</option>
                                    <option value="familiar">Familiar</option>
                                    <option value="cumpleaños">Cumpleaños</option>
                                    <option value="reunion">Reunión</option>
                                    <option value="otro">Otro</option>
                                </select>
                            </div>
                        </div>

                        <!-- C) TOURS GUIADOS -->
                        <div x-show="formData.service_type === 'tour_guiado'" class="form-dynamic-section">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="tour_type" class="form-label">Tipo de Tour</label>
                                    <select id="tour_type" x-model="formData.details.tour_type" class="form-input">
                                        <option value="senderismo">Senderismo</option>
                                        <option value="ecologico">Tour Ecológico</option>
                                        <option value="observacion">Observación de Naturaleza</option>
                                        <option value="otro">Otro</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="tour_people" class="form-label">Número de Personas</label>
                                    <input type="number" id="tour_people" x-model="formData.number_of_people" class="form-input" min="1">
                                </div>
                                <div>
                                    <label class="form-label">¿Incluye Guía?</label>
                                    <div class="flex items-center space-x-4 mt-2">
                                        <label><input type="radio" x-model="formData.details.includes_guide" value="si" name="guide"> Sí</label>
                                        <label><input type="radio" x-model="formData.details.includes_guide" value="no" name="guide"> No</label>
                                    </div>
                                </div>
                                <div>
                                    <label for="tour_difficulty" class="form-label">Nivel de Dificultad</label>
                                    <select id="tour_difficulty" x-model="formData.details.difficulty" class="form-input">
                                        <option value="bajo">Bajo</option>
                                        <option value="medio">Medio</option>
                                        <option value="alto">Alto</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- D) ALQUILER DE TODO EL LOCAL -->
                        <div x-show="formData.service_type === 'alquiler_local'" class="form-dynamic-section">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="event_people" class="form-label">Cantidad Estimada de Personas</label>
                                    <input type="number" id="event_people" x-model="formData.number_of_people" class="form-input" min="1">
                                </div>
                                <div>
                                    <label for="event_time_from" class="form-label">Horario (Desde)</label>
                                    <input type="time" id="event_time_from" x-model="formData.details.time_from" class="form-input">
                                </div>
                                <div>
                                    <label for="event_time_to" class="form-label">Horario (Hasta)</label>
                                    <input type="time" id="event_time_to" x-model="formData.details.time_to" class="form-input">
                                </div>
                            </div>
                            <div>
                                <label for="event_type" class="form-label">Tipo de Evento</label>
                                <select id="event_type" x-model="formData.details.event_type" class="form-input">
                                    <option value="privado">Privado</option>
                                    <option value="empresarial">Empresarial</option>
                                    <option value="social">Social</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Servicios Adicionales Requeridos</label>
                                <div class="mt-2 space-y-2">
                                    <label class="flex items-center"><input type="checkbox" x-model="formData.details.extra_services" value="restaurante" class="mr-2"> Restaurante</label>
                                    <label class="flex items-center"><input type="checkbox" x-model="formData.details.extra_services" value="actividades" class="mr-2"> Actividades</label>
                                    <label class="flex items-center"><input type="checkbox" x-model="formData.details.extra_services" value="decoracion" class="mr-2"> Decoración</label>
                                    <label class="flex items-center"><input type="checkbox" x-model="formData.details.extra_services" value="otros" class="mr-2"> Otros (especificar en comentarios)</label>
                                </div>
                            </div>
                        </div>

                        <!-- E) ACTIVIDADES EN LA NATURALEZA -->
                        <div x-show="formData.service_type === 'actividad_naturaleza'" class="form-dynamic-section">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="nature_activity" class="form-label">Actividad Seleccionada</label>
                                    <select id="nature_activity" x-model="formData.details.activity" class="form-input">
                                        <option value="caminatas">Caminatas</option>
                                        <option value="juegos_aire_libre">Juegos al Aire Libre</option>
                                        <option value="recreativas">Actividades Recreativas</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="nature_participants" class="form-label">Número de Participantes</label>
                                    <input type="number" id="nature_participants" x-model="formData.number_of_people" class="form-input" min="1">
                                </div>
                            </div>
                            <div>
                                <label for="nature_age" class="form-label">Edad Promedio del Grupo</label>
                                <input type="text" id="nature_age" x-model="formData.details.average_age" class="form-input">
                            </div>
                        </div>

                        <!-- F) ACTIVIDADES PARA EQUIPOS DE TRABAJO -->
                        <div x-show="formData.service_type === 'actividad_equipo'" class="form-dynamic-section">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="team_company" class="form-label">Nombre de la Empresa o Grupo</label>
                                    <input type="text" id="team_company" x-model="formData.details.company_name" class="form-input">
                                </div>
                                <div>
                                    <label for="team_participants" class="form-label">Número de Participantes</label>
                                    <input type="number" id="team_participants" x-model="formData.number_of_people" class="form-input" min="1">
                                </div>
                            </div>
                            <div>
                                <label for="team_activity_type" class="form-label">Tipo de Actividad</label>
                                <select id="team_activity_type" x-model="formData.details.activity_type" class="form-input">
                                    <option value="integracion">Integración</option>
                                    <option value="liderazgo">Liderazgo</option>
                                    <option value="recreacion">Recreación</option>
                                </select>
                            </div>
                            <div>
                                <label for="team_objective" class="form-label">Objetivo de la Actividad</label>
                                <textarea id="team_objective" x-model="formData.details.activity_objective" rows="3" class="form-input"></textarea>
                            </div>
                            <div>
                                <label class="form-label">¿Incluye Alimentación?</label>
                                <div class="flex items-center space-x-4 mt-2">
                                    <label><input type="radio" x-model="formData.details.includes_food" value="si" name="food"> Sí</label>
                                    <label><input type="radio" x-model="formData.details.includes_food" value="no" name="food"> No</label>
                                </div>
                            </div>
                        </div>

                    </fieldset>
                </div>

                <!-- ================================================== -->
                <!-- SECCIÓN 4: COMENTARIOS Y ENVÍO -->
                <!-- ================================================== -->
                <fieldset>
                    <legend class="form-legend">4. Comentarios Adicionales</legend>
                    <div>
                        <label for="customer_comments" class="form-label">¿Algo más que debamos saber?</label>
                        <textarea id="customer_comments" x-model="formData.customer_comments" rows="4" class="form-input" placeholder="Alergias, solicitudes especiales, etc."></textarea>
                    </div>
                    <!-- FIN: Comentarios Adicionales -->
                </fieldset>

                <!-- Mensaje de Error General -->
                <div x-show="errors.general" x-transition class="bg-red-500/10 border border-red-500 text-red-300 px-4 py-3 rounded-lg text-center">
                    <p x-text="errors.general"></p>
                </div>

                <!-- Botón de Envío -->
                <div class="flex justify-end pt-6 border-t border-gray-700">
                    <button type="submit" :disabled="loading" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg">
                        <span x-show="!loading">Enviar Solicitud de Reserva</span>
                        <span x-show="loading">Enviando...</span>
                    </button>
                </div>

                </form> {{-- Cierre del formulario (Línea ~330) --}}

            </div> {{-- FIN DEL DIV QUE OCULTA EL FORMULARIO (Línea ~668) --}}
        </div>
    </div>

    @push('styles')
    <style>
        .form-legend {
            font-size: 1.25rem; /* text-xl */
            font-weight: 600; /* font-semibold */
            color: #fff; /* text-white */
            border-bottom: 1px solid #4b5563; /* border-gray-600 */
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
            width: 100%;
        }
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.875rem; /* text-sm */
            font-weight: 500; /* font-medium */
            color: #d1d5db; /* text-gray-300 */
        }
        .form-input {
            display: block;
            width: 100%;
            padding: 0.75rem 1rem;
            color: #e5e7eb; /* text-gray-200 */
            background-color: rgba(31, 41, 55, 0.8); /* bg-gray-800 con opacidad */
            border: 1px solid #4b5563; /* border-gray-600 */
            border-radius: 0.5rem; /* rounded-lg */
            transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }
        .form-input:focus {
            background-color: #1f2937; /* bg-gray-800 */
            border-color: #14b8a6; /* border-teal-500 */
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(20, 184, 166, 0.25);
        }
        .form-dynamic-section {
            background-color: rgba(55, 65, 81, 0.5); /* bg-gray-700/50 */
            padding: 1.5rem;
            border-radius: 0.75rem; /* rounded-xl */
            border: 1px solid #374151; /* border-gray-700 */
            space-y: 1.5rem;
        }
        /* Estilos para el date/time picker icon en Chrome/Edge */
        .form-input::-webkit-calendar-picker-indicator {
            filter: invert(0.8);
            cursor: pointer;
        }
        /* Estilos para radio y checkbox */
        input[type="radio"], input[type="checkbox"] {
            background-color: #374151;
            border-color: #4b5563;
            border-radius: 9999px; /* Para radios redondos */
        }
        input[type="checkbox"] {
            border-radius: 0.25rem; /* Para checkboxes cuadrados */
        }
        input[type="radio"]:checked, input[type="checkbox"]:checked {
            background-color: #0d9488; /* teal-600 */
            border-color: #0d9488;
        }
        input[type="radio"]:focus, input[type="checkbox"]:focus {
            ring: 2px;
            ring-color: #14b8a6;
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        function reservationForm() {
            const today = new Date().toISOString().split('T')[0];

            return {
                // Propiedades de datos
                formData: {
                    customer_name: '',
                    customer_phone: '',
                    customer_email: '',
                    service_type: '',
                    reservation_date: '',
                    estimated_arrival_time: '',
                    number_of_people: 1,
                    customer_comments: '',
                    details: {},
                },
                services: @json($services),
                today: today,
                loading: false,
                errors: {},
                successMessage: '',

                // Método de inicialización
                init() {
                    this.$watch('formData.service_type', (newService) => {
                        // Limpia los detalles y errores cuando cambia el servicio
                        this.formData.details = {};
                        this.errors = {};

                        // Asigna valores por defecto según el tipo de servicio
                        switch (newService) {
                            case 'cabaña':
                                this.formData.details = {
                                    cabin_type: 'matrimonial',
                                    cabin_quantity: 1,
                                    check_in_date: '',
                                    check_out_date: '',
                                    number_of_adults: 1,
                                    cabin_observations: ''
                                };
                                break;
                            case 'restaurante':
                                this.formData.details = {
                                    area_preference: 'any',
                                    reservation_reason: 'none'
                                };
                                this.formData.number_of_people = 1;
                                break;
                            case 'tour_guiado':
                                this.formData.details = {
                                    tour_type: 'senderismo',
                                    includes_guide: 'si',
                                    difficulty: 'media'
                                };
                                this.formData.number_of_people = 1;
                                break;
                            case 'alquiler_local':
                                this.formData.details = {
                                    time_from: '09:00',
                                    time_to: '17:00',
                                    event_type: 'reunion_familiar',
                                    extra_services: []
                                };
                                this.formData.number_of_people = 10;
                                break;
                            case 'actividad_naturaleza':
                                this.formData.details = {
                                    activity: 'kayak'
                                };
                                this.formData.number_of_people = 1;
                                break;
                        }
                    });
                },

                // Método para enviar el formulario
                async submitForm() {
                    this.loading = true;
                    this.errors = {};
                    this.successMessage = '';

                    const payload = this.formData;

                    try {
                        const response = await fetch('{{ route('reservations.store') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify(payload)
                        });

                        if (!response.ok) {
                            if (response.status === 422) {
                                const data = await response.json();
                                this.errors = data.errors;
                            } else {
                                this.errors = {
                                    'general': ['Ocurrió un error en el servidor. Por favor, inténtalo más tarde.']
                                };
                            }
                            throw new Error('Error en la validación o en el servidor.');
                        }

                        const result = await response.json();
                        this.successMessage = result.message;
                        
                        // Opcional: resetear el formulario después de un envío exitoso
                        // this.formData = { ... };

                    } catch (error) {
                        console.error('Error al enviar el formulario:', error);
                        if (!Object.keys(this.errors).length) {
                             this.errors = { 'general': ['No se pudo enviar el formulario. Revisa tu conexión.'] };
                        }
                    } finally {
                        this.loading = false;
                    }
                }
            };
        }
    </script>
    @endpush
</x-app-layout>