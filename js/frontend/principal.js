$(document).ready(function(){	
    getArea();
    //getSubcategorias();
    //$('#modalAuditoria').modal('show');
    //getParagraph(0, 8);
    /* getUsuarios(); */
    // Obtener la cadena de consulta de la URL (todo lo que está después de '?')
    const queryString = window.location.search;

    // Crear un objeto URLSearchParams con la cadena de consulta
    const urlParams = new URLSearchParams(queryString);

    // Verificar si el parámetro 'miElemento' existe
    if (urlParams.has('folio')) {
        // Obtener el valor del parámetro
        const valor = urlParams.get('folio');
        $('#modalAuditoria').modal('show');
        getParagraph(0, valor)
        // Usar el valor del parámetro en tu código
        // Aquí puedes hacer algo con 'valor'
    }

    const   clickBtn = document.getElementById('btn-audit');
/*             clickBtnT = document.getElementById('btn-test'); */
            //clickBtn.addEventListener('click',startAudit,false);
/*             clickBtnT.addEventListener('click',testFiles,false); */
})
const clickBtn = document.getElementById('btn-audit');
const prevBtn =  document.getElementById('btn-prev');
const uploadEvi = document.getElementById('btn-uploadEvi');
const btnaddTask = document.getElementById('btn-agregaTarea');
var responseWaited = false;
var folioAud = "";
var inputarea = document.getElementById('audit-area'),
    inputdescarea = document.getElementById('audit-info-area'),
    inputauditor = document.getElementById('audit-auditor'),
    //inputcategoria = document.getElementById('audit-categoria'),
    inputfecha = document.getElementById('audits-fecha'),
    inputauditado = document.getElementById('audit-auditado'),
    selectcategoria = document.getElementById('audit-subcategoria'),
    labelquincena = document.getElementById('audit-quincena'),
    contenedor = document.getElementById('audit-contenedor'),
    modfolio = document.getElementById('title-aud-folio'),
    modparrafo = document.getElementById('aud-par-body'),
    pistatitle = document.getElementById('aud-pista-title'),
    pistabody = document.getElementById('aud-pista-body'),
    tasktarea = document.getElementById('agrega-tarea'),
    inputEvimsj = document.getElementById('evidencias-msj'),
    taskimportancia = document.getElementById('tarea-importancia'),
    taskcategoria = document.getElementById('tarea-categoria'),
    pistaexample = document.getElementById('content-files-pista'),
    contenedor = document.getElementById('content-file-principal'),
    modtitulo = document.getElementById('aud-par-title'),
    tablaTareas = document.getElementById('tbody-tareas'),
    tablaEvi = document.getElementById('tbody-evidenciasprev');

    //acciones = document.getElementById('audit-acciones'),
    archivos = document.getElementById('evidencias-archivo');

const loader = document.getElementById('loader');
const idauditoria = '';
var idcat = '';

function getSubcategorias(){
    
    $.ajax({
        url: 'servidor/getMySubCat.php',
        type: 'POST',
        success: function (response){
            selectcategoria.innerHTML = "";
            var r = JSON.parse(response);
            for (let index = 0; index < r.length; index++) {
                selectcategoria.innerHTML += "<option value="+r[index].id+">"+r[index].desc+"</option>";     
            }
        }
    });
}

function getAuditEvidences(folio, par){
    $.ajax({
        url: 'servidor/getPrevEvidences.php',
        type: 'POST',
        data: {'aud-id' : folio,
                'par' : par
        },
        success: function (response){
            var r = JSON.parse(response);
            if (r.length == 0 || r.message === "array"){
                prevBtn.disabled = true;
            }else{
                prevBtn.disabled = false;
            }
            llenarTablaEvi(r)
        }
    });
}

function llenarTablaEvi(data){
    tablaEvi.innerHTML = "";
    

    for (let index = 0; index < data.length; index++) {
        var elemento = document.createElement ('tr'); 
        elemento.innerHTML += ( "<td id = img"+index+"></td>"
        + "<td>"+data[index].desc+"</td>"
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
}

function getArea() {
    $.ajax({
        url: 'servidor/getAreas.php',
        type: 'POST',
        data: { 'audit-quincena': labelquincena.value },
        success: function (response) {
            try {
                var r = JSON.parse(response);

                // Ensure 'r' is an array and it contains at least one element
                if (Array.isArray(r) && r.length > 0) {
                    // Check if the first element exists and has the 'folio' property
                    if (r[0] && r[0].folio === null) {
                        inputarea.value = r[0].area;
                        inputdescarea.value = r[0].det_area;
                        selectcategoria.value = r[0].subgrupo;
                        idcat = r[0].cat_name;
                        clickBtn.setAttribute("onclick", "startAudit(" + r[0].audit + ")");
                    } else {
                        clickBtn.setAttribute("disabled", "disabled");
                    }
                } else {
                    console.error("The response is not an array or it's empty.");
                    clickBtn.setAttribute("disabled", "disabled"); 
                }
            } catch (error) {
                console.error("Error parsing response:", error);
            }
        },
        error: function (xhr, status, error) {
            console.error("Error fetching data:", status, error);
        }
    });
}

function getAreaXX(){
    
        $.ajax({
            url: 'servidor/getAreas.php',
            type: 'POST',
            data: {'audit-quincena' : labelquincena.value},
            success: function (response){
                var r = JSON.parse(response);
                //for (let index = 0; index < r.length; index++) {
                    if(r[0].folio === null ){
                    inputarea.value = r[0].area;
                    inputdescarea.value = r[0].det_area;
                    selectcategoria.value = r[0].subgrupo;
                    //inputcategoria.value = 
                    idcat = r[0].cat_name;
                        clickBtn.setAttribute("onclick", "startAudit("+r[0].audit+")");
                    }else{
                        clickBtn.setAttribute("disabled","disabled");
                    }
            }
        });
}

function getAreaAudit(){
    
    $.ajax({
        url: 'servidor/getAreasAudit.php',
        type: 'POST',
        data: {'audit-quincena' : labelquincena.value},
        success: function (response){
            var r = JSON.parse(response);
            //for (let index = 0; index < r.length; index++) {
                if(r[0].folio == null ){
                inputarea.value = r[0].area;
                inputdescarea.value = r[0].det_area; 
                //inputcategoria.value 
                idcat = r[0].cat_name;
                    clickBtn.setAttribute("onclick", "startAudit("+r[0].audit+")");
                }else{
                    clickBtn.setAttribute("disabled","disabled");
                }

            //}
        }
    });
}

// function getFortnight(){
// 	let fecha = new Date();
// 	var mes = fecha.getMonth() + 1;
// 	var dia = fecha.getDate();
// 	var quincena;
// 	console.log ("mes" + mes);
// 	console.log("dia " + dia);
// 	quincena = (mes - 1) * 2;
// 	if (dia <= 15 ){
// 	  quincena = quincena + 1;
// 	} else {
// 	  quincena = quincena + 2;
// 	}
	
// 	return quincena;
//   }

function getFortnight(){
    const queryString = window.location.search;
    const urlParams = new URLSearchParams(queryString);
	let fecha = new Date();
    
	var mes = fecha.getMonth() + 1;
	var dia = fecha.getDate();
	var quincena;
	console.log ("mes" + mes);
	console.log("dia " + dia)
    if(urlParams.has('quincena'), urlParams.has('year')){
        quincena = urlParams.get('quincena');
    }else{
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
    }
	return quincena;
  }


function getAreaDesc(){
    
    $.ajax({
        url: 'servidor/getAreaDesc.php',
        type: 'POST',
        success: function (response){
            var r = JSON.parse(response);
                selectcategoria.innerHTML = r[0].id;     
        }
    });
}

function getCategoria(){
    
    $.ajax({
        url: 'servidor/getAreas.php',
        type: 'POST',
        success: function (response){
            var r = JSON.parse(response);
            for (let index = 0; index < r.length; index++) {
                selectcategoria.innerHTML += "<option value="+r[index].id+">"+r[index].area+"</option>";     
            }
        }
    });
}


function getParagraphdd(index, folio){
    footer = document.getElementById("modal-par-footer");
    footer.innerHTML = "";
    var elemento;
    var size;
    $.ajax({
        url: 'servidor/startAudit.php',
        type: 'POST',
        data: {'aud-categoria' : "LEAN"},
        success: function (response){
            var r = JSON.parse(response);
            size = r.length;
                modtitulo.innerHTML = r[index].par_title;
                modparrafo.innerHTML = r[index].par_body;
                modfolio.innerHTML = folio;
                getExamples(r[index].par_id);
        }
    });
    if(index < size){
        index = index + 1;
        elemento = document.createElement("button");
        elemento.setAttribute('class','btn btn-primary');
        elemento.setAttribute('onclick', 'getParagraph('+(index)+')');
        elemento.setAttribute('type', 'button');
        elemento.appendChild(footer);
    }else{
        elemento = document.createElement("button");
        elemento.setAttribute('class','btn btn-primary');
        elemento.setAttribute('onclick', 'save()');
        elemento.setAttribute('type', 'button');
        elemento.appendChild(footer);
    }
}

function setButtons(folio, par_id, responseWaited){
    btnEvidencia = document.getElementById("btn-evidencia");
    btnTarea = document.getElementById("btn-tarea");
    yesRadio = document.getElementById('yes');
    noRadio = document.getElementById('no');
    btnEvidencia = document.getElementById('btn-evidencia');
    btnTarea = document.getElementById('btn-tarea');
    btnAddTarea = document.getElementById('btn-agregaArea');

    

    function toggleButton() {
        if (yesRadio.checked) {
            if(responseWaited == false){
                btnEvidencia.disabled = false;
                btnTarea.disabled = false;
            }else{
                btnEvidencia.disabled = true;
                btnTarea.disabled = true;
                $('#collapseAddTarea').collapse('hide');
                $('#collapseTarea').collapse('hide');
                $('#collapseEvidencia').collapse('hide');
            }
        } else if (noRadio.checked) {
            if(responseWaited == true){
                btnEvidencia.disabled = false;
                btnTarea.disabled = false;
            }else{
                btnEvidencia.disabled = true;
                btnTarea.disabled = true;
                $('#collapseAddTarea').collapse('hide');
                $('#collapseTarea').collapse('hide');
                $('#collapseEvidencia').collapse('hide');
            }
        }
    }

    // Add event listeners to radio buttons
    yesRadio.addEventListener('change', function() {
        toggleButton()
    });
    noRadio.addEventListener('change', function() {
        toggleButton()
    });

    toggleButton();

    btnEvidencia.addEventListener("click", function(){
        //addExample(folio, par_id)
    });
    //btnAddTarea.addEventListener("click", function(){
        //addTask(folio)
    //});
}

function limpiaTarea(){
    taskcategoria.value = "";
    taskimportancia.value = "";
    tasktarea.value = "";
}




function obtenerRadioSeleccionado() {
    const radios = document.getElementsByName('option');
    let seleccionado = false;
    
    for (const radio of radios) {
        if (radio.checked) {
            seleccionado = true;
            break;
        }else{
            seleccionado = false
            break;
        }
    }
    return seleccionado;
}

function getParagraph(index, folio){
    footer = document.getElementById("modal-par-footer");
    footer.innerHTML = "";
    var elemento; 
    folioAud = folio;
    $('#collapseAddTarea').collapse('hide');
    $('#collapseTarea').collapse('hide');
    $('#collapseEvidencia').collapse('hide');

    $.ajax({
        url: 'servidor/startAudit.php',
        type: 'POST',
        data: {'aud-categoria' : "LEAN",
                'fol' : folio
        },
        success: function (response){
            var r = JSON.parse(response);
            var size = r.length;
            var par = r[index].par_id;
            modtitulo.innerHTML = r[index].par_title;
            modparrafo.innerHTML = r[index].par_body;
            modfolio.innerHTML = folio;
            setButtons(folio, r[index].par_id, r[index].par_answer);
            getExamples(r[index].par_id);
            getAuditEvidences(folio, r[index].par_id);
            addPista(par);
            tableTask(folio);
            
            if ((index + 1) < size) {
                index = index + 1;

                elemento = document.createElement("button");
                elemento.setAttribute('class', 'btn btn-warning');
                elemento.setAttribute('id', 'btn-skip');
                //elemento.setAttribute('onclick', 'getParagraph(' + index + ', '+ folio +');');
                elemento.setAttribute('type', 'button');
                elemento.innerHTML = "No Aplica";
                footer.appendChild(elemento); // Append the button to footer

                elemento = document.createElement("button");
                elemento.setAttribute('class', 'btn btn-primary');
                elemento.setAttribute('id', 'btn-auditoria');
                //elemento.setAttribute('onclick', 'getParagraph(' + index + ', '+ folio +');');
                elemento.setAttribute('type', 'button');
                elemento.innerHTML = "Siguiente";
                footer.appendChild(elemento); // Append the button to footer

                btn = document.getElementById('btn-auditoria');
                btn.disabled = false;
                btn.setAttribute('onclick', 'addRespuesta('+folio+', '+par+', 0, 0)');

                btn2 = document.getElementById('btn-skip');
                btn2.disabled = false;
                btn2.setAttribute('onclick', 'addRespuesta('+folio+', '+par+', 0, 1)');

            } else {
                elemento = document.createElement("button");
                elemento.setAttribute('class', 'btn btn-warning');
                elemento.setAttribute('id', 'btn-skipS');
                //elemento.setAttribute('onclick', 'getParagraph(' + index + ', '+ folio +');');
                elemento.setAttribute('type', 'button');
                elemento.innerHTML = "Omitir y Guardar";
                footer.appendChild(elemento); // Append the button to footer

                elemento = document.createElement("button");
                elemento.setAttribute('class', 'btn btn-primary');
                elemento.setAttribute('id', 'btn-saveAuditoria');
                elemento.setAttribute('onclick', 'saveAudit('+ folio +', '+par+', 0);');
                elemento.setAttribute('type', 'button');
                elemento.innerHTML = "Guardar";
                footer.appendChild(elemento); // Append the button to footer

                btn2 = document.getElementById('btn-skipS');
                btn2.disabled = false;
                btn2.setAttribute('onclick', 'saveAudit('+folio+', '+par+', 1)');
            }

            /* btnPista = document.getElementById('btn-pista');
            btnPista.addEventListener('click', function(){
                $('#modalPista').modal('show');
            }); */
            btnEvi = document.getElementById('btn-uploadEvi');
            btnEvi.setAttribute('onclick', 'subirEvidencias(' +folio+', '+par+')');
            btnEvi.addEventListener('click', function(){
                //subirEvidencias(folio, par)
                btnEvi.disabled = true;
            }); 
            //btnTask = document.getElementById('btn-addTask');
            btnaddTask.setAttribute('onclick', 'addTask('+folio+')');
            //btnTask.addEventListener('click', function(){
            //    $('#modalAgregaTarea').modal('show');
            //});


            
            //btn.setAttribute('onclick', addRespuesta(folio, par, obtenerRadioSeleccionado(), index))
            /* btn.addEventListener('click', function(){
                    addRespuesta(folio, par, index)

            }); */
            

        }
    });
}

function saveAudit_old(folio, par, skip){
    //addRespuestaFinal(folio, par);
    if(skip != 1){
        addRespuestaFinal(folio, par);
    }else{
        Swal.fire({
            title: '¿Estás seguro que esta pregunta no aplica?',
            text: "Se descartara la pregunta, esta acción no se puede deshacer",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Omitir pregunta',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {

                        $.ajax({
                            url: 'servidor/addExcepcion.php',
                            type: 'POST',
                            data: {'folio': folio, 'par': par
                            },
                            success: function (response){
                                var r = JSON.parse(response);
                                console.log(r);
                                if(r.exito){
                                    Swal.fire({
                                        position: 'center',
                                        icon: 'success',
                                        title: 'Exito',
                                        text: 'Se descarto la pregunta',
                                        showConfirmButton: false,
                                        timer: 700
                                    })
                                    //getParagraph(index, folio);
                                    limpiaTarea();
                                }else{
                                    Swal.fire({
                                        position: 'center',
                                        icon: 'error',
                                        title: 'Error',
                                        text: r.error,
                                        showConfirmButton: false,
                                        timer: 1500
                                    }) 
                                    btn.disabled = false;
                                }
                                tableTask();
                            }
                            
                        });
                    }

        });
    }
    addScore(folio);
    updPlanStatus(folio, "FINALIZADA");
    $.ajax({
        url: 'servidor/getAuditInfo.php',
        type: 'POST',
        data: {'folio' : folio},
        success: function (response){
            var r = JSON.parse(response);
                sendNotiMail(folio, r[0].quincena, r[0].area, r[0].year);
        }
    });
    
}


async function saveAudit(folio, par, skip) {
        if (skip !== 1) {
            addRespuestaFinal(folio, par);
        } else {
            const result = await Swal.fire({
                title: '¿Estás seguro que esta pregunta no aplica?',
                text: "Se descartará la pregunta, esta acción no se puede deshacer",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Omitir pregunta',
                cancelButtonText: 'Cancelar'
            });
    
            if (result.isConfirmed) {
                try {
                    const response = await fetch('servidor/addExcepcion.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded'},
                        body: new URLSearchParams({ folio, par })
                    });
    
                    const r = await response.json();
    
                    if (r.exito) {
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: 'Éxito',
                            text: 'Se descartó la pregunta',
                            showConfirmButton: false,
                            timer: 700
                        });
                        limpiaTarea();
                    } else {
                        Swal.fire({
                            position: 'center',
                            icon: 'error',
                            title: 'Error',
                            text: r.error,
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }
    
                    tableTask();
                } catch (error) {
                    console.error('Error en la petición:', error);
                }
            } else {
                return; // Si el usuario cancela, no continuar
            }
        }
    
        addScore(folio);
        updPlanStatus(folio, "FINALIZADA");
    
        try {
            const response = await fetch('servidor/getAuditInfo.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ folio })
            });
    
            const r = await response.json();
            sendNotiMail(folio, r[0].quincena, r[0].area, r[0].year);
        } catch (error) {
            console.error('Error al obtener información de auditoría:', error);
        }
    }
    

function saveAuditTest(folio, par){
    //addRespuestaFinal(folio, par);
    //addScore(folio);
    //updPlanStatus(folio, "FINALIZADA");
    $.ajax({
        url: 'servidor/getAuditInfo.php',
        type: 'POST',
        data: {'folio' : folio},
        success: function (response){
            var r = JSON.parse(response);
                console.log(r[0].quincena);
                console.log(r[0].area);
                console.log(r[0].year);
                sendNotiMail(folio, r[0].quincena, r[0].area, r[0].year);
        }
    });
    
}

function updPlanStatus(folio, status){        
    $.ajax({
        url: 'servidor/updPlanStatus.php',
        type: 'POST',
        data: {'folio': folio,
                'estatus' : status
         },

        success: function (response){                
        }
    });
}

function addPista(grupo){
    const btnPista = document.getElementById("btn-pista");
    observadorEjemplos = document.getElementById("content-files-pista"); 
    observadorEjemplos.innerHTML = "";
    var elemento;
    
    $.ajax({
        url: 'servidor/showPista.php', 
        type: 'POST',
        data: {'grupo': grupo
        },
        //id, title, body, img
        success: function (response){
            var r = JSON.parse(response);
            if(r.length != 0){
            pistatitle.innerHTML = r[0].title; 
            pistabody.innerHTML = r[0].body;
            elemento = document.createElement("img");
            elemento.setAttribute('class','img-fluid m-1 bordered-image');  
            elemento.setAttribute('src',r[0].img);
            //elemento.style.border = '6px solid rgba(0, 128, .3)';
            observadorEjemplos.appendChild(elemento);
            }else{
                btnPista.disabled = true;
            }
        }
        
    });
}

function delTask(id){

    $.ajax({
        url: 'servidor/delTask.php', 
        type: 'POST',
        data: {'id' : id
        },
        success: function (response){
            var r = JSON.parse(response);
            console.log(r);
            if(r.exito){
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: 'Exito',
                    text: 'Tarea eliminada',
                    showConfirmButton: false,
                    timer: 700
                })
            }else{
                Swal.fire({
                    position: 'center',
                    icon: 'error',
                    title: 'Error',
                    text: 'Ocurrio un error al eliminar la tarea Comunique a IT',
                    showConfirmButton: false,
                    timer: 1500
                }) 
            }
            tableTask(folioAud);
        }
        
    });
}

function sendNotiMail(folio, quincena, area, año){

    $.ajax({
        url: 'servidor/correoTasks.php', 
        type: 'POST',
        data: {'folio' : folio,
                'quin' : quincena,
                'id_area' : area,
                'year' : año
        }
    });
}

function sendNotiMailTest(folio, quincena, area, año){

    $.ajax({
        url: 'servidor/correoTasksTest.php', 
        type: 'POST',
        data: {'folio' : folio,
                'quin' : quincena,
                'id_area' : area,
                'year' : año
        }
    });
}

function addScore(folio){
   
        $.ajax({
            url: 'servidor/addScore.php', 
            type: 'POST',
            data: {'audFolio' : folio
            },
            success: function (response){
                var r = JSON.parse(response);
                console.log(r);
                if(r.exito){
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Exito',
                        text: 'Calificacion registrada',
                        showConfirmButton: false,
                        timer: 700
                    })
                }else{
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrio un error al registrar la calificacion Comunique a IT',
                        showConfirmButton: false,
                        timer: 1500
                    }) 
                }
            }
            
        });

    }

function addTask(folio){
   
if (validarFormTarea()){
    $.ajax({
        url: 'servidor/addTask.php', 
        type: 'POST',
        data: {'tarea': tasktarea.value,
             'imp': taskimportancia.value,
             'cat' : taskcategoria.value,
             'folio' : folio
        },
        success: function (response){
            var r = JSON.parse(response);
            console.log(r);
            if(r.exito){
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: 'Exito',
                    text: 'Respuesta registrada',
                    showConfirmButton: false,
                    timer: 700
                })
            }else{
                Swal.fire({
                    position: 'center',
                    icon: 'error',
                    title: 'Error',
                    text: 'Ocurrio un error al registrar la respuesta Comunique a IT',
                    showConfirmButton: false,
                    timer: 1500
                }) 
            }
            tableTask(folio);
            limpiaTarea();
        }
        
    });
    $('#collapseAddTarea').collapse('hide');
    $('#collapseTarea').collapse('show');
}
}


function tableTask(folio){
    $.ajax({
        url: 'servidor/getTask.php',
        type: 'POST',
        data: {'folio' : folio},
        success: function (response){
            var r = JSON.parse(response);
            llenarTablaTareas(r)
        }
    });
}

function llenarTablaTareas(data){
    tablaTareas.innerHTML = "";
    for (let index = 0; index < data.length; index++) {
        var elemento = document.createElement ('tr'),
        boton1 = "<span class='btn btn-sm btn-danger' data-toggle='tooltip' data-placement='top' title='Detalles'  onclick='delTask("+data[index].id+");'><i class='fas fa-trash'></i></span>";

        elemento.innerHTML += ( "<td>"+data[index].id+"</td>"
        + "<td>"+data[index].tarea+"</td>"
        + "<td>"+data[index].cat+"</td>"
        + "<td>"+data[index].fecha+"</td>"
        + "<td class='text-center'>"
        + boton1
        + "</td>"
        )
        tablaTareas.appendChild(elemento);
    }
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
    if (!document.querySelector('.modal[style="display: block;"]')) {
        document.body.classList.remove('no-scroll');
    }
}

function addRespuestaFinal(folio, par){
    const btnEvi = document.getElementById("btn-evidencia");
    var btn = document.getElementById('btn-saveAuditoria');
    var btnS = document.getElementById('btn-skipS');
    btn.disabled = true;
    btnS.disabled = true;
    var necesaria = false;
    if (btnEvi.disabled == false){
        necesaria = true;
    }
         // Muestra un cuadro de confirmación
         Swal.fire({
            title: '¿Estás seguro que deseas registrar esa respuesta?',
            text: "Esta acción no se puede deshacer",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, registrar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Si el usuario confirma, se ejecuta la petición AJAX
                if( validarRadios() ){
                    $.ajax({
                        url: 'servidor/addRespuesta.php',
                        type: 'POST',
                        data: {'folio': folio, 'par': par,
                            'resp' : obtenerRadioSeleccionado(), 'btn' : necesaria
                        },
                        success: function (response){
                            var r = JSON.parse(response);
                            console.log(r);
                            if(r.exito){
                                Swal.fire({
                                    position: 'center',
                                    icon: 'success',
                                    title: 'Exito',
                                    text: 'Respuesta registrada, completaste la Auditoria',
                                    showConfirmButton: false,
                                    timer: 700
                                })
                            }else{
                                Swal.fire({
                                    position: 'center',
                                    icon: 'error',
                                    title: 'Error',
                                    text: r.error,
                                    showConfirmButton: false,
                                    timer: 1500
                                }) 
                            }
                            tableTask();
                        }
                        
                    });
                }
            }else{
                btn.disabled = false;
                btnS.disabled = false;
            }
        });
}

function addRespuesta(folio, par, index, skip){
    const btnEvi = document.getElementById("btn-evidencia");
    var btn = document.getElementById('btn-auditoria');
    var btnS = document.getElementById('btn-skip');
    btn.disabled = true;
    btnS.disabled = true;
    var necesaria = false;
    if (btnEvi.disabled == false){
        necesaria = true;
    }
        // Muestra un cuadro de confirmación
    if(skip != 1){
    Swal.fire({
        title: '¿Estás seguro que deseas registrar esa respuesta?',
        text: "Esta acción no se puede deshacer",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, registrar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Si el usuario confirma, se ejecuta la petición AJAX
                if( validarRadios() ){
                    $.ajax({
                        url: 'servidor/addRespuesta.php',
                        type: 'POST',
                        data: {'folio': folio, 'par': par,
                            'resp' : obtenerRadioSeleccionado(), 'btn' : necesaria
                        },
                        success: function (response){
                            var r = JSON.parse(response);
                            console.log(r);
                            if(r.exito){
                                Swal.fire({
                                    position: 'center',
                                    icon: 'success',
                                    title: 'Exito',
                                    text: 'Respuesta registrada',
                                    showConfirmButton: false,
                                    timer: 700
                                })
                                getParagraph(index, folio);
                                limpiaTarea();
                            }else{
                                Swal.fire({
                                    position: 'center',
                                    icon: 'error',
                                    title: 'Error',
                                    text: r.error,
                                    showConfirmButton: false,
                                    timer: 1500
                                }) 
                                btn.disabled = false;
                                btnS.disabled = false;
                            }
                            tableTask();
                        }
                    });
                }else{
                    btn.disabled = false;
                    btnS.disabled = false;
                }
            }else{
                btn.disabled = false;
                btnS.disabled = false;
            }
    });
    } else {
        Swal.fire({
            title: '¿Estás seguro que esta pregunta no aplica?',
            text: "Se descartara la pregunta, esta acción no se puede deshacer",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Omitir pregunta',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {

                        $.ajax({
                            url: 'servidor/addExcepcion.php',
                            type: 'POST',
                            data: {'folio': folio, 'par': par
                            },
                            success: function (response){
                                var r = JSON.parse(response);
                                console.log(r);
                                if(r.exito){
                                    Swal.fire({
                                        position: 'center',
                                        icon: 'success',
                                        title: 'Exito',
                                        text: 'Se descarto la pregunta',
                                        showConfirmButton: false,
                                        timer: 700
                                    })
                                    getParagraph(index, folio);
                                    limpiaTarea();
                                }else{
                                    Swal.fire({
                                        position: 'center',
                                        icon: 'error',
                                        title: 'Error',
                                        text: r.error,
                                        showConfirmButton: false,
                                        timer: 1500
                                    }) 
                                    btn.disabled = false;
                                    btnS.disabled = false;
                                }
                                tableTask();
                            }
                            
                        });
                    }

        });
    }
}

function getExamples(par_id){
    observadorFiles = document.getElementById("content-files-problem"); 
    observadorFiles.innerHTML = "";
    var elemento;
    $.ajax({
        url: 'servidor/getExamples.php',
        type: 'POST',
        data: {'par-id' : par_id},
        success: function (response){
            var r = JSON.parse(response);
            for (let index = 0; index < r.length; index++) {
                if(r[index].exa_type == "CORRECTO"){
                        elemento = document.createElement("img");
                        elemento.setAttribute('class','img-fluid m-1 bordered-image-green');  
                        elemento.setAttribute('src',r[index].exa_path);
                        elemento.setAttribute('alt', r[index].exa_body);
                        elemento.setAttribute('id', 'imagen'+index);
                        elemento.setAttribute('onclick', 'agrandarImg('+index+')');
                        elemento.setAttribute('name', 'img-correcta');
                        //elemento.style.border = '6px solid rgba(0, 128, .3)';
                        observadorFiles.appendChild(elemento);
                }else{
                        elemento = document.createElement("img");
                        elemento.setAttribute('class','img-fluid m-1 bordered-image-red');  
                        elemento.setAttribute('src',r[index].exa_path);
                        elemento.setAttribute('alt', r[index].exa_body);
                        elemento.setAttribute('id', 'imagen'+index);
                        elemento.setAttribute('onclick', 'agrandarImg('+index+')');
                        elemento.setAttribute('name', 'img-incorrecta');
                        //elemento.style.border = '6px solid rgba(255, 0, 0, .3)';
                        observadorFiles.appendChild(elemento);
                } 

            }
        }
    });
}


function agrandarImg(index){
    elemento = document.getElementById('imagen'+index);
    const imagenes = document.querySelectorAll('[id^="imagen"], [name^="img"]');
    // Almacenar el ancho original del elemento
    var anchoOriginal = elemento.style.width;
    var altoOriginal = elemento.style.height;

    // Cambiar el ancho del elemento al 100% (máximo)
    elemento.style.width = '60%';
    elemento.style.height = 'auto';

    // Restaurar el tamaño original después de 5 segundos
    setTimeout(function() {
        for (let i = 0; i < imagenes.length; i ++){
            elemento = document.getElementById('imagen'+i);
            elemento.style.width = anchoOriginal;
            elemento.style.height = altoOriginal;
        }
    }, 5000); // 5000 milisegundos = 5 segundos
}

function llenarTablaEvi(data){
    tablaEvi.innerHTML = "";
    for (let index = 0; index < data.length; index++) {
        var elemento = document.createElement ('tr'); 
        elemento.innerHTML += ( "<td id = img"+index+"></td>"
        + "<td>"+data[index].desc+"</td>"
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
/* function getUsuarios(){
    $.ajax({
        url: 'servidor/getUsuarios.php',
        type: 'POST',
        success: function (response){
            var r = JSON.parse(response);
            for (let index = 0; index < r.length; index++) {
                selectobservador.innerHTML += "<option value="+r[index].id+">"+r[index].nombre+"</option>";    
                selectResponsable.innerHTML += "<option value="+r[index].iniciales+">"+r[index].nombre+"</option>";   
            }
        }
    });
} */

function testFiles (e){
    e.preventDefault();

    console.log('testeando archivos....');
    
    frmData = new FormData();
    
    const archivosparasubir = archivos.files
    for(const archivo of archivosparasubir){
        frmData.append("evidencia[]",archivo);
    }

    $.ajax({
        url: 'servidor/archivos/uploadEvidence.php',
        type: 'POST',
        data: frmData,
        processData: false,
        contentType: false,
        cache: false,
        success: function (response){
            var r = JSON.parse (response);
            console.log(r);
        }
    });
}

function subirEvidencias(folio, par){
    if (validarFormEvi()){

        frmData = new FormData();
         const archivosparasubir = archivos.files
        for(const archivo of archivosparasubir){
            frmData.append("evidencia[]",archivo);
        } 

        frmData.append('folio', folio);
        frmData.append('par', par);
        frmData.append('men', inputEvimsj.value);


        $.ajax({
            url: 'servidor/archivos/uploadEvidence.php',
            type: 'POST',
            data: frmData,
            processData: false,
            contentType: false,
            cache: false,

            success: function (response){
                var r = JSON.parse(response);
                console.log(r);
                if(r.estatus == "exito"){
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Exito',
                        text: 'Se subieron las evidencias correctamente',
                        showConfirmButton: false,
                        timer: 700
                    })
                    clearEvidencias();
                }else{
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrio un error al subir evidencias Comunique a IT',
                        showConfirmButton: false,
                        timer: 1500
                    }) 
                } 
                clearEvidencias();
                btnEvi.disabled = false;
            }
            
        });
    } // Validacion
}

function clearEvidencias(){
    inputEvimsj.value = "";
    archivos.value = "";
}

function startAudit(folio){
    if (validarForm()){
        
        clickBtn.setAttribute("disabled","disabled");

        loader.classList.add('active');
        
       /*  const archivosparasubir = archivos.files
        for(const archivo of archivosparasubir){
            frmData.append("evidencia[]",archivo);
        } */


        $.ajax({
            url: 'servidor/createAudit.php',
            type: 'POST',
            data: {'aud-auditado': inputauditado.value,
                    'aud-categoria': idcat,
                    'aud-folio' : folio,
                    'area' : inputarea.value,
                    'subgrupo' : selectcategoria.value},


            success: function (response){
                var r = JSON.parse(response);
                console.log(r);
                if(r.exito){
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Exito',
                        text: 'La auditoria se guardo correctamente',
                        showConfirmButton: false,
                        timer: 700
                    })
                    setTimeout(() => {
                        loader.classList.remove('active');
                        clickBtn.removeAttribute("disabled");
                        CleanForm();
                    },1500)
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
                modfolio.value = r.folio;
                //$('#modalAuditoria').modal('show');
                showAudit(r.folio)
            }
        });
    } // Validacion
}


function showAudit(id){
    window.location.href = 'http://10.19.2.50/auditorias/principal.php?folio='+id;
}
//Refactorizar esta funcion
function validarForm(){
    let band = true;
    
    if (inputauditado.value ==  ""){
        showError(inputauditado)
        band = false;
    }else if (inputarea.value ==  ""){
            showErrorGral()
            band = false;
    }
    return band;
}

function validarRadios() {
    radioNo = document.getElementById('no');
    radioYes = document.getElementById('yes');
    let band = true;

    if (radioNo.checked | radioYes.checked){
        band = true;
    }else{
        band = false;
    }

    if (band == false){
        showErrorMsj()
    }

    return band;
}

function validarFormAud(){
    let band = true;
    
    if (inputauditado.value ==  ""){
        showError(inputauditado)
        band = false;
    }else if (inputarea.value ==  ""){
            showErrorGral()
            band = false;
    }
    return band;
}

function validarFormEvi(){
    let band = true;
    
    if (archivos.value ==  ""){
        showError(archivos)
        band = false;
    }else if(inputEvimsj.value == ""){
        showError(inputEvimsj)
        band = false;
    }

    return band;
}

function validarFormTarea(){
    let band = true;
    
    if (taskcategoria.value ==  ""){
        showError(taskcategoria)
        band = false;
    }else if (taskimportancia.value ==  ""){
        showError(taskimportancia)
        band = false;
    }else if (tasktarea.value ==  ""){
        showError(tasktarea)
        band = false;
    }
    return band;
}

function showError(elemento){
    elemento.style.border="2px solid #facea8";
    uploadEvi.disabled = false;
    Swal.fire({
        position: 'center',
        icon: 'warning',
        title: 'Campo obligatorio',
        text: 'El campo: ' + elemento.name + ' es obligatorio',
        position: "top-end",
        showConfirmButton: false,
        timer: 1500,
        timerProgressBar: true,
        toast: true //
    })
    setTimeout(()=>{elemento.removeAttribute("style")},2000)
}

function showErrorGral(){
    contenedor.style.border="2px solid #facea8";
    Swal.fire({
        position: 'center',
        icon: 'warning',
        title: 'No hay auditorias',
        text: 'No existen o ya realizaste todas las auditorias programadas para esta quincena, consulta a tu lider LEAN',
        position: "top-end",
        showConfirmButton: false,
        timer: 1500,
        timerProgressBar: true,
        toast: true //
    })
    setTimeout(()=>{contenedor.removeAttribute("style")},2000)
}

function showErrorMsj(){
    contenedor.style.border="2px solid #facea8";
    Swal.fire({
        position: 'center',
        icon: 'warning',
        title: 'Debes seleccionar una respuesta',
        text: 'No seleccionaste respuesta para esta pregunta',
        position: "top-end",
        showConfirmButton: false,
        timer: 1500,
        timerProgressBar: true,
        toast: true //
    })
    setTimeout(()=>{contenedor.removeAttribute("style")},2000)
}



function CleanForm(){
    document.getElementById('audit-form').reset();
    let fecha_hoy = setDate();
    document.getElementById('audit-fecha').value = fecha_hoy;
}
