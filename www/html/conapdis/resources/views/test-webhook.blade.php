<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Test Bancamiga Webhook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .result-box {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 1rem;
            margin-top: 1rem;
        }
        .success { color: #198754; }
        .error { color: #dc3545; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">🧪 Test Bancamiga Webhook</h4>
                    </div>
                    <div class="card-body">
                        <form id="webhookForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="banco_orig" class="form-label">Banco Origen</label>
                                        <input type="text" class="form-control" id="banco_orig" name="banco_orig" value="0172">
                                    </div>
                                    <div class="mb-3">
                                        <label for="fecha_movimiento" class="form-label">Fecha Movimiento</label>
                                        <input type="date" class="form-control" id="fecha_movimiento" name="fecha_movimiento" value="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="hora_movimiento" class="form-label">Hora Movimiento</label>
                                        <input type="time" class="form-control" id="hora_movimiento" name="hora_movimiento" value="{{ date('H:i:s') }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="nro_referencia" class="form-label">Número Referencia</label>
                                        <input type="text" class="form-control" id="nro_referencia" name="nro_referencia" value="018219">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="phone_orig" class="form-label">Teléfono Origen</label>
                                        <input type="text" class="form-control" id="phone_orig" name="phone_orig" value="584240000000">
                                    </div>
                                    <div class="mb-3">
                                        <label for="phone_dest" class="form-label">Teléfono Destino</label>
                                        <input type="text" class="form-control" id="phone_dest" name="phone_dest" value="584240000000">
                                    </div>
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <input type="text" class="form-control" id="status" name="status" value="000">
                                    </div>
                                    <div class="mb-3">
                                        <label for="amount" class="form-label">Monto</label>
                                        <input type="number" step="0.01" class="form-control" id="amount" name="amount" value="5.64">
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <input type="text" class="form-control" id="descripcion" name="descripcion" value="pago">
                            </div>
                            <div class="mb-3">
                                <label for="refpk" class="form-label">Refpk</label>
                                <input type="text" class="form-control" id="refpk" name="refpk" value="202507250172584240000000018219">
                            </div>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                Enviar Webhook
                            </button>
                        </form>

                        <div id="result" class="result-box d-none">
                            <h5>Resultado:</h5>
                            <div id="resultContent"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('webhookForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const spinner = submitBtn.querySelector('.spinner-border');
            const resultDiv = document.getElementById('result');
            const resultContent = document.getElementById('resultContent');
            
            // Mostrar spinner
            submitBtn.disabled = true;
            spinner.classList.remove('d-none');
            
            // Obtener datos del formulario
            const formData = new FormData(this);
            const data = {};
            formData.forEach((value, key) => {
                data[key] = value;
            });
            
            // Enviar petición
            fetch('/test-webhook/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                // Ocultar spinner
                submitBtn.disabled = false;
                spinner.classList.add('d-none');
                
                // Mostrar resultado
                resultDiv.classList.remove('d-none');
                resultContent.innerHTML = `
                    <div class="mb-3">
                        <strong>URL:</strong> <code>${data.url}</code>
                    </div>
                    <div class="mb-3">
                        <strong>Status:</strong> 
                        <span class="${data.success ? 'success' : 'error'}">${data.status}</span>
                    </div>
                    <div class="mb-3">
                        <strong>Respuesta:</strong>
                        <pre class="bg-light p-2 rounded">${JSON.stringify(data.response, null, 2)}</pre>
                    </div>
                    <div class="mb-3">
                        <strong>Payload Enviado:</strong>
                        <pre class="bg-light p-2 rounded">${JSON.stringify(data.payload, null, 2)}</pre>
                    </div>
                `;
            })
            .catch(error => {
                // Ocultar spinner
                submitBtn.disabled = false;
                spinner.classList.add('d-none');
                
                // Mostrar error
                resultDiv.classList.remove('d-none');
                resultContent.innerHTML = `
                    <div class="alert alert-danger">
                        <strong>Error:</strong> ${error.message}
                    </div>
                `;
            });
        });
    </script>
</body>
</html> 