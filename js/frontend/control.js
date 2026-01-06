$(document).ready(function(){	
    getAllDeviations();

    // document.getElementById('buscar-responsable').addEventListener('keyup',buscarPorReesponsable);
    // document.getElementById('buscar-mes').addEventListener('change',filterBydate,true);
    document.getElementById('btn-filtros').addEventListener('click',searchDeviations,true);
    getUsuarios();
})

const   tablaC = document.getElementById('table-control'),
        buscarResponsable = document.getElementById('buscar-responsable'),
        buscarMes = document.getElementById('buscar-mes'),
        buscarEstatus = document.getElementById('buscar-estatus'),
        buscarDepto = document.getElementById('buscar-depto'),
        levelUser = document.getElementById('user-level');

const buscar_estado_semanal = document.getElementById('buscar-estado-semanal'),
      buscar_fechai_semanal = document.getElementById('buscar-fecha-inicio-sem'),
      buscar_fechaf_semanal = document.getElementById('buscar-fecha-fin-sem');
        
const buscar_departamento_depto = document.getElementById('buscar-departamento');

const totales = document.getElementById('total');

function getAllDeviations(){
    $.ajax({
        url: 'servidor/getAllDeviations.php',
        type: 'POST',
        success: function (response){
            var r = JSON.parse(response);
            fillTablecontrol(r)
            printTotal(r)
        }
    });
}

function crearFiltroDepartamento(){
    var frmData = new FormData();
    if(validaFiltrosDepartamentos()){
        
        frmData.append('filtro-departamento',buscar_departamento_depto.value);

        if(check_estatus.checked == true){
            frmData.append('filtro-estatus',filtro_estado.value);
        }

       if(check_fecha.checked == true){
        frmData.append('filtro-fecha1',filtro_fecha.value);
        frmData.append('filtro-fecha2',filtro_fecha_f.value);
        }

       $.ajax({
            url: 'servidor/deviationsByDepartment.php',
            type: 'POST',
            data: frmData,
            processData: false,
            contentType: false,
            cache: false,
            success: function (response){
                var r = JSON.parse(response);
                fillTablecontrol(r);
                printTotal(r);
            }
       })
    }
}


function validaFiltrosDepartamentos(){
    var band = false;
    if(buscar_departamento_depto.value == "0"){
        showError('Seleccione un departamento valido',buscar_departamento_depto);
    }else{
        band = true;
    }

    if (check_estatus.checked == true){
        if (filtro_estado.value == 0){
            showError ('Seleccione una opcion valida',filtro_estado);
            band = false;
        }else{
            band = true;
        }
    }

    if(check_fecha.checked == true){
        if (filtro_fecha_f.value < filtro_fecha.value){
            showError('La fecha final no debe ser menor a la fecha incial',filtro_fecha_f);
            band = false;
        }else{
            band = true;
        }
    }

    return band; 
}

function crearFiltroSemanal(){
    var validaCampos = false,
        frmData = new FormData();
    if(buscar_estado_semanal.value == ""){
        showError ('Elija un estado valido',buscar_estado_semanal);
    }else{
        if(buscar_fechaf_semanal.value < buscar_fechai_semanal.value){
            showError ('El dia de busqueda final no debe ser anterior al inicio',buscar_fechaf_semanal);
        }else{
            validaCampos = true;
        }
    }

    if(validaCampos){

        frmData.append ('buscar-estado',buscar_estado_semanal.value);
        frmData.append ('buscar-fechai',buscar_fechai_semanal.value);
        frmData.append ('buscar-fechaf',buscar_fechaf_semanal.value);

        $.ajax({
            url: 'servidor/getDeviationsByWeek.php',
            type: 'POST',
            data: frmData,
            processData: false,
            contentType:false,
            cache: false,
            success: function (response){
                var r = JSON.parse (response);
                fillTablecontrol (r);
                printTotal(r);
            }
        })
    }
}

function fillTablecontrol (data){
    tablaC.innerHTML = "";

    for (let index = 0; index < data.length; index++) {
        var elemento = document.createElement ('tr'),
        boton1 = "",
        boton2 = "",
        boton3 = "";
        boton4 = "";
        
        if(data[index].estado == "Abierto"){
            boton1 = "<button class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Actualizar Fecha' onclick='showFechaCompromiso("+data[index].id+");'><i class='fas fa-calendar-alt'></i></button>"
            boton2 = "<button class='btn btn-sm btn-primary buttons' data-toggle='tooltip' data-placement='top' title='Procesar' onclick='showProcessModal("+data[index].id+");'><i class='fas fa-cogs'></i></button>"
            boton3 = "<button class='btn btn-sm btn-danger buttons' data-toggle='tooltip' data-placement='top' title='Cancelar Desviacion' onclick='showModalCancel("+data[index].id+")'><i class='fas fa-trash'></i></button>";
            boton4 = "<button class='btn btn-sm btn-primary buttons' data-toggle='tooltip' data-placement='top' title='Reasignar' onclick='showModalChangeU(\""+data[index].id+"\",\""+data[index].responsable+"\");'><i class='fas fa-exchange-alt'></i></button>";
        }else if(data[index].estado == "Cerrado"){
            boton1 = boton1 = "<button data-toggle='tooltip' data-placement='top' title='Volver a abrir' class='btn btn-sm btn-primary' disabled><i class='fas fa-door-open'></i></button> "
        }
        

        elemento.innerHTML += ( "<td>"+data[index].id+"</td>"
        + "<td>"+data[index].observador+"</td>"
        + "<td>"+data[index].departamento+"</td>"
        + "<td>"+data[index].responsable+"</td>"
        + "<td>"+data[index].fecha+"</td>"
        + "<td>"+data[index].estado+"</td>"
        + "<td class='text-center'><button class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Detalles' onclick='verDetallesDesviacion("+data[index].id+");'><i class='fas fa-eye'></i></button> </td>"
        + "<td class='text-center'>"
        + boton1
        + boton2
        + boton4
        + boton3
        + "</td>"
        )
        tablaC.appendChild(elemento);
    }

}
function getPrintDeparments(){
    filter_department.innerHTML(
        
    )
}

function getUsuarios(){
    responsableN.innerHTML += "";
    $.ajax({
        url: 'servidor/getUsuarios.php',
        type: 'POST',
        success: function (response){
            var r = JSON.parse(response);
            for (let index = 0; index < r.length; index++) {
                responsableN.innerHTML += "<option value="+r[index].inicales+">"+r[index].nombre+"</option>";
            }
        }
    });
}

function buscarPorReesponsable(){
    var data = buscarResponsable.value;
    data = data.toUpperCase();
    console.log(data);
}

function searchDeviations(){
    let frmData = new FormData();
    if(buscarEstatus.value == ""){
        showError('Seleccione una opcion valida',buscarEstatus);
    }else if(buscarMes.value == ""){
        showError('Seleccione una opcion valida',buscarMes);
    }else if(buscarDepto.value == ""){
        showError('Seleccione una opcion valida',buscarDepto);
    }else{
        // se realiza la busqueda
        frmData.append ('buscar-estatus',buscarEstatus.value);
        frmData.append ('buscar-mes',buscarMes.value);
        frmData.append ('buscar-depto',buscarDepto.value);

        $.ajax({
            url: 'servidor/filtrarDesviaciones.php',
            type: 'POST',
            data: frmData,
            processData: false,
            contentType: false,
            cache: false,
            success: function (response){
                var r = JSON.parse(response);
                fillTablecontrol(r);
                printTotal(r);
            }
        })
    }
}

function printTotal(r){
    total = r.length;
    totales.innerHTML = total;
}