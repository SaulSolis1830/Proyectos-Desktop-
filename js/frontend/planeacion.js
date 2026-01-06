const tablaD = document.getElementById('tbody-planauditorias'),
      foliom = document.getElementById('plan-ano-m'),
      folioedit = document.getElementById('plan-folio-m'),
      modselarea = document.getElementById('modal-selarea'),
      modselcat = document.getElementById('modal-selcat'),
      modquincena = document.getElementById('modal-quincena'),
      modselaud = document.getElementById('modal-selaud'),
      modselquincena = document.getElementById('modal-selquincena'),
      editselarea = document.getElementById('edit-selarea'),
      editselcat = document.getElementById('edit-selcat'),
      editquincena = document.getElementById('edit-quincena'),
      editselaud = document.getElementById('edit-selaud'),
      editselsubcat = document.getElementById('edit-selsubcat'),
      editselquincena = document.getElementById('edit-selquincena'),
      modalselsubcat = document.getElementById('modal-selsubcat'),
      detquincena = document.getElementById('modal-detquincena'),
      editdetquincena = document.getElementById('edit-detquincena'),
      selaudyear = document.getElementById('select-aud-year'),
      btnEditPlan = document.getElementById('btn-editPlan'),
      btnAddToPlan = document.getElementById('btn-addToPlan');
      
        function getCFortnight(){
            let fecha = new Date();
            var mes = fecha.getMonth() + 1;
            var dia = fecha.getDate();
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

        function getSubcategorias(idArea){
    
            $.ajax({
                url: 'servidor/getMySubCat.php',
                type: 'POST',
                data: {'area': idArea },
                success: function (response){
                    modalselsubcat.innerHTML = "";
                    var r = JSON.parse(response);
                    for (let index = 0; index < r.length; index++) {
                        modalselsubcat.innerHTML += "<option value="+r[index].id+">"+r[index].desc+"</option>";     
                    }
                }
            });
        }

        function getSubcatedit(idArea){
    
            $.ajax({
                url: 'servidor/getMySubCat.php',
                type: 'POST',
                data: {'area': idArea },
                success: function (response){
                    editselsubcat.innerHTML = "";
                    var r = JSON.parse(response);
                    for (let index = 0; index < r.length; index++) {
                        editselsubcat.innerHTML += "<option value="+r[index].id+">"+r[index].desc+"</option>";     
                    }
                }
            });
        }

        function getSelSubcategorias(subcat){
    
            $.ajax({
                url: 'servidor/getAllSubCat.php',
                type: 'POST',
                success: function (response){
                    editselsubcat.innerHTML = "";
                    var r = JSON.parse(response);
                    for (let index = 0; index < r.length; index++) {
                        if(r[index].descsub == subcat){
                            editselsubcat.innerHTML += "<option value="+r[index].id+" selected>"+r[index].desc+"</option>";     
                        }else{
                            editselsubcat.innerHTML += "<option value="+r[index].id+">"+r[index].desc+"</option>";
                        }
                    }
                }
            });
        }

        function getSelAreas(nombre){
    
            $.ajax({
                url: 'servidor/getAllAreas.php',
                type: 'POST',
                success: function (response){
                    editselarea.innerHTML = "";
                    var r = JSON.parse(response);
                    for (let index = 0; index < r.length; index++) {
                        if (r[index].des_area == nombre){
                            editselarea.innerHTML += "<option value="+r[index].id+" selected>"+r[index].des_area+"</option>";
                        }else{
                            editselarea.innerHTML += "<option value="+r[index].id+">"+r[index].des_area+"</option>";     
                        }
                    }
                }
            });
        }

        function getAreas(){
    
            $.ajax({
                url: 'servidor/getAllAreas.php',
                type: 'POST',
                success: function (response){
                    modselarea.innerHTML = "";
                    var r = JSON.parse(response);
                    for (let index = 0; index < r.length; index++) {
                        modselarea.innerHTML += "<option value="+r[index].id+">"+r[index].des_area+"</option>";     
                    }
                }
            });
        }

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
        
            detquincena.value = `${startDate} a ${endDate}`;
            editdetquincena.value = `${startDate} a ${endDate}`;
            console.log( `${startDate} a ${endDate}`);
            
        }

        function getPruebaQuincenaRange(quincena, año) {
            if (quincena > 6){
                quincena = quincena - 6;
            }else{
                quincena = quincena + 18;
            }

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
        
            console.log( `${startDate} a ${endDate}`);
            
        }
        
        function delPlan(id){        
            // Muestra un cuadro de confirmación
        Swal.fire({
            title: '¿Estás seguro que deseas eliminar la auditoria seleccionada del plan?',
            text: "Esta acción no se puede deshacer",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Si el usuario confirma, se ejecuta la petición AJAX
                $.ajax({
                    url: 'servidor/delPlan.php',
                    type: 'POST',
                    data: {'del-plan': id },

                    success: function (response){
                        var r = JSON.parse(response);
                        console.log(r);
                        if(r.exito){
                            Swal.fire({
                                position: 'center',
                                icon: 'success',
                                title: 'Exito',
                                text: 'Se elimino la auditoria del plan',
                                showConfirmButton: false,
                                timer: 700
                            })
                            getAllAudits();
                        }else{
                            Swal.fire({
                                position: 'center',
                                icon: 'error',
                                title: 'Error',
                                text: 'Ocurrio un error al guardar Comunique a IT',
                                showConfirmButton: false,
                                timer: 1500
                            }) 
                        }
                            
                    }
                });
                getAllAudits();
            }
        });
        }

        function editPlan(id){
            folioedit.innerHTML = id;
            getPlanInfo(id);
            $('#modalEditPlan').modal('show');
        }

        function updatePlan(id){        
            event.preventDefault();
            $.ajax({
                url: 'servidor/editPlan.php',
                type: 'POST',
                data: {'edit-plan': id,
                        'area' : editselarea.value,
                        'auditor' : editselaud.value,
                        'subcat' : editselcat.value
                 },

                success: function (response){
                    var r = JSON.parse(response);
                    console.log(r);
                    if(r.exito){
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: 'Exito',
                            text: 'Se actualizo la auditoria del plan',
                            showConfirmButton: false,
                            timer: 700
                        })
                    }else{
                        Swal.fire({
                            position: 'center',
                            icon: 'error',
                            title: 'Error',
                            text: 'Ocurrio un error al actualizar Comunique a IT',
                            showConfirmButton: false,
                            timer: 1500
                        }) 
                    }
                        
                }
            });
            getAllAudits();
    }

        function addToPlan(){
            event.preventDefault();
            if (validarForm()){
                
                btnAddToPlan.setAttribute("disabled","disabled");
        
                $.ajax({
                    url: 'servidor/addToPlan.php',
                    type: 'POST',
                    data: {'mod-area': modselarea.value,
                            'mod-cat': modselcat.value,
                            'mod-subcat' : modalselsubcat.value,
                            'mod-año' : selaudyear.value,
                            'mod-auditor' : modselaud.value,
                            'mod-quincena' : modselquincena.value },
        
        
                    success: function (response){
                        var r = JSON.parse(response);
                        console.log(r);
                        if(r.exito){
                            Swal.fire({
                                position: 'center',
                                icon: 'success',
                                title: 'Exito',
                                text: 'Se registro la auditoria en el plan',
                                showConfirmButton: false,
                                timer: 700
                            })
                        }else{
                            Swal.fire({
                                position: 'center',
                                icon: 'error',
                                title: 'Error',
                                text: 'Ocurrio un error al guardar Comunique a IT',
                                showConfirmButton: false,
                                timer: 1500
                            }) 
                        }
                        getAllAudits();    
                    }
                });
            } // Validacion
        }

        function getCategorias(){
    
            $.ajax({
                url: 'servidor/getAllCategorias.php',
                type: 'POST',
                success: function (response){
                    modselcat.innerHTML = "";
                    var r = JSON.parse(response);
                    for (let index = 0; index < r.length; index++) {
                        modselcat.innerHTML += "<option value="+r[index].id+">"+r[index].name+"</option>";     
                    }
                }
            });
        }

        function getCategoriaSel(nombre){
    
            $.ajax({
                url: 'servidor/getAllCategorias.php',
                type: 'POST',
                success: function (response){
                    editselcat.innerHTML = "";
                    var r = JSON.parse(response);
                    for (let index = 0; index < r.length; index++) {
                        if(r[index].name == nombre){
                        editselcat.innerHTML += "<option value="+r[index].id+" selected>"+r[index].name+"</option>";
                        }else{
                        editselcat.innerHTML += "<option value="+r[index].id+">"+r[index].name+"</option>";
                        }     
                    }
                    editselcat.setAttribute("disabled", "disabled");
                }
            });
        }

        function getPlanInfo(id){
    
            $.ajax({
                url: 'servidor/getPlanInfo.php',
                type: 'POST',
                data: {'id': id},
                success: function (response){
                    var r = JSON.parse(response);
                    getCategoriaSel(r[0].categoria);
                    getSelAreas(r[0].area);
                    getSelAuditores(r[0].user);
                    editselquincena.innerHTML += "<option value="+r[0].quincena+" selected>"+r[0].quincena+"</option>";
                    editselquincena.setAttribute("disabled", "disabled");
                    getSelSubcategorias(r[0].descsub);
                    getQuincenaRange(r[0].quincena, r[0].year);
                    btnEditPlan.addEventListener('click', function() {
                        updatePlan(id);
                    });
                }
            });
        }

        function showAudit(id){
            window.location.href = 'http://10.19.2.50/auditorias/principal.php?folio='+id;
        }

        function llenaQuincenas(){
            for(let index = 1; index <= 24; index ++){
                modselquincena.innerHTML += "<option value="+index+">"+index+"</option>";
            }
        }

        function getAuditores(){
    
            $.ajax({
                url: 'servidor/getAllAuditors.php',
                type: 'POST',
                success: function (response){
                    modselaud.innerHTML = "";
                    var r = JSON.parse(response);
                    for (let index = 0; index < r.length; index++) {
                        modselaud.innerHTML += "<option value="+r[index].id+">"+r[index].iniciales+"</option>";     
                    }
                }
            });
        }

        function getSelAuditores(user){
    
            $.ajax({
                url: 'servidor/getAllAuditors.php',
                type: 'POST',
                success: function (response){
                    editselaud.innerHTML = "";
                    var r = JSON.parse(response);
                    for (let index = 0; index < r.length; index++) {
                        if(r[index].id == user){
                            editselaud.innerHTML += "<option value="+r[index].id+" selected>"+r[index].iniciales+"</option>";
                        }else{
                            editselaud.innerHTML += "<option value="+r[index].id+">"+r[index].iniciales+"</option>";     
                        }
                    }
                }
            });
        }

        function getAllAudits(){
            $.ajax({
                url: 'servidor/getPlanAudits.php',
                type: 'POST',
                data: {'year' : selaudyear.value},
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
                
                if(data[index].folio == null){
                    boton1 = "<span class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Detalles'  onclick='editPlan("+data[index].id+");'><i class='fas fa-pen'></i></span><span class='btn btn-sm btn-danger' data-toggle='tooltip' data-placement='top' title='Detalles'  onclick='delPlan("+data[index].id+");'><i class='fas fa-trash'></i></span>";
                }else{
                    if(data[index].estado == "REALIZADA"){
                    boton2 = "<span class='btn btn-sm btn-primary' data-toggle='tooltip' data-placement='top' title='Detalles'  onclick='showAudit("+data[index].folio+");'><i class='fas fa-eye'></i></span>"
                    }
                }
                elemento.innerHTML += ( "<td>"+data[index].categoria+"</td>"
                + "<td>"+data[index].quincena+"</td>"
                + "<td>"+data[index].user+"</td>"
                + "<td>"+data[index].area+"</td>"
                + "<td>"+data[index].estado+"</td>"
                + "<td class='text-center'>"
                + boton1
                + boton2
                + "</td>"
                )
                tablaD.appendChild(elemento);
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
function btnAddPlan(estado){
    btnAdd = document.getElementById('btn-addToPlan');
    if(estado){
        btnAdd.setAttribute('disabled','disabled');
    }else{
        btnAdd.removeAttribute('disabled');
    }
}

function evaluarPlan(){
    $.ajax({
        url: 'servidor/existePlan.php',
        type: 'POST',
        data: { 'mod-area': modselarea.value,
                'mod-cat': modselcat.value,
                'mod-año' : selaudyear.value,
                'mod-quincena' : modselquincena.value,
                'mod-subgrupo' : modalselsubcat.value},


        success: function (response){
            var r = JSON.parse(response);
            if(r[0].existe == '0'){
                btnAddPlan(false);
            }else{
                btnAddPlan(true);
            }
                
        }
    });
}

function evaluarPlanEdit(){
    $.ajax({
        url: 'servidor/existePlan.php',
        type: 'POST',
        data: { 'mod-area': editselarea.value,
                'mod-cat': editselcat.value,
                'mod-año' : selaudyear.value,
                'mod-quincena' : editselquincena.value,
                'mod-subgrupo' : editselsubcat.value},


        success: function (response){
            var r = JSON.parse(response);
            if(r[0].existe == '0'){
                btnAddPlan(false);
            }else{
                btnAddPlan(true);
            }
                
        }
    });
}

function addPlan(){
    foliom.innerHTML = selaudyear.value;
    $('#modalAddPlan').modal('show');
    evaluarPlan();
}

function viewTable(){
    foliom.innerHTML = selaudyear.value;
    $('#modalShowTable').modal('show');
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
// Función para validar el valor del input
function validateInput() {
    let value = parseInt(modquincena.value, 10);

    // Si el valor es menor que 1, establecer a 1
    if (value < 1) {
        modquincena.value = 1;
    }
    // Si el valor es mayor que 24, establecer a 24
    else if (value > 24) {
        modquincena.value = 24;
    }
}

/* // Validar mientras se escribe
modquincena.addEventListener('input', validateInput);

// Validar cuando se pierde el foco
modquincena.addEventListener('blur', validateInput); */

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


function validarForm(){
    let band = true;
    
    if (modselquincena.value ==  ""){
        showError("Falta seleccionar una quincena", modquincena);
        band = false;
    }else if (modselarea.value ==  ""){
        showError("Falta seleccionar un area", modselarea);
        band = false;
    }else if (modselaud.value == ""){
        showError("Falta seleccionar un auditor", modselaud);
        band = false;    
    }else if (modalselsubcat.value == ""){
        showError("Falta seleccionar una subcategoria", modalselsubcat);
        band = false;
    }
    return band;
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


