<?php

/**
 * Filtros de varios valores (pastillas de los gráficos y desplegables de selección múltiple).
 *
 * En la URL un filtro puede venir como un solo valor (?turno=TARDE) o como lista (?turno[]=TARDE&turno[]=MAÑANA).
 * Sin el parámetro, o con todas las opciones marcadas, no se filtra.
 * "SIN DATO" es como los paneles muestran un campo vacío o nulo, así que se traduce a esa condición.
 */

if (! function_exists('filtro_lista')) {
    /**
     * Valores de un filtro de la URL como lista (sin vacíos ni repetidos).
     */
    function filtro_lista(string $nombre): array
    {
        $valor = service('request')->getGet($nombre);
        if ($valor === null || $valor === '') {
            return [];
        }
        $lista = is_array($valor) ? $valor : [$valor];
        $lista = array_map(static fn ($v) => trim((string) $v), $lista);

        return array_values(array_unique(array_filter($lista, static fn ($v) => $v !== '')));
    }
}

if (! function_exists('aplicar_filtro_lista')) {
    /**
     * Agrega "campo IN (valores)" al builder o modelo. "SIN DATO" incluye los registros con el campo vacío o nulo.
     *
     * @param \CodeIgniter\Database\BaseBuilder|\CodeIgniter\Model $builder
     */
    function aplicar_filtro_lista($builder, string $campo, array $valores)
    {
        if ($valores === []) {
            return $builder;
        }
        $conDato = array_values(array_filter($valores, static fn ($v) => mb_strtoupper($v, 'UTF-8') !== 'SIN DATO'));
        $sinDato = count($conDato) !== count($valores);

        $builder->groupStart();
        if ($conDato !== []) {
            $builder->whereIn($campo, $conDato);
        }
        if ($sinDato) {
            $builder->orGroupStart()->where($campo, null)->orWhere($campo, '')->groupEnd();
        }
        $builder->groupEnd();

        return $builder;
    }
}
