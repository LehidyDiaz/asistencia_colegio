function registrarAsistencia() {
    const fechaObj = new Date()

    const fechaPeru = fechaObj.toLocaleDateString("en-CA", { timeZone: "America/Lima" })

    const dias = ["DOMINGO", "LUNES", "MARTES", "MIERCOLES", "JUEVES", "VIERNES", "SABADO"]
    const diaExacto = dias[fechaObj.getDay()]

    inputFecha.value = fechaPeru
    inputDia.value = diaExacto
    inputPeriodo.value = fechaPeru.substring(0, 4)
}


function infoAsistencia(id, fecha, dia, taller, docente, grado, seccion, numeroAlumnos, produccionTema, horaEntrada, horaSalida, periodo, horasEfectivas, horasNoEfectivas, observaciones, idTaller, idDocente, idGrado, idSeccion) {
    // console.log(periodo)
    document.getElementById("iid").value = id
    document.getElementById("ifecha").value = fecha
    document.getElementById("idia").value = dia
    document.getElementById("ihoraEntrada").value = horaEntrada
    document.getElementById("ihoraSalida").value = horaSalida
    document.getElementById("iproduccionTema").value = produccionTema
    document.getElementById("inumeroAlumnos").value = numeroAlumnos
    document.getElementById("ihorasEfectivas").value = horasEfectivas
    document.getElementById("ihorasNoEfectivas").value = horasNoEfectivas
    document.getElementById("iobservaciones").value = observaciones
    document.getElementById("iperiodo").value = periodo
    // console.log(periodo)

    document.getElementById("italler").value = taller
    document.getElementById("idocente").value = docente
    document.getElementById("igrado").value = grado
    document.getElementById("iseccion").value = seccion

    const mTBodyA = document.getElementById("itableBodyAlumnos")

    const asistenciasArray = asistenciasA.filter(asistenciaA => {
        return asistenciaA.id_asistencia_taller == id
    })

    // console.log(id)
    // console.log(asistenciasArray)

    let tbodyAsistenciasContent = `<input type='hidden' name='id_asistencia_taller' value='${id}'>`

    asistenciasArray.map((asistencia, index) => {
        if (asistencia.id_estado == 2) {
            tbodyAsistenciasContent += `
                <tr>
                    <td>${index+1}</td>
                    <td class='text-start'>${asistencia.nombre_completo}</td>
                    <td class='check-container'>
                        <input type='hidden' name='${asistencia.dni}' value='${asistencia.id}'>
                        <section>
                            <div class='check-container-input'> 
                                <input class='form-check-input icheckAlumno' type='checkbox' checked disabled name='presente_${asistencia.dni}'>
                            </div>
                            <div class='check-container-text'>
                                <input class='form-control' type='text' disabled value='Presente'>
                            </div>
                        </section>
                    </td>
                </tr>`
        } else if (asistencia.id_estado == 3) {
            tbodyAsistenciasContent += `
                <tr>
                    <td>${index+1}</td>
                    <td class='text-start'>${asistencia.nombre_completo}</td>
                    <td class='check-container'>
                        <input type='hidden' name='${asistencia.dni}' value='${asistencia.id}'>
                        <section>
                            <div class='check-container-input'> 
                                <input class='form-check-input icheckAlumno' type='checkbox' checked disabled name='presente_${asistencia.dni}'>
                            </div>
                            <div class='check-container-text'>
                                <input class='form-control' type='text' disabled value='Tardanza'>
                            </div>
                        </section>
                    </td>
                </tr>`
        }
        else {
            tbodyAsistenciasContent += `
                <tr>
                    <td>${index+1}</td>
                    <td class='text-start'>${asistencia.nombre_completo}</td>
                    <td class='check-container'>
                        <input type='hidden' name='${asistencia.dni}' value='${asistencia.id}'>
                        <section>
                            <div class='check-container-input'> 
                                <input class='form-check-input icheckAlumno' type='checkbox' disabled name='presente_${asistencia.dni}'>
                            </div>
                        </section>
                    </td>
                </tr>`
        }
    }).join('')
    
    if (!tbodyAsistenciasContent) {
        tbodyAsistenciasContent = '<tr><td colspan="12" class="text-center">No hay alumnos para mostrar</td></tr>';
    }

    mTBodyA.innerHTML = tbodyAsistenciasContent

    // estadoAlumnosLetra('i');
}

function modificarAsistencia(id, fecha, dia, taller, docente, grado, seccion, numeroAlumnos, produccionTema, horaEntrada, horaSalida, periodo, horasEfectivas, horasNoEfectivas, observaciones, idTaller, idDocente, idGrado, idSeccion) {
    document.getElementById("mid").value = id
    document.getElementById("mfecha").value = fecha
    document.getElementById("mdia").value = dia
    document.getElementById("mhoraEntrada").value = horaEntrada
    document.getElementById("mhoraSalida").value = horaSalida
    document.getElementById("mproduccionTema").value = produccionTema
    document.getElementById("mnumeroAlumnos").value = numeroAlumnos
    document.getElementById("mhorasEfectivas").value = horasEfectivas
    document.getElementById("mhorasNoEfectivas").value = horasNoEfectivas
    document.getElementById("mobservaciones").value = observaciones
    document.getElementById("mperiodo").value = periodo
    // console.log(periodo)

    document.getElementById("mtaller").value = taller
    document.getElementById("mdocente").value = docente
    document.getElementById("mgrado").value = grado
    document.getElementById("mseccion").value = seccion

    const mTBodyA = document.getElementById("mtableBodyAlumnos")

    const asistenciasArray = asistenciasA.filter(asistenciaA => {
        return asistenciaA.id_asistencia_taller == id
    })

    // console.log(id)
    // console.log(asistenciasArray)

    let tbodyAsistenciasContent = `<input type='hidden' name='id_asistencia_taller' value='${id}'>`

    asistenciasArray.map((asistencia, index) => {
        if (asistencia.id_estado == 2) {
            tbodyAsistenciasContent += `
                <tr>
                    <td>${index+1}</td>
                    <td class='text-start'>${asistencia.nombre_completo}</td>
                    <td class='check-container'>
                        <input type='hidden' name='${asistencia.dni}' value='${asistencia.id}'>
                        <section>
                            <div class='check-container-input'> 
                                <input class='form-check-input mcheckAlumno' type='checkbox' checked name='presente_${asistencia.dni}'>
                            </div>
                            <div class='check-container-text w-100'>
                                <select class='form-select w-100' name='estado_presente_${asistencia.dni}'>
                                    <option value='2' selected>Presente</option>
                                    <option value='3'>Tardanza</option>
                                </select>
                            </div>
                        </section>
                    </td>
                </tr>`
        } else if (asistencia.id_estado == 3) {
            tbodyAsistenciasContent += `
                <tr>
                    <td>${index+1}</td>
                    <td class='text-start'>${asistencia.nombre_completo}</td>
                    <td class='check-container'>
                        <input type='hidden' name='${asistencia.dni}' value='${asistencia.id}'>
                        <section>
                            <div class='check-container-input'> 
                                <input class='form-check-input mcheckAlumno' type='checkbox' checked name='presente_${asistencia.dni}'>
                            </div>
                            <div class='check-container-text w-100'>
                                <select class='form-select w-100' name='estado_presente_${asistencia.dni}'>
                                    <option value='2'>Presente</option>
                                    <option value='3' selected>Tardanza</option>
                                </select>
                            </div>
                        </section>
                    </td>
                </tr>`
        }
        else {
            tbodyAsistenciasContent += `
                <tr>
                    <td>${index+1}</td>
                    <td class='text-start'>${asistencia.nombre_completo}</td>
                    <td class='check-container'>
                        <input type='hidden' name='${asistencia.dni}' value='${asistencia.id}'>
                        <section>
                            <div class='check-container-input'> 
                                <input class='form-check-input mcheckAlumno' type='checkbox' name='presente_${asistencia.dni}'>
                            </div>
                        </section>
                    </td>
                </tr>`
        }
    }).join('')
    
    if (!tbodyAsistenciasContent) {
        tbodyAsistenciasContent = '<tr><td colspan="12" class="text-center">No hay alumnos para mostrar</td></tr>';
    }

    mTBodyA.innerHTML = tbodyAsistenciasContent

    estadoAlumnosLetra('m');
  }

  // asdadasdasd

  function eliminarAsistencia(id, fecha, docente, grado, seccion, periodo) {
    document.getElementById("eId").value = id
    document.getElementById("mensajeEliminarAsistencia").innerHTML = `${fecha} - Grado: ${grado} - Sección: ${seccion} - Periodo: ${periodo}`

    const asistenciasArray = asistenciasA.filter(asistenciaA => {
        return asistenciaA.id_asistencia_taller == id
    })

    // (asistenciasArray)

    const eBody = document.getElementById("eAsistenciasAlumnos")

    let eBodyContent = ''

    asistenciasArray.map((asistencia, index) => {
        eBodyContent += `<input type='hidden' name='${asistencia.dni}' value='${asistencia.id}'>`
    })

    eBody.innerHTML = eBodyContent
  }

  function verificarTiempoTranscurrido(fecha, horaSalida) {
    const fechaObjM = new Date()
    const fechaPeru = fechaObjM.toLocaleDateString("en-CA", { timeZone: "America/Lima" })
    const horaExacta = `${fechaObjM.getHours() < 10 ? '0' + fechaObjM.getHours() : fechaObjM.getHours()}:${fechaObjM.getMinutes() < 10 ? '0' + fechaObjM.getMinutes() : fechaObjM.getMinutes()}`
        
    const [anioR, mesR, diaR] = fecha.split('-')
    const [horaR, minR] = horaSalida.split(':')

    const fechaHoraActual = new Date(fechaPeru + 'T' + horaExacta)
    const fechaHoraRegistro = new Date(anioR, mesR-1, diaR, horaR, minR)
        
    const diferenciaMilis = fechaHoraActual - fechaHoraRegistro
    const diferenciaHoras = diferenciaMilis / (1000*60*60)
    
    return diferenciaHoras > 24
  }

  window.onload = function() {
    const filas = document.querySelectorAll('.rowAsistenciaT')
    
    filas.forEach(fila => {
        // Para que funcione "fila.children[]" debe contener el selector de la fila
        const fecha = fila.children[0].textContent
        const horaSalida = fila.getAttribute('data-hora-salida')
        const btnModificar = fila.querySelector('button.btn-edit')
        // console.log(btnModificar.innerHTML)
        console.log(fila)
      if (verificarTiempoTranscurrido(fecha, horaSalida)) {
        btnModificar.setAttribute('disabled', '')
        btnModificar.title = 'No se puede modificar después de 24 horas'
      }
    })
  }

  function actualizarHoras() {
    const idGrado = selectGrado.value
    const idSeccion = selectSeccion.value

    const horarioEncontrado = horarios.find(i => i.id_grado == idGrado && i.id_seccion == idSeccion)

    if (horarioEncontrado) {
      inputHoraEntrada.value = horarioEncontrado.hora_entrada
      inputHoraSalida.value = horarioEncontrado.hora_salida
      inputHorario.value = horarioEncontrado.id
      inputTaller.value = horarioEncontrado.taller
    } else {
      inputHoraEntrada.value = ''
      inputHoraSalida.value = ''
      inputHorario.value = ''
      inputTaller.value = ''
    }
  }

  function estadoAlumnos() {
    const CHECKSALUMNOS = document.querySelectorAll('.checkAlumno')

    CHECKSALUMNOS.forEach((check, index) => {
      check.addEventListener('change', () => {
        if (check.checked) {
          // console.log(`El checkbox ${index} ha sido seleccionado`)
          // console.log(check.closest('.check-container'))
          const checkContainer = check.closest('.check-container section')

          const selectContainer = document.createElement('div')
          selectContainer.classList.add('check-container-text')
          selectContainer.classList.add('w-100')  
          selectContainer.innerHTML = `
            <select class='form-select' name='estado_${check.name}'>
              <option value='2' selected>Presente</option>
              <option value='3'>Tardanza</option>
            </select>
          `
          
          checkContainer.appendChild(selectContainer)
        } else {
          const checkContainer = check.closest('.check-container section')
          checkContainer.removeChild(checkContainer.querySelector('.check-container-text'))
        }  
      })
    })
  }

  function estadoAlumnosLetra(letra) {
    const CHECKSALUMNOS = document.querySelectorAll(`.${letra}checkAlumno`)

    CHECKSALUMNOS.forEach((check, index) => {
      check.addEventListener('change', () => {
        if (check.checked) {
          // console.log(`El checkbox ${index} ha sido seleccionado`)
          // console.log(check.closest('.check-container'))
          const checkContainer = check.closest('.check-container section')

          const selectContainer = document.createElement('div')
          selectContainer.classList.add('check-container-text')
          selectContainer.classList.add('w-100')
          selectContainer.innerHTML = `
            <select class='form-select' name='estado_${check.name}'>
              <option value='2' selected>Presente</option>
              <option value='3'>Tardanza</option>
            </select>`
          checkContainer.appendChild(selectContainer)
        } else {
          const checkContainer = check.closest('.check-container section')
          checkContainer.removeChild(checkContainer.querySelector('.check-container-text'))
        }  
      })
    })
  }

  function mostrarAlumnos() {
    const tbody = document.getElementById('tableBodyAlumnos')
    
    const idGrado = selectGrado.value
    const idSeccion = selectSeccion.value

    const alumnosArray = alumnos.filter(alumno => {
        return alumno.id_grado == idGrado && alumno.id_seccion == idSeccion
    })

    let tbodyAlumnosContent = ''

    alumnosArray.map((alumno, index) => {
        tbodyAlumnosContent += `
            <tr>
                <td class='text-center'>${index+1}</td>
                <td class='text-start'>${alumno.nombre_completo}</td>
                <td class='check-container'>
                    <input type='hidden' name='${alumno.dni}' value='${alumno.id}'>
                    <section>
                        <div class='check-container-input'> 
                            <input class='form-check-input checkAlumno' type='checkbox' name='presente_${alumno.dni}'>
                        </div>
                    </section>
                </td>
            </tr>` // value='1' retirado del checkbox
    }).join('')
    
    if (!tbodyAlumnosContent) {
        tbodyAlumnosContent = '<tr><td colspan="12" class="text-center">No hay alumnos para mostrar</td></tr>';
    }

    tbody.innerHTML = tbodyAlumnosContent
  }

  selectGrado.addEventListener('change', actualizarHoras)
  selectGrado.addEventListener('change', mostrarAlumnos)
  selectGrado.addEventListener('change', estadoAlumnos)
  selectSeccion.addEventListener('change', actualizarHoras)
  selectSeccion.addEventListener('change', mostrarAlumnos)
  selectSeccion.addEventListener('change', estadoAlumnos)

  document.getElementById('buscador').addEventListener('input', function() {
    const searchValue = this.value.toLowerCase();
    const rows = document.querySelectorAll('#horarios-list tr');

    rows.forEach(row => {
        const rowText = row.innerText.toLowerCase();
        row.style.display = rowText.includes(searchValue) ? '' : 'none';
    });
  });

  // Formulario de registro de asistencia
    $(document).ready(function() {
        $('#formRegistroAsistencia').on('submit', function(e) {
            e.preventDefault();
            
            // Mostrar loading mientras se procesa
            Swal.fire({
                title: 'Registrando asistencia',
                html: 'Por favor espere...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            $.ajax({
                url: 'registrar.php',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    Swal.close(); // Cerrar el loading
                    
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: response.message,
                            showConfirmButton: true,
                            confirmButtonText: 'Continuar',
                            confirmButtonColor: '#830001',
                            timer: 2000,
                            timerProgressBar: true,
                            customClass: {
                                popup: 'animated fadeInDown'
                            }
                        }).then((result) => {
                            window.location.href = response.redirect;
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message,
                            confirmButtonColor: '#dc3545'
                        });
                    }
                },
                error: function() {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrió un error al procesar la solicitud. Por favor, intente nuevamente.',
                        confirmButtonColor: '#dc3545'
                    });
                }
                // error: function(xhr, status, error) {
                //     Swal.close();
                //     console.error("Error completo:", xhr);
                //     console.error("Status:", status);
                //     console.error("Error:", error);
                //     console.error("Respuesta del servidor:", xhr.responseText);

                //     Swal.fire({ 
                //         icon: 'error', 
                //         title: 'Error Detallado', 
                //         text: xhr.responseText || 'Error desconocido', 
                //         confirmButtonColor: '#dc3545'
                //     }); 
                // }
            });
        });
    });

  // Formulario de modificación de asistencia
    $(document).ready(function() {
        $('#formModificarAsistencia').on('submit', function(e) {
            e.preventDefault();
            
            // Mostrar loading mientras se procesa
            Swal.fire({
                title: 'Modificando asistencia',
                html: 'Por favor espere...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            $.ajax({
                url: 'modificar.php',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    Swal.close(); // Cerrar el loading
                    
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: response.message,
                            showConfirmButton: true,
                            confirmButtonText: 'Continuar',
                            confirmButtonColor: '#830001',
                            timer: 2000,
                            timerProgressBar: true,
                            customClass: {
                                popup: 'animated fadeInDown'
                            }
                        }).then((result) => {
                            window.location.href = response.redirect;
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message,
                            confirmButtonColor: '#dc3545'
                        });
                    }
                },
                error: function() {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrió un error al procesar la solicitud. Por favor, intente nuevamente.',
                        confirmButtonColor: '#dc3545'
                    });
                }
            });
        });
    });

  // Formulario de eliminación de asistencia
    $(document).ready(function() {
        $('#formEliminarAsistencia').on('submit', function(e) {
            e.preventDefault();
            
            // Mostrar loading mientras se procesa
            Swal.fire({
                title: 'Eliminando asistencia',
                html: 'Por favor espere...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            $.ajax({
                url: 'eliminar.php',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    Swal.close(); // Cerrar el loading
                    
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: response.message,
                            showConfirmButton: true,
                            confirmButtonText: 'Continuar',
                            confirmButtonColor: '#830001',
                            timer: 2000,
                            timerProgressBar: true,
                            customClass: {
                                popup: 'animated fadeInDown'
                            }
                        }).then((result) => {
                            window.location.href = response.redirect;
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message,
                            confirmButtonColor: '#dc3545'
                        });
                    }
                },
                error: function() {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrió un error al procesar la solicitud. Por favor, intente nuevamente.',
                        confirmButtonColor: '#dc3545'
                    });
                }
            });
        });
    });