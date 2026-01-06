const tablaD = document.getElementById('tbody-desviaciones'),
      foliom = document.getElementById('title-m-folio-m'),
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



function getDeviationsByUser(){
    $.ajax({
        url: 'servidor/getDeviationsByUser.php',
        type: 'POST',
        success: function (response){
            var r = JSON.parse(response);
            llenarTabla(r)
        }
    });
}

function llenarTabla(data){
    tablaD.innerHTML = "";
    for (let index = 0; index < data.length; index++) {
        var elemento = document.createElement ('tr'),
        boton1 = "",
        boton2 = "",
        boton3 = "";

        if(data[index].estado == "Abierto" && data[index].resp == true){
            boton1 = "<button class='btn btn-info btn-sm' data-toggle='tooltip' data-placement='top' title='Actualizar Fecha' onclick='showFechaCompromiso("+data[index].id+");'><i class='fas fa-calendar-alt'></i></button>"
            boton2 = "<button class='btn btn-info btn-sm buttons' data-toggle='tooltip' data-placement='top' title='Cerrar desviacion' onclick='showProcessModal("+data[index].id+");'><i class='fas fa-cogs'></i></button>" 
        }else if(data[index].estado == "Abierto"){
            boton1 = "<button class='btn btn-info btn-sm' data-toggle='tooltip' data-placement='top' title='Notificar' disabled onclick='sentNotification("+data[index].id+");'><i class='fas fa-envelope'></i></button>";
        }

        elemento.innerHTML += ( "<td>"+data[index].id+"</td>"
        + "<td>"+data[index].observador+"</td>"
        + "<td>"+data[index].departamento+"</td>"
        + "<td>"+data[index].responsable+"</td>"
        + "<td>"+data[index].fecha+"</td>"
        + "<td>"+data[index].estado+"</td>"
        + "<td class='text-center'><span class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Detalles'  onclick='verDetallesDesviacion("+data[index].id+");'><i class='fas fa-eye'></i></span> </td>"
        + "<td class='text-center'>"
        + boton1
        + boton2
        + "</td>"
        )
        tablaD.appendChild(elemento);
    }
}

function verDetallesDesviacion(desv_id){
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
}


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


function getEvidencias(desv_id){
    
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


