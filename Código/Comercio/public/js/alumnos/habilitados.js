function modificarAlumno(id, nombres, apellidoPaterno, apellidoMaterno, dni, sexo, fechaNacimiento, tieneDiscapacidad, idTipoSeguro, idGrado, idSeccion) {
    document.getElementById('moid').value = id
    document.getElementById('mnombres').value = nombres
    document.getElementById('mapellidoPaterno').value = apellidoPaterno
    document.getElementById('mapellidoMaterno').value = apellidoMaterno
    document.getElementById('modni').value = dni
    document.getElementById('msexo').value = sexo
    document.getElementById('mfechaNacimiento').value = fechaNacimiento
    document.getElementById('mtieneDiscapacidad').value = tieneDiscapacidad
    document.getElementById('mtipoSeguro').value = idTipoSeguro
    document.getElementById('mgrado').value = idGrado
    document.getElementById('mseccion').value = idSeccion
}

function informacionAlumno(nombres, apellidoPaterno, apellidoMaterno, dni, sexo, fechaNacimiento, tieneDiscapacidad, tipoSeguro, grado, seccion) {
    document.getElementById('inombres').value = nombres
    document.getElementById('iapellidoPaterno').value = apellidoPaterno
    document.getElementById('iapellidoMaterno').value = apellidoMaterno
    document.getElementById('idni').value = dni
    document.getElementById('isexo').value = sexo
    document.getElementById('ifechaNacimiento').value = fechaNacimiento
    document.getElementById('itieneDiscapacidad').value = tieneDiscapacidad
    document.getElementById('itipoSeguro').value = tipoSeguro
    document.getElementById('igrado').value = grado
    document.getElementById('iseccion').value = seccion
}

function deshabilitarAlumno(id, nombres, apellidoPaterno, apellidoMaterno, dni) {
    document.getElementById("eId").value = id
    document.getElementById("mensajeDeshabilitarAlumno").innerHTML = `${nombres} ${apellidoPaterno} ${apellidoMaterno} --- DNI: ${dni}`
}

function eliminarAlumno(id, nombres, apellidoPaterno, apellidoMaterno, dni) {
    document.getElementById("eId").value = id
    document.getElementById("mensajeEliminarAlumno").innerHTML = `${nombres} ${apellidoPaterno} ${apellidoMaterno} --- DNI: ${dni}`
}

document.getElementById('buscador').addEventListener('input', function() {
    const searchValue = this.value.toLowerCase();
    const rows = document.querySelectorAll('#alumnos-list tr');

    rows.forEach(row => {
        const rowText = row.innerText.toLowerCase();
        row.style.display = rowText.includes(searchValue) ? '' : 'none';
    });
});

// Formulario de registro de alumno
$(document).ready(function() {
    $('#formRegistroAlumno').on('submit', function(e) {
        e.preventDefault();
        
        // Mostrar loading mientras se procesa
        Swal.fire({
            title: 'Registrando alumno',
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

// Formulario de modificación de alumno
$(document).ready(function() {
    $('#formModificarAlumno').on('submit', function(e) {
        e.preventDefault();
        
        // Mostrar loading mientras se procesa
        Swal.fire({
            title: 'Modificando alumno',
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

// Formulario de habilitar alumno
$(document).ready(function() {
    $('#formDeshabilitarAlumno').on('submit', function(e) {
        e.preventDefault();
        
        // Mostrar loading mientras se procesa
        Swal.fire({
            title: 'Deshabilitando alumno',
            html: 'Por favor espere...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        $.ajax({
            url: 'deshabilitar.php',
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

// Limitador de DNI
$(document).ready(function () {
    $('#dni').on('input', function () {
        const dni = $(this).val();
        const dniPattern = /^(?:\d{8}|\d{14})$/;
        if (dni.length == 0) {
            $('#dniError').text('');
            enableInputs();
        } else {
            if (!dniPattern.test(dni)) {
                $('#dniError').text('El DNI debe tener 8 o 14 dígitos y solo contener números.');
                disableInputs();
                return;
            } else {
                $('#dniError').text('');
            }

            if (dni.length === 8 || dni.length === 14) {
                $.ajax({
                    type: "POST",
                    url: "../../../app/validations/alumnos/verificarDNI.php",
                    data: {
                        dni: dni
                    },
                    dataType: "json",
                    success: function (response) {
                        if (response.success == 1) {
                            $('#dniError').text('El DNI ya existe. Por favor, ingrese uno diferente.');
                            disableInputs();
                        } else {
                            $('#dniError').text('');
                            enableInputs();
                        }
                    },
                    error: function () {
                        $('#dniError').text('Error al verificar el DNI.');
                    }
                });
            } else {
                enableInputs();
            }
        }
    });

    function disableInputs() {
        $('#formRegistroAlumno input').not('#dni').prop('disabled', true);
        $('#formRegistroAlumno select').prop('disabled', true);
        $('#formRegistroAlumno button[type="submit"]').prop('disabled', true);
    }

    function enableInputs() {
        $('#formRegistroAlumno input').not('#dni').prop('disabled', false);
        $('#formRegistroAlumno select').prop('disabled', false);
        $('#formRegistroAlumno button[type="submit"]').prop('disabled', false);
    }

    $('#formRegistroAlumno').on('submit', function (e) {
        const dniError = $('#dniError').text();
        if (dniError) {
            e.preventDefault();
        }
    });
    $('#agregarDocente').on('hidden.bs.modal', function () {
        enableInputs();
        $('#dniError').text('');
        $('#miFormulario')[0].reset();
    });
});


// import DataTable from 'datatables.net-dt';

// let tableAlumnos = new DataTable('#tblAlumnosHab');

// $(document).ready( function () {
//     $('#tblAlumnosHab').DataTable();    
// } );

let dataTable;
let dataTableIsInitialized = false;

const dataTableOptions = {
    columnDefs: [{className: "centered", targets: [0, 1, 2, 3, 4]}],
    searching: false,
    destroy: true,
    ordering: false,
    paging: true,
    pageLength: 10,
    language: {
        // lengthMenu: "Mostrar _MENU_ registros por página",
        lengthMenu: "",
        zeroRecords: "No se han encontrado alumnos",
        info: "Mostrando de _START_ a _END_ de un total de _TOTAL_ registros",
        infoEmpty: "No se han encontrado alunmos",
        infoFiltered: "(Filtrados desde _MAX_ registros totales)",
        search: "Buscar:",
        loadingRecords: "Cargando...",
        paginates: {
            first: "Primero",
            last: "Último",
            next: "Siguiente",
            previous: "Anterior"
        }
    }
}

const initDataTable = async () => {
    if (dataTableIsInitialized) {
        dataTable.destroy();
    }

    dataTable = $("#tblAlumnosHab").DataTable(dataTableOptions);

    dataTableIsInitialized = true;
}

window.addEventListener("load", async () => {
    await initDataTable();
})
