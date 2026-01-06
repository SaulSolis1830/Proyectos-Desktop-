const carIndex = document.getElementById('car-index'),
      carInner = document.getElementById('car-inner');
      
      async function generateCarouselIndicators(id) {
        try {
            // Llamada al backend para obtener la lista de archivos                // Realizar la solicitud al servidor
                const response = await fetch('./docs.php?folder='+id);
        
                // Verificar si la respuesta es correcta
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }

                const files =await response.json();

            // Crear un <li> por cada archivo
            files.forEach((file, index) => {
                const li = document.createElement('li');
                li.setAttribute('data-target', '#carouselExampleIndicators');
                li.setAttribute('data-slide-to', index);
                if (index === 0) li.classList.add('active'); // Agregar clase "active" al primero
                carIndex.appendChild(li);

                const divi = document.createElement('div');
                if (index === 0){
                    divi.setAttribute('class', 'carousel-item active')
                } else{
                    divi.setAttribute('class', 'carousel-item')
                }
                carInner.appendChild(divi);

                const imag = document.createElement('img');
                imag.src = `../auditorias/img/carrusel/${id}/${file}`;
                imag.classList.add('d-block', 'h-100', 'w-100');
                divi.appendChild(imag);
            });

            console.log('Elementos <li> generados:', files);
        } catch (error) {
            console.error('Error al generar los elementos:', error);
        }
    }


