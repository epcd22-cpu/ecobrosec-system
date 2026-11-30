import re

ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/marcacion_automatica.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# 1. Reemplazar el bloque del textarea viejo por la nueva interfaz
patron_viejo = r'<div class="form-group" id="div_texto_custom".*?</div>\s*</div>'
interfaz_nueva = """<div id="div_texto_custom" style="display: none; margin-top: 20px; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; background: #f8fafc;">
                        <h4 style="font-size: 14px; font-weight: 700; color: #1e293b; margin: 0 0 5px 0;">Plantillas seleccionadas - editar y agregar variables</h4>
                        <p style="font-size: 12px; color: #64748b; margin-bottom: 15px;">Edite cada plantilla y use el selector de variables para insertar datos del archivo en el texto.</p>

                        <!-- Toolbar y Selector -->
                        <div style="display: flex; gap: 5px; margin-bottom: 10px; align-items: center; flex-wrap: wrap;">
                            <button type="button" class="btn-tool" style="background: white; border: 1px solid #cbd5e1; border-radius: 4px; padding: 4px 10px; font-weight: 700; cursor: pointer;">B</button>
                            <button type="button" class="btn-tool" style="background: white; border: 1px solid #cbd5e1; border-radius: 4px; padding: 4px 10px; font-style: italic; cursor: pointer;">I</button>
                            <button type="button" class="btn-tool" style="background: white; border: 1px solid #cbd5e1; border-radius: 4px; padding: 4px 10px; text-decoration: line-through; cursor: pointer;">S</button>
                            <button type="button" class="btn-tool" style="background: white; border: 1px solid #cbd5e1; border-radius: 4px; padding: 4px 10px; font-family: monospace; cursor: pointer;">&lt;/&gt;</button>
                            
                            <span style="margin-left: 10px; font-size: 12px; color: #64748b; font-weight: 600;">| Insertar variable:</span>
                            <select id="variable_selector" class="form-control" style="width: 200px; height: 30px; padding: 2px 8px; font-size: 12px; border-color: #cbd5e1;">
                                <option value="">-- Elegir columna --</option>
                            </select>
                        </div>

                        <!-- Textarea -->
                        <textarea name="texto_custom" id="texto_custom" class="form-control" style="height: 120px; font-family: inherit; font-size: 14px; background: white; border-color: #cbd5e1; line-height: 1.5;"></textarea>

                        <!-- Vista Previa -->
                        <div style="margin-top: 15px;">
                            <label class="form-label" style="font-size: 11px; color: #94a3b8; text-transform: uppercase;">Vista Previa del Mensaje</label>
                            <div id="preview_texto" style="padding: 12px; background: white; border: 1px dashed #cbd5e1; border-radius: 6px; font-size: 13px; color: #334155; min-height: 40px; white-space: pre-wrap;"></div>
                        </div>
                    </div>"""

# Aplicar reemplazo
contenido = re.sub(patron_viejo, interfaz_nueva, contenido, flags=re.DOTALL)

# 2. Agregar la lógica de JavaScript para el selector y la vista previa
js_nuevo = """
// --- LÓGICA DEL EDITOR DE VARIABLES ---
const fileInput = document.querySelector('input[name="csv"]');
const variableSelector = document.getElementById('variable_selector');
const textareaCustom = document.getElementById('texto_custom');
const previewTexto = document.getElementById('preview_texto');

// 1. Leer las columnas del CSV cuando se sube
if (fileInput) {
    fileInput.addEventListener('change', function(e) {
        let file = e.target.files[0];
        if (!file) return;

        let reader = new FileReader();
        reader.onload = function(e) {
            let texto = e.target.result;
            // Tomar la primera línea
            let primeraLinea = texto.split('\\n')[0];
            // Detectar si usa coma o punto y coma
            let separador = primeraLinea.includes(';') ? ';' : ',';
            let columnas = primeraLinea.split(separador);
            
            // Limpiar el selector y agregar las columnas encontradas
            variableSelector.innerHTML = '<option value="">-- Elegir columna --</option>';
            columnas.forEach(col => {
                let colLimpia = col.trim().toLowerCase();
                if(colLimpia !== '') {
                    let option = document.createElement('option');
                    option.value = colLimpia;
                    option.textContent = colLimpia.toUpperCase();
                    variableSelector.appendChild(option);
                }
            });
        };
        reader.readAsText(file);
    });
}

// 2. Insertar la variable en el texto
if (variableSelector) {
    variableSelector.addEventListener('change', function() {
        let variable = this.value;
        if (!variable) return;
        
        let texto = '{' + variable + '}';
        let startPos = textareaCustom.selectionStart;
        let endPos = textareaCustom.selectionEnd;
        let textoActual = textareaCustom.value;
        
        textareaCustom.value = textoActual.substring(0, startPos) + texto + textoActual.substring(endPos, textoActual.length);
        textareaCustom.focus();
        textareaCustom.selectionEnd = startPos + texto.length;
        
        // Resetear el selector
        this.value = '';
        
        // Actualizar la vista previa
        actualizarPreview();
    });
}

// 3. Actualizar la vista previa
function actualizarPreview() {
    if(!textareaCustom || !previewTexto) return;
    let texto = textareaCustom.value;
    
    // Reemplazar variables por ejemplos para la vista previa
    texto = texto.replace(/{nombre}/gi, 'Danilo Chiguano');
    texto = texto.replace(/{deuda}/gi, '500');
    texto = texto.replace(/{cedula}/gi, '1712345678');
    
    // Si quedan otras variables, poner un ejemplo genérico
    texto = texto.replace(/{[^}]+}/g, 'VALOR');
    
    previewTexto.textContent = texto || 'El mensaje aparecerá aquí...';
}

// Escuchar cambios en el textarea para actualizar la vista previa
if (textareaCustom) {
    textareaCustom.addEventListener('input', actualizarPreview);
}

// Modificar la función que carga la plantilla para que actualice la vista previa
const oldCargar = window.cargarTextoPlantilla;
window.cargarTextoPlantilla = function() {
    oldCargar();
    setTimeout(actualizarPreview, 500); // Esperar a que cargue el texto
};
"""

if "LÓGICA DEL EDITOR DE VARIABLES" not in contenido:
    contenido = contenido.replace("</script>", js_nuevo + "\n</script>")

with open(ruta, 'w', encoding='utf-8') as f:
    f.write(contenido)

print("✅ ¡Interfaz de edición de variables y vista previa implementada!")
