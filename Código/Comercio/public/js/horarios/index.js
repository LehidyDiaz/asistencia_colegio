function informacionHorario(grado, seccion, horaEntrada, horaSalida, grado, seccion, taller) {
    document.getElementById('igrado').value = grado
    document.getElementById('iseccion').value = seccion
    document.getElementById('ihoraEntrada').value = horaEntrada
    document.getElementById('ihoraSalida').value = horaSalida
    document.getElementById('italler').value = taller
}

function modificarHorario(id, grado, seccion, horaEntrada, horaSalida, idGrado, idSeccion, idTaller) {
    document.getElementById('mid').value = id
    document.getElementById('mgrado').value = idGrado
    document.getElementById('mseccion').value = idSeccion
    document.getElementById('mhoraEntrada').value = horaEntrada
    document.getElementById('mhoraSalida').value = horaSalida
    document.getElementById('mtaller').value = idTaller
}

function eliminarHorario(id, grado, seccion, horaEntrada, horaSalida) {
    document.getElementById("eId").value = id
    document.getElementById("mensajeEliminarHorarioGS").innerHTML = `Grado: ${grado} - Sección: ${seccion}`
    document.getElementById("mensajeEliminarHorarioHE").innerHTML = `Hora de Entrada: ${horaEntrada}`
    document.getElementById("mensajeEliminarHorarioHS").innerHTML = `Hora de Salida: ${horaSalida}`
}

document.getElementById('buscador').addEventListener('input', function() {
    const searchValue = this.value.toLowerCase();
    const rows = document.querySelectorAll('#horarios-list tr');

    rows.forEach(row => {
        const rowText = row.innerText.toLowerCase();
        row.style.display = rowText.includes(searchValue) ? '' : 'none';
    });
});

// Formulario de registro de horario
$(document).ready(function() {
    $('#formRegistroHorario').on('submit', function(e) {
        e.preventDefault();
        
        // Mostrar loading mientras se procesa
        Swal.fire({
            title: 'Registrando horario',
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
        });
    });
});

// Formulario de modificación de horario
$(document).ready(function() {
    $('#formModificarHorario').on('submit', function(e) {
        e.preventDefault();
        
        // Mostrar loading mientras se procesa
        Swal.fire({
            title: 'Modificando horario',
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

// Formulario de eliminación de horario
$(document).ready(function() {
    $('#formEliminarHorario').on('submit', function(e) {
        e.preventDefault();
        
        // Mostrar loading mientras se procesa
        Swal.fire({
            title: 'Eliminando horario',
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