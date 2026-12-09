<dialog class="ui-preferences" id="ui-preferences" aria-labelledby="ui-preferences-title">
    <div class="ui-preferences-heading"><h2 id="ui-preferences-title">Preferencias visuales</h2><button type="button" class="ui-shell-button" data-ui-close-preferences aria-label="Cerrar preferencias"><x-ui.icon name="close" /></button></div>
    <div class="ui-preferences-body">
    <p class="ui-preferences-intro">Se guardan solo en este navegador. No modifican tu cuenta ni tus permisos.</p>
    <fieldset class="ui-theme-choices"><legend>Apariencia</legend><p>Elige cómo quieres ver FresaPOS.</p>
        <div class="ui-theme-choice-grid">
            @foreach(['light' => ['Claro', 'sun'], 'dark' => ['Oscuro', 'moon'], 'auto' => ['Automático', 'monitor']] as $mode => [$label, $icon])
                <button type="button" class="ui-theme-choice" data-ui-theme-option="{{ $mode }}" aria-pressed="false">
                    <span class="ui-theme-preview ui-theme-preview--{{ $mode }}" aria-hidden="true"><span></span><i></i><i></i></span>
                    <span class="ui-theme-choice-label"><x-ui.icon :name="$icon" /><span>{{ $label }}</span><x-ui.icon name="check" class="ui-theme-choice-check" /></span>
                </button>
            @endforeach
        </div>
        <p class="ui-help">Automático sigue la apariencia de tu sistema.</p>
        <div hidden><label for="ui-preference-theme">Apariencia</label><select id="ui-preference-theme" class="ui-select" data-ui-preference="theme"><option value="auto">Automático</option><option value="light">Claro</option><option value="dark">Oscuro</option></select></div>
    </fieldset>
    <div class="ui-preference-row"><div><label for="ui-preference-density">Densidad de tablas</label><p id="ui-density-help">Espacio entre filas en tablas compatibles.</p></div><select id="ui-preference-density" class="ui-select" data-ui-preference="density" aria-describedby="ui-density-help"><option value="standard">Estándar</option><option value="compact">Compacta</option><option value="comfortable">Amplia</option></select></div>
    <div class="ui-preference-row"><div><label for="ui-preference-text">Tamaño de texto</label><p id="ui-text-help">Ajusta la escala de lectura.</p></div><select id="ui-preference-text" class="ui-select" data-ui-preference="text" aria-describedby="ui-text-help"><option value="normal">Normal</option><option value="large">Ampliado</option></select></div>
    <div class="ui-preference-row"><div><label for="ui-preference-motion">Movimiento</label><p id="ui-motion-help">Respeta tus preferencias de movimiento.</p></div><select id="ui-preference-motion" class="ui-select" data-ui-preference="motion" aria-describedby="ui-motion-help"><option value="auto">Según sistema</option><option value="reduce">Reducido</option></select></div>
    {{-- Compatibilidad con preferencias guardadas: el menú lateral ya no se muestra. --}}
    <div hidden><label for="ui-preference-sidebar">Preferencia anterior del menú lateral</label><select id="ui-preference-sidebar" data-ui-preference="sidebar" disabled><option value="expanded">Expandido</option><option value="collapsed">Colapsado</option></select></div>
    <p class="ui-help">La densidad se aplica a tablas que adopten el Design System; los listados existentes se integran en sus etapas.</p>
    </div>
    <div class="ui-preferences-footer"><button type="button" class="ui-button ui-button--secondary" data-ui-reset-preferences>Restablecer</button><button type="button" class="ui-button" data-ui-close-preferences>Listo</button></div>
</dialog>
