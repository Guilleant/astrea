<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ActividadesPOTSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Nombre de la tabla
        $tabla = "actividadpots";

        Schema::disableForeignKeyConstraints();

        //Eliminar el contenido de la tabla antes de insertar los datos de prueba
        DB::table($tabla)->truncate();

        //Array con los datos
        $i = 1;
        $datos = [
            [1, '116', 'Normas especiales para usos de alto impacto', 1, 'Normas para servicios técnicos especializados', 'Estos usos se podrán localizar en predios con frente a la malla vial arterial municipal y las vias de integración regional, exceptuando el sector definido por las Fichas Normativas No. 4 y 5 como Centro histórico o de conservación". Los talleres de carpintería se podrán ubicar en cualquier comuna y sector normativo a excepción del Centro histórico o de conservación" 
                Deberán cumplir con los siguientes requerimientos: 
                a. Dar solución al cargue y descargue al interior del predio 
                b. Los estacionamientos deberán resolverse al interior de predio 
                c. Generar soluciones para ruidos y contaminaciones olfativas provenientes de las actividades propias del taller.'],
            [2, '116', 'Normas especiales para usos de alto impacto', 2, 'normas para servicio al automóvil / motocicletas', 'Estos usos se podrán localizar en predios con frente a la malla vial arterial municipal y las vías de integración regional, exceptuando el sector definido por las Fichas Normativas No. 4 y 5 como Centro histórico o de conservación. 
                Deberán cumplir con los siguientes requerimientos: 
                a. Resolver al interior del predio las áreas de trabajo. Queda absolutamente prohibido que la actividad ocupe andenes, calles y espacios públicos 
                b. Resolver al interior del predio los estacionamientos 
                c. Generar soluciones para ruidos y contaminaciones olfativas provenientes de las actividades propias del taller.|'],
            [3, '116', 'Normas especiales para usos de alto impacto', 3, 'Normas para Servicio de Diversión', 'Para su localización las discotecas, tabernas y billares deberán cumplir con los siguientes requerimientos: 
                a. Insonorizar los inmuebles para no generar impactos en las áreas vecinas 
                d. Diseñar un sistema efectivo para emergencias. 
                e. Se podrán implantar discotecas en los pisos superiores de los edificios, pero estos tendrán que generar sistemas de insonorización para que la música no llegue a terrazas o zonas comunes que provoquen contaminación auditiva en el entorno. 
                f. Los dueños de estos establecimientos que no cuenten con el espacio suficiente para la construcción de parqueaderos en el sitio podrán construirlos y/o disponerlos en parqueaderos existentes en la zona mediante los convenios o contratos correspondientes.'],
            [4, '116', 'Normas especiales para usos de alto impacto', 4, 'Norma para servicio de alojamiento por horas', 'a. Insonorizar los inmuebles para no generar impactos en las áreas vecinas. 
                b. Los dueños de estos establecimientos que no cuenten con el espacio suficiente para la construcción de parqueaderos en el sitio podrán construirlos y/o disponerlos en parqueaderos existentes en la zona mediante los convenios o contratos correspondientes.'],
            [5, '116', 'Normas especiales para usos de alto impacto', 5, 'Normas para servicios de prostitución', 'Los servicios de prostitución solo se podrán desarrollar en la zona indicada en la “Ficha Normativa Número 1”. Los establecimientos que prestan estos servicios, que se encuentren funcionando en otras zonas de la ciudad en las cuales no se permite dicho uso, si desean continuar con su actividad, deberán trasladarse a dicha zona. 
                La Administración Municipal, en cabeza de las Secretarias de Gobierno, Asuntos Sociales y Planeación Municipal, adelantará un Programa de reordenamiento de los servicios de alto impacto referidos a la prostitución y actividades afines, en el cual se establecerán las actuaciones, las actividades y todos los demás aspectos necesarios para el ordenamiento urbanístico de la actividad en la zona. 
                El ordenamiento urbanístico deberá tener en cuenta la articulación de la actividad con otras actividades comerciales y los servicios de alojamiento por horas. Se enfatizará en el mejoramiento del espacio público y la adecuación. Amoblamiento y arborización de calles. Se establecerá además el tiempo de transición para la relocalización de establecimientos existentes en otras zonas de la ciudad, en la zona indicada en la Ficha Normativa Número 1. Para la formulación de dicho Programa, la Administración Municipal cuenta con un plazo de dos años. contados a partir de la adopción del presente Acuerdo. 
                Entretanto, las condiciones para el desarrollo del uso en la Zona Permitida, son las siguientes:
                a. Los establecimientos destinados a la prostitución y sus actividades ligadas, deberán funcionar en estructuras diseñadas y construidas para este uso. La actividad deberá desarrollarse totalmente hacia el interior de los predios. Se prohíbe el exhibicionismo en el espacio público y desde el espacio privado hacia la calle. 
                b. Los establecimientos deberán cumplir con las normas urbanas referentes a los usos del suelo y edificabilidad. contempladas en la ficha reglamentaria correspondiente Para el desarrollo de los usos permitidos se deberá obtener la correspondiente licencia de construcción en sus diferentes modalidades o reconocimiento. 
                c. Se deberán solucionar los estacionamientos al interior del predio o edificación donde se desarrolla el uso, o en zonas de estacionamientos aledañas. Se exige un estacionamiento por cada 25 metros cuadrados de área construida, como mínimo. 
                d. Se deberán insonorizar los establecimientos con el fin mitigar los impactos sobre los predios vecinos. Los locales deben cumplir con garantías de seguridad, servicio y salubridad para los usuarios.'],
            [6, '116', 'Normas especiales para usos de alto impacto', 6, 'Normas para comercio pesado', 'Los almacenes que desarrollen la comercialización de maquinaria pesada deberán cumplir con los siguientes requerimientos: 
                a. Ubicarse sobre corredores viales de jerarquía regional o municipal, en los que sea posible el tránsito de transporte de carga sin causar impactos en el entorno. 
                c. Deberá solucionar el cargue y descargue al interior del predio d. Los estacionamientos deberán resolverse al interior de predio 
                d. Los estacionamientos deberán resolverse al interior de predio
                La venta de maquinaria pesada se podrá ubicar en las siguientes comunas y sectores normativos:
                FNC No. 1. Sobre la carrera 4 o variante a Tolú 
                FNC No. 3. Sobre la calle 380 troncal de occidente o carrera 4 - variante a Tolú 
                FNC No. 4. Sobre la calle 38 o Troncal de occidente 
                FNC No. 5. Sobre la calle 38 o troncal de occidente 
                FNC No. 7. Sobre la calle 38 o troncal de occidente 
                FNC No. 8. Sobre la calle 38 o troncal de occidente 
                FNC No. 9. Sobre la calle 38 o troncal de occidente 
                FNC No. 10 Policarpa o de expansión urbana 
                A futuro se podrá desarrollar esta actividad sobre las siguientes vías arteriales: 
                -Proyección de la vía Policarpa desde la troncal de occidente hasta la nueva variante. 
                -Proyección de la vía las Delicias o carrera 9 desde la troncal de occidente hasta la nueva variante 
                -Proyección de la calle La calle La Narciza o carrera 15, desde la troncal de occidente hasta la nueva variante'],
            [7, '116', 'Normas especiales para usos de alto impacto', 7, 'Normas para defensa y Justicia', 'Las regulaciones para este tipo de equipamientos se establecerán en el marco de la formulación del Plan Maestro de Equipamientos, que desarrollará y adoptará la Administración Municipal.'],
            [8, '116', 'Normas especiales para usos de alto impacto', 8, 'Normas para servicios funerarios', 'La localización y funcionamiento de este tipo de servicio está regulado por la Resolución Número 1447 2009, por la cual se reglamenta la prestación de los servicios de cementerios, inhumación, exhumación y cremación de cadáveres.
                Los cementerios se localizarán en terrenos fácilmente excavables con un nivel freático para las sepulturas en tierra no inferior a cero punto veinte metros (0.20 m) del fondo de la sepultura, para permitir la adecuada disposición de los cadáveres y la ausencia de contaminación de aguas subterráneas.
                El terreno para la localización de los cementerios debe cumplir con los requisitos exigidos en el Titulo IV de la Ley 09 de 1979 y sus disposiciones reglamentarias. Además, debe contar con el suministro de agua, energía eléctrica y facilidades para el tratamiento, evacuación y disposición de residuos líquidos, sólidos y gaseosos.
                No podrán ser localizados en terrenos inundables o que reciban aguas drenadas de terrenos más altos y contaran con la protección necesaria mediante defensas para evitar inundaciones y derrumbes.
                Los cementerios no podrán ser construidos en terrenos rellenos con basuras que puedan causar problemas sanitarios y ambientales: contarán con vías de acceso en condiciones transitables. 
                Los cementerios deben ubicarse alejados de industrias o actividades comerciales que produzcan olores desagradables o cualquier otro tipo de contaminación Igualmente, deben estar aislados de focos de insalubridad.'],
            [9, '116', 'Normas especiales para usos de alto impacto', 9, 'Normas para la ubicación y funcionamiento de concreteras', 'Las concreteras podrán localizarse en los sectores normativos que correspondan al tratamiento de desarrollo previo cumplimiento de las regulaciones especiales para industria y lo establecido en el correspondiente plan parcial. 
                Adicionalmente deberán cumplir los siguientes requerimientos: 
                a. Resolver hacia el interior del predio todas las actividades propias del uso 
                b. Resolver al interior del predio el cargue y descargue, al igual que los estacionamientos de espera para el cargue 
                c Resolver hacia el interior del predio los estacionamientos de visitantes y administrativos 
                d. Generar en los bordes externos del predio controles ambientales de una ancho mínimo de 10 metros lineales'],
        ];

        //Insertar los datos
        //$i=1;
        foreach ($datos as $reg) {
            DB::table($tabla)->insert([
                'id' => $reg[0],
                'articulo' => $reg[1],
                'tituloArticulo' => $reg[2],
                'nroNorma' => $reg[3],
                'tituloNorma' => $reg[4],
                'descripcionNorma' => $reg[5],

                //Fecha y hora de Inserción y Actualización
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s"),
            ]);
        }
    }
}
