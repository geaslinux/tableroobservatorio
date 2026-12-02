/*
 * Panel de estadísticas con tabla + gráficos (estilos en public/css/panel-graficos.css)
 *
 * Automático al cargar la página (solo actúa sobre los elementos marcados):
 *   - [data-pg-switch]          contenedor con botones .pg-switch button[data-pg-ver] y vistas .pg-vista[data-pg-vista]
 *   - table[data-pg-paginar=N]  paginación de a N filas (solo si hay más de N)
 *
 * Desde cada vista, después de crear los gráficos:
 *   PanelGraficos.conectar({
 *       pastillas: '#contenedorPastillas',   // donde van las pastillas
 *       dona:      'chartTorta',             // id del canvas (o el Chart) cuyas porciones son las categorías
 *       barras:    'chartBarras',            // opcional: se ocultan las series / etiquetas de las categorías desmarcadas
 *       tabla:     '#tablaStats',            // opcional (o una lista de tablas): se ocultan las filas que tengan la categoría en alguna celda
 *       dosLineas: true,                     // opcional: nombres largos del eje de las barras en dos líneas
 *       alCambiar: function (visible) {}     // opcional: después de cada clic; visible('CATEGORÍA') => true/false
 *   });
 *
 * Las categorías se comparan sin el prefijo "Ejercicio " y sin mayúsculas/minúsculas,
 * así la porción "Ejercicio 2025" coincide con la serie "Ejercicio 2025" y con la celda "2025".
 * El total de la tabla (tfoot) se recalcula solo en las columnas cuyo total es la suma de las filas.
 */
(function (global) {
    'use strict';

    // ── Utilidades ──
    function el(x) {
        if (!x) return null;
        return typeof x === 'string' ? (document.getElementById(x) || document.querySelector(x)) : x;
    }
    function grafico(x) {
        if (!x || !global.Chart) return null;
        if (x instanceof global.Chart) return x;
        var canvas = el(x);
        return canvas ? global.Chart.getChart(canvas) || null : null;
    }
    function normalizar(texto) {
        if (Array.isArray(texto)) texto = texto.join(' ');
        return String(texto == null ? '' : texto).replace(/^ejercicio\s+/i, '').replace(/\s+/g, ' ').trim().toUpperCase();
    }
    function numero(texto) {
        var t = String(texto || '').replace(/[^\d,.\-]/g, '');
        if (t === '' || t === '-') return NaN;
        return parseFloat(t.replace(/\./g, '').replace(',', '.'));
    }
    function decimales(texto) {
        var m = /,(\d+)/.exec(String(texto || ''));
        return m ? m[1].length : 0;
    }
    function formato(n, d) {
        return Number(n).toLocaleString('es-AR', { minimumFractionDigits: d || 0, maximumFractionDigits: d || 0 });
    }
    // Parte un texto largo en dos líneas por la palabra más cercana a la mitad
    // (Chart.js dibuja en varias líneas las etiquetas que son un array)
    function enDosLineas(texto) {
        if (Array.isArray(texto)) return texto;
        texto = String(texto == null ? '' : texto);
        if (texto.length <= 22) return texto;
        var mitad = texto.length / 2, corte = -1;
        for (var i = 0; i < texto.length; i++) {
            if (texto[i] === ' ' && (corte === -1 || Math.abs(i - mitad) < Math.abs(corte - mitad))) corte = i;
        }
        return corte === -1 ? texto : [texto.slice(0, corte), texto.slice(corte + 1)];
    }

    // ── Selector de gráfico: muestra uno a la vez ──
    function iniciarSwitch(cont) {
        if (cont.dataset.pgListo) return;
        cont.dataset.pgListo = '1';
        var botones = cont.querySelectorAll('.pg-switch button[data-pg-ver]');
        var vistas  = cont.querySelectorAll('.pg-vista[data-pg-vista]');
        botones.forEach(function (btn) {
            btn.addEventListener('click', function () {
                botones.forEach(function (b) {
                    var activo = b === btn;
                    b.classList.toggle('is-active', activo);
                    b.setAttribute('aria-selected', activo ? 'true' : 'false');
                });
                vistas.forEach(function (v) {
                    var activa = v.dataset.pgVista === btn.dataset.pgVer;
                    v.classList.toggle('is-active', activa);
                    // Un gráfico creado estando oculto se redimensiona al mostrarlo
                    var canvas = v.querySelector('canvas');
                    var chart = activa && canvas && global.Chart ? global.Chart.getChart(canvas) : null;
                    if (chart) chart.resize();
                });
            });
        });
    }

    // ── Paginador: respeta las filas ocultas por las pastillas (data-pg-filtrada="1") ──
    function iniciarPaginador(tabla) {
        if (tabla.pgRepaginar || !tabla.tBodies[0]) return;
        var porPagina = parseInt(tabla.dataset.pgPaginar, 10) || 10;
        var todas = Array.prototype.slice.call(tabla.tBodies[0].rows);
        var pagina = 0;

        var nav = document.createElement('div');
        nav.className = 'pg-paginador';
        nav.innerHTML = '<span></span>'
            + '<button type="button" title="Anterior" aria-label="Página anterior"><i class="fas fa-chevron-left"></i></button>'
            + '<button type="button" title="Siguiente" aria-label="Página siguiente"><i class="fas fa-chevron-right"></i></button>';
        tabla.parentNode.insertBefore(nav, tabla.nextSibling);
        var info    = nav.querySelector('span');
        var btnPrev = nav.querySelectorAll('button')[0];
        var btnNext = nav.querySelectorAll('button')[1];

        function mostrar() {
            var filas = todas.filter(function (tr) { return tr.dataset.pgFiltrada !== '1'; });
            todas.forEach(function (tr) { if (tr.dataset.pgFiltrada === '1') tr.style.display = 'none'; });
            if (filas.length <= porPagina) {
                filas.forEach(function (tr) { tr.style.display = ''; });
                nav.style.display = 'none';
                return;
            }
            nav.style.display = '';
            var paginas = Math.ceil(filas.length / porPagina);
            if (pagina > paginas - 1) pagina = paginas - 1;
            var desde = pagina * porPagina;
            var hasta = Math.min(desde + porPagina, filas.length);
            filas.forEach(function (tr, i) { tr.style.display = (i >= desde && i < hasta) ? '' : 'none'; });
            info.textContent = (desde + 1) + ' - ' + hasta + ' / ' + filas.length;
            btnPrev.disabled = pagina === 0;
            btnNext.disabled = hasta >= filas.length;
        }
        btnPrev.addEventListener('click', function () { pagina--; mostrar(); });
        btnNext.addEventListener('click', function () { pagina++; mostrar(); });
        tabla.pgRepaginar = function () { pagina = 0; mostrar(); };
        // Para un selector "Mostrar N por página" de la vista
        tabla.pgCambiarPorPagina = function (n) { porPagina = parseInt(n, 10) || porPagina; pagina = 0; mostrar(); };
        mostrar();
    }

    // ── Total de la tabla: columnas del tfoot que son la suma de las filas ──
    function prepararTotales(tabla) {
        var cuerpo = tabla.tBodies[0];
        var pie = tabla.tFoot && tabla.tFoot.rows[0];
        if (!cuerpo || !pie) return [];
        var filas = Array.prototype.slice.call(cuerpo.rows).filter(function (tr) { return tr.cells.length > 1; });
        var sumables = [];
        var col = 0;
        Array.prototype.forEach.call(pie.cells, function (td) {
            var span = td.colSpan || 1;
            var indice = col + span - 1;   // columna de las filas que corresponde a esta celda
            col += span;
            var texto = td.textContent;
            if (/%/.test(texto)) return;   // porcentajes: no se suman
            var total = numero(texto);
            if (isNaN(total)) return;
            var suma = 0, valido = filas.length > 0;
            filas.forEach(function (tr) {
                var c = tr.cells[indice];
                var v = c ? numero(c.textContent) : NaN;
                if (isNaN(v)) valido = false; else suma += v;
            });
            if (valido && Math.abs(suma - total) < 0.01) {
                sumables.push({ td: td, indice: indice, decimales: decimales(texto) });
            }
        });
        return sumables;
    }
    function recalcularTotales(tabla, sumables) {
        var filas = Array.prototype.slice.call(tabla.tBodies[0].rows)
            .filter(function (tr) { return tr.cells.length > 1 && tr.dataset.pgFiltrada !== '1'; });
        sumables.forEach(function (s) {
            var suma = filas.reduce(function (acc, tr) {
                var v = numero(tr.cells[s.indice] && tr.cells[s.indice].textContent);
                return acc + (isNaN(v) ? 0 : v);
            }, 0);
            // Si la celda tiene un elemento adentro (p. ej. <strong>), se reemplaza su texto
            var destino = s.td.children.length === 1 ? s.td.children[0] : s.td;
            destino.textContent = formato(suma, s.decimales);
        });
    }

    // ── Pastillas conectadas a la dona, las barras y la tabla ──
    var contadorConexiones = 0;
    function conectar(op) {
        var cont  = el(op.pastillas);
        var dona  = grafico(op.dona);
        var barras = grafico(op.barras);
        // Una o varias tablas (op.tabla puede ser un id, un elemento o una lista)
        var tablas = [].concat(op.tabla || []).map(el).filter(function (t) { return t && t.tBodies && t.tBodies[0]; });
        tablas.forEach(function (t) { if (t.dataset.pgPaginar) iniciarPaginador(t); });

        // Nombres largos del eje de las barras en dos líneas
        if (barras && op.dosLineas) {
            barras.data.labels = barras.data.labels.map(enDosLineas);
            barras.update();
        }
        if (!cont || !dona) return null;
        // Una sola vez por contenedor (algunas vistas vuelven a inicializar los gráficos al mostrar las estadísticas)
        if (cont.dataset.pgConectado) return null;
        cont.dataset.pgConectado = '1';
        var idConexion = 'c' + (++contadorConexiones);

        var etiquetas = dona.data.labels.slice();
        var valores   = dona.data.datasets[0].data.slice();
        var colores   = dona.data.datasets[0].backgroundColor;
        var claves    = etiquetas.map(normalizar);
        var ocultos   = {};   // clave normalizada => true si está desmarcada

        // La leyenda de la dona la reemplazan las pastillas
        dona.options.plugins.legend.display = false;
        dona.update();

        // Barras: copia de los datos originales para poder sacar etiquetas del eje y volver a ponerlas
        var original = null;
        if (barras) {
            original = {
                labels: barras.data.labels.slice(),
                datasets: barras.data.datasets.map(function (ds) {
                    return {
                        data: ds.data.slice(),
                        backgroundColor: Array.isArray(ds.backgroundColor) ? ds.backgroundColor.slice() : null,
                        borderColor: Array.isArray(ds.borderColor) ? ds.borderColor.slice() : null
                    };
                })
            };
            // Si todas las series de las barras son categorías de la dona, su leyenda queda duplicada
            var seriesSonCategorias = barras.data.datasets.length > 0 && barras.data.datasets.every(function (ds) {
                return claves.indexOf(normalizar(ds.label)) !== -1;
            });
            if (seriesSonCategorias) {
                barras.options.plugins.legend.display = false;
                barras.update();
            }
        }

        var sumables = tablas.map(prepararTotales);   // columnas del total de cada tabla que se recalculan

        // Una pastilla por porción con datos
        etiquetas.forEach(function (et, i) {
            if (!(Number(valores[i]) > 0)) return;
            crearPastilla(cont, et, valores[i], Array.isArray(colores) ? colores[i] : colores, function (btn) {
                ocultos[claves[i]] = !ocultos[claves[i]];
                btn.setAttribute('aria-pressed', ocultos[claves[i]] ? 'false' : 'true');
                aplicar();
            });
        });

        function aplicar() {
            // Dona
            etiquetas.forEach(function (et, i) {
                var visible = !ocultos[claves[i]];
                if (dona.getDataVisibility(i) !== visible) dona.toggleDataVisibility(i);
            });
            dona.update();

            // Barras: series y etiquetas del eje que sean categorías desmarcadas
            if (barras && original) {
                var indices = [];
                original.labels.forEach(function (lb, i) { if (!ocultos[normalizar(lb)]) indices.push(i); });
                barras.data.labels = indices.map(function (i) { return original.labels[i]; });
                barras.data.datasets.forEach(function (ds, d) {
                    var o = original.datasets[d];
                    ds.data = indices.map(function (i) { return o.data[i]; });
                    if (o.backgroundColor) ds.backgroundColor = indices.map(function (i) { return o.backgroundColor[i]; });
                    if (o.borderColor) ds.borderColor = indices.map(function (i) { return o.borderColor[i]; });
                    // Solo las series que son categorías de esta dona (otras pastillas pueden manejar las demás)
                    var claveSerie = normalizar(ds.label);
                    if (claves.indexOf(claveSerie) !== -1) barras.setDatasetVisibility(d, !ocultos[claveSerie]);
                });
                barras.update();
            }

            filtrarTablas(tablas, sumables, idConexion, ocultos);

            // Para que la vista actualice algo propio (p. ej. barras que no tienen la categoría como etiqueta).
            // Recibe una función que dice si una categoría está visible.
            if (typeof op.alCambiar === 'function') {
                op.alCambiar(function (categoria) { return !ocultos[normalizar(categoria)]; });
            }
        }

        return { aplicar: aplicar, ocultos: ocultos };
    }

    // Botón de pastilla: "● texto (cantidad)". La cantidad es opcional.
    function crearPastilla(cont, texto, cantidad, color, alHacerClic) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'pg-pill';
        btn.setAttribute('aria-pressed', 'true');
        btn.title = 'Mostrar u ocultar ' + texto;
        btn.style.setProperty('--pill-color', color || '#708090');
        btn.appendChild(document.createTextNode(texto + ' '));
        if (cantidad != null) {
            var span = document.createElement('span');
            span.className = 'pg-pill-cant';
            span.textContent = '(' + formato(cantidad) + ')';
            btn.appendChild(span);
        }
        btn.addEventListener('click', function () { alHacerClic(btn); });
        cont.appendChild(btn);
        return btn;
    }

    // Tablas: oculta las filas con alguna celda igual a una categoría desmarcada, recalcula el total y repagina.
    // Si varios grupos de pastillas filtran la misma tabla, la fila se oculta si cualquiera la oculta.
    function filtrarTablas(tablas, sumables, idConexion, ocultos) {
        tablas.forEach(function (tabla, t) {
            Array.prototype.forEach.call(tabla.tBodies[0].rows, function (tr) {
                if (tr.cells.length <= 1) return;   // fila de "sin datos"
                tr.pgOcultaPor = tr.pgOcultaPor || {};
                tr.pgOcultaPor[idConexion] = Array.prototype.some.call(tr.cells, function (td) { return ocultos[normalizar(td.textContent)]; });
                var oculta = Object.keys(tr.pgOcultaPor).some(function (k) { return tr.pgOcultaPor[k]; });
                tr.dataset.pgFiltrada = oculta ? '1' : '';
                tr.style.display = oculta ? 'none' : '';
            });
            if (sumables[t].length) recalcularTotales(tabla, sumables[t]);
            if (tabla.pgRepaginar) tabla.pgRepaginar();
        });
    }

    // ── Pastillas a partir de las SERIES de un gráfico de barras (p. ej. una serie por ejercicio) ──
    // Para vistas cuyas barras cambian (paginadas): la vista llama a .aplicar() después de actualizar
    // los gráficos, así el filtro se mantiene.
    //   PanelGraficos.conectarSeries({
    //       pastillas: 'contenedor', barras: 'chartBarras',
    //       dona: 'chartTorta',            // opcional: se ocultan las porciones con el mismo nombre que una serie desmarcada
    //       tabla: 'tablaStats',           // opcional: se ocultan las filas con alguna celda igual a una serie desmarcada
    //       cantidades: { '2025': 1234 }   // opcional: número que se muestra en cada pastilla
    //   })
    function conectarSeries(op) {
        var cont   = el(op.pastillas);
        var barras = grafico(op.barras);
        var dona   = grafico(op.dona);
        var tablas = [].concat(op.tabla || []).map(el).filter(function (t) { return t && t.tBodies && t.tBodies[0]; });
        tablas.forEach(function (t) { if (t.dataset.pgPaginar) iniciarPaginador(t); });
        if (!cont || !barras || cont.dataset.pgConectado) return null;
        cont.dataset.pgConectado = '1';
        var idConexion = 'c' + (++contadorConexiones);
        var ocultos = {};
        var cantidades = op.cantidades || {};

        // La leyenda de las barras la reemplazan las pastillas
        barras.options.plugins.legend.display = false;
        barras.update();

        var sumables = tablas.map(prepararTotales);

        // Si las porciones de la dona son las mismas series (p. ej. los ejercicios), su leyenda queda duplicada
        var clavesSeries = barras.data.datasets.map(function (ds) { return normalizar(ds.label); });
        if (dona && dona.data.labels.length && dona.data.labels.every(function (et) { return clavesSeries.indexOf(normalizar(et)) !== -1; })) {
            dona.options.plugins.legend.display = false;
            dona.update();
        }

        barras.data.datasets.forEach(function (ds) {
            var clave = normalizar(ds.label);
            var color = ds.legendColor
                || (typeof ds.backgroundColor === 'string' ? ds.backgroundColor : null)
                || (typeof ds.borderColor === 'string' && ds.borderColor !== 'transparent' ? ds.borderColor : null);
            var cant = cantidades[ds.label] != null ? cantidades[ds.label] : (cantidades[clave] != null ? cantidades[clave] : null);
            crearPastilla(cont, ds.label, cant, color, function (btn) {
                ocultos[clave] = !ocultos[clave];
                btn.setAttribute('aria-pressed', ocultos[clave] ? 'false' : 'true');
                aplicar();
            });
        });

        function aplicar() {
            // Barras: series desmarcadas ocultas (se vuelve a aplicar si la vista cambió las series)
            barras.data.datasets.forEach(function (ds, i) {
                barras.setDatasetVisibility(i, !ocultos[normalizar(ds.label)]);
            });
            barras.update();

            // Dona: porciones con el nombre de una serie desmarcada (con sus etiquetas actuales)
            if (dona) {
                dona.data.labels.forEach(function (et, i) {
                    var visible = !ocultos[normalizar(et)];
                    if (dona.getDataVisibility(i) !== visible) dona.toggleDataVisibility(i);
                });
                dona.update();
            }

            filtrarTablas(tablas, sumables, idConexion, ocultos);
        }

        return { aplicar: aplicar, ocultos: ocultos };
    }

    // ── Pastillas que aplican un FILTRO REAL (recargan la página con el parámetro en la URL) ──
    // Así la tabla, las tarjetas, los gráficos, el Excel y "Filtros aplicados" quedan iguales.
    //   PanelGraficos.pastillasFiltro({
    //       pastillas: 'contenedor',
    //       param: 'turno',                        // en la URL viaja como turno[]=...
    //       opciones: [{ valor: 'TARDE', texto: 'TARDE', color: '#39A9C6', cantidad: 109 }, ...],  // TODAS las opciones
    //       seleccion: ['TARDE'],                  // las elegidas (vacío = todas)
    //       ocultarLeyenda: ['chartCartaDias'],    // leyendas de Chart.js que las pastillas reemplazan
    //       vacio: true                            // opcional: el filtro tiene valor por defecto, "todas" viaja como turno=
    //   })
    function pastillasFiltro(op) {
        var cont = el(op.pastillas);
        if (!cont || cont.dataset.pgConectado || !op.opciones || !op.opciones.length) return null;
        cont.dataset.pgConectado = '1';

        var todos = op.opciones.map(function (o) { return String(o.valor); });
        var elegidos = (op.seleccion || []).map(String).filter(function (v) { return todos.indexOf(v) !== -1; });
        if (!elegidos.length) elegidos = todos.slice();   // sin filtro = todas marcadas

        // Las leyendas de los gráficos quedan reemplazadas por las pastillas
        [].concat(op.ocultarLeyenda || []).forEach(function (id) {
            var ch = grafico(id);
            if (ch) { ch.options.plugins.legend.display = false; ch.update(); }
        });

        op.opciones.forEach(function (o) {
            var valor = String(o.valor);
            var btn = crearPastilla(cont, o.texto || valor, o.cantidad != null ? o.cantidad : null, o.color, function () {
                var nueva = elegidos.indexOf(valor) !== -1
                    ? elegidos.filter(function (v) { return v !== valor; })
                    : elegidos.concat([valor]);
                if (!nueva.length) {   // al menos una tiene que quedar marcada
                    btn.animate && btn.animate([{ transform: 'translateX(-3px)' }, { transform: 'translateX(3px)' }, { transform: 'none' }], { duration: 200 });
                    return;
                }
                // Recargar con el filtro; con todas marcadas el parámetro se quita
                var params = new URLSearchParams(window.location.search);
                params.delete(op.param); params.delete(op.param + '[]');
                Array.from(params.keys()).forEach(function (k) { if (/^page(_.*)?$/i.test(k)) params.delete(k); });
                if (nueva.length < todos.length) nueva.forEach(function (v) { params.append(op.param + '[]', v); });
                else if (op.vacio) params.set(op.param, '');   // filtro con valor por defecto: "todos" viaja vacío
                cont.classList.add('pg-pills-cargando');
                var q = params.toString();
                window.location.href = window.location.pathname + (q ? '?' + q : '');
            });
            btn.setAttribute('aria-pressed', elegidos.indexOf(valor) !== -1 ? 'true' : 'false');
            btn.title = (elegidos.indexOf(valor) !== -1 ? 'Quitar ' : 'Agregar ') + (o.texto || valor) + ' del filtro';
        });
        return { elegidos: elegidos };
    }

    // ── Desplegable de selección múltiple para los filtros generales ──
    // <select name="turno[]" multiple data-pg-multi data-pg-todos="Todos"> se reemplaza por un botón con casillas.
    // Con todas o ninguna marcada no se envía el filtro (equivale a "Todos").
    function iniciarMulti(sel) {
        if (sel.dataset.pgMultiListo) return;
        sel.dataset.pgMultiListo = '1';
        var textoTodos = sel.dataset.pgTodos || 'Todos';
        var envoltura = document.createElement('div');
        envoltura.className = 'pg-multi';
        sel.parentNode.insertBefore(envoltura, sel);
        envoltura.appendChild(sel);
        sel.style.display = 'none';

        var boton = document.createElement('button');
        boton.type = 'button';
        boton.className = 'pg-multi-boton ' + (sel.className || '');
        boton.setAttribute('aria-haspopup', 'listbox');
        boton.setAttribute('aria-expanded', 'false');
        boton.innerHTML = '<span class="pg-multi-texto"></span><i class="fas fa-chevron-down" aria-hidden="true"></i>';
        envoltura.appendChild(boton);

        var panel = document.createElement('div');
        panel.className = 'pg-multi-panel';
        var html = '<label class="pg-multi-op pg-multi-todas"><input type="checkbox" data-todas> <span>Seleccionar todas</span></label>';
        Array.prototype.forEach.call(sel.options, function (o, i) {
            html += '<label class="pg-multi-op"><input type="checkbox" data-i="' + i + '"' + (o.selected ? ' checked' : '') + '> <span></span></label>';
        });
        html += '<div class="pg-multi-acciones"><button type="submit" class="bl-btn teal sm"><i class="fas fa-check"></i> Aplicar</button></div>';
        panel.innerHTML = html;
        // Textos con textContent (sin interpretar HTML)
        var spans = panel.querySelectorAll('.pg-multi-op:not(.pg-multi-todas) span');
        Array.prototype.forEach.call(sel.options, function (o, i) { spans[i].textContent = o.textContent; });
        envoltura.appendChild(panel);

        var todas = panel.querySelector('input[data-todas]');
        var checks = Array.prototype.slice.call(panel.querySelectorAll('input[data-i]'));
        // Sin nada elegido = todas marcadas
        if (!checks.some(function (c) { return c.checked; })) checks.forEach(function (c) { c.checked = true; });

        function sincronizar() {
            var marcadas = checks.filter(function (c) { return c.checked; });
            checks.forEach(function (c) { sel.options[+c.dataset.i].selected = c.checked; });
            todas.checked = marcadas.length === checks.length;
            todas.indeterminate = marcadas.length > 0 && marcadas.length < checks.length;
            var txt = marcadas.length === checks.length || !marcadas.length ? textoTodos
                : marcadas.length === 1 ? sel.options[+marcadas[0].dataset.i].textContent
                : marcadas.length + ' seleccionados';
            boton.querySelector('.pg-multi-texto').textContent = txt;
            envoltura.classList.toggle('vacio', txt === textoTodos);
        }
        function abrir(si) {
            envoltura.classList.toggle('is-open', si);
            boton.setAttribute('aria-expanded', si ? 'true' : 'false');
        }
        sincronizar();
        boton.addEventListener('click', function () { abrir(!envoltura.classList.contains('is-open')); });
        document.addEventListener('click', function (e) { if (!envoltura.contains(e.target)) abrir(false); });
        envoltura.addEventListener('keydown', function (e) { if (e.key === 'Escape') { abrir(false); boton.focus(); } });
        todas.addEventListener('change', function () { checks.forEach(function (c) { c.checked = todas.checked; }); sincronizar(); });
        checks.forEach(function (c) { c.addEventListener('change', sincronizar); });

        // Al enviar: con todas o ninguna marcada, el filtro no se envía
        var form = sel.form;
        if (form) form.addEventListener('submit', function () {
            var n = checks.filter(function (c) { return c.checked; }).length;
            if (n === 0 || n === checks.length) sel.disabled = true;
        });
    }

    // ── Inicio automático ──
    function iniciar() {
        document.querySelectorAll('[data-pg-switch]').forEach(iniciarSwitch);
        document.querySelectorAll('table[data-pg-paginar]').forEach(iniciarPaginador);
        document.querySelectorAll('select[multiple][data-pg-multi]').forEach(iniciarMulti);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', iniciar);
    else iniciar();

    global.PanelGraficos = {
        conectar: conectar,
        conectarSeries: conectarSeries,
        pastillasFiltro: pastillasFiltro,
        iniciarMulti: iniciarMulti,
        enDosLineas: enDosLineas,
        iniciarPaginador: iniciarPaginador,
        iniciarSwitch: iniciarSwitch
    };
})(window);
