<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Integración PSE - Formulario de Pago</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            /* Nueva paleta de colores naranja/rojo */
            --primary-color: #FFA726;
            --primary-variant: #FF8F00;
            --secondary-color: #FF5722;
            --secondary-variant: #E64A19;
            --accent-color: #4CAF50;
            --danger-color: #FF5722;
            --warning-color: #FFA726;
            --light-bg: #FFFBE9E7;
            --card-shadow: 0 8px 24px rgba(255, 167, 38, 0.15);

            /* Colores de superficie */
            --surface: #FFFFFF;
            --background: #FAFAFA;
            --gray-100: #F5F5F5;
            --gray-200: #EEEEEE;
            --gray-300: #E0E0E0;
            --gray-700: #616161;
            --gray-800: #424242;
        }

        body {
            background: linear-gradient(135deg, #FFF3E0 0%, #FFFBE9E7 100%);
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
            min-height: 100vh;
            padding: 20px 0;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 0 !important;
            padding: 1.5rem;
            position: relative;
        }

        .card-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }

        .card-title {
            margin: 0;
            font-size: 1.4rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title i {
            font-size: 1.2em;
        }

        .form-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .form-label i {
            color: var(--primary-color);
            font-size: 0.9em;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 12px 16px;
            border: 2px solid #e0e6ed;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(255, 167, 38, 0.2);
        }

        .form-check-input {
            width: 1.2em;
            height: 1.2em;
            margin-top: 0.1em;
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .form-check-label {
            margin-left: 8px;
            color: #2c3e50;
        }

        .btn-primary {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border: none;
            font-weight: 600;
            padding: 14px;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            box-shadow: 0 4px 8px rgba(255, 167, 38, 0.25);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, var(--primary-variant), var(--secondary-variant));
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(255, 167, 38, 0.3);
            color: white;
        }

        .btn-secondary {
            background: linear-gradient(90deg, var(--gray-700), var(--gray-800));
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
        }

        .btn-secondary:hover {
            background: linear-gradient(90deg, #5a6268, #727b84);
            transform: translateY(-2px);
            color: white;
        }

        .loading {
            display: none;
            text-align: center;
            font-size: 0.9rem;
            color: #555;
        }

        #bankAndUserSection {
            background-color: var(--gray-100);
            border: 1px solid var(--gray-300);
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 1.5rem;
        }

        /* Estados de carga */
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.95);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            border-radius: 16px;
            backdrop-filter: blur(4px);
        }

        .skeleton-loading {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
            border-radius: 8px;
            height: 20px;
            margin-bottom: 10px;
        }

        @keyframes loading {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        .btn-loading {
            position: relative;
            overflow: hidden;
        }

        .btn-loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            animation: btnLoading 1.5s infinite;
        }

        @keyframes btnLoading {
            0% {
                left: -100%;
            }

            100% {
                left: 100%;
            }
        }

        /* Animaciones suaves */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }

            100% {
                opacity: 1;
            }
        }

        /* Validación mejorada */
        .is-invalid {
            border-color: var(--danger-color) !important;
        }

        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: 0.35rem;
            font-size: 0.85em;
            color: var(--danger-color);
            font-weight: 500;
        }

        .form-check-input.is-invalid~.form-check-label {
            color: var(--danger-color);
        }

        /* Alertas personalizadas */
        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.25rem;
        }

        .alert-info {
            background-color: #e8f4fd;
            color: #0a58ca;
        }

        .alert-secondary {
            background-color: #f8f9fa;
            color: #495057;
            border-left: 4px solid #6c757d;
        }

        /* Tarjeta de información del cliente */
        #clientInfo {
            background: linear-gradient(135deg, var(--gray-100) 0%, var(--gray-200) 100%);
            border: none;
            border-left: 4px solid var(--primary-color);
        }

        #clientInfo h6 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        #clientInfo p {
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
            color: #2c3e50;
        }

        /* Ticket info */
        #ticketInfo {
            border-left: 4px solid var(--accent-color);
        }

        #ticketInfo h6 {
            color: var(--accent-color);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Información de servicio */
        #servicioInfo {
            border-left: 4px solid var(--secondary-color);
        }

        #servicioInfo h5 {
            color: var(--secondary-color);
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Responsive ajustes */
        @media (max-width: 768px) {
            .card-header h3 {
                font-size: 1.2rem;
            }

            .btn {
                font-size: 1rem;
                padding: 12px;
            }

            .container {
                padding: 0 15px;
            }
        }

        @media (max-width: 576px) {
            .card-header {
                padding: 1.2rem;
            }

            .card-title {
                font-size: 1.1rem;
            }

            .btn {
                font-size: 0.95rem;
                padding: 10px;
            }

            .form-label {
                font-size: 0.95rem;
            }
        }

        /* Mejoras visuales para selects y inputs */
        .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px 12px;
            padding-right: 40px;
        }

        /* Estilo para los radio buttons */
        .form-check-inline {
            margin-right: 1.5rem;
        }

        .form-check-input {
            margin-right: 0.5rem;
        }

        /* Términos y condiciones */
        .form-check {
            display: flex;
            align-items: center;
        }

        .form-check-input {
            margin-top: 0;
        }

        /* Resultado de transacción */
        #transactionResponse .alert {
            border-radius: 12px;
        }

        /* Iconos decorativos */
        .decorative-icon {
            color: var(--secondary-color);
            font-size: 1.1em;
            margin-right: 8px;
        }

        /* Estilos para las tarjetas de tipo de usuario - Diseño compacto */
        .user-type-cards {
            display: flex;
            gap: 1rem;
            margin-top: 0.75rem;
        }

        .user-type-card {
            flex: 1;
            border: 2px solid var(--gray-300);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            background: var(--surface);
            position: relative;
        }

        .user-type-card:hover {
            border-color: var(--primary-color);
            box-shadow: 0 2px 8px rgba(255, 167, 38, 0.15);
        }

        .user-type-card.selected {
            border-color: var(--primary-color);
            background: linear-gradient(135deg, rgba(255, 167, 38, 0.1), rgba(255, 167, 38, 0.05));
            box-shadow: 0 2px 8px rgba(255, 167, 38, 0.2);
        }

        .user-type-card.selected.juridica {
            border-color: var(--secondary-color);
            background: linear-gradient(135deg, rgba(255, 87, 34, 0.1), rgba(255, 87, 34, 0.05));
            box-shadow: 0 2px 8px rgba(255, 87, 34, 0.2);
        }

        .user-type-card .card-content {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .user-type-card .card-icon {
            font-size: 1.5rem;
            color: var(--gray-700);
            transition: color 0.3s ease;
            flex-shrink: 0;
        }

        .user-type-card.selected .card-icon {
            color: var(--primary-color);
        }

        .user-type-card.selected.juridica .card-icon {
            color: var(--secondary-color);
        }

        .user-type-card .card-title {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--gray-800);
            margin: 0;
            transition: color 0.3s ease;
        }

        .user-type-card.selected .card-title {
            color: var(--primary-color);
        }

        .user-type-card.selected.juridica .card-title {
            color: var(--secondary-color);
        }

        /* Responsive para las tarjetas */
        @media (max-width: 576px) {
            .user-type-cards {
                flex-direction: column;
                gap: 0.5rem;
            }

            .user-type-card {
                padding: 0.6rem 0.8rem;
            }

            .user-type-card .card-icon {
                font-size: 1.3rem;
            }

            .user-type-card .card-title {
                font-size: 0.9rem;
            }
        }

        /* Estilos para los logos */
        .logos-header {
            background: var(--surface);
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--gray-200);
            border-radius: 16px 16px 0 0;
        }

        .logos-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 2rem;
            max-width: 400px;
            margin: 0 auto;
        }

        .logo-item {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .logo-inttelgo {
            height: 60px;
            width: auto;
            max-width: 120px;
            object-fit: contain;
        }

        .logo-pse {
            height: 50px;
            width: auto;
            max-width: 100px;
            object-fit: contain;
        }

        .logo-divider {
            width: 2px;
            height: 40px;
            background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
            border-radius: 1px;
            opacity: 0.6;
        }

        /* Responsive para logos */
        @media (max-width: 768px) {
            .logos-header {
                padding: 1.25rem 1.5rem;
            }

            .logos-container {
                gap: 1.5rem;
            }

            .logo-inttelgo {
                height: 50px;
                max-width: 100px;
            }

            .logo-pse {
                height: 40px;
                max-width: 80px;
            }

            .logo-divider {
                height: 30px;
            }
        }

        @media (max-width: 576px) {
            .logos-header {
                padding: 1rem;
            }

            .logos-container {
                gap: 1rem;
                max-width: 300px;
            }

            .logo-inttelgo {
                height: 40px;
                max-width: 80px;
            }

            .logo-pse {
                height: 35px;
                max-width: 70px;
            }

            .logo-divider {
                height: 25px;
                width: 1px;
            }
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <div class="row justify-content-center">

            <div class="col-lg-8 col-md-10">
                <div class="card position-relative">
                    <!-- Overlay de carga general -->
                    <div id="globalLoading" class="loading-overlay" style="display: none;">
                        <div class="text-center">
                            <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status">
                                <span class="visually-hidden">Cargando...</span>
                            </div>
                            <p class="mb-0 fw-semibold">Procesando su solicitud...</p>
                        </div>
                    </div>



                    <div class="card-header text-white">
                        <h3 class="card-title"><i class="fas fa-credit-card"></i> PSE - Pago en Línea</h3>
                    </div>
                    <div class="card-body p-4">
                        <!-- Sección de logos -->
                        <div class="logos-header mb-4">
                            <div class="logos-container">
                                <div class="logo-item">
                                    <img src="mano-inttelgo-150px.svg" alt="Inttelgo Logo" class="logo-inttelgo">
                                </div>
                                <div class="logo-divider"></div>
                                <div class="logo-item">
                                    <img src="Logos PSE_389x380.png" alt="PSE Logo" class="logo-pse">
                                </div>
                            </div>
                        </div>
                        <form id="pseForm" class="needs-validation" novalidate>
                            <!-- Tipo de usuario -->
                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="fas fa-users"></i>Tipo de Usuario *
                                </label>
                                <div id="userTypeContainer">
                                    <div class="user-type-cards">
                                        <div class="user-type-card" data-type="natural" data-value="0" onclick="selectUserType(this)">
                                            <div class="card-content">
                                                <div class="card-icon">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div class="card-title">Persona Natural</div>
                                            </div>
                                        </div>
                                        <div class="user-type-card" data-type="juridica" data-value="1" onclick="selectUserType(this)">
                                            <div class="card-content">
                                                <div class="card-icon">
                                                    <i class="fas fa-building"></i>
                                                </div>
                                                <div class="card-title">Persona Jurídica</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Input oculto para mantener compatibilidad -->
                                    <input type="hidden" name="userType" id="userTypeHidden" required>
                                </div>
                                <div class="invalid-feedback">Por favor seleccione un tipo de usuario</div>
                            </div>
                            <div class="row mb-4">
                                <!-- Tipo de Identificación -->
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label for="tipoIdentificacion" class="form-label">
                                        <i class="fas fa-id-card"></i>Tipo de Identificación *
                                    </label>
                                    <select class="form-select" id="tipoIdentificacion" name="tipoIdentificacion" required>
                                        <option value="">Cargando tipos...</option>
                                    </select>
                                    <div id="tipoLoading" class="loading mt-2">
                                        <div class="spinner-border spinner-border-sm" role="status">
                                            <span class="visually-hidden">Cargando...</span>
                                        </div>
                                        Cargando tipos de identificación...
                                    </div>
                                </div>

                                <!-- Número de Identificación -->
                                <div class="col-md-6">
                                    <label for="numeroIdentificacion" class="form-label">
                                        <i class="fas fa-hashtag"></i>Número de Identificación *
                                    </label>
                                    <input type="text" class="form-control" id="numeroIdentificacion" name="numeroIdentificacion"
                                        placeholder="123456789" required>
                                    <div class="invalid-feedback">Por favor ingrese su número de identificación</div>
                                </div>
                            </div>

                            <!-- Botón para consultar servicio -->
                            <div class="mb-4">
                                <button type="button" class="btn btn-secondary w-100 py-3" id="btnConsultarServicio">
                                    <span class="btn-text"><i class="fas fa-search me-2"></i>Consultar Servicio</span>
                                    <span class="btn-loading-spinner" style="display: none;">
                                        <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                        Consultando...
                                    </span>
                                </button>
                            </div>


                            <div id="clientInfo" class="alert alert-secondary fade-in" style="display:none;">
                                <h6><i class="fas fa-user-circle"></i>Información del Cliente</h6>
                                <div class="mb-2">
                                    <strong>ID Ticket de pago :</strong>
                                    <p id="ticketValue" class="text-break small mb-0"></p>
                                </div>
                                <div class="mb-2">
                                    <strong>Nombre:</strong>
                                    <p id="clientFullName" class="text-break small mb-0"></p>
                                </div>
                                <div class="mb-2">
                                    <strong>Correo:</strong>
                                    <p id="clientEmail" class="text-break small mb-0"></p>
                                </div>
                                <div>
                                    <strong>Teléfono:</strong>
                                    <p id="clientPhone" class="text-break small mb-0"></p>
                                </div>
                            </div>

                            <!-- Info del servicio -->
                            <div id="servicioInfo" class="alert alert-info mt-3 fade-in mb-4" style="display:none;"></div>

                            <!-- Bancos y Tipo de usuario (se muestra después de cargar) -->
                            <div id="bankAndUserSection" style="display:none;">
                                <!-- Skeleton loading para bancos -->
                                <div id="bankSkeleton" style="display: none;">
                                    <div class="skeleton-loading" style="height: 15px; width: 40%; margin-bottom: 8px;"></div>
                                    <div class="skeleton-loading" style="height: 45px; margin-bottom: 15px;"></div>
                                    <div class="skeleton-loading" style="height: 15px; width: 30%; margin-bottom: 8px;"></div>
                                    <div class="skeleton-loading" style="height: 25px; width: 60%;"></div>
                                </div>

                                <!-- Ticket oculto que viaja al backend -->
                                <input type="hidden" class="form-control" id="ticketId" name="ticketId" required readonly>
                                <input type="hidden" class="form-control" id="paymentDescription" name="paymentDescription" required readonly>
                                <input type="hidden" class="form-control" id="amount" name="amount" required readonly>
                                <input type="hidden" class="form-control" id="email" name="email" required readonly>
                                <input type="hidden" class="form-control" id="fullname" name="fullname" required readonly>
                                <input type="hidden" class="form-control" id="phone" name="phone" required readonly>

                                <div id="bankContent">
                                    <div class="mb-4">
                                        <label for="bankSelect" class="form-label">
                                            <i class="fas fa-university"></i>Seleccione su Banco *
                                        </label>
                                        <select class="form-select" id="bankSelect" name="financialInstitutionCode" required>
                                            <option value="">Cargando bancos...</option>
                                        </select>
                                        <div class="invalid-feedback">Por favor seleccione un banco</div>
                                        <div id="bankLoading" class="loading mt-2">
                                            <div class="spinner-border spinner-border-sm" role="status">
                                                <span class="visually-hidden">Cargando...</span>
                                            </div>
                                            Cargando lista de bancos...
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" class="form-control" id="reference2" name="reference2" required readonly>

                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="termsCheck" required>
                                <label class="form-check-label" for="termsCheck">Acepto los términos y condiciones</label>
                                <div class="invalid-feedback">Debe aceptar los términos y condiciones</div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-3 mt-2" id="submitBtn">
                                <span class="btn-text"><i class="fas fa-lock me-2"></i>Pagar con PSE</span>
                                <span class="btn-loading-spinner" style="display: none;">
                                    <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                    Procesando...
                                </span>
                            </button>
                        </form>
                    </div>
                </div>

                <div id="transactionResponse" class="mt-4 fade-in" style="display: none;"></div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Función global para seleccionar tipo de usuario (llamada desde onclick)
        function selectUserType(element) {
            const $element = $(element);
            const cardType = $element.data('type');
            const cardValue = $element.data('value');

            // Remover selección de todas las tarjetas
            $('.user-type-card').removeClass('selected natural juridica');

            // Agregar selección a la tarjeta clickeada
            $element.addClass('selected ' + cardType);

            // Actualizar el input oculto
            $('#userTypeHidden').val(cardValue);

            // Remover estado de error si existía
            $('#userTypeContainer').removeClass('is-invalid');
            $('.invalid-feedback', '#userTypeContainer').hide();
        }

        $(document).ready(function() {

            function fechaCompacta(withTime = true) {
                const d = new Date();
                const pad = n => String(n).padStart(2, '0');
                const YYYY = d.getFullYear();
                const MM = pad(d.getMonth() + 1);
                const DD = pad(d.getDate());
                const HH = pad(d.getHours());
                const mm = pad(d.getMinutes());
                const ss = pad(d.getSeconds());
                return `${YYYY}${MM}${DD}${HH}${mm}${ss}`;
            }

            // Validación personalizada de Bootstrap
            (function() {
                'use strict'
                var forms = document.querySelectorAll('.needs-validation')
                Array.prototype.slice.call(forms)
                    .forEach(function(form) {
                        form.addEventListener('submit', function(event) {
                            if (!form.checkValidity()) {
                                event.preventDefault()
                                event.stopPropagation()
                            }
                            form.classList.add('was-validated')
                        }, false)
                    })
            })()

            // Mostrar loading global
            function showGlobalLoading(message = 'Procesando su solicitud...') {
                $('#globalLoading').show().find('p').text(message);
            }

            // Ocultar loading global
            function hideGlobalLoading() {
                $('#globalLoading').hide();
            }

            // Mostrar loading en botón
            function showButtonLoading(button, text = 'Procesando...') {
                const $btn = $(button);
                $btn.prop('disabled', true);
                $btn.find('.btn-text').hide();
                $btn.find('.btn-loading-spinner').show();
                $btn.addClass('btn-loading');
            }

            // Ocultar loading en botón
            function hideButtonLoading(button, originalText) {
                const $btn = $(button);
                $btn.prop('disabled', false);
                $btn.find('.btn-loading-spinner').hide();
                $btn.find('.btn-text').show().text(originalText);
                $btn.removeClass('btn-loading');
            }

            // Mostrar skeleton loading
            function showSkeleton(container, skeletonId) {
                $(container).hide();
                $(skeletonId).show();
            }

            // Ocultar skeleton loading
            function hideSkeleton(container, skeletonId) {
                $(skeletonId).hide();
                $(container).show().addClass('fade-in');
            }

            // Validar campos obligatorios antes de enviar
            function validateRequiredFields() {
                let isValid = true;

                // Validar banco seleccionado
                if (!$('#bankSelect').val()) {
                    $('#bankSelect').addClass('is-invalid');
                    isValid = false;
                } else {
                    $('#bankSelect').removeClass('is-invalid');
                }

                // Validar tipo de usuario seleccionado
                if (!$('#userTypeHidden').val()) {
                    $('#userTypeContainer').addClass('is-invalid');
                    $('.invalid-feedback', '#userTypeContainer').show();
                    isValid = false;
                } else {
                    $('#userTypeContainer').removeClass('is-invalid');
                    $('.invalid-feedback', '#userTypeContainer').hide();
                }

                return isValid;
            }


            // Capturar la IP del usuario para referencia2
            showGlobalLoading('Obteniendo su ubicación...');
            $.getJSON('https://api.ipify.org?format=json', function(data) {
                $('#reference2').val(data.ip);
                hideGlobalLoading();
            }).fail(function() {
                $('#reference2').val('IP-no-disponible');
                hideGlobalLoading();
            });

            // Cargar lista de tipos de identificación al iniciar la página
            loadTiposIdentificacion();

            // Consultar servicio al hacer clic en el botón
            $('#btnConsultarServicio').on('click', function() {
                const referencia = $('#numeroIdentificacion').val().trim();
                const tipoIdentificacion = $('#tipoIdentificacion').val();
                const originalText = $(this).find('.btn-text').text();

                if (!tipoIdentificacion) {
                    $('#tipoIdentificacion').addClass('is-invalid');
                    return;
                }

                if (!referencia) {
                    $('#numeroIdentificacion').addClass('is-invalid');
                    return;
                }

                showButtonLoading(this, 'Consultando servicio...');
                showGlobalLoading('Buscando información del servicio...');

                $.ajax({
                    url: 'http://localhost:8443/api/cliente/generate_token/',
                    type: 'post',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        referencia
                    }),
                    dataType: 'json',
                    success: function(response) {
                        sessionStorage.setItem("token", response.token);
                        if (response.success) {
                            const token = sessionStorage.getItem("token");

                            $.ajax({
                                url: 'http://localhost:8443/api/cuenta/cliente',
                                type: 'GET',
                                contentType: 'application/json',
                                headers: {
                                    'Authorization': 'Bearer ' + token
                                },
                                dataType: 'json',
                                beforeSend: function() {
                                    showGlobalLoading('Cargando información de cuentas...');
                                },
                                success: function(response) {
                                    if (response.success && response.cuentas.length > 0) {
                                        loadBanks();
                                        let total = 0;
                                        let descripcion = "Pago de servicios: ";
                                        const identificacion = $('#numeroIdentificacion').val().trim();
                                        const cuentasIds = response.cuentas.map(c => c.idCuenta);
                                        response.cuentas.forEach((cuenta, index) => {
                                            total += cuenta.plan.precio;
                                            descripcion += `${cuenta.plan.descripcion.trim()} (Cuenta ${cuenta.numero_cuenta})`;

                                            if (index < response.cuentas.length - 1) {
                                                descripcion += ", ";
                                            }
                                        });
                                        const fecha = fechaCompacta();
                                        const ticketRaw = `${identificacion}${cuentasIds}${fecha}`;

                                        $('#servicioInfo').html(`
                                            <h5>📋 Información del servicio</h5>
                                            <p><strong>Cuentas encontradas:</strong> ${response.cuentas.length}</p>
                                            <ul>
                                                ${response.cuentas.map(c => `<li>${c.plan.descripcion} - $${c.plan.precio}</li>`).join('')}
                                            </ul>
                                            <p><strong>Total a Pagar:</strong> $${total}</p>
                                            <p><strong>Descripción:</strong> ${descripcion}</p>
                                        `).show();
                                        $('#amount').val(total);
                                        $('#paymentDescription').val(descripcion);
                                        $('#ticketId').val(ticketRaw);
                                        $('#ticketValue').text(ticketRaw);
                                        $('#ticketInfo').show();
                                        $('#fullname').val(response.cliente.fullname)
                                        $('#clientFullName').text(response.cliente.fullname);
                                        $('#email').val(response.cliente.email);
                                        $('#clientEmail').text(response.cliente.email);
                                        $('#phone').val(response.cliente.phone);
                                        $('#clientPhone').text(response.cliente.phone);
                                        $('#clientInfo').show();
                                    } else {
                                        $('#servicioInfo').html(`
                                            <div class="alert alert-warning">
                                                ⚠️ No se encontraron cuentas asociadas al cliente.
                                            </div>
                                        `).show();
                                    }
                                },
                                complete: function() {
                                    hideGlobalLoading();
                                },
                                error: function() {
                                    $('#servicioInfo').html(`
                                        <div class="alert alert-danger">
                                            ❌ Error al cargar la información de cuentas
                                        </div>
                                    `).show();
                                    hideGlobalLoading();
                                }
                            });
                        } else {
                            $('#servicioInfo').html(`
                                <div class="alert alert-warning">
                                    ⚠️ No se encontró información para la referencia ingresada.
                                </div>
                            `).show();
                            hideGlobalLoading();
                        }
                    },
                    error: function() {
                        $('#servicioInfo').html(`
                            <div class="alert alert-danger">
                                ❌ Error de conexión al consultar el servicio.
                            </div>
                        `).show();
                        hideGlobalLoading();
                    },
                    complete: function() {
                        hideButtonLoading('#btnConsultarServicio', originalText);
                    }
                });
            });

            // Función para cargar bancos desde el servidor
            function loadBanks() {
                showSkeleton('#bankContent', '#bankSkeleton');
                $('#bankSelect').html('<option value="">Cargando bancos...</option>');

                const token = sessionStorage.getItem("token");
                $.ajax({
                    url: 'http://localhost:8443/api/pse/banco',
                    type: 'GET',
                    dataType: 'json',
                    headers: {
                        'Authorization': 'Bearer ' + token
                    },
                    beforeSend: function() {
                        $('#bankLoading').show();
                    },
                    success: function(response) {
                        $('#bankSelect').html('');
                        if (response.success) {
                            $('#bankSelect').append('<option value="">Seleccione un banco</option>');
                            $.each(response.bancos, function(index, bank) {
                                $('#bankSelect').append(
                                    $('<option>', {
                                        value: bank.codigo,
                                        text: bank.nombre
                                    })
                                );
                            });

                            $('#bankAndUserSection').show();
                            $('#servicioInfo').show();

                            // Añadir evento para validar cuando se selecciona un banco
                            $('#bankSelect').change(function() {
                                if ($(this).val()) {
                                    $(this).removeClass('is-invalid');
                                }
                            });

                            // Las tarjetas de tipo de usuario ahora usan onclick directamente

                        } else {
                            $('#bankSelect').html('<option value="">Error cargando bancos</option>');
                        }
                    },
                    complete: function() {
                        $('#bankLoading').hide();
                        hideSkeleton('#bankContent', '#bankSkeleton');
                    },
                    error: function() {
                        $('#bankSelect').html('<option value="">Error cargando bancos</option>');
                        $('#bankLoading').hide();
                        hideSkeleton('#bankContent', '#bankSkeleton');
                    }
                });
            }

            function loadTiposIdentificacion() {
                $('#tipoLoading').show();
                $('#tipoIdentificacion').html('<option value="">Cargando...</option>');

                $.ajax({
                    url: 'http://localhost:8443/api/tipoidentificacion/select',
                    type: 'GET',
                    dataType: 'json',
                    beforeSend: function() {
                        $('#tipoIdentificacion').addClass('pulse');
                    },
                    success: function(response) {
                        $('#tipoIdentificacion').html('');
                        if (response.success && response.tipos_identificacion.length > 0) {
                            $('#tipoIdentificacion').append('<option value="">Seleccione un tipo</option>');
                            $.each(response.tipos_identificacion, function(index, tipo) {
                                $('#tipoIdentificacion').append(
                                    $('<option>', {
                                        value: tipo.valor_identificacion,
                                        text: tipo.label
                                    })
                                );
                            });
                        } else {
                            $('#tipoIdentificacion').html('<option value="">Error cargando tipos</option>');
                        }
                    },
                    complete: function() {
                        $('#tipoLoading').hide();
                        $('#tipoIdentificacion').removeClass('pulse');
                    },
                    error: function() {
                        $('#tipoIdentificacion').html('<option value="">Error cargando tipos</option>');
                        $('#tipoLoading').hide();
                        $('#tipoIdentificacion').removeClass('pulse');
                    }
                });
            }

            // Manejar envío del formulario
            $('#pseForm').on('submit', function(e) {
                e.preventDefault();

                // Validar campos obligatorios
                if (!validateRequiredFields() || !this.checkValidity()) {
                    e.stopPropagation();
                    this.classList.add('was-validated');

                    // Scroll a los campos con error
                    const firstInvalid = $('.is-invalid').first();
                    if (firstInvalid.length) {
                        $('html, body').animate({
                            scrollTop: firstInvalid.offset().top - 100
                        }, 500);
                    }

                    return;
                }

                const originalText = $('#submitBtn').find('.btn-text').text();
                showButtonLoading('#submitBtn', 'Procesando pago...');
                showGlobalLoading('Creando transacción PSE...');

                const formData = {
                    ticketId: $('#ticketId').val(),
                    amount: $('#amount').val(),
                    vatValue: $('#vatValue').val(),
                    serviceCode: $('#serviceCode').val(),
                    paymentDescription: $('#paymentDescription').val(),
                    financialInstitutionCode: $('#bankSelect').val(),
                    userType: $('#userTypeHidden').val(),
                    identification: $('#numeroIdentificacion').val(),
                    identificationType: $('#tipoIdentificacion').val(),
                    reference1: $('#reference1').val(),
                    reference2: $('#reference2').val(),
                    reference3: $('#reference3').val(),
                    fullname: $('#fullname').val(),
                    email: $('#email').val(),
                    phone: $('#phone').val()
                };
                const token = sessionStorage.getItem("token");

                $.ajax({
                    url: 'http://localhost:8443/api/pse/iniciar_transaccion',
                    type: 'POST',
                    contentType: 'application/json',
                    dataType: 'json',
                    data: JSON.stringify(formData),
                    headers: {
                        'Authorization': 'Bearer ' + token
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#transactionResponse').html(`
                                <div class="alert alert-success">
                                    <h4>✅ Transacción creada exitosamente</h4>
                                    <p><strong>CUS:</strong> ${response.data.trazabilityCode}</p>
                                    <p><strong>URL del Banco:</strong> <a href="${response.data.bankurl}" target="_blank">Ir al banco</a></p>
                                    <p><strong>Ciclo de Transacción:</strong> ${response.data.transactionCycle}</p>
                                </div>
                            `).show();

                            setTimeout(function() {
                                hideGlobalLoading();
                                window.location.href = response.data.bankurl;
                            }, 3000);
                        } else {
                            $('#transactionResponse').html(`
                                <div class="alert alert-danger">
                                    <h4>❌ Error en la transacción</h4>
                                    <p><strong>Código de error:</strong> ${response.returnCode}</p>
                                    <p>${response.message || 'Error al procesar la transacción'}</p>
                                </div>
                            `).show();
                            hideGlobalLoading();
                        }
                    },
                    error: function() {
                        $('#transactionResponse').html(`
                            <div class="alert alert-danger">
                                <h4>❌ Error de conexión</h4>
                                <p>No se pudo conectar con el servidor. Intente nuevamente.</p>
                            </div>
                        `).show();
                        hideGlobalLoading();
                    },
                    complete: function() {
                        hideButtonLoading('#submitBtn', originalText);
                    }
                });
            });
        });
    </script>
</body>

</html>