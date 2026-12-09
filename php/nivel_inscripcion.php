<?php

/**
 * De qué parámetros sale la inscripción de un alumno.
 *
 * La regla: la inscripción se cobra según el nivel (grado.id_nivel) del grado
 * que el alumno va a cursar el año al que se inscribe. Se decide por el nivel y
 * nunca por el id del grado, para que la escuela pueda agregar grados (pasó con
 * Sala de 3, id 9) sin tocar este código.
 *
 * Es la misma regla que aplica el sistema nuevo en
 * apps/back/src/cargos/reglas-generacion.ts. Si cambia una, cambia la otra.
 */
class nivel_inscripcion
{
    private static $numero_en_letras = array(1 => 'uno', 2 => 'dos', 3 => 'tres');

    /**
     * Sufijo de los parámetros de un nivel.
     *
     * Sin nivel conocido se usa primario, que es lo que el sistema hizo siempre
     * con el alumno del que no se sabe a qué grado va. Un nivel que existe pero
     * no tiene parámetros propios (secundario) no cae en primario: pide los
     * suyos, y si no están cargados el cargo no se genera.
     */
    public static function sufijo($id_nivel)
    {
        if ($id_nivel === null || $id_nivel === '') {
            return 'primario';
        }
        switch ((int) $id_nivel) {
            case constantes::get_valor_constante('NIVEL_INICIAL'):
                return 'inicial';
            case constantes::get_valor_constante('NIVEL_PRIMARIO'):
                return 'primario';
            case constantes::get_valor_constante('NIVEL_SECUNDARIO'):
                return 'secundario';
            default:
                return 'nivel_' . (int) $id_nivel;
        }
    }

    /** Parámetro con el importe de la inscripción en un solo pago. */
    public static function parametro_importe($id_nivel)
    {
        return 'importe_inscripcion_' . self::sufijo($id_nivel);
    }

    /** Parámetro que dice si el nivel cobra la inscripción en cuotas. */
    public static function parametro_cobra_en_cuotas($id_nivel)
    {
        return 'cobra_inscripcion_en_cuotas_' . self::sufijo($id_nivel);
    }

    /** Parámetro con el importe de la cuota N de la inscripción. */
    public static function parametro_importe_cuota($id_nivel, $numero_cuota)
    {
        $numero = (int) $numero_cuota;
        $cuota = isset(self::$numero_en_letras[$numero]) ? self::$numero_en_letras[$numero] : (string) $numero;
        return 'importe_cuota_' . $cuota . '_nivel_' . self::sufijo($id_nivel);
    }

    /**
     * Parámetro con el que se reexpresa un cargo de inscripción en la deuda:
     * el de su cuota si se cobró en cuotas, o el del pago único. Devuelve null
     * si no se sabe el nivel, y el cargo se reexpresa a 0 como hasta ahora.
     */
    public static function parametro_de_cargo($id_nivel, $numero_cuota)
    {
        if ($id_nivel === null || $id_nivel === '') {
            return null;
        }
        return empty($numero_cuota)
            ? self::parametro_importe($id_nivel)
            : self::parametro_importe_cuota($id_nivel, $numero_cuota);
    }
}
