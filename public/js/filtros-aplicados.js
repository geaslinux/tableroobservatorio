/*
 * Barra "Filtros aplicados" para todos los formularios de filtro (estilos en public/css/filtros-aplicados.css)
 *
 * Funciona sola en cualquier vista con un <form method="get">: debajo del formulario muestra un chip
 * por cada filtro aplicado ("Ejercicio: 2025 ×"). La × lleva a la misma página sin ese filtro.
 * - Nombre del filtro: la etiqueta del campo (.xx-filtro-label, <label class="label">, <label for>, aria-label o placeholder).
 * - Valor: el texto visible de la opción elegida (no el id), las fechas como dd/mm/aaaa.
 * - Un desplegable con un valor por defecto distinto de "Todos" (el servidor lo eligió sin que esté en la URL)
 *   se muestra como chip fijo, sin ×.
 * Las vistas que ya arman su propia barra (.ej-activos / .ct-aplicados) no se tocan.
 * Para excluir un formulario: <form data-sin-filtros-aplicados>.
 */
(function () {
    'use strict';

    // Parámetros que no son filtros
    var IGNORAR = /^(page(_.*)?|tab|per_page|porPagina|orden|order|sort|dir|_method|csrf.*)$/i;

    function textoLimpio(t) {
        return String(t || '').replace(/\s+/g, ' ').replace(/[:*]\s*$/, '').trim();
    }
    function capitalizar(t) {
        t = textoLimpio(t).toLowerCase();
        return t.charAt(0).toUpperCase() + t.slice(1);
    }
    function fecha(iso) {
        var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(iso || '');
        return m ? m[3] + '/' + m[2] + '/' + m[1] : iso;
    }

    // Nombre del filtro a partir de su campo
    function etiquetaDe(control, form) {
        var grupo = control.closest('[class*="filtro-group"], .field, .control-group, .form-group');
        var lbl = grupo && grupo.querySelector('[class*="filtro-label"], label.label, label');
        if (lbl && lbl.textContent.trim() && !lbl.contains(control)) return capitalizar(lbl.textContent);
        if (control.id) {
            var porFor = form.querySelector('label[for="' + control.id + '"]');
            if (porFor && porFor.textContent.trim()) return capitalizar(porFor.textContent);
        }
        if (control.getAttribute('aria-label')) return capitalizar(control.getAttribute('aria-label'));
        if (control.placeholder) return capitalizar(control.placeholder);
        return capitalizar(control.name.replace(/\[\]$/, '').replace(/_id$/, '').replace(/[_-]+/g, ' '));
    }

    // Texto visible del valor
    function valorDe(controles, valores) {
        var c = controles[0];
        if (c.tagName === 'SELECT') {
            var textos = valores.map(function (v) {
                var op = Array.prototype.find.call(c.options, function (o) { return o.value === v; });
                return op ? textoLimpio(op.textContent) : v;
            });
            return textos.length > 2 ? textos.length + ' seleccionados' : textos.join(', ');
        }
        if (c.type === 'checkbox' || c.type === 'radio') {
            var textosMarcados = controles.filter(function (x) { return valores.indexOf(x.value) !== -1; }).map(function (x) {
                var l = x.closest('label');
                var t = l ? textoLimpio(l.textContent) : '';
                return t || (x.value === '1' || x.value === 'on' ? 'Sí' : x.value);
            });
            return textosMarcados.length > 2 ? textosMarcados.length + ' seleccionadas' : textosMarcados.join(', ');
        }
        if (c.type === 'date') return valores.map(fecha).join(', ');
        if (c.type === 'month') return valores.map(function (v) { return v.split('-').reverse().join('/'); }).join(', ');
        return valores.join(', ');
    }

    // vacio: el filtro tiene un valor por defecto (data-pg-vacio), así que quitarlo es enviarlo vacío ("Todos")
    function urlSin(nombre, vacio) {
        var params = new URLSearchParams(window.location.search);
        params.delete(nombre);
        if (vacio) params.set(nombre.replace(/\[\]$/, ''), '');
        Array.from(params.keys()).forEach(function (k) { if (/^page(_.*)?$/i.test(k)) params.delete(k); });
        var q = params.toString();
        return window.location.pathname + (q ? '?' + q : '');
    }

    function chip(barra, texto, url) {
        var a = document.createElement(url ? 'a' : 'span');
        a.className = 'fa-chip' + (url ? '' : ' fa-chip-fijo');
        if (url) { a.href = url; a.title = 'Quitar este filtro'; }
        else a.title = 'Filtro por defecto';
        a.appendChild(document.createTextNode(texto + ' '));
        if (url) {
            var x = document.createElement('span');
            x.innerHTML = '<i class="fas fa-times" aria-hidden="true"></i>';
            a.appendChild(x);
        }
        barra.appendChild(a);
    }

    function armar(form) {
        if (form.hasAttribute('data-sin-filtros-aplicados')) return;
        var url = new URLSearchParams(window.location.search);

        // Campos del formulario agrupados por nombre (los checkbox "categoria[]" van juntos)
        var porNombre = {}, orden = [];
        Array.prototype.forEach.call(form.elements, function (c) {
            if (!c.name || c.disabled || IGNORAR.test(c.name.replace(/\[\]$/, ''))) return;
            if (c.type === 'hidden' || c.type === 'submit' || c.type === 'button' || c.type === 'reset') return;
            if (!porNombre[c.name]) { porNombre[c.name] = []; orden.push(c.name); }
            porNombre[c.name].push(c);
        });

        var chips = [];
        orden.forEach(function (nombre) {
            var controles = porNombre[nombre];
            var valores = url.getAll(nombre).filter(function (v) { return v !== ''; });
            var etiqueta = etiquetaDe(controles[0], form);

            if (valores.length) {
                chips.push([etiqueta + ': ' + valorDe(controles, valores), urlSin(nombre, controles[0].hasAttribute('data-pg-vacio'))]);
                return;
            }
            // Desplegable múltiple con valores elegidos por el servidor (por ejemplo, el último ejercicio por defecto)
            var m = controles[0];
            if (m.tagName === 'SELECT' && m.multiple && m.hasAttribute('data-pg-vacio') && !url.has(nombre.replace(/\[\]$/, ''))) {
                var elegidos = Array.prototype.filter.call(m.options, function (o) { return o.selected; }).map(function (o) { return o.value; });
                if (elegidos.length && elegidos.length < m.options.length) {
                    chips.push([etiqueta + ': ' + valorDe(controles, elegidos), null]);
                    return;
                }
            }
            // Sin el parámetro en la URL: desplegable con un valor por defecto distinto de "Todos" (primera opción vacía)
            var c = controles[0];
            if (c.tagName === 'SELECT' && !c.multiple && c.options.length && c.options[0].value === '' && c.value !== '') {
                chips.push([etiqueta + ': ' + valorDe(controles, [c.value]), null]);
            }
        });
        if (!chips.length) return;

        var barra = document.createElement('div');
        barra.className = 'fa-aplicados';
        barra.setAttribute('aria-label', 'Filtros aplicados');
        barra.innerHTML = '<span class="fa-titulo"><i class="fas fa-filter" aria-hidden="true"></i> Filtros aplicados:</span>';
        chips.forEach(function (ch) { chip(barra, ch[0], ch[1]); });
        form.parentNode.insertBefore(barra, form.nextSibling);
    }

    function iniciar() {
        // Vistas que ya tienen su propia barra de filtros aplicados
        if (document.querySelector('.ej-activos, .ct-aplicados')) return;
        document.querySelectorAll('form').forEach(function (form) {
            if ((form.getAttribute('method') || 'get').toLowerCase() !== 'get') return;
            if (!form.querySelector('select, input:not([type="hidden"])')) return;
            armar(form);
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', iniciar);
    else iniciar();
})();
