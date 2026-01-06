$(document).ready(() => {
    document.getElementById('checkbox-estado').addEventListener('change',() =>{
        if(document.getElementById('checkbox-estado').checked == true){
            document.getElementById('buscar-estado').removeAttribute('disabled','disabled')
        }else{
            document.getElementById('buscar-estado').setAttribute('disabled','disabled')
        }
    });

    document.getElementById('checkbox-fecha').addEventListener('change',() =>{
        if(document.getElementById('checkbox-fecha').checked == true){
            document.getElementById('buscar-fecha-inicio').removeAttribute('disabled','disabled')
            document.getElementById('buscar-fecha-fin').removeAttribute('disabled','disabled')
        }else{
            document.getElementById('buscar-fecha-inicio').setAttribute('disabled','disabled')
            document.getElementById('buscar-fecha-fin').setAttribute('disabled','disabled')
        }
    });

    document.getElementById('checkbox-empleado').addEventListener('change',() =>{
        if(document.getElementById('checkbox-empleado').checked == true){
            document.getElementById('buscar-empleado').removeAttribute('disabled','disabled')
        }else{
            document.getElementById('buscar-empleado').setAttribute('disabled','disabled')
        }
    });
})

const   check_estatus    = document.getElementById('checkbox-estado'),
        check_fecha     = document.getElementById('checkbox-fecha'),
        check_empleado  = document.getElementById('checkbox-empleado'),
        filtro_estado   = document.getElementById('buscar-estado'),
        filtro_fecha    = document.getElementById('buscar-fecha-inicio'),
        filtro_fecha_f  = document.getElementById('buscar-fecha-fin'),
        filtro_empleado = document.getElementById('buscar-empleado'),
        table_department = document.getElementById('table-department');
        
function getAllDeviationsByDepartment(){
    $.ajax({
        url: 'servidor/deviationsByDepartment.php',
        type: 'POST',
        success: function (response) {
            var r = JSON.parse(response);
            printTableDepartment(r);
        }
    });
}


function printTableDepartment (data){
    table_department.innerHTML = "";
    for (let index = 0; index < data.length; index++) {
        var elemento = document.createElement('tr');
        elemento.innerHTML += ("<td>"+data[index].id+"</td>"
        + "<td>"+data[index].fecha+"</td>"
        + "<td>"+data[index].observador+"</td>"
        + "<td>"+data[index].departamento+"</td>"
        + "<td>"+data[index].descripcion+"</td>"
        + "<td>"+data[index].responsable+"</td>"
        + "<td>"+data[index].estado+"</td>"
        )
        table_department.appendChild(elemento);
    }
}

function crearFiltro(){  
    var valido = validaFiltros(),
        frmData = new FormData ();
    
    if (valido){
       if(check_estatus.checked == true){
            frmData.append('filtro-estatus',filtro_estado.value);
       }

       if(check_fecha.checked == true){
        frmData.append('filtro-fecha1',filtro_fecha.value);
        frmData.append('filtro-fecha2',filtro_fecha_f.value);
       }

       if(check_empleado.checked == true){
        frmData.append('filtro-empleado',filtro_empleado.value);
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
                printTableDepartment(r);
            }
       })
    }
}

function validaFiltros(){
    var band = false;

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

    if(check_empleado.checked == true){
        if (filtro_empleado.value == 0){
            showError('Seleccione un usuario valido',filtro_empleado);
            band = false;
        }else{
            band = true;
        }
    }

    return band; 
}

function getUsuarios(){
    $.ajax({
        url: 'servidor/getUsuariosByDepartment.php',
        type: 'POST',
        success: function (response){
            var r = JSON.parse(response);
            for (let index = 0; index < r.length; index++) {
                filtro_empleado.innerHTML += "<option value="+r[index].iniciales+">"+r[index].nombre+"</option>";   
            }
        }
    });
}