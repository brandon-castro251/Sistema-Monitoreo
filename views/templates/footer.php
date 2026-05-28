<?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'monitor'): ?>

<div class="modal fade" id="modalAlertaMonitor" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-danger">

            <div class="modal-header bg-danger text-white">

                <h5 class="modal-title" id="popupAlertaTitulo">
                    Alerta detectada
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

            </div>

            <div class="modal-body">

                <div class="alert alert-danger">
                    <strong>Atención:</strong>
                    <span id="popupAlertaTexto"></span>
                </div>

                <p>
                    <strong>Chofer:</strong>
                    <span id="popupAlertaChofer"></span>
                </p>

                <p>
                    <strong>Ruta:</strong>
                    <span id="popupAlertaRuta"></span>
                </p>

                <p>
                    <strong>Nivel de fatiga:</strong>
                    <span id="popupAlertaFatiga"></span>
                </p>

                <p>
                    <strong>Fecha y hora:</strong>
                    <span id="popupAlertaFecha"></span>
                </p>

            </div>

            <div class="modal-footer">

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Cerrar
                </button>

                <a id="popupAlertaLink" href="#" class="btn btn-danger">
                    Ver detalle del viaje
                </a>

            </div>

        </div>

    </div>

</div>

<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'monitor'): ?>

<script src="../../assets/js/popup_alertas.js"></script>

<?php endif; ?>

</body>
</html>