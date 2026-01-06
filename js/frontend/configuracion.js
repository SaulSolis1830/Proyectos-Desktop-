$(document).ready(function(){	
tableAreas();
tableParagraphs();
tableCategories();
tableUsers();
tableSubCat();
});
	
const modalAreaNom = document.getElementById('areaNom'),
	  modalAreaDet = document.getElementById('areaDet'),
	  modalAreaMail = document.getElementById('areaSupMail'),
	  editAreafolio = document.getElementById('area-folio-m'),
	  editAreanombre = document.getElementById('edit-areanombre'),
	  editAreadet =  document.getElementById('edit-areadetalles'),
	  editAreacorreo =  document.getElementById('edit-areacorreo'),
	  editPartitulo = document.getElementById('edit-partitulo'),
	  editParbody = document.getElementById('edit-parbody'),
	  editOption = document.getElementById('edit-option'),
	  editGrupo = document.getElementById('edit-grupo'),
	  btnEditPar = document.getElementById('btnEditPar'),
	  btnEditArea = document.getElementById('btn-editArea'),
	  btnEditSubCat = document.getElementById('btn-editSubCat'),
	  btnAddArea = document.getElementById('btn-addarea'),
	  btnAddUser = document.getElementById('btn-addusuario'),
	  btnAddEjemplo = document.getElementById('btnAñadeEjemplo'),
	  addUseriniciales = document.getElementById('agrega-useriniciales'),
	  addUsernomina = document.getElementById('agrega-usernomina'),
	  addUserrol= document.getElementById('agrega-userrol'),
	  addAreanombre = document.getElementById('agrega-areanombre'),
	  addAreadet = document.getElementById('agrega-areadetalles'),
	  addAreacorreo = document.getElementById('agrega-areacorreo'),
	  addCatname = document.getElementById('add-catname'),
	  addCatdesc = document.getElementById('add-catdesc'),
	  addPartitulo = document.getElementById('add-partitulo'),
	  addParbody = document.getElementById('add-parbody'),
	  addSeloption = document.getElementById('add-paroption'),
	  addPargrupo = document.getElementById('add-pargrupo'),
	  tablaPreg = document.getElementById('tbody-preguntas'),
	  tablaUser = document.getElementById('tbody-usuario'),
	  addSubname = document.getElementById('agrega-subnombre'),
	  modselarea = document.getElementById('modal-selarea'),
	  editselsubcat = document.getElementById('edit-selcat'),
	  foliosubcat = document.getElementById('subcat-folio-m'),
	  editnamesubcat = document.getElementById('edit-subnombre'),
	  tablaCat = document.getElementById('tbody-categorias'),
	  tablaSubCat = document.getElementById('tbody-subcategorias'),
	  inputDescEjemplo = document.getElementById('ejemplo-desc'),
	  tipoEjemplo = document.getElementById('tipo-ejemplo'),
	  fileEjemplo = document.getElementById('ejemplo-archivo'),
	  tablaD = document.getElementById('tbody-areas');

	  
	function tableAreas(){
		$.ajax({
			url: 'servidor/getMyAreas.php',
			type: 'POST',
			success: function (response){
				var r = JSON.parse(response);
				llenarTablaArea(r)
			}
		});
	}

	function tableSubCat(){
		$.ajax({
			url: 'servidor/getAllSubCat.php',
			type: 'POST',
			success: function (response){
				var r = JSON.parse(response);
				llenarTablaSubCat(r)
			}
		});
	}

	function tableParagraphs(){
		$.ajax({
			url: 'servidor/getMyParagraphs.php',
			type: 'POST',
			success: function (response){
				var r = JSON.parse(response);
				llenarTablaPar(r)
			}
		});
	}

	function tableUsers(){
		$.ajax({
			url: 'servidor/getAllAuditors.php',
			type: 'POST',
			success: function (response){
				var r = JSON.parse(response);
				llenarTablaUser(r)
			}
		});
	}
	
	function tableCategories(){
		$.ajax({
			url: 'servidor/getMyCategories.php',
			type: 'POST',
			success: function (response){
				var r = JSON.parse(response);
				llenarTablaCat(r)
			}
		});
	}

	function getAreasSub(){
    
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

	function startAuditing(aud_cat, folio, auditor){
		$.ajax({
			url: 'servidor/getAuditoriaInfo.php',
			type: 'POST',
			data: 'aud_cat=' + desv_id,
			success: function (response){
				var r = JSON.parse(response);
				fillModal (r);
				getEvidencias(r[0].id);
			}
		});
	}
	
	function AbrirModalArea(){	
		$('#modalAgregaArea').modal('show');
	}

	function AbrirModalSubCat(){	
		getAreasSub();
		$('#modalAgregaSubCat').modal('show');
	}

	function AbrirModalPregunta(){	
		$('#modalAgregaPregunta').modal('show');
	}

	function AbrirModalCategoria(){	
		$('#modalAgregaCategoria').modal('show');
	}

	function AbrirModalUsuarios(){
		$('#modalAgregaUsuario').modal('show');
	}

	function añadirArea(){	
	
		if(validarFormAreaAdd()){

			$.ajax({
				url: 'servidor/addArea.php',
				type: 'POST',
				data: {	'desc' : addAreanombre.value,
						'det' : addAreadet.value,
						'mail' : addAreacorreo.value
				},
				success: function (response){
					var r = JSON.parse(response);
					console.log(r);
					if(r.exito){
						Swal.fire({
							position: 'center',
							icon: 'success',
							title: 'Exito',
							text: 'Se agrego exitosamente el area',
							showConfirmButton: false,
							timer: 700
						})
						limpiarAreaAdd();
					}else{
						Swal.fire({
							position: 'center',
							icon: 'error',
							title: 'Error',
							text: 'Ocurrio un error al agregar Comunique a IT',
							showConfirmButton: false,
							timer: 1500
						}) 
					}
					tableAreas();
				}
				
			});
		}
	}

	function añadirSubCat(){	
	
		if(validarFormSubCatAdd()){

			$.ajax({
				url: 'servidor/addSubCat.php',
				type: 'POST',
				data: {	'desc' : addSubname.value,
						'area' : modselarea.value
				},
				success: function (response){
					var r = JSON.parse(response);
					console.log(r);
					if(r.exito){
						Swal.fire({
							position: 'center',
							icon: 'success',
							title: 'Exito',
							text: 'Se agrego exitosamente la subcategoria',
							showConfirmButton: false,
							timer: 700
						})
						limpiarSubCatAdd();
					}else{
						Swal.fire({
							position: 'center',
							icon: 'error',
							title: 'Error',
							text: 'Ocurrio un error al agregar Comunique a IT',
							showConfirmButton: false,
							timer: 1500
						}) 
					}
					tableSubCat();
				}
				
			});
		}
	}

	function añadirPregunta(){

		if(validarFormParAdd()){

		$.ajax({
			url: 'servidor/addPregunta.php',
			type: 'POST',
			data: {	'titulo' : addPartitulo.value,
					'cuerpo' : addParbody.value,
					'grupo' : addPargrupo.value,
					'resp' : addSeloption.value
			},
			success: function (response){
                var r = JSON.parse(response);
                console.log(r);
                if(r.exito){
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Exito',
                        text: 'Se añadio exitosamente el parrafo',
                        showConfirmButton: false,
                        timer: 700
                    })
                }else{
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrio un error al agregar Comunique a IT',
                        showConfirmButton: false,
                        timer: 1500
                    }) 
                }
				cleanAddPar();
				tableParagraphs();
            }
			
		});
	}
	}

	function cleanAddPar(){
		addPartitulo.value = "";
		addParbody.value = "";
	}

	function añadirUsuario(){	
	
		if(validarFormUserAdd()){

			$.ajax({
				url: 'servidor/addUser.php',
				type: 'POST',
				data: {	'ini' : addUseriniciales.value,
						'nom' : addUsernomina.value,
						'rol' : addUserrol.value
				},
				success: function (response){
					var r = JSON.parse(response);
					console.log(r);
					if(r.exito){
						Swal.fire({
							position: 'center',
							icon: 'success',
							title: 'Exito',
							text: 'Se agrego exitosamente el usuario',
							showConfirmButton: false,
							timer: 700
						})
						limpiarUserAdd();
					}else{
						Swal.fire({
							position: 'center',
							icon: 'error',
							title: 'Error',
							text: 'Ocurrio un error al agregar Comunique a IT',
							showConfirmButton: false,
							timer: 1500
						}) 
					}
					tableUsers();
				}
				
			});
		}
	}

	function subirEvidencias(folio, par){
		if (validarFormEjemplo()){
	
			frmData = new FormData();
			 const archivosparasubir = fileEjemplo.files
			for(const archivo of archivosparasubir){
				frmData.append("ejemplo[]",archivo);
			} 
	
			frmData.append('folio', folio);
			frmData.append('par', par);
			frmData.append('men', inputDescEjemplo.value);
	
	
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
				}
			});
		} // Validacion
	}
	
	function clearEjemplos(){
		inputDescEjemplo.value = "";
		fileEjemplo.value = "";
	}
//validarFormSubCatAdd
	function validarFormSubCatAdd(){
		let band = true;
		
		if (addSubname.value ==  ""){
			showError(addSubname)
			band = false;
		}else if(modselarea.value == ""){
			showError(modselarea)
			band = false;
		}

		return band;
	}

	function validarFormSubCatEdit(){
		let band = true;
		
		if (editnamesubcat.value ==  ""){
			showError(editnamesubcat)
			band = false;
		}else if(editselsubcat.value == ""){
			showError(editselsubcat)
			band = false;
		}

		return band;
	}

	function validarFormEjemplo(){
		let band = true;
		
		if (fileEjemplo.value ==  ""){
			showError(fileEjemplo)
			band = false;
		}else if(inputDescEjemplo.value == ""){
			showError(inputDescEjemplo)
			band = false;
		}
	
		return band;
	}

	function añadirCat(){	
	
		if(validarFormCatAdd()){

			$.ajax({
				url: 'servidor/addCat.php',
				type: 'POST',
				data: {	'name' : addCatname.value,
						'desc' : addCatdesc.value
				},
				success: function (response){
					var r = JSON.parse(response);
					console.log(r);
					if(r.exito){
						Swal.fire({
							position: 'center',
							icon: 'success',
							title: 'Exito',
							text: 'Se agrego exitosamente el area',
							showConfirmButton: false,
							timer: 700
						})
						limpiarCatAdd();
					}else{
						Swal.fire({
							position: 'center',
							icon: 'error',
							title: 'Error',
							text: 'Ocurrio un error al agregar Comunique a IT',
							showConfirmButton: false,
							timer: 1500
						}) 
					}
					tableCategories();
				}
				
			});
		}
	}

	function limpiarSubCatAdd(){
		addSubname.value = "";
	}

	function limpiarAreaAdd(){
		addAreanombre.value = "";
		addAreacorreo.value = "";
		addAreadet.value = "";
	}

	function limpiarUserAdd(){
		addUseriniciales.value = "";
		addUsernomina.value = "";
		addUserrol.value = "";
	}

	function limpiarCatAdd(){
		addCatname.value = "";
		addCatdesc.value = "";
	}

	function modificaArea(id){	
		editAreafolio.innerHTML = id;
		$('#modalEditArea').modal('show');
		getAreaInfo(id);
		btnEditArea.setAttribute('onclick', 'updateArea('+id+')');
		/* btnEditArea.addEventListener('click', function() {
			updateArea(id);
		}); */
	}

	function modificaSubCategoria(id){	
		foliosubcat.innerHTML = id;
		$('#modalEditaSubCat').modal('show');
		getSubCat(id);
		btnEditSubCat.setAttribute('onclick', 'updateSubCat('+id+')');
		/* btnEditSubCat.addEventListener('click', function() {
			updateSubCat(id);
		}); */
	}

	function modificaCategoria(id){	
		editCatfolio.innerHTML = id;
		$('#modalEditCat').modal('show');
		getCatInfo(id);
		btnEditCat.setAttribute('onclick', 'updateCat('+id+')');
		/* btnEditCat.addEventListener('click', function() {
			updateCat(id);
		}); */
	}

	function modificaPregunta(id){	
		$('#modalEditaPregunta').modal('show');
		getPreguntaInfo(id);
		btnEditPar.setAttribute('onclick', 'updatePar('+id+')');
	}

	function agregaEjemplo(id){	
		getExamples(id);
		$('#modalAgregaEjemplo').modal('show');
		btnAddEjemplo.setAttribute('onclick', 'addExample('+id+')');
	}

	

	function getAreaInfo(id){
    
		$.ajax({
			url: 'servidor/getAreaById.php',
			type: 'POST',
			data: {'id': id},
			success: function (response){
				var r = JSON.parse(response);
				editAreacorreo.value = r[0].sup_mail;
				editAreadet.value = r[0].det_area;
				editAreanombre.value = r[0].des_area;
				
			}
		});
	}

	function getSubCat(id){
    
		$.ajax({
			url: 'servidor/getSubCatById.php',
			type: 'POST',
			data: {'id': id},
			success: function (response){
				var r = JSON.parse(response);
				editnamesubcat.value = r[0].desc;
				getSelAreas(r[0].idarea);
			}
		});
	}

	function getSelAreas(idarea){
    
		$.ajax({
			url: 'servidor/getAllAreas.php',
			type: 'POST',
			success: function (response){
				editselsubcat.innerHTML = "";
				var r = JSON.parse(response);
				for (let index = 0; index < r.length; index++) {
					if(r[index].id == idarea){
						editselsubcat.innerHTML += "<option value="+r[index].id+" selected>"+r[index].des_area+"</option>";     
					}else{
						editselsubcat.innerHTML += "<option value="+r[index].id+">"+r[index].des_area+"</option>";
					}
				}
			}
		});
	}

	function getPreguntaInfo(id){
    
		$.ajax({
			url: 'servidor/getPreguntaById.php',
			type: 'POST',
			data: {'id': id},
			success: function (response){
				var r = JSON.parse(response);
				editPartitulo.value = r[0].titulo;
				editParbody.value = r[0].cuerpo;
				if(r[0].correcto == true){
				editOption.value = "1";
				}else{
				editOption.value = "0";
				}
				editGrupo.value = r[0].grupo;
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
	
		$('#modalAuditoria').modal('show');
	}

	/* function eliminaPregunta(id){
		$.ajax({
			url: 'servidor/deletePar.php',
			type: 'POST',
			data: {'id': id },
			success: function (response){
                var r = JSON.parse(response);
                console.log(r);
                if(r.exito){
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Exito',
                        text: 'Se elimino exitosamente la pregunta',
                        showConfirmButton: false,
                        timer: 700
                    })
                }else{
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrio un error al eliminar Comunique a IT',
                        showConfirmButton: false,
                        timer: 1500
                    }) 
                }
				tableParagraphs();
            }
			
		});
	} */

		function eliminaPregunta(id) {
			// Muestra un cuadro de confirmación
			Swal.fire({
				title: '¿Estás seguro?',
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
						url: 'servidor/deletePar.php',
						type: 'POST',
						data: { 'id': id },
						success: function(response) {
							var r = JSON.parse(response);
							console.log(r);
							if (r.exito) {
								Swal.fire({
									position: 'center',
									icon: 'success',
									title: 'Exito',
									text: 'Se eliminó exitosamente la pregunta',
									showConfirmButton: false,
									timer: 700
								});
							} else {
								Swal.fire({
									position: 'center',
									icon: 'error',
									title: 'Error',
									text: 'Ocurrió un error al eliminar. Comuníquese con IT.',
									showConfirmButton: false,
									timer: 1500
								});
							}
							tableParagraphs(); // Actualizar la tabla
						}
					});
				}
			});
		}

		function eliminaImagenEjemplo(id) {
			// Muestra un cuadro de confirmación
			Swal.fire({
				title: '¿Estás seguro que deseas eliminar la imagen?',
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
						url: 'servidor/deleteImagen.php',
						type: 'POST',
						data: { 'id': id },
						success: function(response) {
							var r = JSON.parse(response);
							console.log(r);
							if (r.exito) {
								Swal.fire({
									position: 'center',
									icon: 'success',
									title: 'Exito',
									text: 'Se eliminó exitosamente el ejemplo',
									showConfirmButton: false,
									timer: 700
								});
							} else {
								Swal.fire({
									position: 'center',
									icon: 'error',
									title: 'Error',
									text: 'Ocurrió un error al eliminar. Comuníquese con IT.',
									showConfirmButton: false,
									timer: 1500
								});
							}
							clearExamples(); // Actualizar la tabla
						}
					});
				}
			});
		}

	function eliminaArea(id){
	// Muestra un cuadro de confirmación
	Swal.fire({
		title: '¿Estás seguro que deseas eliminar el area?',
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
			url: 'servidor/deleteArea.php',
			type: 'POST',
			data: {'id': id },
			success: function (response){
                var r = JSON.parse(response);
                console.log(r);
                if(r.exito){
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Exito',
                        text: 'Se elimino exitosamente el area',
                        showConfirmButton: false,
                        timer: 700
                    })
                }else{
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrio un error al eliminar Comunique a IT',
                        showConfirmButton: false,
                        timer: 1500
                    }) 
                }
				tableAreas();
            }
			
		});
	}
	});
	}

	function eliminaUser(id){

	// Muestra un cuadro de confirmación
	Swal.fire({
		title: '¿Estás seguro que deseas eliminar el usuario?',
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
			url: 'servidor/deleteUser.php',
			type: 'POST',
			data: {'id': id },
			success: function (response){
                var r = JSON.parse(response);
                console.log(r);
                if(r.exito){
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Exito',
                        text: 'Se elimino exitosamente el usuario',
                        showConfirmButton: false,
                        timer: 700
                    })
                }else{
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrio un error al eliminar Comunique a IT',
                        showConfirmButton: false,
                        timer: 1500
                    }) 
                }
				tableUsers();
            }
			
		});
	}
	});
	}
	function updateSubCat(id){
		if(validarFormSubCatEdit()){

			$.ajax({
				url: 'servidor/updateSubCat.php',
				type: 'POST',
				data: {'id': id,
						'descripcion' : editnamesubcat.value,
						'area' : editselsubcat.value
				},
				success: function (response){
					var r = JSON.parse(response);
					console.log(r);
					if(r.exito){
						Swal.fire({
							position: 'center',
							icon: 'success',
							title: 'Exito',
							text: 'Se actualizo exitosamente la subcategoria',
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
					tableSubCat();
				}
				
			});
		}
	}

	function updateArea(id){

		if(validarFormAreaEdit()){

		$.ajax({
			url: 'servidor/updateArea.php',
			type: 'POST',
			data: {'id': id,
					'nombre' : editAreanombre.value,
					'descripcion' : editAreadet.value,
					'correo' : editAreacorreo.value
			},
			success: function (response){
                var r = JSON.parse(response);
                console.log(r);
                if(r.exito){
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Exito',
                        text: 'Se elimino exitosamente el area',
                        showConfirmButton: false,
                        timer: 700
                    })
                }else{
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrio un error al eliminar Comunique a IT',
                        showConfirmButton: false,
                        timer: 1500
                    }) 
                }
				tableAreas();
            }
			
		});
	}
	}

	function updatePar(id){

		if(validarFormParEdit()){

		$.ajax({
			url: 'servidor/updatePar.php',
			type: 'POST',
			data: {'id': id,
					'titulo' : editPartitulo.value,
					'cuerpo' : editParbody.value,
					'grupo' : editGrupo.value,
					'resp' : editOption.value
			},
			success: function (response){
                var r = JSON.parse(response);
                console.log(r);
                if(r.exito){
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Exito',
                        text: 'Se elimino exitosamente el area',
                        showConfirmButton: false,
                        timer: 700
                    })
                }else{
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrio un error al eliminar Comunique a IT',
                        showConfirmButton: false,
                        timer: 1500
                    }) 
                }
				tableParagraphs();
            }
			
		});
	}
	}


	function addArea(){
		if(validarFormAreaAdd){
		$.ajax({
			url: 'servidor/addArea.php', 
			type: 'POST',
			data: {'desc': addAreanombre.value, 'det': addAreadet.value,
				'mail' : modalAreaMail.value
			},
			success: function (response){
                var r = JSON.parse(response);
                console.log(r);
                if(r.exito){
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Exito',
                        text: 'Se agrego exitosamente el area',
                        showConfirmButton: false,
                        timer: 700
                    })
                }else{
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrio un error al agregar Comunique a IT',
                        showConfirmButton: false,
                        timer: 1500
                    }) 
                }
				tableAreas();
            }
			
		});
		}
	}

	function addExample(id){
		if(validarFormExampleAdd()){

		frmData = new FormData();
        const archivosparasubir = fileEjemplo.files
        for(const archivo of archivosparasubir){
            frmData.append("ejemplo[]",archivo);
        } 

        frmData.append('id', id);
        frmData.append('tipo', tipoEjemplo.value);
        frmData.append('desc', inputDescEjemplo.value);

		$.ajax({
            url: 'servidor/archivos/uploadExample.php',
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
                        text: 'Se subieron los ejemplos correctamente',
                        showConfirmButton: false,
                        timer: 700
                    })
                }else{
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrio un error al subir ejemplos Comunique a IT',
                        showConfirmButton: false,
                        timer: 1500
                    }) 
                } 
                clearExamples(id);
                btnAddEjemplo.disabled = false;
            }
            
        });
		}
	}

	function clearExamples(id){
		inputDescEjemplo.value = "";
		tipoEjemplo.value = ""
		fileEjemplo.value = "";
		getExamples(id);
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
							elemento.setAttribute('onclick', 'eliminaImagenEjemplo('+ r[index].id_example +')');
							elemento.setAttribute('alt', r[index].exa_body);
							elemento.setAttribute('name', 'img-correcta');
							//elemento.style.border = '6px solid rgba(0, 128, .3)';
							observadorFiles.appendChild(elemento);
					}else{
							elemento = document.createElement("img");
							elemento.setAttribute('class','img-fluid m-1 bordered-image-red');  
							elemento.setAttribute('src',r[index].exa_path);
							elemento.setAttribute('onclick', 'eliminaImagenEjemplo('+ r[index].id_example +')');
							elemento.setAttribute('alt', r[index].exa_body);
							elemento.setAttribute('name', 'img-incorrecta');
							//elemento.style.border = '6px solid rgba(255, 0, 0, .3)';
							observadorFiles.appendChild(elemento);
					} 
	
				}
			}
		});

	
	}




/* 	function evaluarArea(folio){
		response = "";
		$.ajax({
			url: 'servidor/existeArea.php',
			type: 'POST',
			data: { 'id-area': folio },
			success: function (response){
				var r = JSON.parse(response);
				if(r[0].existe == '0'){
					response = "<td class='text-center'><span class='btn btn-sm mx-1 btn-primary' data-toggle='tooltip' data-placement='top' title='Detalles'  onclick='modificaArea("+folio+");'><i class='fas fa-pen'></i></span><span class='btn btn-sm btn-danger mx-' data-toggle='tooltip' data-placement='top' title='Detalles'  onclick='eliminaArea("+folio+");'><i class='fas fa-trash'></i></span> </td>"
				}else{
					response = "<td class='text-center'><span class='btn btn-sm mx-1 btn-primary' data-toggle='tooltip' data-placement='top' title='Detalles'  onclick='modificaArea("+folio+");'><i class='fas fa-pen'></i></span></td>"
				}
					
			}
		});

		return response;
	} */
	
	function evaluarArea(folio) {
		return new Promise((resolve, reject) => {
			$.ajax({
				url: 'servidor/existeArea.php',
				type: 'POST',
				data: { 'id-area': folio },
				success: function (response) {
					var r = JSON.parse(response);
					let result;
					if (r[0].existe == '0') {
						result = "<td class='text-center'><span class='btn btn-sm mx-1 btn-primary' data-toggle='tooltip' data-placement='top' title='Detalles' onclick='modificaArea(" + folio + ");'><i class='fas fa-pen'></i></span><span class='btn btn-sm btn-danger mx-1' data-toggle='tooltip' data-placement='top' title='Detalles' onclick='eliminaArea(" + folio + ");'><i class='fas fa-trash'></i></span></td>";
					} else {
						result = "<td class='text-center'><span class='btn btn-sm mx-1 btn-primary' data-toggle='tooltip' data-placement='top' title='Detalles' onclick='modificaArea(" + folio + ");'><i class='fas fa-pen'></i></span></td>";
					}
					resolve(result);
				},
				error: function (xhr, status, error) {
					reject("Error: " + status + " " + error);
				}
			});
		});
	}

	function evaluarSubCat(folio, id) {
		return new Promise((resolve, reject) => {
			$.ajax({
				url: 'servidor/existeSubCat.php',
				type: 'POST',
				data: { 'id-area': folio },
				success: function (response) {
					var r = JSON.parse(response);
					let result;
					if (r[0].existe == '0') {
						result = "<td class='text-center'><span class='btn btn-sm mx-1 btn-primary' data-toggle='tooltip' data-placement='top' title='Detalles' onclick='modificaSubCategoria(" + id + ");'><i class='fas fa-pen'></i></span><span class='btn btn-sm btn-danger mx-1' data-toggle='tooltip' data-placement='top' title='Detalles' onclick='eliminaSubCat(" + id + ");'><i class='fas fa-trash'></i></span></td>";
					} else {
						result = "<td class='text-center'><span class='btn btn-sm mx-1 btn-primary' data-toggle='tooltip' data-placement='top' title='Detalles' onclick='modificaSubCategoria(" + id + ");'><i class='fas fa-pen'></i></span></td>";
					}
					resolve(result);
				},
				error: function (xhr, status, error) {
					reject("Error: " + status + " " + error);
				}
			});
		});
	}

	async function llenarTablaArea(data){
		tablaD.innerHTML = "";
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

	async function  llenarTablaSubCat(data){
		tablaSubCat.innerHTML = "";
		for (let index = 0; index < data.length; index++) {
			btns = await evaluarSubCat(data[index].id_area, data[index].id);
			var elemento = document.createElement ('tr');
			elemento.innerHTML += ( "<td>"+data[index].desc+"</td>"
			+ "<td>"+data[index].area+"</td>"
			+ btns
			)
			tablaSubCat.appendChild(elemento);
		}
	}

	async function llenarTablaPar(data){
		tablaPreg.innerHTML = "";
		for (let index = 0; index < data.length; index++) {
			btns = "<td class='text-center'><span class='btn btn-sm mx-1 btn-primary' title='Editar Pregunta' onclick='modificaPregunta("+data[index].id+");'><i class='fas fa-pen'></i></span> <span class='btn btn-sm mx-1 btn-primary' title='Agregar ejemplo' onclick='agregaEjemplo("+data[index].id+");'><i class='fas fa-image'></i></span><span class='btn btn-sm mx-1 btn-danger' title='Eliminar Pregunta' onclick='eliminaPregunta("+data[index].id+");'><i class='fas fa-trash'></i></span></span></td>";
			var elemento = document.createElement('tr');
			elemento.innerHTML += ( "<td>"+data[index].titulo+"</td>"
			+ "<td>"+data[index].cuerpo+"</td>"
			+ "<td>"+data[index].correcto+"</td>"
			+ "<td>"+data[index].grupo+"</td>"
			+ "<td>"+data[index].categoria+"</td>"
			+ btns
			)
			tablaPreg.appendChild(elemento);
		}
	}


	async function llenarTablaUser(data){
		tablaUser.innerHTML = "";
		for (let index = 0; index < data.length; index++) {
			var elemento = document.createElement ('tr');
			elemento.innerHTML += ( "<td>"+data[index].iniciales+"</td>"
			+ "<td>"+data[index].id+"</td>"
			+ "<td>"+data[index].rol+"</td>"
			+ "<td class = 'text-center'><span class='btn btn-sm btn-danger mx-1' data-toggle='tooltip' data-placement='top' title='Detalles' onclick='eliminaUser(" + data[index].col + ");'><i class='fas fa-trash'></i></span></td>"
			)
			tablaUser.appendChild(elemento);
		}
	}

	async function llenarTablaCat(data){
		tablaCat.innerHTML = "";
		for (let index = 0; index < data.length; index++) {
			var elemento = document.createElement ('tr');
			elemento.innerHTML += ( "<td>"+data[index].name+"</td>"
			+ "<td>"+data[index].desc+"</td>"
			//+ "<td class='text-center'><span class='btn btn-sm mx-1 btn-primary' title='Editar Categoria' onclick='modificaCategoria("+data[index].id+");'><i class='fas fa-pen'></i></span></td>"
			)
			tablaCat.appendChild(elemento);
		}
	}

function showModalGraphic(grafica){
	switch (grafica) {
		case "grafica-uno":
			createGraficaUnoGeneral();
			break;
		case "grafica-dos":
			createGraficaDosGeneral();
			break;
		case "grafica-tres":
			createGraficaTresGeneral();
			break;
		case "grafica-cuatro":
			createGraficaCuatroGeneral();
			break;
		default:
			break;
	}
	$('#modal-grafica').modal('toggle');
}

function createGraficaUno(){
	$.ajax({
		url: 'servidor/getdesviaciones.php',
		type: 'POST',
		success: function(response){
			var r = JSON.parse(response);
			console.log(r);
			var labels = ['Cerradas en tiempo','Abiertas'],
				data = [r[0].cerradasT,r[0].abiertas];
				
		new Chart(grafica1, {
				type: 'doughnut',
				data: {
				labels: labels,
					datasets: [{
						label: 'Desviaciones cerradas en tiempo VS abiertas FY24',
						data: data,
						backgroundColor: ['#F39C12','#3498DB','#2ECC71'],
						hoverOffset: 4
					}]
				},
			});
		}
	});	

}

function createGraficaDos(){
	$.ajax({
		url: 'servidor/getDesviacionesArea.php',
		type: 'POST',
		success: function(response){
			var r = JSON.parse(response)	
			var labels = [],
				data = [];

				for (var i = 0; i < r.length; i++){
					labels[i] = r[i].area;
					data[i] = r[i].total;
				}

			new Chart(grafica2, {
				type: 'bar',
				data: {
				labels: labels,
				datasets: [{
					label: 'Deviations per area - Marzo 2024',
					data: data,
					backgroundColor: ['#2ECC71'],
					borderWidth: 1
				}]
				},
				options: {
				scales: {
					y: {
					beginAtZero: true
					}
				}
				}
			});
		}
	});	
}

function createGraficaTres(){
	$.ajax({
		url: 'servidor/getDesviacionFY.php',
		type: 'POST',
		success: function(response){
			var r = JSON.parse(response)	
			var data = [];

				for (var i = 0; i < r.length; i++){
					data[i] = r[i].total;
				}

			new Chart(grafica3, {
				type: 'bar',
				data: {
				labels: ['Oct','Nov','Dec','Jan','Feb','Mar','Apr','May','June','July','Aug','Sep'],
				datasets: [{
					label: 'Deviations per month FY23',
					data: data,
					borderWidth: 1
				}]
				},
				options: {
				scales: {
					y: {
					beginAtZero: true
					}
				}
				}
			});
		}
	});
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

function createGraficaCuatro(){
	$.ajax({
		url: 'servidor/getDesviacionesAreaYTD.php',
		type: 'POST',
		success: function(response){
			var r = JSON.parse(response)
			var data = [],
				labels = [];
				for (var i = 0; i < r.length; i++){
					labels[i] = r[i].area;
					data[i] = r[i].total;
				}
				target = [47,32,38,1,9,39,5,29,5,2,140];

			new Chart(grafica4, {
				type: 'bar',
				data: {
					labels: labels,
					datasets: [
						{
							label: 'YTD',
							data: data,
							backgroundColor: ['#2D7BE5'],
							borderWidth: 1
						},
						{
							label: 'Target',
							data: target,
							backgroundColor: ['#F9772D'],
							borderWidth: 1
						}
					]
				},
				options: {
				scales: {
					y: {
					beginAtZero: true
					}
				}
				}
			});
		}
	});	
}

function createGraficaUnoGeneral(){
	if(graficaGeneral){
		graficaGeneral.clear();
		graficaGeneral.destroy();
	}

	$.ajax({
		url: 'servidor/getdesviaciones.php',
		type: 'POST',
		success: function(response){
			var r = JSON.parse(response)

			var labels = ['Cerradas en tiempo','Cerradas'],
				data = [r[0].cerradasT,r[0].abiertas];
				
		graficaGeneral = new Chart(graficaPrincipal, {
				type: 'doughnut',
				data: {
				labels: labels,
					datasets: [{
						label: 'Desviaciones abiertas VS Cerradas FY23',
						data: data,
						backgroundColor: ['#F39C12','#3498DB','#2ECC71'],
						hoverOffset: 4
					}]
				},
			});
		}
	});
}

function createGraficaDosGeneral(){
	if(graficaGeneral){
		graficaGeneral.clear();
		graficaGeneral.destroy();
	}
	$.ajax({
		url: 'servidor/getDesviacionesArea.php',
		type: 'POST',
		success: function(response){
			var r = JSON.parse(response)	
			var labels = [],
				data = [];

				for (var i = 0; i < r.length; i++){
					labels[i] = r[i].area;
					data[i] = r[i].total;
				}

			graficaGeneral = new Chart(graficaPrincipal, {
				type: 'bar',
				data: {
				labels: labels,
				datasets: [{
					label: 'Deviations per area - Marzo 2024',
					data: data,
					backgroundColor: ['#2ECC71'],
					borderWidth: 1
				}]
				},
				options: {
				scales: {
					y: {
					beginAtZero: true
					}
				}
				}
			});
		}
	});	
}

function createGraficaTresGeneral(){
	if(graficaGeneral){
		graficaGeneral.clear();
		graficaGeneral.destroy();
	}
	$.ajax({
		url: 'servidor/getDesviacionFY.php',
		type: 'POST',
		success: function(response){
			var r = JSON.parse(response)	
			var data = [];

				for (var i = 0; i < r.length; i++){
					data[i] = r[i].total;
				}

			graficaGeneral = new Chart(graficaPrincipal, {
				type: 'bar',
				data: {
				labels: ['Oct','Nov','Dec','Jan','Feb','Mar','Apr','May','June','July','Aug','Sep'],
				datasets: [{
					label: 'Deviations per month FY23',
					data: data,
					borderWidth: 1
				}]
				},
				options: {
				scales: {
					y: {
					beginAtZero: true
					}
				}
				}
			});
		}
	});
}

	function validarFormArea(){
		let band = true;
		
		if (modalAreaDet.value ==  ""){
			showError(modalAreaDet)
			band = false;
		}else if (modalAreaMail.value ==  ""){
				showError(modalAreaMail)
				band = false;
		}else if(modalAreaNom.value == ""){
				showError(modalAreaNom)
				band = false;
		}
		return band;
	}

	function validarFormAreaEdit(){
		let band = true;
		
		if (editAreanombre.value ==  ""){
			showError(editAreanombre)
			band = false;
		}else if (editAreadet.value ==  ""){
				showError(editAreadet)
				band = false;
		}else if(editAreacorreo.value == ""){
				showError(editAreacorreo)
				band = false;
		}
		return band;
	}
	
	function validarFormParAdd(){
		let band = true;
		
		if (addPartitulo.value ==  ""){
			showError(addPartitulo)
			band = false;
		}else if (addParbody.value ==  ""){
				showError(addParbody)
				band = false;
		}else if(addPargrupo.value == ""){
				showError(addPargrupo)
				band = false;
		}
		return band;
	}

	function validarFormParEdit(){
		let band = true;
		
		if (editPartitulo.value ==  ""){
			showError(editPartitulo)
			band = false;
		}else if (editParbody.value ==  ""){
				showError(editParbody)
				band = false;
		}else if(editGrupo.value == ""){
				showError(editGrupo)
				band = false;
		}
		return band;
	}

	function validarFormAreaAdd(){
		let band = true;
		
		if (addAreanombre.value ==  ""){
			showError(addAreanombre)
			band = false;
		}else if (addAreadet.value ==  ""){
				showError(addAreadet)
				band = false;
		}else if(addAreacorreo.value == ""){
				showError(addAreacorreo)
				band = false;
		}
		return band;
	}

	function validarFormExampleAdd(){
		let band = true;
		
		if (inputDescEjemplo.value ==  ""){
			showError(inputDescEjemplo)
			band = false;
		}else if (fileEjemplo.value ==  ""){
				showError(fileEjemplo)
				band = false;
		}else if(tipoEjemplo.value == ""){
				showError(tipoEjemplo)
				band = false;
		}
		return band;
	}

	function validarFormUserAdd(){
		let band = true;
		
		if (addUseriniciales.value ==  ""){
			showError(addUseriniciales)
			band = false;
		}else if (addUsernomina.value ==  ""){
				showError(addUsernomina)
				band = false;
		}else if(addUserrol.value == ""){
				showError(addUserrol)
				band = false;
		}
		return band;
	}

	function validarFormCatAdd(){
		let band = true;
		
		if (addCatname.value ==  ""){
			showError(addCatname)
			band = false;
		}else if (addCatdesc.value ==  ""){
				showError(addCatdesc)
				band = false;
		}
		return band;
	}

	function showError(elemento){
		elemento.style.border="2px solid #facea8";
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


