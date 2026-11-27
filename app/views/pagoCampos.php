<label class="col-md-6 campo-monto-yape" hidden>Parte pagada por Yape (S/)
    <input name="montoYape" class="form-control" type="number" min="0.01" max="99999999.99" step="0.01"
           value="<?= htmlspecialchars((string) ($datos['montoYape'] ?? filter_input(INPUT_POST, 'montoYape'))) ?>">
    <small class="form-text">El resto del total se registra en efectivo.</small>
</label>
<label class="col-md-6 campo-yape" hidden>Código de seguridad del comprobante Yape
    <input name="codigoYape" class="form-control" inputmode="numeric" pattern="[0-9]{1,20}" maxlength="20" autocomplete="off">
</label>
