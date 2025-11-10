<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TipoIdentificacionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        try {
            Schema::disableForeignKeyConstraints();
            //Nombre de la tabla
            $tabla = "tipovalors";

            //Eliminar el contenido de la tabla antes de insertar los datos de prueba
            DB::table($tabla)->truncate();

            //Array con los datos
            $i = 1;
            $datos = [
                [1, 'Tipos de Identificacion'],
                [2, 'Clases de procesos'],
                [3, 'Despachos'],
            ];

            //Insertar los datos
            //$i=1;
            foreach ($datos as $reg) {
                DB::table($tabla)->insert([
                    'id' => $reg[0],
                    'nombre' => $reg[1],
                    //Fecha y hora de Inserción y Actualización
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s"),
                ]);
            }

            // VAlores
            $tabla = "valors";

            //Eliminar el contenido de la tabla antes de insertar los datos de prueba
            DB::table($tabla)->truncate();

            //Array con los datos
            $i = 1;
            $datos = [
                [1, 1, 'Cédula de Ciudadanía'],
                [2, 1, 'Nit'],
                [3, 1, 'Cédula de Ciudadanía'],
                [4, 2, 'ACCION CONTRACTUAL'],
                [5, 2, 'REPARACIÓN DIRECTA'],
                [6, 2, 'ORDINARIO LABORAL'],
                [7, 2, ' AGRARIO'],
                [8, 2, 'NULIDAD Y RESTABLECIMIENTO DEL DERECHO'],
                [9, 2, 'ACCION POPULAR'],
                [10, 2, 'ORDINARIO REINVINDICATORIO FICTO'],
                [11, 2, 'CONCORDATO'],
                [12, 2, 'REPARACION DIRECTA'],
                [13, 2, 'ORDINARIO CIVIL'],
                [14, 2, 'SIMPLE NULIDAD'],
                [15, 2, 'ACCION DE GRUPO'],
                [16, 2, 'ORDINARIO DE PERTENENCIA '],
                [17, 2, 'ORDINARIO DE PERTENECIA'],
                [18, 2, 'ACCION POPULAR '],
                [19, 2, 'REPARACION DIRECTA '],
                [20, 2, 'PROCESO DE EXPROPIACION'],
                [21, 2, 'ACCION POPULAR (MEDIDA CAUTELAR)'],
                [22, 2, 'NULIDAD Y RESTABLECIMIENTO DEL DERECHO '],
                [23, 2, 'NULIDAD Y RESTABLECIMIENTO DEL DERECHO- ACCION DE CUMPLIMIENTO'],
                [24, 2, 'SIMPLE NULIDAD '],
                [25, 2, 'PROCESO DE PERTENENCIA'],
                [26, 2, 'NULIDAD'],
                [27, 2, 'CONTROVERSIAS CONTRACTUALES'],
                [28, 2, 'ACCION POPULAR ( MEDIDA CAUTELAR) '],
                [29, 2, 'DECLARTAIVO DE PERTENENCIA'],
                [30, 2, 'DECLARATIVO DE PERTENENCIA EXTRAORDINARIA'],
                [31, 2, 'ACCION DE CUMPLIMIENTO'],
                [32, 2, 'NULIDAD Y RESTABLCIMIENTO DEL DERECHO'],
                [33, 2, 'NULIDAD Y RESTABLECIMIENTO DEL DERECHO- MEDIDA CAUTELAR'],
                [34, 2, 'NULIDAD- MEDIDA CAUTELAR'],
                [35, 2, 'NULIDAD Y RESTABLECIMEINTO DEL DERECHO'],
                [36, 3, 'TRIBUNAL ADMINISTRATIVO (CONSEJO DE ESTADO)'],
                [37, 3, 'JUZGADO 8° ADMINISTRATIVO ORAL DE SINCELEJO'],
                [38, 3, 'TRIBUNAL ADMINISTRATIVO DE SUCRE'],
                [39, 3, 'JUZGADO 3° ADMINISTRATIVO DE DESCONGESTION'],
                [40, 3, 'JUZGADO 2° LABORAL DEL CIRCUITO- Juzgado  3º  laboral del circuito'],
                [41, 3, 'JUZGADO 9°ADMINISTRATIVO ORAL DE SINCELEJO-(Juzgado 4º Adtivo)'],
                [42, 3, 'JUZGADO 4° ADMINISTRATIVO DE DESCONGESTION'],
                [43, 3, 'JUZGADO 5° ADMINISTRATIVO ORAL DE SINCELEJO (Juzgado 4º Adtivo de descongestión)'],
                [44, 3, 'JUZGADO 1° ADMINISTRATIVO DESCONGESTION'],
                [45, 3, 'JUZGADO 9° ADMINISTRATIVO ORAL DE SINCELEJO'],
                [46, 3, 'JUZGADO 2° ADMINSITRATIVO ORAL DE SINCELEJO'],
                [47, 3, 'TRIBUNAL ADMINISTRATIVO DE SUCRE( JUZGADO ° ADTIVO)'],
                [48, 3, 'Juzgado 4º Civil del Circuito'],
                [49, 3, 'JUZGADO 6° ADMINISTRATIVO ORAL DE SINCELEJO'],
                [50, 3, 'TRIBUNAL ADMINISTRATIVO-Juzgado 1º Adtivo'],
                [51, 3, 'TRIBUNAL CONTENCIOSO ADMINISTRATIVO- (Juzgado 9º Adtivo )'],
                [52, 3, 'JUZGADO 1° LABORAL- 3° LABORAL'],
                [53, 3, 'JUZGADO 5° ADMINISTRATIVO DE DESCONGESTION'],
                [54, 3, 'JUZGADO 2° LABORAL DEL CIRCUITO'],
                [55, 3, 'JUZGADO 5° ADMINISTRATIVO ORAL DE SINCELEJO'],
                [56, 3, 'JUZGADO 7° ADMINISTRATIVO DEL CIRCUITO DE SINCELEJO'],
                [57, 3, 'JUZGADO 3° ADMINISTRATIVO ORAL DE SINCELEJO'],
                [58, 3, 'JUZGADO 4° ADMINISTRATIVO ORAL DE SINCELEJO'],
                [59, 3, 'Juzgado 1º Civil del Circuito'],
                [60, 3, 'CONSEJO DE ESTADO mp- Marco Velilla'],
                [61, 3, 'JUZGADO 2° ADMINISTRATIVO DE DESCONGESTION'],
                [62, 3, 'JUZGADO 8 ADMINISTRATIVO- (Juzg 5º adtivo de descongestiòn)'],
                [63, 3, 'JUZGADO 1° ADMINISTRATIVO ORAL DE SINCELEJO'],
                [64, 3, 'JUZGADO 3° LABORAL DEL CIRCUITO - o(Juzgado 2° laboral)'],
                [65, 3, ' TRIBUNAL CONTENCIOSO'],
                [66, 3, 'JUZGADO OCTAVO ADMINISTRATIVO (Juzgado Septimo administraivo oral)'],
                [67, 3, 'Juzgado segundo laboral ( Tercero Laboral)'],
                [68, 3, 'JUZGADO SEGUNDO ADMINISTRATIVO ORAL DEL CIRCUITO DE SINCELEJO-(Juzgado Primero  Administrativo de oral  circuito de Sincelejo)'],
                [69, 3, 'Juzgado octavo administrativo'],
                [70, 3, 'JUZGADO 2 LABORAL DEL CIRCUITO'],
                [71, 3, 'JUZGADO PRIEMRO PROMISCUO DEL CIRCUITO DE COROZAL'],
                [72, 3, 'JUZGADO TERCERO LABORAL'],
                [73, 3, 'Juzgado segundo laboral- PASO AL 3° LABORAL'],
                [74, 3, 'Juzgado Segundo Laboral'],
                [75, 3, 'Juzgado Segundo Administrativo Oral'],
                [76, 3, 'Tribunal Adtivo de Sucre'],
                [77, 3, 'JUZGADO OCTAVO ADMINISTRATIVO DE SINCELEJO'],
                [78, 3, 'JUZGADO TERCERO LABORAL-Juzgado Segundo Laboral'],
                [79, 3, 'Juzgado 1º Administrativo oral '],
                [80, 3, 'JUZGADO SEGUNDO ADMINSTRATIVO ORAL DEL CIRCUITO'],
                [81, 3, 'Juzgado 5° Administrativo de oral  circuito de Sincelejo'],
                [82, 3, 'CONSEJO DE ESTADO- (TRIBUNAL ADMINISTRATIVO DE SUCRE)'],
                [83, 3, 'Juzgado noveno administrativo oral'],
                [84, 3, 'Juzgado 01 administrativo oral'],
                [85, 3, 'Juzgado Tercero laboral del circuito'],
                [86, 3, 'Juzgado sexto administrativo oral'],
                [87, 3, 'TRIBAN ADMINISTRATIVO'],
                [88, 3, 'Juzgado quinto administrativo oral. TRIBUNAL  ADMINISTRATIVO'],
                [89, 3, 'juzado sexto administrativo oral'],
                [90, 3, 'Juzgado 08 administrativo de sincelejo'],
                [91, 3, 'Juzgado tercero administrativo oral'],
                [92, 3, 'Juzgados segundo administrativo del cicuito de sincelejo'],
                [93, 3, 'Juzgado sexto administrativo oral '],
                [94, 3, 'TRIBUNAL ADMINISTRATIVO'],
                [95, 3, 'JUZGADO OCTAVO ADMINISTRATIVO (JUZGADO SEPTIMO ADMINISTRATIVO ORAL  DE SINCELEJO)'],
                [96, 3, 'JUZGADO PRIMERO CIVIL DEL CIRCUITO ESPECIALIZADO EN RESTITUCION DE TIERRAS-SINCELEJO'],
                [97, 3, 'JUZGADO OCTAVO ADMINISTRATIVO ORAL DEL CIRCUITO'],
                [98, 3, 'JUZGADO SEGUNDO ADMINISTRATIVO ORAL  DE SINCELEJO'],
                [99, 3, 'TRIBUNAL ADMINISTARTIVO DE SUCRE(JUZGADO 4ADM)'],
                [100, 3, 'CONSEJO DE  ESTADO- (TRIBUNAL ADMINISTARTIVO DE SUCRE)'],
                [101, 3, 'JUZGADO QUINTO ADMINISTRATIVO  DE SINCELEJO'],
                [102, 3, 'JUZGADO SEGUNDO ADMNISTRATIVO  ORAL DE SINCELEJO'],
                [103, 3, 'JUZGADO PRIMERO ADMINISTRATIVO ORAL  DE SINCELEJO'],
                [104, 3, 'JUZGADO NOVEVO ADMINISTRATIVO ORAL DEL CIRCUITO DE SINCELEJO'],
                [105, 3, 'JUZGADO SEGUNDO ADMINIDTRATIVO DEL CIRCUITO'],
                [106, 3, 'JUZGADO PRIMERO ADMNISTRATIVO  ORAL DE SINCELEJO'],
                [107, 3, 'JUZGADO TERCERO LABORAL DEL CIRCUITO DE SINCELEJO'],
                [108, 3, 'JUZGADO CUARTO ADMINISTRATIVO ORAL  DE SINCELEJO'],
                [109, 3, 'JUZGADO NOVENO ADMINISTRATIVO ORAL  DE SINCELEJO'],
                [110, 3, 'JUZGADO PRIMERO CIVIL DEL CIRCUITO ESPECIALIZADO EN RESTITUCION DE TOERRAS-SINCELEJO'],
                [111, 3, 'JUZGADO CUARTO CIVIL DEL CIRCUITO, ESPECIALIZADO EN RESTITUCION DE TIERRAS'],
                [112, 3, 'JUZGADO SEGUNDO LABORAL DEL CIRCUITO DE SINCELEJO'],
                [113, 3, 'JUZGADO CUARTO ADMINISTRATIVO ORAL DE SINCELEJO'],
                [114, 3, 'JUZGADO SEXTO ADMINISTRATIVO ORAL  DE SINCELEJO'],
                [115, 3, 'JUZGADO QUINTO ADMINISTRATIVO ORAL DEL CIRCUITO DE SINCELEJO'],
                [116, 3, 'TRIBUNAL ADMINISTRATIVO DE SUCRE - (JUZGADO NOVENO ADMINISTRATIVO  DEL CIRCUITO)'],
                [117, 3, 'TRIBUNAL ADMIISTRATIVO DE SUCRE'],
                [118, 3, 'JUZGADO QUINTO ADMINISTRATIVO ORAL DE SINCELEJO'],
                [119, 3, 'JUZGADO NOVENO ADMINISTRATIVO ORAL DE SINCELEJO'],
                [120, 3, 'JUZGADO PRIMERO ADMINISTRATIVO ORAL DEL CIRCUITO'],
                [121, 3, 'JUZGADO SEGUNDO ADMINISTRATIVO DEL CIRCUITO DE SICNELEJO'],
                [122, 3, ' JUZGADO OCTAVO ADMINISTRATIVO ORAL DEL CIRCUITO DE SINCELEJO (JUZGADO 7° ADMINSITRATVO ORAL  DEL CIRCUITO DE SINCELEJO)'],
                [123, 3, 'JUZGADO PRIMERO CIVIL DEL CIRCUITO DE SINCELEJO'],
                [124, 3, 'TRIBUNAL ADMINISTRATIVO (JUZGADO SEXTO ADMINISTRATIVO ORAL DE SINCELEJO)'],
                [125, 3, 'JUZGADO SEXTO ADMINISTRATIVO ORAL DE SINCELEJO'],
                [126, 3, 'JUZGADO CUARTO ADMNISTRATIVO DE SINCELEJO'],
                [127, 3, 'TRIBUNAL ADMINISTRATIVO DE SUCRE (JUZGADO SEPTIMO ADMISTRATIVO)'],
                [128, 3, 'JUZGADO PRIMERO ADMINISTRATIVO  ORAL DEL CIRCUIO DE SINCELEJO'],
                [129, 3, 'JUZGADO TERCERO ADMINISTRATIVO ORAL DEL CIRCUITO DE SICENELEJO'],
                [130, 3, 'JUZGADO OCTAVO ADMINISTRATIVO ORAL DEL CIRCUITO DE SICENELEJO'],
                [131, 3, 'JUZGADO OCTAVO ADMINISTRATIVO ORAL DE SINCELEJO'],
                [132, 3, 'JUZGADO SEGUNDO ADMINISTRATIVO DEL CIRCUITO DE SINCELEJO'],
                [133, 3, 'JUZGADO CUARTO CIVIL ORAL DEL CIRCUITO DE SINCELEJO'],
                [134, 3, 'JUZGADO SEGUNDO ADMIISTRATIVO DEL CIRCUITO DE SINCELEJO'],
                [135, 3, 'JUZGADO OCTAVO ADMINITRATIVO '],
                [136, 3, 'JUZGADO CUARTO ADMINISTRATIVO ORAL DE SINCELJO'],
                [137, 3, 'JUZGADO SEPTIMO ADMINISTRATIVO (JUZGADO SEXTO ADMINISTRATIVO ORAL DE SINCELEJO)'],
                [138, 3, 'JUZGADO PRIMERO ADMINISTRATIVO ORAL DEL CIRCUITO DE SINCELEJO'],
                [139, 3, 'JUZGADO TERCERO ADMINISTRATIVO ORAL DEL CIRCUITO DE SINCELEJO'],
                [140, 3, 'JUZGADO SEGUNDO ADMINISTRATIVO ORAL DEL CIRCUITO DE SINCELEJO'],
                [141, 3, 'JUZGADO PRIMERO CIVIL MUNICIPAL DEL CIRCUITO DE SINCELEJO'],
                [142, 3, 'TRIBUNAL ADMINISTARTIVO- (JUZGADO TERCERO ADMINISTRATIVO ORAL  DEL CIRCUITO DE SINCELEJO)'],
                [143, 3, 'JUZGADO QUINTO ADMINISTRATIVO ORAL DE SINCELEJO '],
                [144, 3, 'JUZGADOTERCERO LABORAL DEL CIRCUITO'],
                [145, 3, 'JUZGADO PRIMERO ADMINISTRATIVO ORAL DE SINCELEJO'],
                [146, 3, 'JUZGADO SEPTIMO ADMINISTRATIVO ORAL DEL CIRCUITO DE SINCELEJO'],
                [147, 3, 'JUZGADO  SEPTIMO ADMINISTRATIVO ORAL DEL CIRCUITO DE SINCELEJO'],
                [148, 3, 'JUZGADO NOVENO ADMINISTRATIVO ORAL DEL CIRCUITO DE SINCELEJO.'],
                [149, 3, 'JUZGADO SEXTO JUDICIAL ADMINISTRATIVO ORAL DE SINCELEJO '],
                [150, 3, 'JUZGADO 7° ADMINSITRATVO ORAL  DEL CIRCUITO DE SINCELEJO'],
                [151, 3, 'JUZGADO 38 ADMINISTRATIVO  ORAL DEL CIRCUITO JUDICAL DE BOGOTA '],
                [152, 3, 'TRIBUNAL ADMINISTRATIVO DE SUCRE- (JUZGADO PRIMERO ADMINISTRATIVO ORAL DE SINCELEJO)'],
                [153, 3, 'JUZGADO 3° ADMINISTRATIVO DE SINCELEJO'],
                [154, 3, 'JUZGADO SEPTIMO ADMINISTRATIVO DEL CIRCUITO DE SINCELEJO'],
                [155, 3, 'JUZGADO SEXTO ADMINISTRATIVO  DE SINCELEJO'],
                [156, 3, 'JUZGADOSEXTO ADMINISTRATIVO ORAL DE SINCELEJO'],
                [157, 3, 'JUZGADO SEGUNDO ADMINISTRATIVO  DESINCELEJO'],
                [158, 3, 'JUZGADO 4° ADMINISTRATIVO ORAL DE SINCELLEJO'],
                [159, 3, 'JUZGADO 8° ADMINISTRATIVO DEL CIRCUITO '],
                [160, 3, 'JUZGADO 3° CIVIL ORAL DEL CIRCUITO'],
                [161, 3, 'JUZGADO NOVERNO ADMINISTRATIVO ORAL DEL CIRCUITO'],
                [162, 3, 'JUZGADO NOVENO ADMINISTRATIVO ORAL DEL CIRCUITO DE SINCELEJO'],
                [163, 3, 'JUGADO QUINTO ADMINISTRATIVO ORAL DE BARRANQUILLA'],
                [164, 3, 'JUZGADO SEPTIMO ADMINISTRATIVO DEL CIRCUITO'],
                [165, 3, 'JUZGADO SEGUNDO ADMINISTRATIVO ORAL  DEL CIRCUITO DE SINCELEJO'],
                [166, 3, 'JUZGADO SEXTO CIVIL DEL CIRCUITO DE SINCELEJO'],
                [167, 3, 'JUZGADO MUNICIPAL DE PEQUEÑAS CAUSAS LABORAL DE SINCELEJO'],
                [168, 3, 'JUZGADO SEPTIEMO ADMINISTRATIVO DEL CIRCUITO'],
                [169, 3, 'JUZGADO SEXTO ADMINISTRATIVO ORAL DEL CIRCUITO DE SINCELEJO'],
                [170, 3, 'JUZGADO DE PEQUEÑAS CAUSAS Y COMPETENCIA MULTIPLE DE SINCELEJO.'],
                [171, 3, 'JUZGADO 9° ADMINISTRATIVO ORAL DEL CIRCUITO'],
                [172, 3, 'JUZGADO 1° ADMINITRATIVO ORAL DEL CIRCUITO DE SINCELEJO'],
                [173, 3, 'JUZGADO 2° LABORAL DEL CIRCUITO DE SINCELEJO'],
                [174, 3, 'TRIBUNAL ADMINISTRATIVO DE SUCRE '],
                [175, 3, 'JUZGADO 7° ADMINSTRATIVO DEL CIRCUITO'],
                [176, 3, 'JUZGADO 3° LABORAL'],
                [177, 3, 'JUZGADO 3° ADMINISTRATIVO DEL CIRCUITO DE SINCELEJO'],
                [178, 3, 'JUZGADO 8° ADMINISTRATIVO ORAL DE SINCELEJO-SUCRE'],
                [179, 3, 'JUZGADO 2° ADMINITRATIVO ORAL DEL CIRCUITO DE SINCELEJO'],
                [180, 3, 'JUZGADO DE PEQUEÑAS CAUSAS Y COMPETENCIA MULTIPLE DE SINCELEJO'],
                [181, 3, 'JUZGADO DE PEQUEÑAS ACUSAS SINCELEJO- SUCRE'],
                [182, 3, 'JUZGADO PROMISCUO DEL CIRCUITO DE LA VIRGINIA RISARALDA'],
                [183, 3, 'JUZGADO 4° ADMINISTRATIVO ORAL DE SINCELEJO '],
                [184, 3, 'JUZGADO 2° ADMINISTRATIVO ORAL DEL CIRCUITO'],
                [185, 3, 'JUZGADO 2° ADMINISTRATIVO ORAL DEL CIRCUITO DE SINCELEJO'],
                [186, 3, 'JUZGADO 4° ADMINISTRATIVO ORAL DEL CIRCUITO DE SINCELEJO'],
                [187, 3, 'JUZGADO 5° ADMINISTRATIVO DEL CIRCUITO DE SINCELEJO'],
                [188, 3, 'JUZGADO 2° ADMINSTRATIVO DEL CIRCUITO'],
                [189, 3, 'JUZGADO 2° ADMINISTRATIVO DEL CIRCUITO DE SINCELEJO '],
                [190, 3, 'JUZGADO 5° ADMINISTRATIVO ORAL DEL CIRCUITO'],
                [191, 3, 'JUZGADO 3° ADMINISTRATIVO DEL CIRCUITO DE SINCELEJO '],
                [192, 3, 'JUZGADO 2° ADMINISTRATIVO DEL CIRCUITO DE SINCELEJO'],

            ];

            //Insertar los datos
            //$i=1;
            foreach ($datos as $reg) {
                DB::table($tabla)->insert([
                    'id' => $reg[0],
                    'tipovalor_id' => $reg[1],
                    'valor' => $reg[2],
                    //Fecha y hora de Inserción y Actualización
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s"),
                ]);
            }
        } catch (\Exception $e) {
            DB::rollBack();
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
}
