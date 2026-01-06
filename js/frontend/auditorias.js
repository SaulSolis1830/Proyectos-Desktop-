const tablaD = document.getElementById('tbody-auditorias'),
      tablaP = document.getElementById('tbody-auditoriaspest'),
      tablaPA = document.getElementById('tbody-pendientes'),
      foliom = document.getElementById('title-m-folio-m'),
      tablaEvi = document.getElementById('tbody-evidencias'),
      folioEvi = document.getElementById('evidencias-folio-m'),
      tablaTareas = document.getElementById('tbody-tareas'),
      folioTarea = document.getElementById('tareas-folio-m'),
      fecha = document.getElementById('desv-m-fecha'),
      area = document.getElementById('desv-m-area'),
      observador = document.getElementById('desv-m-observador'),
      estatus = document.getElementById('desv-m-estatus'),
      descripcion = document.getElementById('desv-m-descripcion'),
      sugerencia = document.getElementById('desv-m-sugerencia'),
      tipo = document.getElementById('desv-m-tipo'),
      clasificacion = document.getElementById('desv-m-clasificacion'),
      responsable = document.getElementById('desv-m-responsable'),
      acciones = document.getElementById('desv-m-comentarios'),
      fechaC = document.getElementById('desv-m-fechaC'),
      fechaR = document.getElementById('desv-m-fechaR'),
      contenedor = document.getElementById('content-file-principal'),
      loader1 = document.getElementById('loader1'),
      loader2 = document.getElementById('loader2'),
      loaderu = document.getElementById('loaderuser'),
      loaderc = document.getElementById('loadercancelar');

//Modal fecha compromiso
const inputFechaC = document.getElementById('desviacion-fechaCompromiso');
      btnActualizarFecha = document.getElementById('btn-updateFecha');

//Modal Procesar Solicitud 
const comentarios = document.getElementById('desviacion-comentarios'),
      archivoCierre = document.getElementById('desviacion-archivosResponsable'),
      btnProcesar = document.getElementById('btn-closeDeviation');

//modal Cambiar usuario
        responsableA = document.getElementById('desviacion-responsablea'),
        responsableN = document.getElementById('desviacion-responsablen'),
        btnChangeR = document.getElementById('btn-changeUser');

//Modal Cancelar la desviacion
const   btnCancelD = document.getElementById('btn-cancelDeviation')
        comentarioCancelario = document.getElementById('desviacion-comentarios-cancelar');    

        function getCFortnight(){
            let fecha = new Date();
            var mes = fecha.getMonth() + 1;
            var dia = fecha.getDay();
            var quincena;
            console.log ("mes" + mes);
            console.log("dia " + dia)
            quincena = (mes - 1) * 2;
            if (dia <= 15 ){
              quincena = quincena + 1;
            } else {
              quincena = quincena + 2;
            }
            
            return quincena;
          }

function getMyAudits(){
    $.ajax({
        url: 'servidor/getMyAudits.php',
        type: 'POST',
        success: function (response){
            var r = JSON.parse(response);
            llenarTabla(r)
        }
    });
}

function getAuditsPE(){
    $.ajax({
        url: 'servidor/getAuditsPE.php',
        type: 'POST',
        success: function (response){
            var r = JSON.parse(response);
            llenarTabla3(r)
        }
    });
}

function getAuditInfo(id){
    $.ajax({
        url: 'servidor/getInfoAudit.php',
        type: 'POST',
        data: 'id='+ id,
        success: function (response){
            var r = JSON.parse(response);
            llenarTabla(r)
        }
    });
}

function getAuditEvidences(folio){
    $.ajax({
        url: 'servidor/getEvidences.php',
        type: 'POST',
        data: 'aud-id='+ folio, 
        success: function (response){
            var r = JSON.parse(response);
            llenarTablaEvi(r)
        }
    });
}

function getAuditTareas(folio){
    $.ajax({
        url: 'servidor/getTask.php',
        type: 'POST',
        data: 'folio='+ folio, 
        success: function (response){
            var r = JSON.parse(response);
            llenarTablaTareas(r)
        }
    });
}

function getMyPendingAudits(){
    $.ajax({
        url: 'servidor/getMyPendingAudits.php',
        type: 'POST',
        success: function (response){
            var r = JSON.parse(response);
            llenarTabla2(r)
        }
    });
}

function llenarTabla(data){
    tablaD.innerHTML = "";
    for (let index = 0; index < data.length; index++) {
        var elemento = document.createElement ('tr'),
        boton1 = "<span class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Tareas'  onclick='verTareasAud("+data[index].aud_folio+");'><i class='fas fa-thumbtack'></i></span>",
        boton2 = "<td class='text-center'> <span class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Audit'  onclick='showAudit("+data[index].aud_folio+");'><i class='fas fa-clipboard-list'></i></span> </td>",
        boton3 = ""; 
        if (data[index].estado == "FINALIZADA"){
            if(data[index].score >= 90){
                boton2 = "<td class='text-center font-weight-bold text-success'>" + data[index].score + "</td>"
            }else if(data[index].score >= 80 && data[index].score < 90){
                boton2 = "<td class='text-center font-weight-bold text-warning'>" + data[index].score + "</td>"
            }else if(data[index].score >= 60 && data[index].score < 80){
                boton2 = "<td class='text-center font-weight-bold text-secondary custom-color'>" + data[index].score + "</td>"
            }else{
                boton2 = "<td class='text-center font-weight-bold text-danger'>" + data[index].score + "</td>"
            }
        }

        if(data[index].aciertos >= (data[index].incisos * .9)){
            elemento.innerHTML += ( "<td>"+data[index].aud_folio+"</td>"
            + "<td>"+data[index].categoria+"</td>"
            + "<td>"+data[index].auditado+"</td>"
            + "<td>"+data[index].fecha+"</td>"
            + "<td>"+data[index].estado+"</td>"
            + "<td class='text-center'><span class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Evidencias'  onclick='verEvidenciasAud("+data[index].aud_folio+");'><i class='fas fa-list-alt'></i></span> </td>"
            + "<td class='text-center'>"
            + boton1
            + "</td>"
            + "<td class='text-center font-weight-bold text-success'>" + data[index].aciertos + " / " + data[index].incisos + "</td>"
            + boton2);
            tablaD.appendChild(elemento);
        }else if((data[index].aciertos >= (data[index].incisos * .8)) && (data[index].aciertos < (data[index].incisos * .9))){
            elemento.innerHTML += ( "<td>"+data[index].aud_folio+"</td>"
                + "<td>"+data[index].categoria+"</td>"
                + "<td>"+data[index].auditado+"</td>"
                + "<td>"+data[index].fecha+"</td>"
                + "<td>"+data[index].estado+"</td>"
                + "<td class='text-center'><span class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Evidencias'  onclick='verEvidenciasAud("+data[index].aud_folio+");'><i class='fas fa-list-alt'></i></span> </td>"
                + "<td class='text-center'>"
                + boton1
                + "</td>"
                + "<td class='text-center font-weight-bold text-warning'>" + data[index].aciertos + " / " + data[index].incisos + "</td>"
                + boton2);
                tablaD.appendChild(elemento); 
        }else if((data[index].aciertos >= (data[index].incisos * .6)) && (data[index].aciertos < (data[index].incisos * .8))){
            elemento.innerHTML += ( "<td>"+data[index].aud_folio+"</td>"
                + "<td>"+data[index].categoria+"</td>"
                + "<td>"+data[index].auditado+"</td>"
                + "<td>"+data[index].fecha+"</td>"
                + "<td>"+data[index].estado+"</td>"
                + "<td class='text-center'><span class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Evidencias'  onclick='verEvidenciasAud("+data[index].aud_folio+");'><i class='fas fa-list-alt'></i></span> </td>"
                + "<td class='text-center'>"
                + boton1
                + "</td>"
                + "<td class='text-center font-weight-bold text-secondary custom-color'>" + data[index].aciertos + " / " + data[index].incisos + "</td>"
                + boton2);
                tablaD.appendChild(elemento); 
        }else{
            elemento.innerHTML += ( "<td>"+data[index].aud_folio+"</td>"
                + "<td>"+data[index].categoria+"</td>"
                + "<td>"+data[index].auditado+"</td>"
                + "<td>"+data[index].fecha+"</td>"
                + "<td>"+data[index].estado+"</td>"
                + "<td class='text-center'><span class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Evidencias'  onclick='verEvidenciasAud("+data[index].aud_folio+");'><i class='fas fa-list-alt'></i></span> </td>"
                + "<td class='text-center'>"
                + boton1
                + "</td>"
                + "<td class='text-center font-weight-bold text-danger'>" + data[index].aciertos + " / " + data[index].incisos + "</td>"
                + boton2);
                tablaD.appendChild(elemento); 
        }
    }
}

function llenarTabla3(data){
    tablaP.innerHTML = "";
    for (let index = 0; index < data.length; index++) {
        var elemento = document.createElement ('tr'),
        boton1 = "<span class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Tareas'  onclick='verTareasAud("+data[index].aud_folio+");'><i class='fas fa-thumbtack'></i></span>",
        boton2 = "<td class='text-center'> <span class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Audit'  onclick='showAudit("+data[index].aud_folio+");'><i class='fas fa-clipboard-list'></i></span> </td>",
        boton3 = ""; 
        if (data[index].estado == "FINALIZADA"){
            if(data[index].score >= 90){
                boton2 = "<td class='text-center font-weight-bold text-success'>" + data[index].score + "</td>"
            }else if(data[index].score >= 80 && data[index].score < 90){
                boton2 = "<td class='text-center font-weight-bold text-secondary custom-color'>" + data[index].score + "</td>"
            }else if(data[index].score >= 60 && data[index].score < 80){
                boton2 = "<td class='text-center font-weight-bold text-secondary'>" + data[index].score + "</td>"
            }else{
                boton2 = "<td class='text-center font-weight-bold text-danger'>" + data[index].score + "</td>"
            }
        }

        if(data[index].aciertos >= (data[index].incisos * .9)){
            elemento.innerHTML += ( "<td>"+data[index].aud_folio+"</td>"
            + "<td>"+data[index].categoria+"</td>"
            + "<td>"+data[index].auditado+"</td>"
            + "<td>"+data[index].fecha+"</td>"
            + "<td>"+data[index].estado+"</td>"
            + "<td class='text-center'><span class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Evidencias'  onclick='verEvidenciasAud("+data[index].aud_folio+");'><i class='fas fa-list-alt'></i></span> </td>"
            + "<td class='text-center'>"
            + boton1
            + "</td>"
            + "<td class='text-center font-weight-bold text-success'>" + data[index].aciertos + " / " + data[index].incisos + "</td>"
            + boton2);
            tablaP.appendChild(elemento);
        }else if((data[index].aciertos >= (data[index].incisos * .8)) && (data[index].aciertos < (data[index].incisos * .9))){
            elemento.innerHTML += ( "<td>"+data[index].aud_folio+"</td>"
                + "<td>"+data[index].categoria+"</td>"
                + "<td>"+data[index].auditado+"</td>"
                + "<td>"+data[index].fecha+"</td>"
                + "<td>"+data[index].estado+"</td>"
                + "<td class='text-center'><span class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Evidencias'  onclick='verEvidenciasAud("+data[index].aud_folio+");'><i class='fas fa-list-alt'></i></span> </td>"
                + "<td class='text-center'>"
                + boton1
                + "</td>"
                + "<td class='text-center font-weight-bold text-warning'>" + data[index].aciertos + " / " + data[index].incisos + "</td>"
                + boton2);
                tablaP.appendChild(elemento); 
        }else if((data[index].aciertos >= (data[index].incisos * .6)) && (data[index].aciertos < (data[index].incisos * .8))){
            elemento.innerHTML += ( "<td>"+data[index].aud_folio+"</td>"
                + "<td>"+data[index].categoria+"</td>"
                + "<td>"+data[index].auditado+"</td>"
                + "<td>"+data[index].fecha+"</td>"
                + "<td>"+data[index].estado+"</td>"
                + "<td class='text-center'><span class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Evidencias'  onclick='verEvidenciasAud("+data[index].aud_folio+");'><i class='fas fa-list-alt'></i></span> </td>"
                + "<td class='text-center'>"
                + boton1
                + "</td>"
                + "<td class='text-center font-weight-bold text-secondary custom-color'>" + data[index].aciertos + " / " + data[index].incisos + "</td>"
                + boton2);
                tablaP.appendChild(elemento);
        }else{
            elemento.innerHTML += ( "<td>"+data[index].aud_folio+"</td>"
                + "<td>"+data[index].categoria+"</td>"
                + "<td>"+data[index].auditado+"</td>"
                + "<td>"+data[index].fecha+"</td>"
                + "<td>"+data[index].estado+"</td>"
                + "<td class='text-center'><span class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Evidencias'  onclick='verEvidenciasAud("+data[index].aud_folio+");'><i class='fas fa-list-alt'></i></span> </td>"
                + "<td class='text-center'>"
                + boton1
                + "</td>"
                + "<td class='text-center font-weight-bold text-danger'>" + data[index].aciertos + " / " + data[index].incisos + "</td>"
                + boton2);
                tablaP.appendChild(elemento);
        }
    }
}

function getFortnight(){

	let fecha = new Date();
    
	var mes = fecha.getMonth() + 1;
	var dia = fecha.getDate();
	var quincena;
	console.log ("mes" + mes);
	console.log("dia " + dia)
        if(mes <= 9){
            quincena = ((mes - 1) * 2);
        }else{
            quincena = ((mes - 1) * 2);
        }
        if (dia <= 15 ){
        quincena = quincena + 1;
        } else {
        quincena = quincena + 2;
        }
	return quincena;
  }

  function normalFortnight(quincena){
    quincena = Number(quincena);
    if (quincena > 6){
        quincena = quincena - 6;
    }else{
        quincena = (quincena) + 18;
    }
    return quincena;
  }

  function getPruebaFortnight(mes, dia){

	let fecha = new Date();
    
	var mes = mes;
	var dia = dia;
	var quincena;
	console.log ("mes" + mes);
	console.log("dia " + dia)
        if(mes <= 9){
            quincena = ((mes - 1) * 2) + 6;
        }else{
            quincena = ((mes - 1) * 2) - 18;
        }
        if (dia <= 15 ){
        quincena = quincena + 1;
        } else {
        quincena = quincena + 2;
        }
	return quincena;
  }


function llenarTabla2(data){
    tablaPA.innerHTML = "";
    for (let index = 0; index < data.length; index++) {
        var elemento = document.createElement ('tr')
        var boton1 = "";
        if(normalFortnight(data[index].quincena) <= getFortnight()){
        boton1 = "<td class='text-center'><span class='btn btn-sm btn-danger' data-toggle='tooltip' data-placement='top' title='iniciarAud'  onclick='iniciaPendiente("+data[index].quincena+");'><i class='fas fa-clipboard'></i></span> </td>";
        }
            elemento.innerHTML += ("<td>"+data[index].id+"</td>"
            + "<td>"+data[index].quincena+"</td>"
            + "<td>"+data[index].año+"</td>"
            + "<td>"+data[index].estado+"</td>"
            + boton1);
            tablaPA.appendChild(elemento);
    }
}


function iniciaPendiente(id){
        // Muestra un cuadro de confirmación
        Swal.fire({
            title: '¿Estás a punto de iniciar una auditoria pendiente?',
            text: "Seras redireccionado a la ventana para iniciar la auditoria seleccionada",
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, continuar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Si el usuario confirma, se ejecuta la petición AJAX
        window.location.href = 'http://10.19.2.50/auditorias/principal.php?quincena='+id;
        }
        });
}

function showAudit(id){
    window.location.href = 'http://10.19.2.50/auditorias/principal.php?folio='+id;
}


function llenarTablaEvi(data){
    tablaEvi.innerHTML = "";
    for (let index = 0; index < data.length; index++) {
        var elemento = document.createElement ('tr'); 
        elemento.innerHTML += ( "<td id = img"+index+"></td>"
        + "<td>"+data[index].desc+"</td>"
        + "<td>"+data[index].titulo+"</td>"
        + "<td>"+data[index].pregunta+"</td>"
        )
        tablaEvi.appendChild(elemento);
        var cuadro = document.getElementById('img'+index);
        var imagen = document.createElement('img');
        imagen.setAttribute('class','img-fluid m-1 bordered-image-red');  
        imagen.setAttribute('src',data[index].ruta);
        imagen.setAttribute('alt', data[index].desc);
        imagen.setAttribute('name', 'img'+index);
        cuadro.appendChild(imagen);
    }
  /*   for(let index = 0; index < data.length; index++){
        
    } */
}

// "id" => $key['ID_AREA'],
//                     "area" => $key['DESC_AREA'],
//                     "det_area" => $key['DETAILS'],
//                     "cat_name" => $key['CAT_NAME'],
//                     "folio" => $key['AUDIT_FOLIO'], 
//                     "audit" => $key['ID_AUDIT']

function llenarTablaTareas(data){
    tablaTareas.innerHTML = "";
    for (let index = 0; index < data.length; index++) {
        var elemento = document.createElement ('tr');
        elemento.innerHTML += ( "<td>"+data[index].id+"</td>"
        + "<td>"+data[index].tarea+"</td>"
        + "<td>"+data[index].imp+"</td>"
        + "<td>"+data[index].cat+"</td>"
        )
        tablaTareas.appendChild(elemento);
    }
}
/* function verDetallesDesviacion(desv_id){
    $.ajax({
        url: 'servidor/getDeviationInfo.php',
        type: 'POST',
        data: 'desv-id=' + desv_id,
        success: function (response){
            var r = JSON.parse(response);
            fillModal (r);
            getEvidencias(r[0].id);
        }
    });
} */


function fillModal(data){
    foliom.innerHTML = data[0].id;
    fecha.innerHTML = data[0].fecha;
    observador.innerHTML = data[0].observador;
    area.innerHTML = data[0].area;
    estatus.innerHTML = data[0].estado;
    descripcion.innerHTML = data[0].descripcion;
    sugerencia.innerHTML = data[0].sugerencia;
    tipo.innerHTML = data[0].tipo;
    clasificacion.innerHTML = data[0].clasificacion;
    responsable.innerHTML = data[0].responsable;
    acciones.innerHTML = data[0].acciones;

    fechaC.innerHTML = data[0].fechac;
    fechaR.innerHTML = data[0].fechar;

    $('#modalDetalles').modal('show');
}

function verEvidenciasAud(aud_id){
    $('#modalShowEvidencias').modal('show');
    folioEvi.innerHTML = aud_id;
    getAuditEvidences(aud_id);
}

function verTareasAud(aud_id){
    $('#modalShowTareas').modal('show');
    folioTarea.innerHTML = aud_id;
    getAuditTareas(aud_id);
}

function getEvidencias(aud_id){
    
    $.ajax({
        url: 'servidor/getEvidencias.php',
        type: 'POST',
        data: 'aud-id='+aud_id,
        success: function (response){
            var r = JSON.parse(response)     
            for (let i = 0; i < r.length; i++) {
                if(r[i].tipo == "IMG"){
                    icon = "<i class='fas fa-images'></i>"
                }else{
                    icon = "<i class='fas fa-file-pdf'></i>"
                }

                if(r[0].user === "observador"){
                    observadorFiles.innerHTML += (
                        "<span onclick='showfile(\""+r[i].tipo+"\",\""+r[i].ruta+"\");' class='btn btn-sm btn-outline-primary buttons'>"+icon+" Archivo "+i+"</span>"
                    )
                }else{
                    responsableFiles.innerHTML += (
                        "<span onclick='showfile(\""+r[i].tipo+"\",\""+r[i].ruta+"\");' class='btn btn-sm btn-outline-primary buttons'>"+icon+" Archivo "+i+"</span>"
                    )
                }
            }    
        }
    });
}

async function llenarTablaEvidencia(data){
    tableEvidencias = document.getElementById("tbody-evidencias");  
    tableEvidencias.innerHTML = "";
    for (let index = 0; index < data.length; index++) {
        btns = await evaluarArea(data[index].id);
        var elemento = document.createElement ('tr');
        elemento.innerHTML += ( "<td>"+data[index].des_area+"</td>"
        + "<td>"+data[index].det_area+"</td>"
        + "<td>"+data[index].sup_mail+"</td>"
        + btns
        )
        tablaD.appendChild(elemento);
    }
}

function getTareas(aud_id){
    
    observadorFiles = document.getElementById("content-files-problem");  
    responsableFiles = document.getElementById("content-files-solution"); 
    observadorFiles.innerHTML = "";
    responsableFiles.innerHTML = "";
    contenedor.innerHTML = "";
    
    $.ajax({
        url: 'servidor/getEvidencias.php',
        type: 'POST',
        data: 'desv-id='+desv_id,
        success: function (response){
            var r = JSON.parse(response)     
            for (let i = 0; i < r.length; i++) {
                if(r[i].tipo == "IMG"){
                    icon = "<i class='fas fa-images'></i>"
                }else{
                    icon = "<i class='fas fa-file-pdf'></i>"
                }

                if(r[0].user === "observador"){
                    observadorFiles.innerHTML += (
                        "<span onclick='showfile(\""+r[i].tipo+"\",\""+r[i].ruta+"\");' class='btn btn-sm btn-outline-primary buttons'>"+icon+" Archivo "+i+"</span>"
                    )
                }else{
                    responsableFiles.innerHTML += (
                        "<span onclick='showfile(\""+r[i].tipo+"\",\""+r[i].ruta+"\");' class='btn btn-sm btn-outline-primary buttons'>"+icon+" Archivo "+i+"</span>"
                    )
                }
            }    
        }
    });
}

function showFechaCompromiso(desv_id){
    btnActualizarFecha.setAttribute('onclick',"setFechaCompromiso("+desv_id+")");
    document.getElementById('title-m-folio-f').innerHTML = desv_id;
    $('#modalFechacompromiso').modal('toggle')
}

function setFechaCompromiso(desv_id){
    fecha_actual = setDate();
    if(inputFechaC.value < fecha_actual){
        showError("Fecha no valida",inputFechaC);
    }else{
        
        loader2.classList.add('active');
        btnActualizarFecha.setAttribute("disabled","disabled");

        $frmData = new FormData();
        $frmData.append('desv-id',desv_id);
        $frmData.append('desviacion-fechaCompromiso',inputFechaC.value);
        $.ajax({
            url: 'servidor/updateDateC.php',
            type: 'POST',
            data: $frmData,
            processData: false,
            contentType: false,
            cache: false,
            success: function (response){
                var r = JSON.parse (response);
               console.log(r);
               if(r.exito){
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: 'Exito',
                    message: 'La desviacion se actualizo correctamente',
                    showConfirmButton: false,
                    timer: 1500
                })
                setTimeout(() => {
                    loader2.classList.remove('active');
                    btnActualizarFecha.removeAttribute("disabled");
                    $('#modalFechacompromiso').modal('toggle');
                },1700)
            }else{
                Swal.fire({
                    position: 'center',
                    icon: 'error',
                    title: 'Sucedio un error',
                    message: 'La desviacion no se actualizo.',
                    showConfirmButton: false,
                    timer: 1500
                })
            }
            }
        })
    }
}

function showProcessModal(id){
    comentarios.value = "";
    btnProcesar.setAttribute("onclick","processDeviation("+id+")")
    document.getElementById('title-m-folio-p').innerHTML = id;
    $('#modalProcesar').modal('show');
}

function processDeviation(id){
    frmData = new FormData();
    if(comentarios.value == ""){
        showError("El campo comentarios es obligatorio",comentarios);
    }else{

        loader1.classList.add('active');
        btnProcesar.setAttribute("disabled","disabled");

        const archivosparasubir = archivoCierre.files
        for(const archivo of archivosparasubir){
            frmData.append("evidencia[]",archivo);
        }
        
        frmData.append('desv-id',id);
        frmData.append('desviacion-comentarios',comentarios.value);
        $.ajax({
            url: 'servidor/closeDeviation.php',
            type: 'POST',
            data: frmData,
            processData: false,
            contentType: false,
            cache: false,
            success: function (response){
                var r = JSON.parse(response);
               
                if(r.exito){
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Exito',
                        message: 'La desviacion se cerro correctamente',
                        showConfirmButton: false,
                        timer: 1500
                    })
                    getDeviationsByUser();
                    setTimeout(() => {
                        loader1.classList.remove('active');
                        btnProcesar.removeAttribute("disabled");
                        $('#modalProcesar').modal('toggle');
                    },1700)
                }else{
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: 'Sucedio un error',
                        message: 'La desviacion no se actualizo.',
                        showConfirmButton: false,
                        timer: 1500
                    })
                }
            }
        });
    }
}

function showModalChangeU(id,responsable){
    responsableA.value = responsable;
    btnChangeR.setAttribute ('onclick','changeResponsible('+id+')');
    responsableN.selectedIndex=0;
    $('#modalChangeUser').modal('show');
}

function changeResponsible(desv_id){
    frmData = new FormData();

    if(responsableN.value == ""){
        showError("No seleccionaste un nuevo responsable",responsableN);
    }else{
        btnChangeR.setAttribute ("disabled","disabled");
        loaderu.classList.add ('active');

        frmData.append ('desv-id',desv_id);
        frmData.append ('desviacion-responsablen',responsableN.value);

        $.ajax({
            url: 'servidor/changeResponsible.php',
            type: 'POST',
            data: frmData,
            processData: false,
            contentType: false,
            cache: false,
            success: function (response){
                var r = JSON.parse(response);
                if(r.exito){
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Exito',
                        message: 'La desviacion se actualizo correctamente',
                        showConfirmButton: false,
                        timer: 1500
                    })
                    setTimeout(() => {
                        loaderu.classList.remove ('active');
                        $('#modalChangeUser').modal('toggle');
                    },1700)
                }else{
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: 'Sucedio un error',
                        message: 'La desviacion no se actualizo.',
                        showConfirmButton: false,
                        timer: 1500
                    })
                }
            }
        })
    }
}

function showModalCancel(desv_id){
    document.getElementById('title-m-folio-c').innerHTML = desv_id;
    btnCancelD.setAttribute('onclick',"CancelDeviation("+desv_id+");")
    $('#modalCancelar').modal('toggle');
}

function CancelDeviation(desv_id){
    if(comentarioCancelario.value == ""){
        showError('Es necesario llenar el campo comentarios',comentarioCancelario);
    }else{
        $.ajax({
            url: 'servidor/cancelDeviation.php',
            type: 'POST',
            data: '',
            success: function (response){
    
            }
        })
    }
}



function sentNotification(desv_id){
    $('#modalNotificacion').modal('toggle');
}


function showfile(tipo,ruta){
    contenedor. innerHTML = "";
    var elemento;
    if(tipo == "IMG"){
        elemento = document.createElement("img");
        elemento.setAttribute('class','img-fluid');  
        elemento.setAttribute('src',ruta);
        contenedor.appendChild(elemento);
    }else{

    }
}

function showError(titulo,elemento){
    elemento.style.border="2px solid #facea8";
    Swal.fire({
        position: 'center',
        icon: 'warning',
        title: titulo,
        position: "top-end",
        showConfirmButton: false,
        timer: 1500,
        timerProgressBar: true,
        toast: true //
    })
    setTimeout(()=>{elemento.removeAttribute("style")},2000)
}


