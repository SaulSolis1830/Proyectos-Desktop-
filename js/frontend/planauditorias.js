const tablaD = document.getElementById('tbody-plan-auditorias'),
    tablaR = document.getElementById('tbody-results');

var añoP = document.getElementById('select-aud-year'),
    fol = document.getElementById('title-m-folio-m'),
    auditado = document.getElementById('aud-auditado'),
    area = document.getElementById('aud-grupo'),
    subgrupo = document.getElementById('aud-subgrupo'),
    fecha = document.getElementById('aud-fecha'),
    aciertos = document.getElementById('aud-aciertos'),
    calificacion = document.getElementById('aud-calificacion'),
    nivel = document.getElementById('user-level');
      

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

        function getQuincenaRange(quincena, año) {
            
            quincena = Number(quincena);
            console.log ("quincena sin modificar" + quincena);
            if (quincena > 6){
                quincena = quincena - 6;
            }else{
                quincena = (quincena) + 18;
            }

            console.log ("quincena modificada" + quincena);
            console.log ("año"+ año);

            quincena = ((quincena - 1) % 24) + 1;
            
            if (quincena < 1 || quincena > 24) {
                throw new Error('Quincena debe ser un número entre 1 y 24.');
            }
        
            const year = año;
            const daysInMonth = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        
            // Check for leap year
            if ((year % 4 === 0 && year % 100 !== 0) || year % 400 === 0) {
                daysInMonth[1] = 29;
            }
        
            // Determine the month (0-based index) and quincena (1 or 2)
            const monthIndex = Math.floor((quincena - 1) / 2);
            const isFirstQuincena = (quincena % 2) !== 0;
        
            const startDay = isFirstQuincena ? 1 : 16;
            const endDay = isFirstQuincena ? 15 : daysInMonth[monthIndex];
        
            const month = monthIndex + 1; // Convert 0-based month index to 1-based
        
            // Format the dates as strings
            const startDate = new Date(year, monthIndex, startDay).toISOString().split('T')[0];
            const endDate = new Date(year, monthIndex, endDay).toISOString().split('T')[0];
        
            rango = `${startDate} a ${endDate}`;
            
            return rango;
        }

function showAuditoria(folio){
    
    $('#modalDetalles').modal('show');
    getAuditsResult(folio);
}

function imprimirModal() {
    var contenido = document.getElementById('modalDetalles').innerHTML; // Captura el contenido del modal
    var ventanaImpresion = window.open('', '', 'height=600,width=800'); // Abre una nueva ventana
    ventanaImpresion.document.write('<html><head><title>Imprimir</title><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Schott Pharma - 5Ss Audits</title><link rel="stylesheet" href="css/bootstrap/bootstrap.css"><link rel="stylesheet" href="css/estilos/principal.css"><link rel="stylesheet" href="css/fontawesome/css/all.css"> </head><body>');
    ventanaImpresion.document.write(contenido); // Escribe el contenido en la nueva ventana
    ventanaImpresion.document.write('</div></body></html>');
    ventanaImpresion.document.close(); // Cierra el documento
    ventanaImpresion.print(); // Llama a la función de impresión
}

function getPlanAuditByUser(){
    $.ajax({
        url: 'servidor/getPlanAuditsByUser.php',
        type: 'POST',
        data: {'ano' : añoP.value,
                'nivel' : nivel.getAttribute('value')},
        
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

        if(data[index].estatus == "FINALIZADA"){
            boton1 = "<button class='btn btn-info btn-sm' data-toggle='tooltip' data-placement='top' title='Ver Auditoria' onclick='showAuditoria("+data[index].folio+");'><i class='fas fa-eye'></i></button>"
            //boton2 = "<button class='btn btn-info btn-sm buttons' data-toggle='tooltip' data-placement='top' title='Cerrar desviacion' onclick='showProcessModal("+data[index].id+");'><i class='fas fa-cogs'></i></button>" 
        }

        elemento.innerHTML += ( "<td>"+data[index].id+"</td>"
        + "<td>"+data[index].auditor+"</td>"
        + "<td>"+data[index].area+"</td>"
        + "<td>"+data[index].sub+"</td>"
        + "<td>"+data[index].estatus+"</td>"
        + "<td>"+data[index].año+"</td>"
        + "<td>"+data[index].quincena+"</td>"
        + "<td>"+getQuincenaRange(data[index].quincena, data[index].año)+"</td>"
        + "<td>"+data[index].pest+"</td>"
        + "<td class='text-center'>"
        + boton1
        //+ boton2
        + "</td>"
        )
        tablaD.appendChild(elemento);
    }
}

function getAuditsResult(folio){
    $.ajax({
        url: 'servidor/getAuditsResult.php',
        type: 'POST',
        data: {'folio' : folio},
        success: function (response){
            var r = JSON.parse(response);
            llenarTabla2(r);
        }
    });
}

function llenarTabla2(data){
    tablaR.innerHTML = "";
    for (let index = 0; index < data.length; index++) {

        if(index == 0){
            aciertos.innerHTML = data[index].aciertos;
            calificacion.innerHTML = data[index].calificacion;
            fol.innerHTML = data[index].folio;
            auditado.innerHTML = data[index].auditado;
            area.innerHTML = data[index].area;
            subgrupo.innerHTML = data[index].subgrupo;
            fecha.innerHTML = data[index].fecha;
        }
        
        let grupo = "";
        let color = "";

        switch (data[index].p_group){
            case "1":
                grupo = "Seleccionar";
                color = "primary"
                break;
            case "2":
                grupo = "Organizar";
                color = "info"
                break;
            case "3":
                grupo = "Limpiar";
                color = "primary"
                break;
            case "4":
                grupo = "Estandarizar";
                color = "info"
                break;
            case "5":
                grupo = "Sostener";
                color = "primary"
                break;
            default:
                    grupo = "Desconocido"; // Manejo de caso no especificado
        }

        var elemento = document.createElement ('tr'); 
        elemento.classList.add(`table-${color}`);

        if(data[index].acierto == 1){
            elemento.innerHTML += ( "<td>"+grupo+"</td>"
            + "<td>"+(index + 1)+"</td>"
            + "<td>"+data[index].p_evaluar+"</td>"
            + "<td>"+data[index].p_verif+"</td>"
            + "<td><i class='fa fa-check text-center text-primary'></i></td>"
            + "<td></td>"
        );
        tablaR.appendChild(elemento);
        }else{
            elemento.innerHTML += ( "<td>"+grupo+"</td>"
                + "<td>"+(index + 1)+"</td>"
                + "<td>"+data[index].p_evaluar+"</td>"
                + "<td>"+data[index].p_verif+"</td>"
                + "<td></td>"
                + "<td><i class='fa fa-check text-center text-primary'></i></td>"
            );
            tablaR.appendChild(elemento);
        }
            
    }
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


